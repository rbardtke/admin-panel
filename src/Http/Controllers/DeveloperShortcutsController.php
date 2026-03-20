<?php

namespace OGame\Modules\AdminPanel\Http\Controllers;

use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use OGame\Facades\AppUtil;
use OGame\Factories\PlanetServiceFactory;
use OGame\GameConstants\UniverseConstants;
use OGame\Models\Planet\Coordinate;
use OGame\Models\Resources;
use OGame\Models\User;
use OGame\Services\DarkMatterService;
use OGame\Services\DebrisFieldService;
use OGame\Services\ObjectService;
use OGame\Services\PlayerService;
use OGame\Services\SettingsService;

class DeveloperShortcutsController
{
    public function index(PlayerService $player, SettingsService $settings): View
    {
        return view('admin-panel::developer-shortcuts', [
            'units'         => ObjectService::getUnitObjects(),
            'buildings'     => [...ObjectService::getBuildingObjects(), ...ObjectService::getStationObjects()],
            'research'      => ObjectService::getResearchObjects(),
            'currentPlanet' => $player->planets->current(),
            'settings'      => $settings,
        ]);
    }

    public function update(Request $request, PlayerService $playerService, SettingsService $settingsService): RedirectResponse
    {
        if ($request->has('enable_free_class_changes')) {
            $settingsService->set('dev_free_class_changes', 1);
            return redirect()->back()->with('success', 'Free class changes enabled!');
        } elseif ($request->has('disable_free_class_changes')) {
            $settingsService->set('dev_free_class_changes', 0);
            return redirect()->back()->with('success', 'Free class changes disabled.');
        } elseif ($request->has('reset_character_class')) {
            $user = $playerService->getUser();
            $user->character_class = null;
            $user->character_class_free_used = false;
            $user->character_class_changed_at = null;
            $user->save();
            return redirect()->back()->with('success', 'Character class has been reset.');
        } elseif ($request->has('set_mines')) {
            $planet = $playerService->planets->current();
            $planet->setObjectLevel(ObjectService::getObjectByMachineName('metal_mine')->id, 30);
            $planet->setObjectLevel(ObjectService::getObjectByMachineName('crystal_mine')->id, 30);
            $planet->setObjectLevel(ObjectService::getObjectByMachineName('deuterium_synthesizer')->id, 30);
            $planet->setObjectLevel(ObjectService::getObjectByMachineName('solar_plant')->id, 30);
        } elseif ($request->has('set_storages')) {
            $planet = $playerService->planets->current();
            $planet->setObjectLevel(ObjectService::getObjectByMachineName('metal_store')->id, 15);
            $planet->setObjectLevel(ObjectService::getObjectByMachineName('crystal_store')->id, 15);
            $planet->setObjectLevel(ObjectService::getObjectByMachineName('deuterium_store')->id, 15);
        } elseif ($request->has('set_shipyard')) {
            $planet = $playerService->planets->current();
            $planet->setObjectLevel(ObjectService::getObjectByMachineName('shipyard')->id, 12);
            $planet->setObjectLevel(ObjectService::getObjectByMachineName('robot_factory')->id, 12);
            $planet->setObjectLevel(ObjectService::getObjectByMachineName('nano_factory')->id, 12);
        } elseif ($request->has('set_research')) {
            $playerService->planets->current()->setObjectLevel(ObjectService::getObjectByMachineName('research_lab')->id, 12);
            foreach (ObjectService::getResearchObjects() as $research) {
                $playerService->setResearchLevel($research->machine_name, 10);
            }
        } elseif ($request->has('reset_buildings')) {
            foreach ([...ObjectService::getBuildingObjects(), ...ObjectService::getStationObjects()] as $building) {
                $playerService->planets->current()->setObjectLevel($building->id, 0);
            }
        } elseif ($request->has('reset_research')) {
            foreach (ObjectService::getResearchObjects() as $research) {
                $playerService->setResearchLevel($research->machine_name, 0);
            }
        } elseif ($request->has('reset_units')) {
            foreach (ObjectService::getUnitObjects() as $unit) {
                $playerService->planets->current()->removeUnit($unit->machine_name, $playerService->planets->current()->getObjectAmount($unit->machine_name));
            }
        } elseif ($request->has('reset_resources')) {
            $playerService->planets->current()->deductResources($playerService->planets->current()->getResources());
            return redirect()->back()->with('success', 'All resources have been set to 0');
        }

        $amountOfUnits = max(1, $request->input('amount_of_units', 1));
        foreach (ObjectService::getUnitObjects() as $unit) {
            if ($request->has('unit_' . $unit->id)) {
                $playerService->planets->current()->addUnit($unit->machine_name, AppUtil::parseResourceValue($amountOfUnits));
            }
        }

        foreach ($request->all() as $key => $value) {
            if (str_starts_with($key, 'building_')) {
                $buildingId = (int)substr($key, 9);
                $level = (int)$request->input('building_level', 1);
                foreach ([...ObjectService::getBuildingObjects(), ...ObjectService::getStationObjects()] as $obj) {
                    if ($obj->id === $buildingId) {
                        $playerService->planets->current()->setObjectLevel($obj->id, $level);
                        break;
                    }
                }
            }
        }

        foreach ($request->all() as $key => $value) {
            if (str_starts_with($key, 'research_')) {
                $researchId = (int)substr($key, 9);
                $level = (int)$request->input('research_level', 1);
                foreach (ObjectService::getResearchObjects() as $obj) {
                    if ($obj->id === $researchId) {
                        $playerService->setResearchLevel($obj->machine_name, $level);
                        break;
                    }
                }
            }
        }

        return redirect()->route('admin-panel.developer-shortcuts')->with('success', 'Changes saved!');
    }

