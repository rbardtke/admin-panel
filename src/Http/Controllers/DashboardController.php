<?php

namespace OGame\Modules\AdminPanel\Http\Controllers;

use Illuminate\View\View;
use OGame\Models\FleetMission;
use OGame\Models\Planet;
use OGame\Models\User;
use OGame\Services\SettingsService;

class DashboardController
{
    public function index(SettingsService $settings): View
    {
        $stats = [
            'total_players'       => User::count(),
            'total_planets'       => Planet::where('planet_type', 1)->count(),
            'total_moons'         => Planet::where('planet_type', 3)->count(),
            'active_fleets'       => FleetMission::where('processed', 0)->count(),
            'universe_name'       => $settings->universeName(),
            'economy_speed'       => $settings->economySpeed(),
            'research_speed'      => $settings->researchSpeed(),
            'fleet_speed_war'     => $settings->fleetSpeedWar(),
            'battle_engine'       => $settings->battleEngine(),
            'number_of_galaxies'  => $settings->numberOfGalaxies(),
        ];

        $installedModules = count(config('modules.enabled', []));

        return view('admin-panel::dashboard', compact('stats', 'installedModules'));
    }
}
