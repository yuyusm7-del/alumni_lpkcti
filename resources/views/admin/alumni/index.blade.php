<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Manajemen Data Alumni
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <a href="{{ route('admin.alumni.create') }}"
                        class="inline-block px-4 py-2 mb-4 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition duration-150 shadow-md">
                        <svg class="w-4 h-4 inline-block mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        Tambah Alumni
                    </a>

                    @if ($message = Session::get('success'))
                    <div class="bg-green-100 text-green-700 p-3 rounded mb-4">{{ $message }}</div>
                    @endif

                    <table class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Foto</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">NIM</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jurusan</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Lulus</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pekerjaan</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Sertifikat</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach ($alumni as $a)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if ($a->foto)
                                    <img src="{{ Storage::url($a->foto) }}" alt="{{ $a->nama }}" class="h-10 w-10 rounded-full object-cover">
                                    @else
                                    <span class="text-gray-400">N/A</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $a->nim }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $a->nama }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $a->jurusan }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $a->tahun_lulus }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">{{ $a->pekerjaan }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <button
                                        onclick="openCertificateModal('{{ Storage::url($a->sertifikat) }}', '{{ $a->nama }}')"
                                        class="px-3 py-1 bg-blue-600 text-white rounded-md hover:bg-blue-700 text-sm shadow">
                                        Lihat Sertifikat
                                    </button>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <a href="{{ route('admin.alumni.edit', $a) }}" class="text-indigo-600 hover:text-indigo-900 mr-2">Edit</a>
                                    <form action="{{ route('admin.alumni.destroy', $a) }}" method="POST" class="inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div class="mt-4">
                        {{ $alumni->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="certificateModal" class="fixed inset-0 bg-black/50 z-50 hidden">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-xl shadow-xl max-w-3xl w-full p-6 relative">

            <!-- Tombol close -->
            <button onclick="closeCertificateModal()"
                class="absolute top-3 right-3 text-gray-600 hover:text-black">
                ✕
            </button>

            <h2 id="modalTitle" class="text-xl font-semibold mb-4">Sertifikat</h2>

            <!-- Konten -->
            <div id="certificateContent" class="w-full h-auto"></div>

        </div>
    </div>
</div>
    @push('scripts')
    <script>
        function openCertificateModal(url, nama) {
        const modal = document.getElementById('certificateModal');
        const content = document.getElementById('certificateContent');
        const title = document.getElementById('modalTitle');

        title.innerText = "Sertifikat - " + nama;

        // Jika PDF → pakai iframe
        if (url.endsWith(".pdf")) {
            content.innerHTML = `
                <iframe src="${url}" class="w-full h-[500px] rounded-lg"></iframe>
            `;
        } else {
            // Jika gambar → img
            content.innerHTML = `
                <img src="${url}" alt="Sertifikat ${nama}" class="w-full rounded-lg shadow">
            `;
        }

        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closeCertificateModal() {
        const modal = document.getElementById('certificateModal');
        modal.classList.add('hidden');
        document.body.style.overflow = '';
    }
    </script>
    @endpush
</x-admin-layout>
