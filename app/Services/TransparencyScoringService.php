<?php

namespace App\Services;

class TransparencyScoringService
{
    public function calculateTransparencyGap(float $officialProgress, float $citizenVerifiedProgress): float
    {
        return max(0, round($officialProgress - $citizenVerifiedProgress, 2));
    }

    public function projectRiskLevel(int $riskScore): string
    {
        $thresholds = config('civilens.risk_thresholds');

        if ($riskScore >= $thresholds['high']) {
            return 'Critical';
        }

        if ($riskScore >= $thresholds['medium']) {
            return 'High';
        }

        if ($riskScore >= $thresholds['low']) {
            return 'Medium';
        }

        return 'Low';
    }

    public function projectTrustScore(array $inputs): int
    {
        $weights = config('civilens.score_weights');

        $citizenFeedback = $this->normalizeScore($inputs['citizen_feedback'] ?? 0, 5);
        $completionRate = $this->normalizeScore($inputs['completion_rate'] ?? 0, 100);
        $delayPenalty = 100 - $this->clamp((float) ($inputs['delay_days'] ?? 0), 0, 180) / 180 * 100;
        $auditScore = $this->normalizeScore($inputs['audit_findings'] ?? 0, 5);
        $complaintResolution = $this->normalizeScore($inputs['complaint_resolution'] ?? 0, 100);

        $score = ($citizenFeedback * $weights['citizen_feedback'])
            + ($completionRate * $weights['completion_rate'])
            + ($delayPenalty * $weights['delay'])
            + ($auditScore * $weights['audit_findings'])
            + ($complaintResolution * $weights['complaint_resolution']);

        return (int) round($this->clamp($score, 0, 100));
    }

    public function detectSuspiciousProject(array $inputs): array
    {
        $rules = config('civilens.suspicious_project_rules');
        $reasons = [];

        $delayDays = (float) ($inputs['delay_days'] ?? 0);
        $budgetUsed = (float) ($inputs['budget_used'] ?? 0);
        $officialProgress = (float) ($inputs['official_progress'] ?? 0);
        $citizenVerifiedProgress = (float) ($inputs['citizen_verified_progress'] ?? 0);

        if (
            $delayDays > $rules['delay_days']
            && $budgetUsed > $rules['budget_used']
            && $officialProgress < $rules['official_progress']
        ) {
            $reasons[] = 'Delayed project with high budget utilization and low official progress';
        }

        if (
            $officialProgress > $rules['fake_completion_official']
            && $citizenVerifiedProgress < $rules['fake_completion_citizen']
        ) {
            $reasons[] = 'Potential fake completion claim detected';
        }

        return [
            'flagged' => $reasons !== [],
            'reasons' => $reasons,
        ];
    }

    private function normalizeScore(float $value, float $max): float
    {
        return $this->clamp(($value / $max) * 100, 0, 100);
    }

    private function clamp(float $value, float $min, float $max): float
    {
        return max($min, min($max, $value));
    }
}