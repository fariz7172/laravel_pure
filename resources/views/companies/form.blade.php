@extends('admin')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between mb-8 gap-4">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">{{ isset($company) ? 'Edit Perusahaan' : 'Tambah Perusahaan' }}</h1>
        <p class="text-sm text-gray-500 mt-1">Lengkapi form di bawah ini untuk {{ isset($company) ? 'mengubah' : 'menambahkan' }} data master perusahaan.</p>
    </div>
    <a href="{{ route('companies.index') }}" class="px-5 py-2.5 rounded-xl border border-gray-200 text-gray-600 font-medium hover:bg-gray-50 transition-all flex items-center gap-2 w-fit">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="bg-primary rounded-2xl shadow-sm border border-gray-100 p-6 lg:p-8 max-w-3xl">
    <form action="{{ isset($company) ? route('companies.update', $company) : route('companies.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if(isset($company))
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <!-- Kode Perusahaan -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Kode Perusahaan <span class="text-accent">*</span></label>
                <input type="text" name="company_code" value="{{ old('company_code', $company->company_code ?? '') }}" required
                    class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('company_code') ? 'border-accent bg-red-50' : 'border-gray-200' }} focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition-all"
                    placeholder="Contoh: T-001">
                @error('company_code') <p class="text-xs text-accent mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Nama Perusahaan -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Perusahaan <span class="text-accent">*</span></label>
                <input type="text" name="company_name" value="{{ old('company_name', $company->company_name ?? '') }}" required
                    class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('company_name') ? 'border-accent bg-red-50' : 'border-gray-200' }} focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition-all"
                    placeholder="Contoh: PT. Maju Bersama">
                @error('company_name') <p class="text-xs text-accent mt-1">{{ $message }}</p> @enderror
            </div>
            <!-- Email -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Email Perusahaan</label>
                <input type="email" name="email" value="{{ old('email', $company->email ?? '') }}"
                    class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('email') ? 'border-accent bg-red-50' : 'border-gray-200' }} focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition-all"
                    placeholder="info@perusahaan.com">
                @error('email') <p class="text-xs text-accent mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Telepon -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Telepon Perusahaan</label>
                <input type="text" name="phone" value="{{ old('phone', $company->phone ?? '') }}"
                    class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition-all"
                    placeholder="021-xxxxxx">
            </div>

            <!-- Alamat -->
            <div class="md:col-span-2">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Alamat Lengkap</label>
                <textarea name="address" rows="3"
                    class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition-all"
                    placeholder="Alamat perusahaan / tenant">{{ old('address', $company->address ?? '') }}</textarea>
            </div>

            <!-- Website -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Website</label>
                <input type="url" name="website" value="{{ old('website', $company->website ?? '') }}"
                    class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition-all"
                    placeholder="https://www.perusahaan.com">
            </div>

            <!-- Logo -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Logo Perusahaan</label>
                <input type="file" name="logo" accept="image/*"
                    class="w-full px-4 py-2 rounded-xl border {{ $errors->has('logo') ? 'border-accent bg-red-50' : 'border-gray-200' }} focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition-all text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-secondary/10 file:text-secondary hover:file:bg-secondary/20">
                @if(isset($company) && $company->logo)
                    <div class="mt-2 text-sm text-gray-500">Logo saat ini: <a href="{{ asset('storage/' . $company->logo) }}" target="_blank" class="text-secondary underline">Lihat Logo</a></div>
                @endif
                @error('logo') <p class="text-xs text-accent mt-1">{{ $message }}</p> @enderror
            </div>
            
            <!-- PIC Name -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Nama PIC (Opsional)</label>
                <input type="text" name="pic_name" value="{{ old('pic_name', $company->pic_name ?? '') }}"
                    class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition-all"
                    placeholder="Nama penanggung jawab">
            </div>

            <!-- PIC Phone -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">No. Telepon PIC (Opsional)</label>
                <input type="text" name="pic_phone" value="{{ old('pic_phone', $company->pic_phone ?? '') }}"
                    class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition-all"
                    placeholder="08123456789">
            </div>
            
            <!-- Status Aktif -->
            <div class="md:col-span-2 flex items-center mt-2">
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" class="sr-only peer" {{ old('is_active', $company->is_active ?? true) ? 'checked' : '' }}>
                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-secondary/20 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-secondary"></div>
                    <span class="ml-3 text-sm font-medium text-gray-700">Perusahaan Aktif (Dapat dipilih saat tamu check-in)</span>
                </label>
            </div>
        </div>

        <div class="border-t border-gray-100 pt-6 mt-6 flex justify-end">
            <button type="submit" class="bg-secondary hover:bg-blue-800 text-primary px-6 py-3 rounded-xl shadow-lg shadow-blue-900/20 font-medium transition-all w-full sm:w-auto">
                <i class="fas fa-save mr-2"></i> Simpan Data
            </button>
        </div>
    </form>
</div>
@endsection
