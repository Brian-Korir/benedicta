<?php

namespace App\Services;

/**
 * CBC performance levels (Kenya): EE / ME / AE / BE with score bands,
 * display metadata and auto comments. Bands are percentage based and
 * can be tuned per school later via settings.
 */
class CbcService
{
    public const LEVELS = [
        'EE' => [
            'label' => 'Exceeding Expectations',
            'short' => 'Exceeding',
            'min' => 80,
            'tone' => 'success',
            'color' => '#10b981',
            'comment' => 'Exceeds grade-level expectations consistently and applies concepts confidently.',
        ],
        'ME' => [
            'label' => 'Meeting Expectations',
            'short' => 'Meeting',
            'min' => 60,
            'tone' => 'info',
            'color' => '#0ea5e9',
            'comment' => 'Meets grade-level expectations and demonstrates understanding.',
        ],
        'AE' => [
            'label' => 'Approaching Expectations',
            'short' => 'Approaching',
            'min' => 40,
            'tone' => 'warning',
            'color' => '#f59e0b',
            'comment' => 'Approaching expectations; benefits from additional practice and guidance.',
        ],
        'BE' => [
            'label' => 'Below Expectations',
            'short' => 'Below',
            'min' => 0,
            'tone' => 'danger',
            'color' => '#f43f5e',
            'comment' => 'Below expectations; requires targeted support and close follow-up.',
        ],
    ];

    /**
     * Derive the CBC level from a raw score and the assessment max.
     */
    public function levelFor(?float $score, float $maxScore = 100): ?string
    {
        if ($score === null) {
            return null;
        }

        $percentage = $maxScore > 0 ? ($score / $maxScore) * 100 : $score;

        foreach (self::LEVELS as $code => $meta) {
            if ($percentage >= $meta['min']) {
                return $code;
            }
        }

        return 'BE';
    }

    public function percentage(?float $score, float $maxScore = 100): ?float
    {
        if ($score === null) {
            return null;
        }

        return round($maxScore > 0 ? ($score / $maxScore) * 100 : $score, 1);
    }

    public function meta(?string $level): array
    {
        return self::LEVELS[$level] ?? [
            'label' => 'Not graded', 'short' => '—', 'min' => 0,
            'tone' => 'neutral', 'color' => '#94a3b8', 'comment' => '',
        ];
    }

    public function comment(?string $level): string
    {
        return self::LEVELS[$level]['comment'] ?? '';
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    public function all(): array
    {
        return self::LEVELS;
    }
}
