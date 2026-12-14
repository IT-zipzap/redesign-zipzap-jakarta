@extends('components.layouts.admin')

@section('title', 'Edit User')
@section('header', 'Edit User')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-2 text-sm font-bold text-slate-400 hover:text-zipzap-red transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali ke Daftar User
        </a>
    </div>

    <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="p-8 border-b border-slate-100 bg-slate-50/50">
            <h3 class="text-xl font-bold text-slate-800">Edit Akun Admin</h3>
            <p class="text-sm text-slate-500">Perbarui informasi profil atau ubah password untuk user <strong>{{ $user->name }}</strong>.</p>
        </div>

        <form action="{{ route('admin.users.update', $user) }}" method="POST" class="p-8 space-y-6">
            @csrf
            @method('PUT')

            <!-- Name -->
            <div class="space-y-2">
                <label for="name" class="text-xs font-black text-slate-400 uppercase tracking-widest px-1">Nama Lengkap</label>
                <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required
                    class="w-full px-5 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-red-500/10 focus:border-zipzap-red outline-none transition-all placeholder:text-slate-400 font-medium"
                    placeholder="Masukkan nama lengkap...">
                @error('name') <p class="text-xs text-red-500 font-bold px-1">{{ $message }}</p> @enderror
            </div>

            <!-- Email -->
            <div class="space-y-2">
                <label for="email" class="text-xs font-black text-slate-400 uppercase tracking-widest px-1">Alamat Email</label>
                <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required
                    class="w-full px-5 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-red-500/10 focus:border-zipzap-red outline-none transition-all placeholder:text-slate-400 font-medium"
                    placeholder="nama@email.com">
                @error('email') <p class="text-xs text-red-500 font-bold px-1">{{ $message }}</p> @enderror
            </div>

            <!-- Role -->
            <div class="space-y-4 text-left">
                <label class="text-xs font-black text-slate-400 uppercase tracking-widest px-1">Role / Hak Akses</label>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <label class="relative flex items-center gap-3 p-4 bg-slate-50 border border-slate-200 rounded-2xl cursor-pointer hover:bg-white hover:border-zipzap-red transition-all group has-[:checked]:border-zipzap-red has-[:checked]:bg-white has-[:checked]:ring-4 has-[:checked]:ring-red-500/10">
                        <input type="radio" name="role" value="admin" class="w-5 h-5 text-zipzap-red border-slate-300 focus:ring-zipzap-red outline-none" {{ old('role', $user->role) == 'admin' ? 'checked' : '' }}>
                        <div class="flex flex-col">
                            <span class="text-sm font-bold text-slate-700 group-hover:text-zipzap-red">Super Admin</span>
                            <span class="text-[10px] text-slate-400">Akses penuh semua fitur.</span>
                        </div>
                    </label>
                    <label class="relative flex items-center gap-3 p-4 bg-slate-50 border border-slate-200 rounded-2xl cursor-pointer hover:bg-white hover:border-zipzap-red transition-all group has-[:checked]:border-zipzap-red has-[:checked]:bg-white has-[:checked]:ring-4 has-[:checked]:ring-red-500/10">
                        <input type="radio" name="role" value="editor" class="w-5 h-5 text-zipzap-red border-slate-300 focus:ring-zipzap-red outline-none" {{ old('role', $user->role) == 'editor' ? 'checked' : '' }}>
                        <div class="flex flex-col">
                            <span class="text-sm font-bold text-slate-700 group-hover:text-zipzap-red">SEO Writer</span>
                            <span class="text-[10px] text-slate-400">Akses Halaman Blog.</span>
                        </div>
                    </label>
                    <label class="relative flex items-center gap-3 p-4 bg-slate-50 border border-slate-200 rounded-2xl cursor-pointer hover:bg-white hover:border-zipzap-red transition-all group has-[:checked]:border-zipzap-red has-[:checked]:bg-white has-[:checked]:ring-4 has-[:checked]:ring-red-500/10">
                        <input type="radio" name="role" value="admin_sales" class="w-5 h-5 text-zipzap-red border-slate-300 focus:ring-zipzap-red outline-none" {{ old('role', $user->role) == 'admin_sales' ? 'checked' : '' }}>
                        <div class="flex flex-col">
                            <span class="text-sm font-bold text-slate-700 group-hover:text-zipzap-red">Admin Sales</span>
                            <span class="text-[10px] text-slate-400">Akses Data Leads.</span>
                        </div>
                    </label>
                    <label class="relative flex items-center gap-3 p-4 bg-slate-50 border border-slate-200 rounded-2xl cursor-pointer hover:bg-white hover:border-zipzap-red transition-all group has-[:checked]:border-zipzap-red has-[:checked]:bg-white has-[:checked]:ring-4 has-[:checked]:ring-red-500/10">
                        <input type="radio" name="role" value="hr" class="w-5 h-5 text-zipzap-red border-slate-300 focus:ring-zipzap-red outline-none" {{ old('role', $user->role) == 'hr' ? 'checked' : '' }}>
                        <div class="flex flex-col">
                            <span class="text-sm font-bold text-slate-700 group-hover:text-zipzap-red">HRD</span>
                            <span class="text-[10px] text-slate-400">Akses Halaman Karir.</span>
                        </div>
                    </label>
                </div>
                @error('role') <p class="text-xs text-red-500 font-bold px-1">{{ $message }}</p> @enderror
            </div>

            <div class="p-5 bg-yellow-50/50 border border-yellow-100 rounded-2xl space-y-4">
                <div class="flex items-center gap-2 text-yellow-700">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span class="text-sm font-bold">Ubah Password</span>
                </div>
                <p class="text-xs text-slate-500 leading-relaxed">Kosongkan jika tidak ingin mengubah password.</p>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-2">
                    <!-- Password -->
                    <div class="space-y-2">
                        <label for="password" class="text-xs font-black text-slate-400 uppercase tracking-widest px-1">Password Baru</label>
                        <input type="password" name="password" id="password"
                            class="w-full px-5 py-3.5 bg-white border border-slate-200 rounded-2xl focus:ring-4 focus:ring-red-500/10 focus:border-zipzap-red outline-none transition-all placeholder:text-slate-400 font-medium"
                            placeholder="••••••••">
                        @error('password') <p class="text-xs text-red-500 font-bold px-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Confirm Password -->
                    <div class="space-y-2">
                        <label for="password_confirmation" class="text-xs font-black text-slate-400 uppercase tracking-widest px-1">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" id="password_confirmation"
                            class="w-full px-5 py-3.5 bg-white border border-slate-200 rounded-2xl focus:ring-4 focus:ring-red-500/10 focus:border-zipzap-red outline-none transition-all placeholder:text-slate-400 font-medium"
                            placeholder="••••••••">
                    </div>
                </div>
            </div>

            <div class="pt-4">
                <button type="submit" class="w-full py-4 bg-zipzap-red text-white rounded-2xl font-black text-sm uppercase tracking-widest shadow-lg shadow-red-500/20 hover:scale-[1.02] active:scale-95 transition-all outline-none">
                    Perbarui User
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
