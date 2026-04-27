@extends('layouts.app')

@section('content')
<div class="flex flex-col md:flex-row items-center gap-10">
    <div class="flex-1 text-center md:text-left">
        <span class="inline-block bg-orange-100 px-4 py-1 rounded-full text-sm font-semibold mb-3">
            Dashboard
        </span>
        <h2 class="text-4xl font-extrabold text-gray-900 leading-tight">
            Halo, <span class="text-orange-500"> {{request('username')}}!</span>
        </h2>
        <p class="mt-5 text-lg text-gray-600 leading-relaxed">
            Selamat datang di toko <span class="font-semibold text-orange-700">Dapur Kue Basah Vi'sYum</span>. Siap untuk mendapatkan kue basah yang enak dan segar?
        </p>
        
        <div class="mt-8 flex gap-3 justify-center md:justify-start">
            <a href="{{route('pengelolaan', ['username'=>request('username')])}}"
                class="bg-orange-500 text-white px-6 py-3 rounded-xl font-semibold shadow-md hover:bg-orange-600 transition-all duration-300 transform hover:-translate-y-1">
                Lihat Daftar Kue
            </a>
            <a href="{{route('profile', ['username'=>request('username')])}}"
                class="bg-gray-100 text-gray-700 px-6 py-3 rounded-xl font-semibold hover:bg-gray-200 transition">
                Cek Profil
            </a>
        </div>
    </div>

    <div class="flex-1">
        <x-jajan-card src="https://i.pinimg.com/736x/ae/e3/39/aee3393aca33306430479a36fbeea06e.jpg" />
    </div>

</div>
@endsection