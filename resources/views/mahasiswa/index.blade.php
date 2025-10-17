<html>
<head>
    <title>Data Mahasiswa</title>
</head>
<body>
    <h1>Daftar Mahasiswa</h1>

    <a href="{{ route('mahasiswa.index') }}">+ Tambah Mahasiswa</a>

            <!-- List Mahasiswa -->
    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6 text-gray-900 dark:text-gray-100">
            <h3 class="font-semibold text-lg mb-4">List Mahasiswa</h3>
                <table class="table-auto w-full border">
                    <thead class="bg-gray-200 text-gray-700">
                        <tr>
                            <th class="px-4 py-2 w-16 text-center">No</th>
                            <th class="px-4 py-2">Nama</th>
                            <th class="px-4 py-2">NIM</th>
                            <th class="px-4 py-2">Kelas</th>
                            <th class="px-4 py-2">Jurusan</th>
                            <th class="px-4 py-2 w-40 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach ($data as $mhs)
                        <tr>
                            <td class="border px-4 py-2 text-center">{{ $loop->iteration }}</td>
                            <td class="border px-4 py-2">{{ $mhs->nama }}</td>
                            <td class="border px-4 py-2 text-center">{{ $mhs->nim }}</td>
                            <td class="border px-4 py-2 text-center">{{ $mhs->kelas->nm_kelas ?? '-' }}</td>
                            <td class="border px-4 py-2 text-center">{{ $mhs->jurusan->jurusan ?? '-' }}</td>
                            <td class="border px-4 py-2 text-center">
                                <a href="{{ route('mahasiswa.edit', $mhs->id) }}"
                                    class="inline-block px-3 py-1 bg-yellow-500 text-white rounded">Edit</a>
                                <form action="{{ route('mahasiswa.destroy', $mhs->id) }}" method="POST"
                                    class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Hapus data ini?')"
                                            class="px-3 py-1 bg-red-600 text-white rounded">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
        </div>
    </div>



