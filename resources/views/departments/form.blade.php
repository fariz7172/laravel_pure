@extends('admin')

@section('content')
<div class="flex items-center mb-8 gap-4">
    <a href="{{ route('departments.index') }}" class="w-10 h-10 bg-white border border-gray-200 rounded-xl flex items-center justify-center text-gray-500 hover:text-secondary hover:border-secondary transition-colors">
        <i class="fas fa-arrow-left"></i>
    </a>
    <div>
        <h1 class="text-2xl font-bold text-gray-800">{{ isset($department) ? 'Edit Departemen' : 'Tambah Departemen' }}</h1>
        <p class="text-sm text-gray-500 mt-1">Formulir untuk {{ isset($department) ? 'memperbarui' : 'menambahkan' }} data departemen.</p>
    </div>
</div>

<div class="bg-primary rounded-2xl shadow-sm border border-gray-100 overflow-hidden max-w-2xl">
    <div class="p-6 sm:p-8">
        <form action="{{ isset($department) ? route('departments.update', $department) : route('departments.store') }}" method="POST">
            @csrf
            @if(isset($department))
                @method('PUT')
            @endif

            <div class="space-y-6">
                <!-- Nomor/Kode -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Nomor/Kode Departemen <span class="text-red-500">*</span></label>
                    <input type="text" name="number" value="{{ old('number', $department->number ?? '') }}" required
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition-all @error('number') border-red-500 ring-red-500/20 @enderror"
                        placeholder="Contoh: IT-001">
                    @error('number')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Nama Departemen -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Departemen <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $department->name ?? '') }}" required
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition-all @error('name') border-red-500 ring-red-500/20 @enderror"
                        placeholder="Contoh: Information Technology">
                    @error('name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Deskripsi -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Deskripsi</label>
                    <textarea name="description" rows="3"
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition-all"
                        placeholder="Opsional, keterangan tentang departemen ini">{{ old('description', $department->description ?? '') }}</textarea>
                    @error('description')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <!-- Submit Button -->
            <div class="mt-8 pt-6 border-t border-gray-100 flex justify-end">
                <button type="submit" class="bg-secondary hover:bg-blue-800 text-primary px-8 py-3 rounded-xl shadow-lg shadow-blue-900/20 font-semibold transition-all">
                    {{ isset($department) ? 'Simpan Perubahan' : 'Simpan Data' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
