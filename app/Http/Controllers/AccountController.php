<?php

namespace App\Http\Controllers;

use App\Models\Account;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    public function index()
    {
        $accounts = Account::all();
        return view('accounts.index', compact('accounts'));
    }

    public function create()
    {
        // Daftar rank
        $ranks = ['Warrior', 'Elite', 'Master', 'Grandmaster', 'Epic', 'Legend', 'Mythic', 'Mythical Glory'];

        // Daftar hero
        $heroes = [
            'alucard' => 'Alucard',
            'layla'   => 'Layla',
            'gusion'  => 'Gusion',
            'fanny'   => 'Fanny',
            'miya'    => 'Miya',
        ];

        // Daftar skin per hero
        $skins = [
            'alucard' => [
                ['slug' => 'oblivion', 'name' => 'Oblivion', 'tier' => 'Epic'],
                ['slug' => 'romance-fire', 'name' => 'Romance Fire', 'tier' => 'Elite'],
            ],
            'layla' => [
                ['slug' => 'blue-specter', 'name' => 'Blue Specter', 'tier' => 'Collector'],
                ['slug' => 'bunny-babe', 'name' => 'Bunny Babe', 'tier' => 'Elite'],
            ],
            'gusion' => [
                ['slug' => 'moonlight-sonata', 'name' => 'Moonlight Sonata', 'tier' => 'Legend'],
                ['slug' => 'cosmic-gleam', 'name' => 'Cosmic Gleam', 'tier' => 'Collector'],
            ],
            'fanny' => [
                ['slug' => 'blade-dancer', 'name' => 'Blade Dancer', 'tier' => 'Epic'],
                ['slug' => 'skylark', 'name' => 'Skylark', 'tier' => 'Collector'],
            ],
            'miya' => [
                ['slug' => 'modena-butterfly', 'name' => 'Modena Butterfly', 'tier' => 'Epic'],
                ['slug' => 'christmas-cheer', 'name' => 'Christmas Cheer', 'tier' => 'Special'],
            ],
        ];

        return view('accounts.create', ['ranks' => $ranks, 'heroes' => $heroes, 'skins' => $skins]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'rank' => 'required',
            'price' => 'required|numeric',
            'heroes' => 'required|array',
            'skins' => 'nullable|array',
        ]);

        Account::create([
            'rank' => $data['rank'],
            'price' => $data['price'],
            'heroes' => $data['heroes'],
            'skins' => $data['skins'] ?? [],
        ]);

        return redirect()->route('accounts.index')->with('success', 'Account added successfully!');
    }
}
