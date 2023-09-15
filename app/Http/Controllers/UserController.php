<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function addAdminRole(User $user) {
        $user->roles()->attach(Role::where('name', 'admin')->first());

        return redirect()->back()->with('message', 'Korisniku je dodijeljena administratorska uloga.');
    }

    public function removeAdminRole(User $user) {
        $user->roles()->detach(Role::where('name', 'admin')->first());

        return redirect()->back()->with('message', 'Korisniku je oduzeta administratorska uloga.');
    }
}
