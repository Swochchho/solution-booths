<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ContactSetting; // If using a dedicated model

class ContactSettingsController extends Controller
{
    // Get current settings
    public function index()
    {
        return response()->json([
            'contact_email' => config('contact.contact_email', ''),
            'notification_email' => config('contact.notification_email', ''),
            'email_prefix' => config('contact.email_prefix', '[Contact Form]')
        ]);
    }

    // Save new settings
    public function store(Request $request)
    {
        $validated = $request->validate([
            'contact_email' => 'required|email',
            'notification_email' => 'required|email',
            'email_prefix' => 'required|string|max:50'
        ]);

        // Option 1: Save to config file (temporary)
        file_put_contents(
            config_path('contact.php'),
            '<?php return ' . var_export($validated, true) . ';'
        );

        // Option 2: Save to database (recommended)
        // ContactSetting::updateOrCreate([], $validated);

        return response()->json(['message' => 'Settings saved successfully']);
    }
}
