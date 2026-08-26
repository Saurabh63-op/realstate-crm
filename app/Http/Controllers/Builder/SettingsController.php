<?php
namespace App\Http\Controllers\Builder;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingsController extends Controller {
    public function index() {
        $settings = [
            'company_name' => Setting::getValue('company_name', 'Real Estate CRM'),
            'default_commission_rate' => Setting::getValue('default_commission_rate', '2.5'),
            'notification_email' => Setting::getValue('notification_email', 'builder@demo.com'),
        ];
        return view('builder.settings.index', compact('settings'));
    }

    public function update(Request $request) {
        $request->validate([
            'company_name' => 'required|string|max:255',
            'default_commission_rate' => 'required|numeric|min:0|max:100',
            'notification_email' => 'required|email|max:255',
        ]);

        Setting::setValue('company_name', $request->company_name);
        Setting::setValue('default_commission_rate', $request->default_commission_rate);
        Setting::setValue('notification_email', $request->notification_email);

        return back()->with('success', 'Settings updated successfully!');
    }
}
