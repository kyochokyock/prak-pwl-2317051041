@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-900 flex flex-col items-center justify-center p-4 sm:p-6 lg:p-8">
    <h1 class="text-4xl md:text-6xl font-mono font-light tracking-wider text-amber-300 uppercase mb-12 text-center border-b border-amber-300 pb-2">
        Tambah Pengguna Baru
    </h1>

    <div class="w-full max-w-xl bg-gray-800 shadow-2xl rounded-2xl p-8 md:p-12 border border-gray-700/50">
        <form action="{{ route('user.store') }}" method="POST" class="space-y-8">
            @csrf

            <div>
                <label for="nama" class="block text-lg font-mono font-medium text-gray-300 mb-2">
                    Nama Lengkap
                </label>
                <input type="text" id="nama" name="nama"
                    class="w-full px-5 py-3 bg-gray-900 border border-gray-700 rounded-xl text-gray-100 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-amber-400 transition duration-300 shadow-inner font-mono"
                    placeholder="Masukkan nama pengguna">
            </div>

            <div>
                <label for="nim" class="block text-lg font-mono font-medium text-gray-300 mb-2">
                    Nomor Pokok Mahasiswa (NPM)
                </label>
                <input type="text" id="nim" name="nim"
                    class="w-full px-5 py-3 bg-gray-900 border border-gray-700 rounded-xl text-gray-100 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-amber-400 transition duration-300 shadow-inner font-mono"
                    placeholder="Masukkan NPM">
            </div>

            <div>
                <label for="kelas_id" class="block text-lg font-mono font-medium text-gray-300 mb-2">
                    Pilih Kelas
                </label>
                <div class="relative">
                    <select id="kelas_id" name="kelas_id"
                        class="w-full px-5 py-3 font-mono appearance-none bg-gray-900 border border-gray-700 rounded-xl text-gray-100 focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-amber-400 transition duration-300 cursor-pointer">
                        @foreach ($kelas as $kelasItem)
                            <option value="{{ $kelasItem->id }}" class="bg-gray-800 text-gray-300 font-mono">
                                {{ $kelasItem->nama_kelas }}
                            </option>
                        @endforeach
                    </select>

                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-amber-300">
                        <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/></svg>
                    </div>
                </div>
            </div>

            <div class="pt-4 flex justify-end">
                <button type="submit"
                    class="px-10 py-3 bg-amber-400 text-gray-900 font-bold font-mono tracking-wider uppercase rounded-full shadow-xl hover:bg-amber-300 transition-all duration-300 transform hover:scale-[1.02] focus:outline-none focus:ring-4 focus:ring-amber-500 focus:ring-opacity-50">
                    Simpan Data
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
