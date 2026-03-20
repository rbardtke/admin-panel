@extends('admin-panel::layouts.admin')

@section('title', 'Dashboard')

@section('content')

<div class="stat-grid">
    <div class="stat-box">
        <div class="label">Total Players</div>
        <div class="value">{{ number_format($stats['total_players']) }}</div>
    </div>
    <div class="stat-box">
        <div class="label">Total Planets</div>
        <div class="value">{{ number_format($stats['total_planets']) }}</div>
        <div class="sub">+{{ number_format($stats['total_moons']) }} moons</div>
    </div>
    <div class="stat-box">
        <div class="label">Active Fleets</div>
        <div class="value">{{ number_format($stats['active_fleets']) }}</div>
        <div class="sub">in transit</div>
    </div>
    <div class="stat-box">
        <div class="label">Installed Modules</div>
        <div class="value">{{ $installedModules }}</div>
        <div class="sub"><a href="{{ route('admin.modules.index') }}" style="color:#888;">manage</a></div>
    </div>
</div>

<div style="display:grid; grid-template-columns:1fr 1fr; gap:20px;">
    <div class="card">
        <div class="card-header">Universe Settings</div>
        <div class="card-body">
            <table class="data-table">
                <tr>
                    <td style="color:#888;">Universe Name</td>
                    <td style="color:#ddd;">{{ $stats['universe_name'] }}</td>
                </tr>
                <tr>
                    <td style="color:#888;">Economy Speed</td>
                    <td style="color:#ddd;">×{{ $stats['economy_speed'] }}</td>
                </tr>
                <tr>
                    <td style="color:#888;">Research Speed</td>
                    <td style="color:#ddd;">×{{ $stats['research_speed'] }}</td>
                </tr>
                <tr>
                    <td style="color:#888;">Fleet Speed (War)</td>
                    <td style="color:#ddd;">×{{ $stats['fleet_speed_war'] }}</td>
                </tr>
                <tr>
                    <td style="color:#888;">Battle Engine</td>
                    <td style="color:#ddd;">{{ $stats['battle_engine'] }}</td>
                </tr>
                <tr>
                    <td style="color:#888;">Galaxies</td>
                    <td style="color:#ddd;">{{ $stats['number_of_galaxies'] }}</td>
                </tr>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header">Quick Actions</div>
        <div class="card-body" style="display:flex; flex-direction:column; gap:8px;">
            <a href="{{ route('admin-panel.server-settings') }}" class="btn btn-secondary">&#9632; Edit Server Settings</a>
            <a href="{{ route('admin-panel.rules') }}" class="btn btn-secondary">&#9632; Edit Rules &amp; Legal</a>
            <a href="{{ route('admin-panel.developer-shortcuts') }}" class="btn btn-secondary">&#9632; Developer Shortcuts</a>
            <a href="{{ route('admin.modules.index') }}" class="btn btn-secondary">&#9632; Manage Modules</a>
        </div>
    </div>
</div>

@endsection
