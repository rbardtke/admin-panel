@extends('admin-panel::layouts.admin')

@section('title', 'Developer Shortcuts')

@section('content')

{{-- Masquerade --}}
<div class="card">
    <div class="card-header">Impersonate Player</div>
    <div class="card-body">
        <form action="{{ route('admin-panel.developer-shortcuts.impersonate') }}" method="POST" style="display:flex; gap:10px; align-items:flex-end;">
            @csrf
            <div class="form-group" style="flex:1; margin:0;">
                <label>Username</label>
                <input type="text" name="username" placeholder="Enter player username">
            </div>
            <button type="submit" class="btn btn-secondary">Impersonate</button>
        </form>
    </div>
</div>

{{-- Quick shortcuts --}}
<div class="card">
    <div class="card-header">Current Planet — Quick Setup</div>
    <div class="card-body" style="display:flex; flex-wrap:wrap; gap:8px;">
        <form method="POST" action="{{ route('admin-panel.developer-shortcuts.update') }}">
            @csrf
            <button name="set_mines" class="btn btn-secondary">Set Mines lvl 30</button>
        </form>
        <form method="POST" action="{{ route('admin-panel.developer-shortcuts.update') }}">
            @csrf
            <button name="set_storages" class="btn btn-secondary">Set Storages lvl 15</button>
        </form>
        <form method="POST" action="{{ route('admin-panel.developer-shortcuts.update') }}">
            @csrf
            <button name="set_shipyard" class="btn btn-secondary">Set Shipyard lvl 12</button>
        </form>
        <form method="POST" action="{{ route('admin-panel.developer-shortcuts.update') }}">
            @csrf
            <button name="set_research" class="btn btn-secondary">Set Research lvl 10</button>
        </form>
    </div>
</div>

{{-- Reset --}}
<div class="card">
    <div class="card-header">Reset Current Planet</div>
    <div class="card-body" style="display:flex; flex-wrap:wrap; gap:8px;">
        <form method="POST" action="{{ route('admin-panel.developer-shortcuts.update') }}">
            @csrf
            <button name="reset_buildings" class="btn btn-danger btn-sm">Reset Buildings</button>
        </form>
        <form method="POST" action="{{ route('admin-panel.developer-shortcuts.update') }}">
            @csrf
            <button name="reset_research" class="btn btn-danger btn-sm">Reset Research</button>
        </form>
        <form method="POST" action="{{ route('admin-panel.developer-shortcuts.update') }}">
            @csrf
            <button name="reset_units" class="btn btn-danger btn-sm">Reset Units</button>
        </form>
        <form method="POST" action="{{ route('admin-panel.developer-shortcuts.update') }}">
            @csrf
            <button name="reset_resources" class="btn btn-danger btn-sm">Reset Resources</button>
        </form>
    </div>
</div>

{{-- Add units --}}
<div class="card">
    <div class="card-header">Add Units to Current Planet</div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin-panel.developer-shortcuts.update') }}">
            @csrf
            <div style="margin-bottom:12px;">
                <div class="form-group" style="max-width:200px;">
                    <label>Amount</label>
                    <input type="number" name="amount_of_units" value="1000" min="1">
                </div>
            </div>
            <div style="display:grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap:6px;">
                @foreach ($units as $unit)
                    <button type="submit" name="unit_{{ $unit->id }}" class="btn btn-secondary btn-sm" style="text-align:left;">
                        {{ $unit->title }}
                    </button>
                @endforeach
            </div>
        </form>
    </div>
</div>

{{-- Set building levels --}}
<div class="card">
    <div class="card-header">Set Building Level</div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin-panel.developer-shortcuts.update') }}">
            @csrf
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:8px 24px; margin-bottom:12px;">
                @foreach ($buildings as $building)
                    <div style="display:flex; align-items:center; gap:8px;">
                        <button type="submit" name="building_{{ $building->id }}" class="btn btn-secondary btn-sm" style="flex:1; text-align:left;">
                            {{ $building->title }}
                        </button>
                    </div>
                @endforeach
            </div>
            <div class="form-group" style="max-width:200px;">
                <label>Level to set</label>
                <input type="number" name="building_level" value="20" min="0">
            </div>
            <p style="font-size:11px; color:#666; margin-top:4px;">Click a building button above to set it to the specified level.</p>
        </form>
    </div>
</div>

{{-- Set research levels --}}
<div class="card">
    <div class="card-header">Set Research Level</div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin-panel.developer-shortcuts.update') }}">
            @csrf
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:8px 24px; margin-bottom:12px;">
                @foreach ($research as $r)
                    <div style="display:flex; align-items:center; gap:8px;">
                        <button type="submit" name="research_{{ $r->id }}" class="btn btn-secondary btn-sm" style="flex:1; text-align:left;">
                            {{ $r->title }}
                        </button>
                    </div>
                @endforeach
            </div>
            <div class="form-group" style="max-width:200px;">
                <label>Level to set</label>
                <input type="number" name="research_level" value="20" min="0">
            </div>
            <p style="font-size:11px; color:#666; margin-top:4px;">Click a research button above to set it to the specified level.</p>
        </form>
    </div>
</div>

