<?php

namespace App\Form;

use App\Entity\Cliente;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ClienteType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nome', TextType::class, ['label' => 'Nome completo'])
            ->add('email', EmailType::class, ['label' => 'E-mail'])
            ->add('telefone', TextType::class, [
                'label' => 'Telefone',
                'attr' => [
                    'maxlength' => 15,
                    'placeholder' => '(11) 99999-9999',
                    'data-controller' => 'mask',
                    'data-mask' => 'telefone',
                    'data-action' => 'input->mask#format',
                ],
            ])
            ->add('cpf', TextType::class, [
                'label' => 'CPF',
                'attr' => [
                    'maxlength' => 14,
                    'placeholder' => '000.000.000-00',
                    'data-controller' => 'mask',
                    'data-mask' => 'cpf',
                    'data-action' => 'input->mask#format',
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Cliente::class]);
    }
}
