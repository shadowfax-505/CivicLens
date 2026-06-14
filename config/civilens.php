<?php

return [
    'risk_thresholds' => [
        'low' => 25,
        'medium' => 50,
        'high' => 75,
    ],

    'suspicious_project_rules' => [
        'delay_days' => 30,
        'budget_used' => 80,
        'official_progress' => 50,
        'fake_completion_official' => 90,
        'fake_completion_citizen' => 60,
    ],

    'score_weights' => [
        'citizen_feedback' => 0.30,
        'completion_rate' => 0.25,
        'delay' => 0.15,
        'audit_findings' => 0.20,
        'complaint_resolution' => 0.10,
    ],
];