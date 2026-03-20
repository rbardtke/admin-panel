<?php

namespace OGame\Modules\AdminPanel;

use OGame\Modules\ModuleServiceProvider;
use OGame\Services\ModuleSlotService;

class AdminPanelServiceProvider extends ModuleServiceProvider
{
    public function moduleId(): string
    {
        return 'admin-panel';
    }

    public function modulePath(string $relative): string
    {
        return __DIR__ . '/../' . $relative;
    }

    public function bootModule(): void
    {
        // Inject a link to the dedicated admin panel into the core admin bar.
        ModuleSlotService::register('admin.nav', function (): string {
            $active = request()->is('admin-panel*') ? 'active' : '';
            $url = route('admin-panel.dashboard');
            return "<li><a class=\"{$active}\" href=\"{$url}\">Advanced Panel</a></li>";
        });
    }
}
