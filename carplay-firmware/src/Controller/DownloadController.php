<?php

namespace App\Controller;

use App\Repository\SoftwareVersionRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class DownloadController extends AbstractController
{
    public function index(): Response
    {
        return $this->render('download/index.html.twig');
    }

    public function checkVersion(Request $request, SoftwareVersionRepository $repo): JsonResponse
    {
        // Support both JSON body and form POST
        $data = [];
        $contentType = $request->headers->get('Content-Type', '');
        if (str_contains($contentType, 'application/json')) {
            $data = json_decode($request->getContent(), true) ?? [];
        }

        $version    = $data['version']    ?? $request->request->get('version', '');
        $hwVersion  = $data['hwVersion']  ?? $request->request->get('hwVersion', '');

        if (empty($version)) {
            return new JsonResponse(['msg' => 'Version is required'], 200);
        }

        if (empty($hwVersion)) {
            return new JsonResponse(['msg' => 'HW Version is required'], 200);
        }

        // --- HW Version patterns (identical to original ConnectedSiteController) ---
        $patternST      = '/^CPAA_[0-9]{4}\.[0-9]{2}\.[0-9]{2}(_[A-Z]+)?$/i';
        $patternGD      = '/^CPAA_G_[0-9]{4}\.[0-9]{2}\.[0-9]{2}(_[A-Z]+)?$/i';
        $patternLCI_CIC = '/^B_C_[0-9]{4}\.[0-9]{2}\.[0-9]{2}$/i';
        $patternLCI_NBT = '/^B_N_G_[0-9]{4}\.[0-9]{2}\.[0-9]{2}$/i';
        $patternLCI_EVO = '/^B_E_G_[0-9]{4}\.[0-9]{2}\.[0-9]{2}$/i';

        $hwVersionBool = false;
        $stBool        = false;
        $gdBool        = false;
        $isLCI         = false;
        $lciHwType     = '';

        if (preg_match($patternST, $hwVersion)) {
            $hwVersionBool = true;
            $stBool        = true;
        }

        if (preg_match($patternGD, $hwVersion)) {
            $hwVersionBool = true;
            $gdBool        = true;
        }

        if (preg_match($patternLCI_CIC, $hwVersion)) {
            $hwVersionBool = true;
            $isLCI         = true;
            $lciHwType     = 'CIC';
            $stBool        = true;
        } elseif (preg_match($patternLCI_NBT, $hwVersion)) {
            $hwVersionBool = true;
            $isLCI         = true;
            $lciHwType     = 'NBT';
            $gdBool        = true;
        } elseif (preg_match($patternLCI_EVO, $hwVersion)) {
            $hwVersionBool = true;
            $isLCI         = true;
            $lciHwType     = 'EVO';
            $gdBool        = true;
        }

        if (!$hwVersionBool) {
            return new JsonResponse(['msg' => 'There was a problem identifying your software. Contact us for help.'], 200);
        }

        // Strip leading "v" or "V"
        if (str_starts_with($version, 'v') || str_starts_with($version, 'V')) {
            $version = substr($version, 1);
        }

        $row = $repo->findMatch($version, $isLCI, $lciHwType);

        if ($row === null) {
            return new JsonResponse([
                'versionExist' => false,
                'msg'          => 'There was a problem identifying your software. Contact us for help.',
                'link'         => '',
                'st'           => '',
                'gd'           => '',
            ], 200);
        }

        if ($row->isLatest()) {
            return new JsonResponse([
                'versionExist' => true,
                'msg'          => 'Your system is upto date!',
                'link'         => '',
                'st'           => '',
                'gd'           => '',
            ], 200);
        }

        $latestMsg = $isLCI ? 'v3.4.4' : 'v3.3.7';

        return new JsonResponse([
            'versionExist' => true,
            'msg'          => 'The latest version of software is ' . $latestMsg . ' ',
            'link'         => $row->getLink() ?? '',
            'st'           => $stBool ? ($row->getSt() ?? '') : '',
            'gd'           => $gdBool ? ($row->getGd() ?? '') : '',
        ], 200);
    }
}