    public function updateResources(Request $request, PlayerService $playerService, PlanetServiceFactory $planetFactory, SettingsService $settingsService): RedirectResponse
    {
        $validated = $request->validate([
            'galaxy'   => 'required|integer|min:1|max:' . $settingsService->numberOfGalaxies(),
            'system'   => 'required|integer|min:1|max:' . UniverseConstants::MAX_SYSTEM_COUNT,
            'position' => 'required|integer|min:1|max:' . UniverseConstants::MAX_PLANET_POSITION,
        ]);

        $coordinate = new Coordinate($validated['galaxy'], $validated['system'], $validated['position']);

        if ($request->has('update_resources_planet')) {
            $planet = $planetFactory->makePlanetForCoordinate($coordinate);
        } elseif ($request->has('update_resources_moon')) {
            $planet = $planetFactory->makeMoonForCoordinate($coordinate);
        } else {
            return redirect()->back()->with('error', 'Invalid action specified');
        }

        $metal      = AppUtil::parseResourceValue($request->input('metal', 0));
        $crystal    = AppUtil::parseResourceValue($request->input('crystal', 0));
        $deuterium  = AppUtil::parseResourceValue($request->input('deuterium', 0));

        $toAdd    = new Resources(max(0, $metal), max(0, $crystal), max(0, $deuterium), 0);
        $toDeduct = new Resources(abs(min(0, $metal)), abs(min(0, $crystal)), abs(min(0, $deuterium)), 0);

        if ($toDeduct->sum() > 0) {
            $planet->deductResources($toDeduct);
        }
        if ($toAdd->sum() > 0) {
            $planet->addResources($toAdd);
        }

        return redirect()->back()->with('success', 'Resources updated successfully');
    }

    public function createAtCoords(Request $request, PlanetServiceFactory $planetServiceFactory, PlayerService $player, SettingsService $settingsService): RedirectResponse
    {
        $validated = $request->validate([
            'galaxy'   => 'required|integer|min:1|max:' . $settingsService->numberOfGalaxies(),
            'system'   => 'required|integer|min:1|max:' . UniverseConstants::MAX_SYSTEM_COUNT,
            'position' => 'required|integer|min:1|max:' . UniverseConstants::MAX_PLANET_POSITION,
        ]);

        $coordinate = new Coordinate($validated['galaxy'], $validated['system'], $validated['position']);

        try {
            if ($request->has('delete_moon')) {
                $moon = $planetServiceFactory->makeMoonForCoordinate($coordinate);
                if (!$moon) {
                    return redirect()->back()->with('error', 'No moon exists at ' . $coordinate->asString());
                }
                $moon->abandonPlanet();
                return redirect()->back()->with('success', 'Moon deleted successfully at ' . $coordinate->asString());
            }

            if ($request->has('delete_planet')) {
                $planet = $planetServiceFactory->makePlanetForCoordinate($coordinate);
                if (!$planet) {
                    return redirect()->back()->with('error', 'No planet exists at ' . $coordinate->asString());
                }
                $planet->abandonPlanet();
                return redirect()->back()->with('success', 'Planet deleted successfully at ' . $coordinate->asString());
            }

            if ($request->has('create_planet')) {
                $planetServiceFactory->createAdditionalPlanetForPlayer($player, $coordinate);
                return redirect()->back()->with('success', 'Planet created successfully at ' . $coordinate->asString());
            }

            if ($request->has('create_moon')) {
                $existingPlanet = $planetServiceFactory->makeForCoordinate($coordinate);
                if (!$existingPlanet) {
                    return redirect()->back()->with('error', 'Cannot create moon - no planet exists at ' . $coordinate->asString());
                }
                $debrisAmount = (int)AppUtil::parseResourceValue($request->input('moon_debris', '2000000'));
                $xFactor = $request->filled('moon_factor') ? (int)$request->input('moon_factor') : null;

                if ($debrisAmount < 0) {
                    return redirect()->back()->with('error', 'Debris amount must be positive');
                }
                if ($xFactor !== null && ($xFactor < 10 || $xFactor > 20)) {
                    return redirect()->back()->with('error', 'X factor must be between 10 and 20');
                }
                $moon = $planetServiceFactory->createMoonForPlanet($existingPlanet, $debrisAmount, 20, $xFactor);
                $moonSize = $moon->getPlanetDiameter();
                $xFactorText = $xFactor !== null ? " (x={$xFactor})" : " (x=random)";
                return redirect()->back()->with('success', "Moon created at {$coordinate->asString()} with diameter {$moonSize} km{$xFactorText}");
            }
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Failed to create planet/moon: ' . $e->getMessage());
        }

        return redirect()->back()->with('error', 'Invalid action specified');
    }

