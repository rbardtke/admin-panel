<?php

namespace OGame\Modules\AdminPanel\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use OGame\Services\SettingsService;

class RulesController
{
    public function index(SettingsService $settings): View
    {
        $data = [
            'rules_content'          => $settings->rulesContent(),
            'legal_content'          => $settings->legalContent(),
            'privacy_policy_content' => $settings->privacyPolicyContent(),
            'terms_content'          => $settings->termsContent(),
            'contact_content'        => $settings->contactContent(),
        ];

        return view('admin-panel::rules', $data);
    }

    public function update(SettingsService $settingsService): RedirectResponse
    {
        $settingsService->set('rules_content', request('rules_content', ''));
        $settingsService->set('legal_content', request('legal_content', ''));
        $settingsService->set('privacy_policy_content', request('privacy_policy_content', ''));
        $settingsService->set('terms_content', request('terms_content', ''));
        $settingsService->set('contact_content', request('contact_content', ''));

        return redirect()->route('admin-panel.rules')->with('success', 'Changes saved!');
    }
}
