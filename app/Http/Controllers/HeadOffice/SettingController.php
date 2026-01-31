<?php

namespace App\Http\Controllers\HeadOffice;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting;

class SettingController extends Controller
{
    // ... existing methods ...

    public function email()
    {
        $settings = Setting::where('category', 'email')->get();
        return view('head-office.settings.email', compact('settings'));
    }

    public function sms()
    {
        $settings = Setting::where('category', 'sms')->get();
        return view('head-office.settings.sms', compact('settings'));
    }

    public function notifications()
    {
        $settings = Setting::where('category', 'notifications')->get();
        return view('head-office.settings.notifications', compact('settings'));
    }

    public function updateEmail(Request $request)
    {
        $validated = $request->validate([
            'mail_host' => 'required',
            'mail_port' => 'required|numeric',
            'mail_username' => 'required',
            'mail_password' => 'required',
            'mail_encryption' => 'required',
            'mail_from_address' => 'required|email',
            'mail_from_name' => 'required',
        ]);

        foreach ($validated as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value, 'category' => 'email']
            );
        }

        return back()->with('success', 'Email settings updated successfully.');
    }

    public function updateSms(Request $request)
    {
        $validated = $request->validate([
            'sms_provider' => 'required',
            'sms_api_key' => 'required',
            'sms_api_secret' => 'required',
            'sms_sender_id' => 'required',
            'sms_balance_threshold' => 'required|numeric',
        ]);

        foreach ($validated as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value, 'category' => 'sms']
            );
        }

        return back()->with('success', 'SMS settings updated successfully.');
    }

    public function updateNotifications(Request $request)
    {
        $validated = $request->validate([
            'notify_new_member' => 'boolean',
            'notify_loan_application' => 'boolean',
            'notify_loan_approval' => 'boolean',
            'notify_loan_disbursement' => 'boolean',
            'notify_repayment_due' => 'boolean',
            'notify_overdue_loan' => 'boolean',
            'notify_low_balance' => 'boolean',
            'notify_system_alert' => 'boolean',
        ]);

        foreach ($validated as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value ? '1' : '0', 'category' => 'notifications']
            );
        }

        return back()->with('success', 'Notification settings updated successfully.');
    }
}
