@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-900 flex flex-col items-center justify-start p-4 sm:p-6 lg:p-8">
    <h1 class="text-4xl md:text-6xl font-mono font-light tracking-wider text-amber-300 uppercase mb-12 text-center border-b border-amber-300 pb-2 mt-8">
        Daftar Pengguna Sistem
    </h1>


    <div class="w-full max-w-6xl bg-gray-800 shadow-2xl rounded-2xl overflow-hidden border border-gray-700/50">
        <div class="overflow-x-auto">
            <table class="min-w-full table-auto border-collapse">
                <thead class="bg-gray-700 border-b border-amber-300/50">
                    <tr>
                        <th class="px-6 py-4 text-left font-mono font-medium text-amber-300 text-lg tracking-wide w-1/12">ID</th>
                        <th class="px-6 py-4 text-left font-mono font-medium text-amber-300 text-lg tracking-wide w-4/12">Nama</th>
                        <th class="px-6 py-4 text-left font-mono font-medium text-amber-300 text-lg tracking-wide w-3/12">NPM</th>
                        <th class="px-6 py-4 text-left font-mono font-medium text-amber-300 text-lg tracking-wide w-2/12">Kelas</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                    <tr class="
                        border-b border-gray-700
                        odd:bg-gray-800/70
                        even:bg-gray-900/50
                        hover:bg-gray-700/80
                        transition duration-200
                    ">

                        <td class="px-6 py-4 font-bold text-amber-400 text-lg font-mono">{{$user->id}}</td>
                        <td class="px-6 py-4 font-semibold text-gray-100 uppercase tracking-wider font-mono">{{$user->nama}}</td>
                        <td class="px-6 py-4 text-gray-300 font-mono">{{$user->nim}}</td>
                        <td class="px-6 py-4 text-gray-300 font-mono">{{$user->nama_kelas}}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
