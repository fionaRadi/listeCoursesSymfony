<?php

namespace App\Twig;

use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

class AppExtension extends AbstractExtension
{
    public function getFunctions(): array
    {
        return [
            new TwigFunction('getColorForType', [$this, 'getColorForType']),
        ];
    }

    public function getColorForType(string $type): string
    {
        $colors = [
            'Alimentaire' => '#4CAF50',
            'Boisson' => '#2196F3',
            'Légume' => '#8BC34A',
            'Fruit' => '#FF9800',
            'Viande' => '#F44336',
            'Poisson' => '#00BCD4',
            'Épicerie' => '#795548',
            'Ménager' => '#9E9E9E',
            'Électroménager' => '#607D8B',
            'Non catégorisé' => '#CCCCCC',
        ];

        return $colors[$type] ?? '#CCCCCC';
    }
}
