<div class="p-4">
    <div class="text-xl font-bold mb-6">Admin Panel</div>

    <ul class="space-y-2">
        <li>
            <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')" class="text-gray-200 hover:bg-gray-700 block p-2 rounded">
                {{ __('Dashboard') }}
            </x-nav-link>
        </li>
        <li>
            <x-nav-link :href="route('admin.alumni.index')" :active="request()->routeIs('admin.alumni.*')" class="text-gray-200 hover:bg-gray-700 block p-2 rounded">
                {{ __('Manajemen Alumni') }}
            </x-nav-link>
        </li>
        <li>
            <x-nav-link :href="route('admin.settings')" :active="request()->routeIs('admin.settings')" class="text-gray-200 hover:bg-gray-700 block p-2 rounded">
                {{ __('Pengaturan') }}
            </x-nav-link>
        </li>
        {{-- Anda bisa menambahkan link logout atau profile di sini juga --}}
    </ul>

    <div class="absolute bottom-4">
        {{-- ... Tambahkan tombol Logout yang mengarah ke route('logout') ... --}}
    </div>
</div>
