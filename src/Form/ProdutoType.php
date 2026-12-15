<?php

namespace App\Form;

use App\Entity\Categoria;
use App\Entity\Produto;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\UrlType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ProdutoType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nome', null, [
                'label' => 'Nome',
                'attr' => ['minlength' => 3, 'maxlength' => 80],
                'help' => '3 a 80 caracteres.',
            ])
            ->add('quantidade', null, [
                'label' => 'Quantidade',
                'attr' => [
                    'min' => 0,
                    'max' => 10000,
                    'data-controller' => 'limite',
                    'data-limite-max-value' => '10000',
                    'data-action' => 'input->limite#limitar',
                ],
                'help' => '0 a 10.000.',
                'invalid_message' => 'Informe um número inteiro entre 0 e 10.000.',
            ])
            ->add('descricao', TextareaType::class, [
                'label' => 'Descrição',
                'attr' => ['rows' => 4, 'minlength' => 20, 'maxlength' => 500],
                'help' => '20 a 500 caracteres.',
            ])
            ->add('valor', null, [
                'label' => 'Valor',
                'attr' => [
                    'maxlength' => 10,
                    'placeholder' => '199.90',
                    'data-controller' => 'limite',
                    'data-limite-max-value' => '1000000',
                    'data-limite-decimais-value' => 'true',
                    'data-action' => 'input->limite#limitar',
                ],
                'help' => 'Até R$ 1.000.000,00.',
            ])
            ->add('categoria', EntityType::class, [
                'class' => Categoria::class,
                'choice_label' => 'nome',
                'label' => 'Categoria',
            ])
            ->add('imagemUrl', UrlType::class, [
                'label' => 'URL da Imagem',
                'required' => false,
                'attr' => ['placeholder' => 'https://exemplo.com/imagem.jpg', 'maxlength' => 255],
                'help' => 'Opcional.',
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Produto::class,
        ]);
    }
}