    public function createDebris(Request $request): RedirectResponse
    {
        $coordinate = new Coordinate(
            galaxy: (int)$request->input('galaxy'),
            system: (int)$request->input('system'),
            position: (int)$request->input('position')
        );

        $debrisField = app(DebrisFieldService::class);

        if ($request->has('delete_debris')) {
            if ($debrisField->loadForCoordinates($coordinate)) {
                $debrisField->delete();
                return redirect()->back()->with('success', 'Debris field deleted at ' . $coordinate->asString());
            }
            return redirect()->back()->with('error', 'No debris field exists at ' . $coordinate->asString());
        }

        $debrisField->loadOrCreateForCoordinates($coordinate);
        $debrisField->appendResources(new Resources(
            metal: (int)AppUtil::parseResourceValue($request->input('metal', 0)),
            crystal: (int)AppUtil::parseResourceValue($request->input('crystal', 0)),
            deuterium: (int)AppUtil::parseResourceValue($request->input('deuterium', 0)),
            energy: 0,
        ));
        $debrisField->save();

        return redirect()->back()->with('success', 'Debris field created/updated at ' . $coordinate->asString());
    }

    public function updateDarkMatter(Request $request, PlanetServiceFactory $planetServiceFactory, DarkMatterService $darkMatterService, SettingsService $settingsService): RedirectResponse
    {
        $validated = $request->validate([
            'galaxy'       => 'required|integer|min:1|max:' . $settingsService->numberOfGalaxies(),
            'system'       => 'required|integer|min:1|max:' . UniverseConstants::MAX_SYSTEM_COUNT,
            'position'     => 'required|integer|min:1|max:' . UniverseConstants::MAX_PLANET_POSITION,
            'dark_matter'  => 'required',
        ]);

        $coordinate = new Coordinate($validated['galaxy'], $validated['system'], $validated['position']);
        $planet = $planetServiceFactory->makePlanetForCoordinate($coordinate);

        if (!$planet) {
            return redirect()->back()->with('error', 'No planet exists at ' . $coordinate->asString());
        }

        $user   = $planet->getPlayer()->getUser();
        $amount = (int)AppUtil::parseResourceValue($request->input('dark_matter', 0));

        if ($amount == 0) {
            return redirect()->back()->with('error', 'Dark matter amount cannot be zero');
        }

        try {
            if ($amount > 0) {
                $darkMatterService->credit($user, $amount, 'admin_grant', 'Admin granted dark matter via module panel');
                return redirect()->back()->with('success', 'Added ' . number_format($amount) . ' dark matter to ' . $user->username);
            } else {
                $darkMatterService->debit($user, abs($amount), 'admin_deduct', 'Admin deducted dark matter via module panel');
                return redirect()->back()->with('success', 'Deducted ' . number_format(abs($amount)) . ' dark matter from ' . $user->username);
            }
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Failed to update dark matter: ' . $e->getMessage());
        }
    }

    public function impersonate(Request $request): RedirectResponse
    {
        $validated = $request->validate(['username' => ['required', 'string']]);

        $currentUser = $request->user();
        $targetUser  = User::where('username', $validated['username'])->first();

        if (!$targetUser) {
            return redirect()->back()->with('error', 'User not found.');
        }

        if ($currentUser && $currentUser->id === $targetUser->id) {
            return redirect()->back()->with('error', 'You cannot impersonate yourself.');
        }

        app('impersonate')->take($currentUser, $targetUser);

        return redirect()->route('overview.index')->with('success', 'Now impersonating ' . $targetUser->username);
    }
}
