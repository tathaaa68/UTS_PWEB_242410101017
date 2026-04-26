@extends('layouts.app')

@section('title', 'Profile')

@section('content')

    <div class="space-y-6">


        <div class="bg-white p-8 rounded-[40px] border border-gray-100 flex items-center gap-6">
            <div class="w-24 h-24 rounded-full overflow-hidden border-4 border-pink-100">
                <img src="logouser.jpg?seed={{ request('username') }}" alt="Avatar">
            </div>
            <div>
                <h2 class="text-2xl font-bold text-gray-800">
                    {{ session('username') }}
                </h2>

                <p class="text-gray-400 text-sm">
                    Mahasiswa Aktif • Confess User
                </p>

                <span class="inline-block mt-2 px-4 py-1 bg-pink-100 text-pink-500 text-xs rounded-full font-semibold">
                    <a href="{{ route('logout') }}">
                        Logout
                    </a>
                </span>
            </div>

        </div>


        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <div class="bg-white p-6 rounded-[30px] border text-center">
                <p class="text-gray-400 text-sm">Total Post</p>
                <h3 class="text-2xl font-bold text-pink-500">12</h3>
            </div>

            <div class="bg-white p-6 rounded-[30px] border text-center">
                <p class="text-gray-400 text-sm">Disetujui</p>
                <h3 class="text-2xl font-bold text-green-500">8</h3>
            </div>

            <div class="bg-white p-6 rounded-[30px] border text-center">
                <p class="text-gray-400 text-sm">Ditolak</p>
                <h3 class="text-2xl font-bold text-red-500">4</h3>
            </div>

        </div>


        <div class="space-y-6">

            <h3 class="text-lg font-bold text-gray-700">
                Confess Terbaru
            </h3>

            <x-post-card category="Sistem Informasi" time="10 menit lalu">
                Lagi stress banget sama deadline 😭
            </x-post-card>

            <x-post-card category="Teknologi Informasi" time="1 jam lalu">
                IoT bener-bener bikin pusing...
            </x-post-card>

        </div>

    </div>

@endsection
