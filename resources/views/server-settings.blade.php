@extends('admin-panel::layouts.admin')

@section('title', 'Server Settings')

@section('content')

<form action="{{ route('admin-panel.server-settings.update') }}" method="POST">
@csrf

<div class="card">
    <div class="card-header">Universe</div>
    <div class="card-body">
        <div class="form-grid">
            <div class="form-group">
                <label>Universe Name</label>
                <input type="text" name="universe_name" value="{{ $settings->universeName() }}">
            </div>
            <div class="form-group">
                <label>Number of Galaxies</label>
                <input type="number" name="number_of_galaxies" value="{{ $settings->numberOfGalaxies() }}">
            </div>
            <div class="form-group">
                <label>Ignore Empty Systems</label>
                <select name="ignore_empty_systems_on">
                    <option value="1" @selected($settings->ignoreEmptySystemsOn())>Yes</option>
                    <option value="0" @selected(!$settings->ignoreEmptySystemsOn())>No</option>
                </select>
            </div>
            <div class="form-group">
                <label>Ignore Inactive Systems</label>
                <select name="ignore_inactive_systems_on">
                    <option value="1" @selected($settings->ignoreInactiveSystemsOn())>Yes</option>
                    <option value="0" @selected(!$settings->ignoreInactiveSystemsOn())>No</option>
                </select>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">Speed Multipliers</div>
    <div class="card-body">
        <div class="form-grid">
            <div class="form-group">
                <label>Economy Speed</label>
                <input type="number" name="economy_speed" value="{{ $settings->economySpeed() }}">
            </div>
            <div class="form-group">
                <label>Research Speed</label>
                <input type="number" name="research_speed" value="{{ $settings->researchSpeed() }}">
            </div>
            <div class="form-group">
                <label>Fleet Speed (War)</label>
                <input type="number" name="fleet_speed_war" value="{{ $settings->fleetSpeedWar() }}">
            </div>
            <div class="form-group">
                <label>Fleet Speed (Holding)</label>
                <input type="number" name="fleet_speed_holding" value="{{ $settings->fleetSpeedHolding() }}">
            </div>
            <div class="form-group">
                <label>Fleet Speed (Peaceful)</label>
                <input type="number" name="fleet_speed_peaceful" value="{{ $settings->fleetSpeedPeaceful() }}">
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">Basic Income</div>
    <div class="card-body">
        <div class="form-grid">
            <div class="form-group">
                <label>Metal Income</label>
                <input type="number" name="basic_income_metal" value="{{ $settings->basicIncomeMetal() }}">
            </div>
            <div class="form-group">
                <label>Crystal Income</label>
                <input type="number" name="basic_income_crystal" value="{{ $settings->basicIncomeCrystal() }}">
            </div>
            <div class="form-group">
                <label>Deuterium Income</label>
                <input type="number" name="basic_income_deuterium" value="{{ $settings->basicIncomeDeuterium() }}">
            </div>
            <div class="form-group">
                <label>Energy Income</label>
                <input type="number" name="basic_income_energy" value="{{ $settings->basicIncomeEnergy() }}">
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">New Player Settings</div>
    <div class="card-body">
        <div class="form-grid">
            <div class="form-group">
                <label>Registration Planet Amount</label>
                <input type="number" name="registration_planet_amount" value="{{ $settings->registrationPlanetAmount() }}">
            </div>
            <div class="form-group">
                <label>Planet Fields Bonus</label>
                <input type="number" name="planet_fields_bonus" value="{{ $settings->planetFieldsBonus() }}">
            </div>
            <div class="form-group">
                <label>Dark Matter Bonus</label>
                <input type="number" name="dark_matter_bonus" value="{{ $settings->darkMatterBonus() }}">
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">Battle Settings</div>
    <div class="card-body">
        <div class="form-grid">
            <div class="form-group">
                <label>Battle Engine</label>
                <select name="battle_engine">
                    <option value="rust" @selected($settings->battleEngine() === 'rust')>Rust (recommended)</option>
                    <option value="php" @selected($settings->battleEngine() === 'php')>PHP</option>
                </select>
            </div>
            <div class="form-group">
                <label>Maximum Moon Chance (%)</label>
                <input type="number" name="maximum_moon_chance" value="{{ $settings->maximumMoonChance() }}">
            </div>
            <div class="form-group">
                <label>Debris from Ships (%)</label>
                <input type="number" name="debris_field_from_ships" value="{{ $settings->debrisFieldFromShips() }}">
            </div>
            <div class="form-group">
                <label>Debris from Defense (%)</label>
                <input type="number" name="debris_field_from_defense" value="{{ $settings->debrisFieldFromDefense() }}">
            </div>
            <div class="form-group">
                <label>Debris includes Deuterium</label>
                <select name="debris_field_deuterium_on">
                    <option value="1" @selected($settings->debrisFieldDeuteriumOn())>Yes</option>
                    <option value="0" @selected(!$settings->debrisFieldDeuteriumOn())>No</option>
                </select>
            </div>
            <div class="form-group">
                <label>Hamill Manoeuvre Chance (1 in X)</label>
                <input type="number" name="hamill_probability" value="{{ $settings->hamillManoeuvreChance() }}">
            </div>
            <div class="form-group">
                <label>Alliance Combat System</label>
                <select name="alliance_combat_system_on">
                    <option value="1" @selected($settings->allianceCombatSystemOn())>Enabled</option>
                    <option value="0" @selected(!$settings->allianceCombatSystemOn())>Disabled</option>
                </select>
            </div>
            <div class="form-group">
                <label>Alliance Cooldown (days)</label>
                <input type="number" name="alliance_cooldown_days" value="{{ $settings->allianceCooldownDays() }}">
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">Wreck Field Settings</div>
    <div class="card-body">
        <div class="form-grid">
            <div class="form-group">
                <label>Min Resources Loss</label>
                <input type="number" name="wreck_field_min_resources_loss" value="{{ $settings->wreckFieldMinResourcesLoss() }}">
            </div>
            <div class="form-group">
                <label>Min Fleet Percentage (%)</label>
                <input type="number" name="wreck_field_min_fleet_percentage" value="{{ $settings->wreckFieldMinFleetPercentage() }}">
            </div>
            <div class="form-group">
                <label>Lifetime (hours)</label>
                <input type="number" name="wreck_field_lifetime_hours" value="{{ $settings->wreckFieldLifetimeHours() }}">
            </div>
            <div class="form-group">
                <label>Max Repair Time (hours)</label>
                <input type="number" name="wreck_field_repair_max_hours" value="{{ $settings->wreckFieldRepairMaxHours() }}">
            </div>
            <div class="form-group">
                <label>Min Repair Time (minutes)</label>
                <input type="number" name="wreck_field_repair_min_minutes" value="{{ $settings->wreckFieldRepairMinMinutes() }}">
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">Dark Matter Regeneration</div>
    <div class="card-body">
        <div class="form-grid">
            <div class="form-group">
                <label>Enabled</label>
                <select name="dark_matter_regen_enabled">
                    <option value="1" @selected((bool)$settings->get('dark_matter_regen_enabled', 0))>Yes</option>
                    <option value="0" @selected(!(bool)$settings->get('dark_matter_regen_enabled', 0))>No</option>
                </select>
            </div>
            <div class="form-group">
                <label>Amount per Period</label>
                <input type="number" name="dark_matter_regen_amount" value="{{ $settings->get('dark_matter_regen_amount', 150000) }}">
            </div>
            <div class="form-group">
                <label>Period (seconds)</label>
                <input type="number" name="dark_matter_regen_period" value="{{ $settings->get('dark_matter_regen_period', 604800) }}">
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">Planet Relocation</div>
    <div class="card-body">
        <div class="form-grid">
            <div class="form-group">
                <label>Cost (dark matter)</label>
                <input type="number" name="planet_relocation_cost" value="{{ $settings->get('planet_relocation_cost', 240000) }}">
            </div>
            <div class="form-group">
                <label>Duration (seconds)</label>
                <input type="number" name="planet_relocation_duration" value="{{ $settings->get('planet_relocation_duration', 86400) }}">
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">Expedition Settings</div>
    <div class="card-body">
        <div class="form-grid">
            <div class="form-group">
                <label>Bonus Expedition Slots</label>
                <input type="number" name="bonus_expedition_slots" value="{{ $settings->bonusExpeditionSlots() }}">
            </div>
            <div class="form-section-title">Reward Multipliers</div>
            <div class="form-group">
                <label>Resources Multiplier</label>
                <input type="number" step="0.1" name="expedition_reward_multiplier_resources" value="{{ $settings->expeditionRewardMultiplierResources() }}">
            </div>
            <div class="form-group">
                <label>Ships Multiplier</label>
                <input type="number" step="0.1" name="expedition_reward_multiplier_ships" value="{{ $settings->expeditionRewardMultiplierShips() }}">
            </div>
            <div class="form-group">
                <label>Dark Matter Multiplier</label>
                <input type="number" step="0.1" name="expedition_reward_multiplier_dark_matter" value="{{ $settings->expeditionRewardMultiplierDarkMatter() }}">
            </div>
            <div class="form-group">
                <label>Items Multiplier</label>
                <input type="number" step="0.1" name="expedition_reward_multiplier_items" value="{{ $settings->expeditionRewardMultiplierItems() }}">
            </div>
            <div class="form-section-title">Outcome Weights</div>
            <div class="form-group">
                <label>Ships</label>
                <input type="number" step="0.1" name="expedition_weight_ships" value="{{ $settings->expeditionWeightShips() }}">
            </div>
            <div class="form-group">
                <label>Resources</label>
                <input type="number" step="0.1" name="expedition_weight_resources" value="{{ $settings->expeditionWeightResources() }}">
            </div>
            <div class="form-group">
                <label>Delay</label>
                <input type="number" step="0.1" name="expedition_weight_delay" value="{{ $settings->expeditionWeightDelay() }}">
            </div>
            <div class="form-group">
                <label>Speedup</label>
                <input type="number" step="0.1" name="expedition_weight_speedup" value="{{ $settings->expeditionWeightSpeedup() }}">
            </div>
            <div class="form-group">
                <label>Nothing</label>
                <input type="number" step="0.1" name="expedition_weight_nothing" value="{{ $settings->expeditionWeightNothing() }}">
            </div>
            <div class="form-group">
                <label>Black Hole</label>
                <input type="number" step="0.1" name="expedition_weight_black_hole" value="{{ $settings->expeditionWeightBlackHole() }}">
            </div>
            <div class="form-group">
                <label>Pirates</label>
                <input type="number" step="0.1" name="expedition_weight_pirates" value="{{ $settings->expeditionWeightPirates() }}">
            </div>
            <div class="form-group">
                <label>Aliens</label>
                <input type="number" step="0.1" name="expedition_weight_aliens" value="{{ $settings->expeditionWeightAliens() }}">
            </div>
            <div class="form-group">
                <label>Dark Matter</label>
                <input type="number" step="0.1" name="expedition_weight_dark_matter" value="{{ $settings->expeditionWeightDarkMatter() }}">
            </div>
            <div class="form-group">
                <label>Merchant</label>
                <input type="number" step="0.1" name="expedition_weight_merchant" value="{{ $settings->expeditionWeightMerchant() }}">
            </div>
            <div class="form-group">
                <label>Items</label>
                <input type="number" step="0.1" name="expedition_weight_items" value="{{ $settings->expeditionWeightItems() }}">
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">Highscore</div>
    <div class="card-body">
        <div class="form-grid">
            <div class="form-group">
                <label>Admin Visible in Highscore</label>
                <select name="highscore_admin_visible">
                    <option value="1" @selected($settings->highscoreAdminVisible())>Yes</option>
                    <option value="0" @selected(!$settings->highscoreAdminVisible())>No</option>
                </select>
            </div>
        </div>
    </div>
</div>

<div style="padding-bottom: 8px;">
    <button type="submit" class="btn btn-primary">Save All Settings</button>
</div>

</form>

@endsection
