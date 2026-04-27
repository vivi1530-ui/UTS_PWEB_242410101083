@extends('layouts.app')
@section('content')
    <h2 class="text-2xl font-bold text-orange-600 mb-6 border-b-2 border-orange-200 pb-2"> DAFTAR STOK KUE BASAH</h2>
    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-orange-500 text-white">
                <th class="p-3">Nama Kue</th>
                <th class="p-3">Harga</th>
                <th class="p-3">Stok</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($daftarKue as $kue)
            <tr class="border-b border-oreange-100 hover:bg-orange-50">
                <td class="p-3 font-semibold">{{$kue['nama']}}</td>
                <td class="p-3 text-orange-700">Rp {{ number_format($kue['harga'])}}</td>
                <td class="p-3">{{$kue['stok']}}Pcs</td>
            </tr>
            @endforeach
        </tbody>
    </table>
@endsection
