<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

abstract class AdminController extends Controller
{
    /**
     * Flash helper so every admin action gives consistent feedback.
     */
    protected function done(string $message): \Illuminate\Http\RedirectResponse
    {
        return back()->with('success', $message);
    }

    protected function failed(string $message): \Illuminate\Http\RedirectResponse
    {
        return back()->with('error', $message);
    }
}
