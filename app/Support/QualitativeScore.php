<?php

namespace App\Support;

class QualitativeScore
{
    public const NEEDS_ATTENTION = 'needs_attention';

    public const REGULAR = 'regular';

    public const GOOD = 'good';

    public const EXCELLENT = 'excellent';

    /**
     * @var array<string, array{min: int, max: int, default: int, label: string}>
     */
    public const BANDS = [
        self::NEEDS_ATTENTION => ['min' => 1, 'max' => 50, 'default' => 40, 'label' => 'Ocupa atención'],
        self::REGULAR => ['min' => 51, 'max' => 70, 'default' => 60, 'label' => 'Regular'],
        self::GOOD => ['min' => 71, 'max' => 85, 'default' => 80, 'label' => 'Bueno'],
        self::EXCELLENT => ['min' => 86, 'max' => 100, 'default' => 95, 'label' => 'Excelente'],
    ];

    /**
     * @return list<string>
     */
    public static function codes(): array
    {
        return array_keys(self::BANDS);
    }

    /**
     * @return list<array{title: string, value: string, score: int}>
     */
    public static function options(): array
    {
        $options = [];

        foreach (self::BANDS as $code => $band) {
            $options[] = [
                'title' => $band['label'],
                'value' => $code,
                'score' => $band['default'],
            ];
        }

        return $options;
    }

    public static function defaultScore(string $code): int
    {
        return self::BANDS[$code]['default'] ?? 40;
    }

    public static function codeFor(float $score): string
    {
        foreach (self::BANDS as $code => $band) {
            if ($score >= $band['min'] && $score <= $band['max']) {
                return $code;
            }
        }

        if ($score <= 50) {
            return self::NEEDS_ATTENTION;
        }

        return self::EXCELLENT;
    }

    public static function labelFor(float $score): string
    {
        return self::BANDS[self::codeFor($score)]['label'];
    }
}
