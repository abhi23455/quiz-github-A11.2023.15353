<x-layouts.app title="Ganti Password">
    <div class="mx-auto max-w-2xl">
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-slate-800">Ganti Password</h2>
            <p class="mt-1 text-sm text-slate-500">Gunakan password lama untuk mengatur password baru.</p>
        </div>

        <div class="card border border-slate-200 bg-base-100 shadow-sm">
            <div class="card-body">
                <form action="{{ route('password.update') }}" method="POST" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="current_password" class="mb-1 block text-sm font-semibold">Password Lama</label>
                        <input id="current_password" name="current_password" type="password" required
                            autocomplete="current-password"
                            class="input input-bordered w-full @error('current_password') input-error @enderror">
                        @error('current_password')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="mb-1 block text-sm font-semibold">Password Baru</label>
                        <input id="password" name="password" type="password" required minlength="8"
                            autocomplete="new-password"
                            class="input input-bordered w-full @error('password') input-error @enderror">
                        @error('password')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="mb-1 block text-sm font-semibold">Konfirmasi Password Baru</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" required
                            autocomplete="new-password" class="input input-bordered w-full">
                    </div>

                    <button type="submit"
                        class="btn border-none bg-[#2d4499] text-white hover:bg-[#1e2d6b]">
                        <i class="fas fa-key"></i>
                        Simpan Password
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-layouts.app>
