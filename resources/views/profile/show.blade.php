<x-layouts.app title="Profile">
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-slate-800">Profile</h2>
        <p class="text-sm text-slate-500">Informasi akun dan keamanan password.</p>
    </div>

    <div class="card bg-base-100 shadow-md rounded-2xl border border-slate-200 mb-6">
        <div class="card-body">
            <h3 class="font-bold text-slate-800 mb-3">Informasi Akun</h3>
            <div class="grid gap-3 text-sm sm:grid-cols-2">
                <div><span class="text-slate-500">Nama</span><p class="font-semibold">{{ $user->nama }}</p></div>
                <div><span class="text-slate-500">Email</span><p class="font-semibold">{{ $user->email }}</p></div>
                <div><span class="text-slate-500">Role</span><p class="font-semibold capitalize">{{ $user->role }}</p></div>
            </div>
        </div>
    </div>

    <div class="card bg-base-100 shadow-md rounded-2xl border border-slate-200">
        <div class="card-body">
            <h3 class="font-bold text-slate-800 mb-4">Ganti Password</h3>
            <form action="{{ route('profile.password.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-control mb-4">
                    <label for="password_lama" class="label pb-1">
                        <span class="text-sm font-semibold">Password Lama</span>
                    </label>
                    <input id="password_lama" type="password" name="password_lama" autocomplete="current-password"
                        class="input input-bordered w-full @error('password_lama') input-error @enderror" required>
                    @error('password_lama')
                        <span class="mt-1 text-sm text-red-600">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-control mb-4">
                    <label for="password_baru" class="label pb-1">
                        <span class="text-sm font-semibold">Password Baru</span>
                    </label>
                    <input id="password_baru" type="password" name="password_baru" autocomplete="new-password"
                        class="input input-bordered w-full @error('password_baru') input-error @enderror" required>
                    @error('password_baru')
                        <span class="mt-1 text-sm text-red-600">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-control mb-6">
                    <label for="konfirmasi_password" class="label pb-1">
                        <span class="text-sm font-semibold">Konfirmasi Password Baru</span>
                    </label>
                    <input id="konfirmasi_password" type="password" name="konfirmasi_password" autocomplete="new-password"
                        class="input input-bordered w-full @error('konfirmasi_password') input-error @enderror" required>
                    @error('konfirmasi_password')
                        <span class="mt-1 text-sm text-red-600">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="btn bg-[#2d4499] hover:bg-[#1e2d6b] text-white border-none">
                    Simpan Password
                </button>
            </form>
        </div>
    </div>
</x-layouts.app>
