@extends('layouts.app')
@section('content')
    <div class="max-w-md mx-auto text-center">
        <div class="bg-orange-500 w-24 h-24 rounded-full mx-auto mb-4 flex items-center justify-center text-white text-4xl font-bold shadow-lg">
            {{substr($username, 0, 1)}}
        </div>
        <h2 class="text-2xl font-bold mb-2">Profil Pengguna</h2>
        <p class="text-gray-600 mb-4">Anda masuk sebagai:</p>
        <div class="bg-orange-50 p-4 rounded-lg border border-orange-200">
            <p class="text-xl font-mono font-bold text-orange-800"> {{$username}}</p>
        </div>
        <p class="mt-6 text-sm text-gray-400">Status Aktif</p>
    </div>
    @endsection
