<?php

namespace App\Form;

use App\Entity\Shift;
use App\Entity\User;
use App\Repository\ShiftRepository;
use Doctrine\ORM\QueryBuilder;

use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints as Assert;



class SignupType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('firstName', TextType::class, [
                'label' => 'Voornaam',
                'required' => true,
                'constraints' => [
                    new Assert\Length(min: 2, minMessage: 'Uw voornaam moet minimaal 2 tekens bevatten.'),
                    new Assert\NotBlank(message: 'Het veld mag niet leeg zijn.'),
                ]
            ])
            ->add('lastName', TextType::class, [
                'label' => 'Achternaam',
                'required' => true,
                'constraints' => [
                    new Assert\Length(min: 2, minMessage: 'Uw achternaam moet minimaal 2 tekens bevatten.'),
                    new Assert\NotBlank(message: 'Het veld mag niet leeg zijn.'),
                ]
            ])
            ->add('email', EmailType::class, [
                'label' => 'Email',
                'required' => true,
                'constraints' => [
                    new Assert\Email(message: 'Vul een geldig email adress in.'),
                    new Assert\NotBlank(message: 'Het veld mag niet leeg zijn.'),
                ]
            ])
            ->add('phoneNumber', TextType::class, [
                'label' => 'Telefoon nummer',
                // 'patern' => '^((\+31)?\(0\))?[0-9]+$',
                'required' => true,
                'constraints' => [
                    new Assert\NotBlank(message: 'Het veld mag niet leeg zijn.'),
                    new Assert\Regex(pattern: '^((\+31)?\(0\))?[0-9]+$', message: 'Vul een gendig telefoonnummer in.')
                ]
            ])
            ->add('birthDate', DateType::class, [
                'label' => 'Geboortedatum',
                'widget' => 'single_text',
                'format' => 'yyyy-MM-dd',
                'required' => true,
                'constraints' => [
                    new Assert\NotBlank(message: 'Het veld mag niet leeg zijn.'),
                    new Assert\LessThan(value: 'today', message: 'Uw verjaardag mag niet in de toekomst zijn.'),
                ]
            ])
            ->add('parentEmail', EmailType::class, [
                'label' => 'Email ouder/verzorger',
                'required' => false,
                'constraints' => [
                    new Assert\Email(message: 'Vul een geldig email adress in.'),
                ]
            ])
            ->add('shirtSize', ChoiceType::class, [
                'label' => 'T-shirtmaat',
                'required' => true,
                'multiple' => false,
                'expanded' => true,
                'choices'  => [
                    'XS' => 'xs',
                    'S' => 's',
                    'M' => 'm',
                    'L' => 'l',
                    'XL' => 'xl',
                    'XXL' => 'xxl',
                ],
                'constraints' => [
                    new Assert\Choice(max: 1, message: 'U mag maximaal 1 keuze maken.'),
                ]
            ])
            ->add('experience', ChoiceType::class, [
                'label' => 'Ervaring',
                'required' => true,
                'multiple' => false,
                'expanded' => true,
                'choices'  => [
                    'Eerste keer' => 'firstTime',
                    'Ik heb eerder geholpen' => 'secondTime',
                ],
                'constraints' => [
                    new Assert\Choice(max: 1, message: 'U mag maximaal 1 keuze maken.'),
                ]
            ])
            ->add('shift', EntityType::class, [
                'class' => Shift::class,
                'choice_label' => 'title',
                'multiple' => true,
                'expanded' => true,
                'query_builder' => function (ShiftRepository $er): QueryBuilder {
                    return $er->createQueryBuilder('u')
                        ->orderBy('u.title', 'ASC');
                },
                'constraints' => [
                    new Assert\Choice(min: 1, max: 1, maxMessage: 'U mag maximaal 3 keuzes maken.'),
                ]
            ])
            ->add('Inschrijven', SubmitType::class)
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
        ]);
    }
}
