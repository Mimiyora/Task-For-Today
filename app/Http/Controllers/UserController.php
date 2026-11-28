<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        $users = [
            ['name' => 'Gerard Doroja', 'username' => 'gerard.doroja', 'email' => 'gerard@tahanan.test'],
            ['name' => 'Angela Flores', 'username' => 'angela.flores', 'email' => 'angela@tahanan.test'],
            ['name' => 'Rafael Mendoza', 'username' => 'rafael.mendoza', 'email' => 'rafael@tahanan.test'],
            ['name' => 'Nina Villanueva', 'username' => 'nina.villanueva', 'email' => 'nina@tahanan.test'],
            ['name' => 'Marco Lim', 'username' => 'marco.lim', 'email' => 'marco@tahanan.test'],
        ];

        return view('users.index', compact('users'));
    }
}
