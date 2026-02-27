<?php

namespace App\Http\Controllers;

// Add missing User model import
use App\Models\User;

class AdminController extends Controller
{
    public function dashboard()
    {
        // This will now properly resolve the User model
        $admins = User::where('role', 'admin')->get();
    }
}