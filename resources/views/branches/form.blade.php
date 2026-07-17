@extends('admin')

@section('content')
<div class="flex items-center mb-8 gap-4">
    <a href="{{ route('branches.index') }}" class="w-10 h-10 bg-white border border-gray-200 rounded-xl flex items-center justify-center text-gray-500 hover:text-secondary hover:border-secondary transition-colors">
        <i class="fas fa-arrow-left"></i>
    </a>
    <div>
        <h1 class="text-2xl font-bold text-gray-800">{{ isset($branch) ? 'Edit Branch' : 'Tambah Branch' }}</h1>
        <p class="text-sm text-gray-500 mt-1">Formulir untuk {{ isset($branch) ? 'memperbarui' : 'menambahkan' }} data branch.</p>
    </div>
</div>

<div class="bg-primary rounded-2xl shadow-sm border border-gray-100 overflow-hidden max-w-2xl">
    <div class="p-6 sm:p-8">
        <form action="{{ isset($branch) ? route('branches.update', $branch) : route('branches.store') }}" method="POST">
            @csrf
            @if(isset($branch))
                @method('PUT')
            @endif

            <div class="space-y-6">
                <!-- Nomor/Kode -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Nomor/Kode Branch <span class="text-red-500">*</span></label>
                    <input type="text" name="number" value="{{ old('number', $branch->number ?? '') }}" required
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition-all @error('number') border-red-500 ring-red-500/20 @enderror"
                        placeholder="Contoh: JKT-01">
                    @error('number')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Nama Branch -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Branch <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $branch->name ?? '') }}" required
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition-all @error('name') border-red-500 ring-red-500/20 @enderror"
                        placeholder="Contoh: Cabang Jakarta Pusat">
                    @error('name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Deskripsi -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Deskripsi</label>
                    <textarea name="description" rows="3"
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition-all"
                        placeholder="Opsional, keterangan tentang branch ini">{{ old('description', $branch->description ?? '') }}</textarea>
                    @error('description')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <!-- Submit Button -->
            <div class="mt-8 pt-6 border-t border-gray-100 flex justify-end">
                <button type="submit" class="bg-secondary hover:bg-blue-800 text-primary px-8 py-3 rounded-xl shadow-lg shadow-blue-900/20 font-semibold transition-all">
                    {{ isset($branch) ? 'Simpan Perubahan' : 'Simpan Data' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
