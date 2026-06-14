<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    /** @use HasFactory<\Database\Factories\ProjectFactory> */
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'agency_name',
        'district',
        'upazila',
        'budget_amount',
        'currency',
        'duration_months',
        'official_progress',
        'citizen_verified_progress',
        'status',
        'risk_level',
        'suspicious_flags',
    ];

    protected function casts(): array
    {
        return [
            'budget_amount' => 'integer',
            'duration_months' => 'integer',
            'official_progress' => 'decimal:2',
            'citizen_verified_progress' => 'decimal:2',
            'suspicious_flags' => 'array',
        ];
    }

    public function transparencyGap(): float
    {
        return max(0, round($this->official_progress - $this->citizen_verified_progress, 2));
    }

    public function isFlagged(): bool
    {
        return (bool) ($this->suspicious_flags['flagged'] ?? false);
    }
}