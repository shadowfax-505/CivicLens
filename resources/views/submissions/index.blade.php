@extends('layouts.civilens', ['title' => 'My Submissions - CivicLens', 'subtitle' => 'Citizen submission history'])

@section('content')
    <section class="hero">
        <span class="pill">Citizen view</span>
        <h1>My Submissions</h1>
        <p>A history of verification reports, their review state, and the transparency gaps they help expose.</p>
    </section>

    <section class="section grid cols-4">
        <div class="card metric"><strong>{{ $stats['submitted'] }}</strong><span>Submitted reports</span></div>
        <div class="card metric"><strong>{{ $stats['validated'] }}</strong><span>Validated reports</span></div>
        <div class="card metric"><strong>{{ $stats['queued'] }}</strong><span>In audit queue</span></div>
        <div class="card metric"><strong>{{ $stats['drafts'] }}</strong><span>Drafts saved</span></div>
    </section>

    <section class="section card">
        <div class="section-header">
            <div>
                <h2 class="section-title">Recent verification reports</h2>
                <p>Each report is compared with official progress and routed to the appropriate review step.</p>
            </div>
            <div class="chips">
                <span class="badge primary">Under review</span>
                <span class="badge secondary">Validated</span>
                <span class="badge warning">Queued</span>
            </div>
        </div>

        <table class="table">
            <thead>
                <tr>
                    <th>Submission ID</th>
                    <th>Project</th>
                    <th>Status</th>
                    <th>Evidence</th>
                    <th>Transparency Gap</th>
                    <th>Submitted</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($submissions as $submission)
                    <tr>
                        <td>{{ $submission['id'] }}</td>
                        <td>{{ $submission['project'] }}</td>
                        <td>{{ $submission['status'] }}</td>
                        <td>{{ $submission['evidence'] }} files</td>
                        <td>{{ $submission['gap'] }}%</td>
                        <td>{{ $submission['submitted_at'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </section>

    <section class="section grid cols-2">
        <div class="card">
            <h2 class="section-title">Reputation trend</h2>
            <p>Consistent, high-quality submissions increase trust points and verification streaks.</p>
            <div class="bar" style="margin-top: 16px;"><div style="width: 78%;"></div></div>
        </div>
        <div class="card">
            <h2 class="section-title">Activity feed</h2>
            <div class="list" style="margin-top: 16px;">
                <div class="list-item"><span>Audit queue updated for Highway 101 Expansion</span><span>2h ago</span></div>
                <div class="list-item"><span>Citizen photo verified by field auditor</span><span>5h ago</span></div>
                <div class="list-item"><span>Transparency gap recalculated for City Hall Roof Repair</span><span>1d ago</span></div>
            </div>
        </div>
    </section>

    <p class="footer-note">Use this view to monitor the impact of your field reporting and pick up any unresolved follow-up items.</p>
@endsection