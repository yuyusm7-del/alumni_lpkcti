<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Tambah Data Alumni Baru
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">

                @if ($errors->any())
                <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                    <ul>
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form method="POST" action="{{ route('admin.alumni.store') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-4">
                        <x-input-label for="nim" :value="__('NIM')" />
                        <x-text-input id="nim" class="block mt-1 w-full" type="text" name="nim" :value="old('nim')" required autofocus />
                        <x-input-error :messages="$errors->get('nim')" class="mt-2" />
                    </div>

                    <div class="mb-4">
                        <x-input-label for="nama" :value="__('Nama Lengkap')" />
                        <x-text-input id="nama" class="block mt-1 w-full" type="text" name="nama" :value="old('nama')" required />
                        <x-input-error :messages="$errors->get('nama')" class="mt-2" />
                    </div>

                    <div class="mb-4">
                        <x-input-label for="jurusan" :value="__('Jurusan')" />
                        <x-text-input id="jurusan" class="block mt-1 w-full" type="text" name="jurusan" :value="old('jurusan')" required />
                        <x-input-error :messages="$errors->get('jurusan')" class="mt-2" />
                    </div>

                    <div class="mb-4">
                        <x-input-label for="tahun_lulus" :value="__('Tahun Lulus')" />
                        <x-text-input id="tahun_lulus" class="block mt-1 w-full" type="number" name="tahun_lulus" :value="old('tahun_lulus')" required min="1900" max="{{ date('Y') }}" />
                        <x-input-error :messages="$errors->get('tahun_lulus')" class="mt-2" />
                    </div>

                    <div class="mb-4">
                        <x-input-label for="email" :value="__('Email')" />
                        <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div class="mb-6">
                        <x-input-label for="pekerjaan" :value="__('Pekerjaan Saat Ini (Opsional)')" />
                        <x-text-input id="pekerjaan" class="block mt-1 w-full" type="text" name="pekerjaan" :value="old('pekerjaan')" />
                        <x-input-error :messages="$errors->get('pekerjaan')" class="mt-2" />
                    </div>

                    <hr class="my-6 border-gray-200 dark:border-gray-700">

                    <div class="mb-4">
                        <x-input-label for="foto" :value="__('Foto Profil')" />
                        <input id="foto" class="block mt-1 w-full p-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 rounded-md shadow-sm" type="file" name="foto" accept="image/*" required />
                        <x-input-error :messages="$errors->get('foto')" class="mt-2" />
                        <p class="text-xs text-gray-500 mt-1">Hanya file gambar (maks. 2MB).</p>
                    </div>

                    <div class="mb-6">
                        <x-input-label for="sertifikat" :value="__('Sertifikat Kelulusan (PDF/Gambar)')" />
                        <input id="sertifikat" class="block mt-1 w-full p-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 rounded-md shadow-sm" type="file" name="sertifikat" accept=".pdf,image/*" />
                        <x-input-error :messages="$errors->get('sertifikat')" class="mt-2" />
                        <p class="text-xs text-gray-500 mt-1">File PDF atau Gambar (Opsional, maks. 5MB).</p>
                    </div>

                    <div class="flex items-center justify-end">
                        <a href="{{ route('admin.alumni.index') }}" class="text-gray-600 dark:text-gray-400 hover:text-gray-900 mr-4">
                            {{ __('Batal') }}
                        </a>
                        <x-primary-button>
                            {{ __('Simpan Data Alumni') }}
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>