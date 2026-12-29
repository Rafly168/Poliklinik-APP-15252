<x-layouts.app title="Profile">
    <h2 class="text-2xl font-bold text-slate-800 mb-6">Profile</h2>

    <div class="card bg-base-100 shadow-md rounded-2xl border border-slate-200 max-w-xl mb-6">
        <div class="card-body">
            <h3 class="font-bold text-lg">Edit Profile</h3>
            <p class="text-sm text-slate-500 mb-2">
                {{ ucfirst($user->role) }}@if($user->no_rm) &middot; No. RM: {{ $user->no_rm }}@endif
            </p>
            <form action="{{ route('profile.update') }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                    <input type="text" name="nama" value="{{ old('nama', $user->nama) }}" required
                        class="w-full px-4 py-2 border-2 rounded-lg focus:border-primary focus:outline-none @error('nama', 'profile') border-red-500 @enderror">
                    @error('nama', 'profile')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-slate-700 mb-1">No. KTP <span class="text-red-500">*</span></label>
                    <input type="text" name="no_ktp" value="{{ old('no_ktp', $user->no_ktp) }}" required
                        class="w-full px-4 py-2 border-2 rounded-lg focus:border-primary focus:outline-none @error('no_ktp', 'profile') border-red-500 @enderror">
                    @error('no_ktp', 'profile')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Email <span class="text-red-500">*</span></label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                        class="w-full px-4 py-2 border-2 rounded-lg focus:border-primary focus:outline-none @error('email', 'profile') border-red-500 @enderror">
                    @error('email', 'profile')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-slate-700 mb-1">No. HP <span class="text-red-500">*</span></label>
                    <input type="text" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}" required
                        class="w-full px-4 py-2 border-2 rounded-lg focus:border-primary focus:outline-none @error('no_hp', 'profile') border-red-500 @enderror">
                    @error('no_hp', 'profile')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Alamat <span class="text-red-500">*</span></label>
                    <textarea name="alamat" rows="3" required
                        class="w-full px-4 py-2 border-2 rounded-lg focus:border-primary focus:outline-none @error('alamat', 'profile') border-red-500 @enderror">{{ old('alamat', $user->alamat) }}</textarea>
                    @error('alamat', 'profile')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="inline-flex items-center gap-2 px-4 py-2 bg-primary hover:bg-primary/90 text-white text-xs font-semibold rounded-lg transition"><i class="fas fa-save"></i> Simpan Profile</button>
            </form>
        </div>
    </div>

    <div class="card bg-base-100 shadow-md rounded-2xl border border-slate-200 max-w-xl">
        <div class="card-body">
            <h3 class="font-bold text-lg mb-2">Ganti Password</h3>
            <form action="{{ route('profile.password') }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Password Lama</label>
                    <input type="password" name="password_lama" required
                        class="w-full px-4 py-2 border-2 rounded-lg focus:border-primary focus:outline-none @error('password_lama') border-red-500 @enderror">
                    @error('password_lama')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Password Baru</label>
                    <input type="password" name="password" required
                        class="w-full px-4 py-2 border-2 rounded-lg focus:border-primary focus:outline-none @error('password') border-red-500 @enderror">
                    @error('password')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" required
                        class="w-full px-4 py-2 border-2 rounded-lg focus:border-primary focus:outline-none @error('password_confirmation') border-red-500 @enderror">
                    @error('password_confirmation')
                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="inline-flex items-center gap-2 px-4 py-2 bg-primary hover:bg-primary/90 text-white text-xs font-semibold rounded-lg transition"><i class="fas fa-save"></i> Simpan</button>
            </form>
        </div>
    </div>
</x-layouts.app>
