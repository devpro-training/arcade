<?php

declare(strict_types=1);

namespace App\Form;

use Arcade\MazeLibrary;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

final class RoundEntryType extends AbstractType
{
    public function __construct(private readonly MazeLibrary $mazes) {}

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('player')
            ->add('maze', ChoiceType::class, [
                'choices' => array_combine($this->mazes->names, $this->mazes->names),
                'placeholder' => 'Choose a maze',
            ])
            ->add('moves', options: ['help' => 'U, D, L and R, such as RRDD']);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults(['data_class' => RoundEntry::class]);
    }
}
