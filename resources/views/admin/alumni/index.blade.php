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
                                    @if ($a->sertifikat)
                                    <button
                                        type="button"
                                        data-sertifikat-url="{{ Storage::url($a->sertifikat) }}"
                                        class="open-sertifikat-modal text-blue-600 hover:text-blue-900 text-xs font-semibold">
                                        Lihat File (JS)
                                    </button>
                                    @else
                                    <span class="text-gray-400">N/A</span>
                                    @endif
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

    <div id="sertifikat-modal" class="fixed inset-0 z-50 hidden" role="dialog" aria-modal="true">

        <div id="modal-overlay" class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity duration-300"></div>

        <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <div class="inline-block align-bottom bg-white dark:bg-gray-800 rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full">

                <div class="bg-white dark:bg-gray-800 px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="mt-3 text-center sm:mt-0 sm:text-left w-full">
                        <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-gray-100" id="modal-title">
                            Pratinjau Sertifikat Kelulusan
                        </h3>
                        <div class="mt-2" style="min-height: 500px;">
                            <iframe id="sertifikat-iframe" frameborder="0" width="100%" height="500px" class="rounded-md shadow-lg border dark:border-gray-700"></iframe>
                        </div>
                    </div>
                </div>

                <div class="bg-gray-50 dark:bg-gray-700 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button id="close-modal-btn" type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>
    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const modal = document.getElementById('sertifikat-modal');
            const iframe = document.getElementById('sertifikat-iframe');
            const closeModalButton = document.getElementById('close-modal-btn');

            // Fungsi untuk menampilkan modal
            function showModal(url) {
                iframe.src = url;
                modal.classList.remove('hidden');
                modal.classList.add('flex'); // Menampilkan modal dengan layout flex
            }

            // Fungsi untuk menyembunyikan modal
            function hideModal() {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                iframe.src = ''; // Bersihkan iframe src
            }

            // 1. Tangani Klik Tombol 'Lihat File'
            document.querySelectorAll('.open-sertifikat-modal').forEach(button => {
                button.addEventListener('click', function() {
                    const url = this.getAttribute('data-sertifikat-url');
                    showModal(url);
                });
            });

            // 2. Tangani Klik Tombol Tutup
            closeModalButton.addEventListener('click', hideModal);

            // 3. Tangani Klik Escape Key
            document.addEventListener('keydown', function(event) {
                if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
                    hideModal();
                }
            });

            // 4. Tangani Klik di Luar Modal (Opsional)
            modal.addEventListener('click', function(event) {
                // Jika elemen yang diklik adalah modal itu sendiri (overlay)
                if (event.target.id === 'sertifikat-modal' || event.target.id === 'modal-overlay') {
                    hideModal();
                }
            });
        });
    </script>
    @endpush
</x-admin-layout>