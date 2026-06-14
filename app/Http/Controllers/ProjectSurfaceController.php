<?php

namespace App\Http\Controllers;

use App\Services\TransparencyScoringService;

class ProjectSurfaceController extends Controller
{
    public function __construct(
        private readonly TransparencyScoringService $scoringService,
    ) {
    }

    public function submissions()
    {
        $submissions = [
            [
                'id' => 'CL-882-991',
                'project' => 'Highway 101 Expansion',
                'status' => 'Under review',
                'submitted_at' => '14 Jun 2026, 14:22',
                'gap' => 23,
                'evidence' => 4,
            ],
            [
                'id' => 'CL-882-990',
                'project' => 'City Hall Roof Repair',
                'status' => 'Validated',
                'submitted_at' => '14 Jun 2026, 10:18',
                'gap' => 12,
                'evidence' => 3,
            ],
            [
                'id' => 'CL-882-989',
                'project' => 'Library Fiber Optic',
                'status' => 'Queued',
                'submitted_at' => '13 Jun 2026, 18:04',
                'gap' => 41,
                'evidence' => 5,
            ],
        ];

        $stats = [
            'submitted' => 18,
            'validated' => 11,
            'queued' => 5,
            'drafts' => 2,
        ];

        return view('submissions.index', [
            'submissions' => $submissions,
            'stats' => $stats,
        ]);
    }

    public function gis()
    {
        $projects = [
            ['name' => 'Bridge Expansion', 'district' => 'Westside', 'risk' => 'Critical', 'type' => 'Bridge', 'gap' => 23],
            ['name' => 'Khulna Road Repair', 'district' => 'Khulna', 'risk' => 'High', 'type' => 'Road', 'gap' => 40],
            ['name' => 'Water Treatment Upgrade', 'district' => 'Narayanganj', 'risk' => 'Medium', 'type' => 'Water', 'gap' => 14],
            ['name' => 'School Renovation', 'district' => 'Jessore', 'risk' => 'Low', 'type' => 'School', 'gap' => 6],
        ];

        $filters = [
            'district' => 'All districts',
            'budget' => 'Any budget',
            'agency' => 'All agencies',
            'status' => 'Any status',
            'risk' => 'All risk levels',
        ];

        return view('gis.index', [
            'projects' => $projects,
            'filters' => $filters,
        ]);
    }

    public function officer()
    {
        $projects = [
            [
                'name' => 'Khulna Road Repair',
                'official_progress' => 90,
                'citizen_progress' => 50,
                'gap' => 40,
                'risk' => $this->scoringService->projectRiskLevel(82),
                'status' => 'Needs response',
            ],
            [
                'name' => 'River Drainage Works',
                'official_progress' => 72,
                'citizen_progress' => 69,
                'gap' => 3,
                'risk' => $this->scoringService->projectRiskLevel(18),
                'status' => 'On track',
            ],
            [
                'name' => 'School Renovation',
                'official_progress' => 61,
                'citizen_progress' => 44,
                'gap' => 17,
                'risk' => $this->scoringService->projectRiskLevel(46),
                'status' => 'Review requested',
            ],
        ];

        $metrics = [
            'budget_utilization' => '78%',
            'complaints' => 12,
            'pending_replies' => 5,
            'transparency_score' => 67,
        ];

        return view('officer.dashboard', [
            'projects' => $projects,
            'metrics' => $metrics,
        ]);
    }
}