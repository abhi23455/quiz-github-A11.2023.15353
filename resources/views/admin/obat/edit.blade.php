<x-layouts.app title="Edit Obat">

    {{-- Header --}}
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('obat.index') }}"
            class="flex items-center justify-center w-9 h-9 rounded-lg bg-slate-100 text-slate-500 hover:bg-slate-200 transition">
            <i class="fas fa-arrow-left text-xs"></i>
        </a>
        <h2 class="text-xl font-bold text-slate-800">
            Edit Obat
        </h2>
    </div>

    {{-- Card --}}
    <div class="card bg-base-100 shadow-md rounded-2xl border border-slate-200">
        <div class="card-body p-7">

            <form action="{{ route('obat.update', $obat->id) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- Nama Obat --}}
                <div class="form-control mb-5">
                    <label class="label pb-1">
                        <span class="text-sm font-semibold text-gray-700">
                            Nama Obat <span class="text-red-500">*</span>
                        </span>
                    </label>
                    <input type="text" name="nama_obat" value="{{ old('nama_obat', $obat->nama_obat) }}"
                        placeholder="Masukkan nama obat..."
                        class="input input-bordered w-full rounded-lg text-sm @error('nama_obat') input-error @enderror"
                        required>
                    @error('nama_obat')
                    <label class="label pt-1">
                        <span class="label-text-alt text-red-500">{{ $message }}</span>
                    </label>
                    @enderror
                </div>

                {{-- Kemasan --}}
                <div class="form-control mb-5">
                    <label class="label pb-1">
                        <span class="text-sm font-semibold text-gray-700">
                            Kemasan <span class="text-red-500">*</span>
                        </span>
                    </label>
                    <input type="text" name="kemasan" value="{{ old('kemasan', $obat->kemasan) }}"
                        placeholder="Contoh: Tablet, Botol 60ml, dll..."
                        class="input input-bordered w-full rounded-lg text-sm @error('kemasan') input-error @enderror"
                        required>
                    @error('kemasan')
                    <label class="label pt-1">
                        <span class="label-text-alt text-red-500">{{ $message }}</span>
                    </label>
                    @enderror
                </div>

                <div class="form-control mb-5">
                    <label class="label pb-1">
                        <span class="text-sm font-semibold text-gray-700">Stok <span class="text-red-500">*</span></span>
                    </label>
                    <input type="number" name="stok" value="{{ old('stok', $obat->stok) }}" min="0" max="4294967295"
                        class="input input-bordered w-full rounded-lg text-sm @error('stok') input-error @enderror" required>
                    @error('stok')
                    <label class="label pt-1"><span class="label-text-alt text-red-500">{{ $message }}</span></label>
                    @enderror
                </div>

                {{-- Harga --}}
                <div class="form-control mb-6">
                    <label class="label pb-1">
                        <span class="text-sm font-semibold text-gray-700">
                            Harga <span class="text-red-500">*</span>
                        </span>
                    </label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-sm">Rp</span>
                        <input type="number" name="harga" value="{{ old('harga', $obat->harga) }}" min="0" max="2147483647"
                            placeholder="0"
                            class="input input-bordered w-full pl-11 rounded-lg text-sm @error('harga') input-error @enderror"
                            required>
                    </div>
                    @error('harga')
                    <label class="label pt-1">
                        <span class="label-text-alt text-red-500">{{ $message }}</span>
                    </label>
                    @enderror
                </div>

                {{-- Buttons --}}
                <div class="flex gap-3">
                    <button type="submit"
                        class="flex items-center gap-2 px-6 py-2.5 bg-[#2d4499] hover:bg-[#1e2d6b] text-white rounded-lg text-sm font-semibold transition">
                        <i class="fas fa-save"></i>
                        Simpan Perubahan
                    </button>

                    <a href="{{ route('obat.index') }}"
                        class="flex items-center gap-2 px-6 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-500 rounded-lg text-sm font-semibold transition">
                        Batal
                    </a>
                </div>

            </form>
        </div>
    </div>

</x-layouts.app>
