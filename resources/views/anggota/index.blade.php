<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Data Anggota
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <a href="{{ route('anggota.create') }}"
                    style="background:green;color:white;padding:10px 15px;border-radius:5px;text-decoration:none;">
                    Tambah Anggota
                    </a>

                <table class="table-auto w-full mt-6 border-collapse border border-gray-200">
                    <thead>
                        <tr class="bg-gray-100 text-left text-gray-700">
                            <th class="border border-gray-200 px-4 py-3 font-semibold">Nama</th>
                            <th class="border border-gray-200 px-4 py-3 font-semibold">Alamat</th>
                            <th class="border border-gray-200 px-4 py-3 font-semibold">Telepon</th>
                            <th class="border border-gray-200 px-4 py-3 font-semibold text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="text-gray-600">
                        @forelse($anggotas as $anggota)
                            <tr class="hover:bg-gray-50 transition duration-150">
                                <td class="border border-gray-200 px-4 py-3">
                                    {{ $anggota->nama }}
                                </td>

                                <td class="border border-gray-200 px-4 py-3">
                                    {{ $anggota->alamat }}
                                </td>

                                <td class="border border-gray-200 px-4 py-3">
                                    {{ $anggota->telepon }}
                                </td>

                                <td class="border border-gray-200 px-4 py-3 text-center">
                                    <div class="flex items-center justify-center space-x-2">
                                        
                                        <a href="{{ route('anggota.edit', $anggota->id) }}"
                                           style="background:#2563eb;color:white;padding:8px 12px;border-radius:6px;text-decoration:none;">
                                           Edit
                                        </a>

                                        <form action="{{ route('anggota.destroy', $anggota->id) }}"
                                              method="POST"
                                              class="inline"
                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                            style="background:#dc2626;color:white;padding:8px 12px;border:none;border-radius:6px;">
                                            Hapus
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center border border-gray-200 py-8 text-gray-400 italic">
                                    Belum ada data anggota
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>

        </div>
    </div>
</x-app-layout>