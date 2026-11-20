<?php

namespace App\Services;

use App\GradingMode;
use App\Models\Assessment;
use Illuminate\Database\Eloquent\Collection;

class GradeStatistics
{
    /**
     * Build the statistics shown on the dashboard and statistics page.
     *
     * @param  Collection<int, Assessment>  $assessments
     * @return array<string, mixed>
     */
    public function summarize(Collection $assessments): array
    {
        $graded = $assessments->filter(
            fn (Assessment $assessment): bool => $assessment->include_in_average
                && $assessment->assessmentType->grading_mode === GradingMode::Points
                && $assessment->score !== null
                && $assessment->max_score !== null
                && $assessment->max_score > 0,
        );

        $percentages = $graded->map(fn (Assessment $assessment): float => $assessment->percentage ?? 0.0);

        $weightedPoints = $graded->sum(
            fn (Assessment $assessment): float => ($assessment->percentage ?? 0.0) * ($assessment->course->credits ?? 0),
        );
        $weightedCredits = $graded->sum(fn (Assessment $assessment): int => $assessment->course->credits ?? 0);

        return [
            'total' => $assessments->count(),
            'graded' => $graded->count(),
            'average' => $percentages->isNotEmpty() ? round($percentages->avg(), 2) : null,
            'weighted_average' => $weightedCredits > 0 ? round($weightedPoints / $weightedCredits, 2) : null,
            'passed' => $assessments->filter(fn (Assessment $assessment): bool => $assessment->passed === true)->count(),
            'failed' => $assessments->filter(fn (Assessment $assessment): bool => $assessment->passed === false)->count(),
            'pending' => $assessments->filter(
                fn (Assessment $assessment): bool => $assessment->score === null && $assessment->passed === null,
            )->count(),
            'excluded' => $assessments->filter(fn (Assessment $assessment): bool => ! $assessment->include_in_average)->count(),
            'by_type' => $this->groupBy($graded, fn (Assessment $assessment): string => $assessment->assessmentType->name),
            'by_course' => $this->groupBy($graded, fn (Assessment $assessment): string => $assessment->course->name),
        ];
    }

    /**
     * Group graded assessments and calculate the average per group.
     *
     * @param  Collection<int, Assessment>  $assessments
     * @param  callable(Assessment): string  $groupBy
     * @return array<int, array<string, mixed>>
     */
    private function groupBy(Collection $assessments, callable $groupBy): array
    {
        return $assessments
            ->groupBy($groupBy)
            ->sortKeys()
            ->map(fn (Collection $group, string $label): array => [
                'label' => $label,
                'count' => $group->count(),
                'average' => round($group->avg(fn (Assessment $assessment): float => $assessment->percentage ?? 0.0), 2),
            ])
            ->values()
            ->all();
    }
}