{{-- Resources at coordinates --}}
<div class="card">
    <div class="card-header">Update Resources at Coordinates</div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin-panel.developer-shortcuts.update-resources') }}">
            @csrf
            <div class="form-grid">
                <div class="form-group">
                    <label>Galaxy</label>
                    <input type="number" name="galaxy" value="{{ $currentPlanet->getPlanetCoordinates()->galaxy }}" min="1">
                </div>
                <div class="form-group">
                    <label>System</label>
                    <input type="number" name="system" value="{{ $currentPlanet->getPlanetCoordinates()->system }}" min="1">
                </div>
                <div class="form-group">
                    <label>Position</label>
                    <input type="number" name="position" value="{{ $currentPlanet->getPlanetCoordinates()->position }}" min="1">
                </div>
                <div></div>
                <div class="form-group">
                    <label>Metal</label>
                    <input type="text" name="metal" value="500000" placeholder="e.g. 500k">
                </div>
                <div class="form-group">
                    <label>Crystal</label>
                    <input type="text" name="crystal" value="300000" placeholder="e.g. 300k">
                </div>
                <div class="form-group">
                    <label>Deuterium</label>
                    <input type="text" name="deuterium" value="100000" placeholder="e.g. 100k">
                </div>
                <div></div>
                <div style="display:flex; gap:8px; grid-column: 1 / -1;">
                    <button name="update_resources_planet" class="btn btn-primary">Update Planet</button>
                    <button name="update_resources_moon" class="btn btn-secondary">Update Moon</button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Create / delete planets --}}
<div class="card">
    <div class="card-header">Create / Delete at Coordinates</div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin-panel.developer-shortcuts.create-at-coords') }}">
            @csrf
            <div class="form-grid">
                <div class="form-group">
                    <label>Galaxy</label>
                    <input type="number" name="galaxy" value="{{ $currentPlanet->getPlanetCoordinates()->galaxy }}" min="1">
                </div>
                <div class="form-group">
                    <label>System</label>
                    <input type="number" name="system" value="{{ $currentPlanet->getPlanetCoordinates()->system }}" min="1">
                </div>
                <div class="form-group">
                    <label>Position</label>
                    <input type="number" name="position" value="{{ $currentPlanet->getPlanetCoordinates()->position }}" min="1">
                </div>
                <div class="form-group">
                    <label>Moon Debris Amount</label>
                    <input type="text" name="moon_debris" value="2000000">
                </div>
                <div class="form-group">
                    <label>Moon X Factor (10–20, blank = random)</label>
                    <input type="number" name="moon_factor" placeholder="random" min="10" max="20">
                </div>
                <div></div>
                <div style="display:flex; flex-wrap:wrap; gap:8px; grid-column:1/-1;">
                    <button name="create_planet" class="btn btn-success btn-sm">Create Planet</button>
                    <button name="create_moon"   class="btn btn-success btn-sm">Create Moon</button>
                    <button name="delete_planet" class="btn btn-danger btn-sm">Delete Planet</button>
                    <button name="delete_moon"   class="btn btn-danger btn-sm">Delete Moon</button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Debris field --}}
<div class="card">
    <div class="card-header">Debris Field</div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin-panel.developer-shortcuts.create-debris') }}">
            @csrf
            <div class="form-grid">
                <div class="form-group">
                    <label>Galaxy</label>
                    <input type="number" name="galaxy" value="{{ $currentPlanet->getPlanetCoordinates()->galaxy }}" min="1">
                </div>
                <div class="form-group">
                    <label>System</label>
                    <input type="number" name="system" value="{{ $currentPlanet->getPlanetCoordinates()->system }}" min="1">
                </div>
                <div class="form-group">
                    <label>Position</label>
                    <input type="number" name="position" value="{{ $currentPlanet->getPlanetCoordinates()->position }}" min="1">
                </div>
                <div></div>
                <div class="form-group">
                    <label>Metal</label>
                    <input type="text" name="metal" value="1000000">
                </div>
                <div class="form-group">
                    <label>Crystal</label>
                    <input type="text" name="crystal" value="1000000">
                </div>
                <div class="form-group">
                    <label>Deuterium</label>
                    <input type="text" name="deuterium" value="0">
                </div>
                <div></div>
                <div style="display:flex; gap:8px; grid-column:1/-1;">
                    <button name="create_debris" class="btn btn-success btn-sm">Create / Append</button>
                    <button name="delete_debris" class="btn btn-danger btn-sm">Delete Debris</button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Dark matter --}}
<div class="card">
    <div class="card-header">Dark Matter at Coordinates</div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin-panel.developer-shortcuts.update-dark-matter') }}">
            @csrf
            <div class="form-grid">
                <div class="form-group">
                    <label>Galaxy</label>
                    <input type="number" name="galaxy" value="{{ $currentPlanet->getPlanetCoordinates()->galaxy }}" min="1">
                </div>
                <div class="form-group">
                    <label>System</label>
                    <input type="number" name="system" value="{{ $currentPlanet->getPlanetCoordinates()->system }}" min="1">
                </div>
                <div class="form-group">
                    <label>Position</label>
                    <input type="number" name="position" value="{{ $currentPlanet->getPlanetCoordinates()->position }}" min="1">
                </div>
                <div class="form-group">
                    <label>Amount (negative to deduct)</label>
                    <input type="text" name="dark_matter" value="100000" placeholder="e.g. 100k or -50k">
                </div>
                <div style="grid-column:1/-1;">
                    <button type="submit" class="btn btn-primary">Update Dark Matter</button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Character class --}}
<div class="card">
    <div class="card-header">Character Class (Current Player)</div>
    <div class="card-body" style="display:flex; gap:8px;">
        <form method="POST" action="{{ route('admin-panel.developer-shortcuts.update') }}">
            @csrf
            @if ($settings->get('dev_free_class_changes', 0))
                <button name="disable_free_class_changes" class="btn btn-secondary">Disable Free Class Changes</button>
            @else
                <button name="enable_free_class_changes" class="btn btn-success">Enable Free Class Changes</button>
            @endif
        </form>
        <form method="POST" action="{{ route('admin-panel.developer-shortcuts.update') }}">
            @csrf
            <button name="reset_character_class" class="btn btn-danger">Reset Character Class</button>
        </form>
    </div>
</div>

@endsection
