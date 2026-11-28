<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(): View
    {
        $customers = [
            ['name' => 'Mikaela Santos', 'email' => 'mikaela.santos@example.com', 'phone' => '+63 917 234 8101'],
            ['name' => 'Paolo Reyes', 'email' => 'paolo.reyes@example.com', 'phone' => '+63 918 442 1930'],
            ['name' => 'Isabel Cruz', 'email' => 'isabel.cruz@example.com', 'phone' => '+63 905 718 6224'],
            ['name' => 'Noel Bautista', 'email' => 'noel.bautista@example.com', 'phone' => '+63 939 305 4708'],
            ['name' => 'Camille Navarro', 'email' => 'camille.navarro@example.com', 'phone' => '+63 927 846 5512'],
        ];

        return view('customers.index', compact('customers'));
    }
}
