<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function login() 
    {
        return view('login');
    }

    public function prosesLogin(Request $request) 
    {
        $username = $request->input('username');
        return redirect()->route('dashboard',['username' => $username]);
    }

    public function dashboard(Request $request) 
    {
        $username = $request->query('username', 'Pengguna');
        return view('dashboard', compact('username'));
    }

    public function pengelolaan(Request $request) 
    {
        $username = $request->query('username', 'Pengguna');
        $daftarKue = [
            ['nama' => 'Lemper Ayam', 'harga' => 3000, 'stok' => 50],
            ['nama' => 'Kue Lumpur', 'harga' => 2500, 'stok' => 30],
            ['nama' => 'Gadung Gulung', 'harga' => 2000, 'stok' => 45],
            ['nama' => 'Lapis Legit', 'harga' => 5000, 'stok' => 20],
        ];
        return view('pengelolaan', compact('daftarKue', 'username'));
    }

    public function profile(Request $request) {
        $username = $request->query('username', 'Pengguna');
        return view('profile', compact('username'));
    }

}
