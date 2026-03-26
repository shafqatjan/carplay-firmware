<?php

namespace App\Controller\Admin;

use App\Entity\SoftwareVersion;
use App\Form\SoftwareVersionType;
use App\Repository\SoftwareVersionRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class SoftwareVersionController extends AbstractController
{
    public function index(SoftwareVersionRepository $repo): Response
    {
        return $this->render('admin/software_version/index.html.twig', [
            'versions' => $repo->findAllOrdered(),
        ]);
    }

    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $version = new SoftwareVersion();
        $form = $this->createForm(SoftwareVersionType::class, $version);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Auto-derive isLci and lciHwType from the chosen name
            $this->deriveFlags($version);
            $em->persist($version);
            $em->flush();
            $this->addFlash('success', 'Software version added successfully.');
            return $this->redirectToRoute('admin_software_version_index');
        }

        return $this->render('admin/software_version/form.html.twig', [
            'form'  => $form->createView(),
            'title' => 'Add New Software Version',
        ]);
    }

    public function edit(int $id, Request $request, SoftwareVersionRepository $repo, EntityManagerInterface $em): Response
    {
        $version = $repo->find($id);
        if (!$version) {
            throw $this->createNotFoundException('Software version not found.');
        }

        $form = $this->createForm(SoftwareVersionType::class, $version);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->deriveFlags($version);
            $em->flush();
            $this->addFlash('success', 'Software version updated successfully.');
            return $this->redirectToRoute('admin_software_version_index');
        }

        return $this->render('admin/software_version/form.html.twig', [
            'form'    => $form->createView(),
            'title'   => 'Edit Software Version',
            'version' => $version,
        ]);
    }

    public function delete(int $id, Request $request, SoftwareVersionRepository $repo, EntityManagerInterface $em): Response
    {
        $version = $repo->find($id);
        if (!$version) {
            throw $this->createNotFoundException('Software version not found.');
        }

        if ($this->isCsrfTokenValid('delete' . $id, $request->request->get('_token'))) {
            $em->remove($version);
            $em->flush();
            $this->addFlash('success', 'Software version deleted.');
        }

        return $this->redirectToRoute('admin_software_version_index');
    }

    /**
     * Automatically set isLci and lciHwType based on the product name.
     * This removes the burden of having to set these flags manually in the form.
     */
    private function deriveFlags(SoftwareVersion $version): void
    {
        $name = $version->getName();
        $isLci = str_starts_with($name, 'LCI');
        $version->setIsLci($isLci);

        if ($isLci) {
            if (str_contains($name, 'CIC')) {
                $version->setLciHwType('CIC');
            } elseif (str_contains($name, 'NBT')) {
                $version->setLciHwType('NBT');
            } elseif (str_contains($name, 'EVO')) {
                $version->setLciHwType('EVO');
            }
        } else {
            $version->setLciHwType(null);
        }
    }
}
