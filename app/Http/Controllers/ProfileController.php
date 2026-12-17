<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->user();

        $activity = AuditLog::with('document')
            ->where('user_id', $user->id)
            ->latest()
            ->limit(8)
            ->get();

        return view('profile', compact('user', 'activity'));
    }
}
