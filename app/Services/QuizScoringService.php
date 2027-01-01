<?php

namespace App\Services;

use App\Models\Quiz\QuizAttempt;

class QuizScoringService
{
    public function finalizeAttempt(QuizAttempt $attempt, string $status = 'completed'): void
    {
        $score = (float) $attempt->answers()->sum('points_earned');
        $totalPoints = (float) $attempt->total_points;
        $percentage = $totalPoints > 0 ? round(($score / $totalPoints) * 100, 2) : 0;
        $passingScore = (float) ($attempt->quiz?->passing_score ?? 70);
        $timeTakenSeconds = $attempt->started_at
            ? max(0, now()->getTimestamp() - $attempt->started_at->getTimestamp())
            : null;

        $attempt->update([
            'status' => $status,
            'completed_at' => now(),
            'score' => $score,
            'percentage' => $percentage,
            'passed' => $percentage >= $passingScore,
            'time_taken_seconds' => $timeTakenSeconds,
        ]);
    }
}
