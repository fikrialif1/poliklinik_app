<x-layouts.app title="Profile">

    @php
        $dashboardRoute = match ($user->role) {
            'admin' => route('admin.dashboard'),
            'dokter' => route('dokter.dashboard'),
            default => route('pasien.dashboard'),
        };

        $roleBadgeClass = match ($user->role) {
            'admin' => 'bg-indigo-100 text-indigo-700',
            'dokter' => 'bg-purple-100 text-purple-700',
            default => 'bg-amber-100 text-amber-700',
        };
    @endphp

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <div class="flex items-center gap-3">
            <a href="{{ $dashboardRoute }}"
                class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-600 transition">
                <i class="fas fa-arrow-left text-sm"></i>
            </a>
            <div>
                <h2 class="text-2xl font-bold text-slate-800">
                    Profile Akun
                </h2>
                <p class="text-sm text-slate-500">
                    Informasi akun dan pengaturan ganti password.
                </p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Informasi Akun (Read-only) --}}
        <div class="card bg-base-100 shadow-md rounded-2xl border border-slate-200 h-fit">
            <div class="card-body p-6">
                <h3 class="text-base font-bold text-slate-800 pb-3 border-b border-slate-100 mb-4">
                    Informasi Akun
                </h3>

                <div class="space-y-4 text-sm">
                    <div>
                        <span class="block text-xs font-semibold uppercase tracking-wider text-slate-400">
                            Nama Lengkap
                        </span>
                        <span class="font-semibold text-slate-800 mt-0.5 block">
                            {{ $user->nama }}
                        </span>
                    </div>

                    <div>
                        <span class="block text-xs font-semibold uppercase tracking-wider text-slate-400">
                            Email
                        </span>
                        <span class="text-slate-700 mt-0.5 block">
                            {{ $user->email }}
                        </span>
                    </div>

                    <div>
                        <span class="block text-xs font-semibold uppercase tracking-wider text-slate-400">
                            Role
                        </span>
                        <span class="inline-block mt-1 px-3 py-1 rounded-full text-xs font-semibold {{ $roleBadgeClass }} capitalize">
                            {{ $user->role }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Form Ganti Password --}}
        <div class="card bg-base-100 shadow-md rounded-2xl border border-slate-200 lg:col-span-2">
            <div class="card-body p-6 md:p-8">
                <h3 class="text-base font-bold text-slate-800 pb-3 border-b border-slate-100 mb-5">
                    Ganti Password
                </h3>

                <form action="{{ route('profile.password.update') }}" method="POST" novalidate>
                    @csrf
                    @method('PUT')

                    {{-- Password Lama --}}
                    <div class="mb-5">
                        <label for="current_password" class="block text-sm font-semibold text-slate-700 mb-1">
                            Password Lama <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="password" name="current_password" id="current_password"
                                placeholder="Masukkan password lama..."
                                autocomplete="current-password"
                                class="w-full px-4 py-2.5 pr-11 border-2 rounded-lg focus:border-primary focus:outline-none @error('current_password') border-red-500 @enderror">
                            <button type="button" onclick="togglePassword('current_password', this)"
                                class="absolute inset-y-0 right-0 px-3.5 text-slate-400 hover:text-slate-600"
                                aria-label="Tampilkan atau sembunyikan password lama">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        @error('current_password')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Password Baru --}}
                    <div class="mb-5">
                        <label for="password" class="block text-sm font-semibold text-slate-700 mb-1">
                            Password Baru <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="password" name="password" id="password"
                                placeholder="Minimal 6 karakter..."
                                autocomplete="new-password"
                                class="w-full px-4 py-2.5 pr-11 border-2 rounded-lg focus:border-primary focus:outline-none @error('password') border-red-500 @enderror">
                            <button type="button" onclick="togglePassword('password', this)"
                                class="absolute inset-y-0 right-0 px-3.5 text-slate-400 hover:text-slate-600"
                                aria-label="Tampilkan atau sembunyikan password baru">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        @error('password')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Konfirmasi Password Baru --}}
                    <div class="mb-7">
                        <label for="password_confirmation" class="block text-sm font-semibold text-slate-700 mb-1">
                            Konfirmasi Password Baru <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="password" name="password_confirmation" id="password_confirmation"
                                placeholder="Ulangi password baru..."
                                autocomplete="new-password"
                                class="w-full px-4 py-2.5 pr-11 border-2 rounded-lg focus:border-primary focus:outline-none @error('password_confirmation') border-red-500 @enderror">
                            <button type="button" onclick="togglePassword('password_confirmation', this)"
                                class="absolute inset-y-0 right-0 px-3.5 text-slate-400 hover:text-slate-600"
                                aria-label="Tampilkan atau sembunyikan konfirmasi password">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        @error('password_confirmation')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Tombol Aksi --}}
                    <div class="flex flex-wrap gap-3">
                        <button type="submit"
                            class="px-6 py-2.5 rounded-xl bg-primary hover:bg-primary/90 text-white font-semibold text-sm transition">
                            <i class="fas fa-save mr-1"></i>
                            Simpan
                        </button>

                        <a href="{{ $dashboardRoute }}"
                            class="px-6 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 font-semibold text-sm transition">
                            Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>

    </div>

    @push('scripts')
    <script>
        function togglePassword(inputId, button) {
            const input = document.getElementById(inputId);
            const icon = button.querySelector('i');

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    </script>
    @endpush

</x-layouts.app>
