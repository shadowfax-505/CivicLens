@extends('layouts.civilens', ['title' => 'GIS - CivicLens', 'subtitle' => 'Interactive project map'])

@section('content')
    <section class="hero">
        <span class="pill">GIS module</span>
        <h1>Nearby Projects and Risk Map</h1>
        <p>Filter projects by district, budget, agency, status, and risk score to find the works that need attention first.</p>
    </section>

    <section class="section card">
        <div class="section-header">
            <div>
                <h2 class="section-title">Filters</h2>
                <p>Quick scoping controls for field researchers, journalists, and auditors.</p>
            </div>
        </div>

        <div class="filters">
            @foreach ($filters as $label => $value)
                <span class="filter-chip">{{ ucfirst($label) }}: {{ $value }}</span>
            @endforeach
        </div>
    </section>

    <section class="section map-grid">
        <div class="map card">
            <div class="pin red" style="top: 18%; left: 22%;"></div>
            <div class="pin teal" style="top: 31%; left: 56%;"></div>
            <div class="pin orange" style="top: 55%; left: 35%;"></div>
            <div class="pin blue" style="top: 68%; left: 68%;"></div>
            <div class="map-legend">
                <strong>Map preview</strong>
                <span>Red: critical, teal: verified, orange: review needed, blue: active project</span>
            </div>
        </div>

        <div class="grid" style="gap: 18px;">
            <div class="card">
                <h2 class="section-title">High-risk list</h2>
                <div class="list" style="margin-top: 16px;">
                    <div class="list-item"><span>Bridge Expansion</span><span class="badge danger">Critical</span></div>
                    <div class="list-item"><span>Khulna Road Repair</span><span class="badge warning">High</span></div>
                    <div class="list-item"><span>Water Treatment Upgrade</span><span class="badge primary">Medium</span></div>
                </div>
            </div>

            <div class="card">
                <h2 class="section-title">Project types</h2>
                <div class="chips" style="margin-top: 16px;">
                    <span class="badge primary">Road</span>
                    <span class="badge secondary">Bridge</span>
                    <span class="badge warning">School</span>
                    <span class="badge danger">Water</span>
                </div>
            </div>
        </div>
    </section>

    <section class="section card">
        <div class="section-header">
            <div>
                <h2 class="section-title">Projects in view</h2>
                <p>Projected transparency signals from the current filter set.</p>
            </div>
        </div>

        <table class="table">
            <thead>
                <tr>
                    <th>Project</th>
                    <th>District</th>
                    <th>Type</th>
                    <th>Risk</th>
                    <th>Transparency Gap</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($projects as $project)
                    <tr>
                        <td>{{ $project['name'] }}</td>
                        <td>{{ $project['district'] }}</td>
                        <td>{{ $project['type'] }}</td>
                        <td>{{ $project['risk'] }}</td>
                        <td>{{ $project['gap'] }}%</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </section>

    <p class="footer-note">This map view is ready to connect to Leaflet markers, district filters, and live project data.</p>
@endsection