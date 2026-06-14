@extends('layouts.civilens', ['title' => 'Officer Dashboard - CivicLens', 'subtitle' => 'Government officer workspace'])

@section('content')
    <section class="hero">
        <span class="pill">Government officer</span>
        <h1>Officer Dashboard</h1>
        <p>Respond to project gaps, keep budgets visible, and close the loop on citizen complaints with a transparent workflow.</p>
    </section>

    <section class="section grid cols-4">
        <div class="card metric"><strong>{{ $metrics['transparency_score'] }}</strong><span>Transparency score</span></div>
        <div class="card metric"><strong>{{ $metrics['budget_utilization'] }}</strong><span>Budget utilization</span></div>
        <div class="card metric"><strong>{{ $metrics['complaints'] }}</strong><span>Citizen complaints</span></div>
        <div class="card metric"><strong>{{ $metrics['pending_replies'] }}</strong><span>Pending replies</span></div>
    </section>

    <section class="section card">
        <div class="section-header">
            <div>
                <h2 class="section-title">Project oversight queue</h2>
                <p>Projects that need budget explanations, milestone updates, or formal responses.</p>
            </div>
            <div class="chips">
                <span class="badge danger">Needs response</span>
                <span class="badge warning">Review requested</span>
                <span class="badge secondary">On track</span>
            </div>
        </div>

        <table class="table">
            <thead>
                <tr>
                    <th>Project</th>
                    <th>Official Progress</th>
                    <th>Citizen Progress</th>
                    <th>Gap</th>
                    <th>Risk</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($projects as $project)
                    <tr>
                        <td>{{ $project['name'] }}</td>
                        <td>{{ $project['official_progress'] }}%</td>
                        <td>{{ $project['citizen_progress'] }}%</td>
                        <td>{{ $project['gap'] }}%</td>
                        <td>{{ $project['risk'] }}</td>
                        <td>{{ $project['status'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </section>

    <section class="section grid cols-2">
        <div class="card">
            <h2 class="section-title">Budget utilization</h2>
            <p>Spending trends can be linked to milestone updates and contractor evidence uploads.</p>
            <div class="bar" style="margin-top: 16px;"><div style="width: 78%;"></div></div>
        </div>
        <div class="card">
            <h2 class="section-title">Response workflow</h2>
            <div class="list" style="margin-top: 16px;">
                <div class="list-item"><span>Review citizen evidence</span><span>Step 1</span></div>
                <div class="list-item"><span>Update milestone or explain delay</span><span>Step 2</span></div>
                <div class="list-item"><span>Close complaint or escalate to audit</span><span>Step 3</span></div>
            </div>
        </div>
    </section>

    <p class="footer-note">This officer workspace is ready for project updates, budget visibility, and complaint response flows.</p>
@endsection