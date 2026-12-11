<?php

namespace App\Form;

use App\Dto\Checkout;
use App\Enum\FormaPagamento;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class CheckoutType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('cliente', ClienteType::class, ['label' => false])
            ->add('endereco', EnderecoType::class, ['label' => false])
            ->add('formaPagamento', EnumType::class, [
                'class' => FormaPagamento::class,
                'choice_label' => static fn (FormaPagamento $forma): string => $forma->label(),
                'expanded' => true,
                'multiple' => false,
                'label' => 'Forma de pagamento',
            ])
            ->add('submit', SubmitType::class, ['label' => 'Finalizar pedido']);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => Checkout::class]);
    }
}
