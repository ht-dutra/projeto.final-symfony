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
            ->add('nome', null, ['label' => 'Nome'])
            ->add('quantidade', null, [
                'label' => 'Quantidade',
                'attr' => ['min' => 0],
                'help' => 'Use 0 para marcar o produto como esgotado.',
            ])
            ->add('descricao', TextareaType::class, [
                'label' => 'Descrição',
                'attr' => ['rows' => 5],
            ])
            ->add('valor', null, ['label' => 'Valor'])
            ->add('categoria', EntityType::class, [
                'class' => Categoria::class,
                'choice_label' => 'nome',
                'label' => 'Categoria',
            ])
            ->add('imagemUrl', UrlType::class, [
                'label' => 'URL da Imagem',
                'required' => false,
                'attr' => ['placeholder' => 'https://exemplo.com/imagem.jpg'],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Produto::class,
        ]);
    }
}
