<?php

namespace App\Form;

use App\Entity\SoftwareVersion;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\UrlType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class SoftwareVersionType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', ChoiceType::class, [
                'label' => 'Product Name',
                'choices' => [
                    'Standard hardware' => [
                        'MMI Prime CIC' => 'MMI Prime CIC',
                        'MMI Prime NBT' => 'MMI Prime NBT',
                        'MMI Prime EVO' => 'MMI Prime EVO',
                        'MMI PRO CIC'   => 'MMI PRO CIC',
                        'MMI PRO NBT'   => 'MMI PRO NBT',
                        'MMI PRO EVO'   => 'MMI PRO EVO',
                    ],
                    'LCI hardware' => [
                        'LCI MMI Prime CIC' => 'LCI MMI Prime CIC',
                        'LCI MMI Prime NBT' => 'LCI MMI Prime NBT',
                        'LCI MMI Prime EVO' => 'LCI MMI Prime EVO',
                        'LCI MMI PRO CIC'   => 'LCI MMI PRO CIC',
                        'LCI MMI PRO NBT'   => 'LCI MMI PRO NBT',
                        'LCI MMI PRO EVO'   => 'LCI MMI PRO EVO',
                    ],
                ],
                'attr' => ['class' => 'form-select'],
            ])
            ->add('systemVersion', TextType::class, [
                'label' => 'System Version (without leading "v")',
                'help'  => 'e.g. 3.3.7.mmipri.c',
                'attr'  => ['class' => 'form-control', 'placeholder' => '3.x.x.mmipri.c'],
            ])
            ->add('isLci', CheckboxType::class, [
                'label'    => 'LCI hardware?',
                'required' => false,
                'attr'     => ['class' => 'form-check-input'],
            ])
            ->add('lciHwType', ChoiceType::class, [
                'label'    => 'LCI Hardware Type',
                'required' => false,
                'choices'  => [
                    '— not applicable —' => null,
                    'CIC' => 'CIC',
                    'NBT' => 'NBT',
                    'EVO' => 'EVO',
                ],
                'attr' => ['class' => 'form-select'],
            ])
            ->add('latest', CheckboxType::class, [
                'label'    => 'This is the latest version (no update needed)',
                'required' => false,
                'attr'     => ['class' => 'form-check-input'],
            ])
            ->add('link', UrlType::class, [
                'label'    => 'General Download Folder Link',
                'required' => false,
                'attr'     => ['class' => 'form-control'],
            ])
            ->add('st', UrlType::class, [
                'label'    => 'ST Chip Download Link',
                'required' => false,
                'attr'     => ['class' => 'form-control'],
            ])
            ->add('gd', UrlType::class, [
                'label'    => 'GD Chip Download Link',
                'required' => false,
                'attr'     => ['class' => 'form-control'],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => SoftwareVersion::class]);
    }
}
