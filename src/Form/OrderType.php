<?php

namespace App\Form;

use App\Entity\Order;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;

class OrderType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('deliveryAddress', TextType::class, [
                'label' => 'Adresse de livraison',
                'attr'  => [
                    'placeholder' => 'Rue, numéro, ville...',
                    'class'       => 'form-control',
                ],
                'constraints' => [
                    new Assert\NotBlank(['message' => 'L\'adresse est obligatoire.']),
                    new Assert\Length(['min' => 10, 'max' => 255]),
                ],
            ])
            ->add('paymentMethod', ChoiceType::class, [
                'label'   => 'Méthode de paiement',
                'choices' => [
                    '💵 Cash à la livraison' => Order::PAYMENT_CASH,
                    '💳 Paiement par carte'  => Order::PAYMENT_CARD,
                ],
                'expanded' => true,  // radio buttons
                'multiple' => false,
                'attr'     => ['class' => 'payment-choice'],
            ])
            ->add('promoCode', TextType::class, [
                'label'    => 'Code promo (optionnel)',
                'required' => false,
                'attr'     => [
                    'placeholder' => 'Ex: TABOUNA',
                    'class'       => 'form-control text-uppercase',
                ],
            ])
            ->add('notes', TextareaType::class, [
                'label'    => 'Instructions spéciales',
                'required' => false,
                'attr'     => [
                    'placeholder' => 'Allergies, préférences de livraison...',
                    'class'       => 'form-control',
                    'rows'        => 3,
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Order::class,
        ]);
    }
}
