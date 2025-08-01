@extends('layouts.app')

@section('content')
    <h2 class="font-semibold text-xl text-gray-800 leading-tight mb-4">Data Karyawan</h2>
    <div class="py-12">
        <div class="max-w-xl mx-auto bg-white shadow rounded-lg p-8">
            <table class="w-full text-sm mb-6">
                <tr>
                    <td class="font-semibold text-gray-700 py-2">Nama</td>
                    <td class="py-2">{{ Auth::user()->name }}</td>
                </tr>
                <tr>
                    <td class="font-semibold text-gray-700 py-2">Email</td>
                    <td class="py-2">{{ Auth::user()->email }}</td>
                </tr>
                <tr>
                    <td class="font-semibold text-gray-700 py-2">NIP</td>
                    <td class="py-2">{{ Auth::user()->nip ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="font-semibold text-gray-700 py-2">Jabatan</td>
                    <td class="py-2">{{ Auth::user()->jabatan ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="font-semibold text-gray-700 py-2">Lokasi</td>
                    <td class="py-2">{{ Auth::user()->lokasi ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="font-semibold text-gray-700 py-2">Status</td>
                    <td class="py-2">
                        @if(Auth::user()->is_active)
                            <span class="px-2 py-1 bg-green-100 text-green-800 rounded text-xs">Aktif</span>
                        @else
                            <span class="px-2 py-1 bg-red-100 text-red-800 rounded text-xs">Tidak Aktif</span>
                        @endif
                    </td>
                </tr>
            </table>
            <div class="flex gap-4">
                <a href="{{ route('profile.edit') }}" class="bg-blue-700 hover:bg-blue-800 text-white font-bold py-2 px-4 rounded-lg transition">Edit Profile</a>
                <a href="{{ route('karyawan.isi-data') }}" class="bg-gray-200 hover:bg-gray-300 text-blue-800 font-bold py-2 px-4 rounded-lg border border-blue-200 transition">Edit Data Karyawan</a>
            </div>
        </div>
    </div>
@endsection
