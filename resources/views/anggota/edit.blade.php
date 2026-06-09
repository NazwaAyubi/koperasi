<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Anggota
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <form action="{{ route('anggota.update', $anggota->id) }}"
                      method="POST">

                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label>Nama</label>

                        <input
                            type="text"
                            name="nama"
                            value="{{ $anggota->nama }}"
                            class="border rounded w-full p-2"
                            required>
                    </div>

                    <div class="mb-4">
                        <label>Alamat</label>

                        <textarea
                            name="alamat"
                            class="border rounded w-full p-2"
                            rows="3"
                            required>{{ $anggota->alamat }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label>Telepon</label>

                        <input
                            type="text"
                            name="telepon"
                            value="{{ $anggota->telepon }}"
                            class="border rounded w-full p-2"
                            required>
                    </div>

                    <button
                        type="submit"
                        style="background:blue;color:white;padding:10px 20px;border:none;">
                        Update
                    </button>

                    <a href="{{ route('anggota.index') }}"
                       style="background:gray;color:white;padding:10px 20px;text-decoration:none;">
                        Kembali
                    </a>

                </form>

            </div>

        </div>
    </div>
</x-app-layout>