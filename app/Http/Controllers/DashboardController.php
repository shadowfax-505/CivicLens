<?php

namespace App\Http\Controllers;

use App\Services\TransparencyScoringService;

class DashboardController extends Controller
{
    public function __construct(
        private readonly TransparencyScoringService $scoringService,
    ) {
    }

    public function index()
    {
        $sampleProject = [
            'name' => 'Khulna Road Repair',
            'district' => 'Khulna',
            'official_progress' => 90,
            'citizen_verified_progress' => 50,
            'delay_days' => 42,
            'budget_used' => 86,
            'citizen_feedback' => 3.9,
            'completion_rate' => 90,
            'audit_findings' => 2.5,
            'complaint_resolution' => 64,
        ];

        $gap = $this->scoringService->calculateTransparencyGap(
            $sampleProject['official_progress'],
            $sampleProject['citizen_verified_progress'],
        );

        $trustScore = $this->scoringService->projectTrustScore($sampleProject);
        $riskLevel = $this->scoringService->projectRiskLevel(78);
        $suspiciousProject = $this->scoringService->detectSuspiciousProject($sampleProject);

        return view('dashboard', [
            'sampleProject' => $sampleProject,
            'gap' => $gap,
            'trustScore' => $trustScore,
            'riskLevel' => $riskLevel,
            'suspiciousProject' => $suspiciousProject,
        ]);
    }
}