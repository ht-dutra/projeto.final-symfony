<?php

namespace App\Form;

use App\Entity\Endereco;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class EnderecoType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('cep', TextType::class, [
                'label' => 'CEP',
                'attr' => [
                    'maxlength' => 9,
                    'placeholder' => '00000-000',
                    'data-controller' => 'mask',
                    'data-mask' => 'cep',
                    'data-action' => 'input->mask#format',
                ],
            ])
            ->add('logradouro', TextType::class, ['label' => 'Rua / Logradouro'])
            ->add('numero', TextType::class, ['label' => 'Número'])
            ->add('complemento', TextType::class, ['label' => 'Complemento', 'required' => false])
            ->add('bairro', TextType::class, ['label' => 'Bairro'])
            ->add('cidade', TextType::class, ['label' => 'Cidade'])
            ->add('uf', TextType::class, [
                'label' => 'UF',
                'attr' => [
                    'maxlength' => 2,
                    'placeholder' => 'SP',
                    'data-controller' => 'mask',
                    'data-mask' => 'uf',
                    'data-action' => 'input->mask#format',
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Endereco::class]);
    }
}
