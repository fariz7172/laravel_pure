@extends('admin')

@section('content')
<div class="mb-8">
    <div class="flex items-center gap-3 mb-2">
        <a href="{{ route('apis.index') }}" class="text-gray-500 hover:text-gray-700">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h1 class="text-2xl font-bold text-gray-800">Tambah API Baru</h1>
    </div>
    <p class="text-sm text-gray-500 ml-7">Silakan isi formulir di bawah ini untuk menambahkan API.</p>
</div>

<div class="bg-primary rounded-2xl shadow-sm border border-gray-100 overflow-hidden max-w-2xl">
    <form action="{{ route('apis.store') }}" method="POST" class="p-6 md:p-8">
        @csrf
        
        <div class="mb-6">
            <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">Nama / URL API</label>
            <input type="text" name="name" id="name" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition-all" value="{{ old('name') }}" placeholder="Contoh: http://localhost:8000/api/..." required>
            @error('name')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-8">
            <label for="desc" class="block text-sm font-semibold text-gray-700 mb-2">Deskripsi</label>
            <textarea name="desc" id="desc" rows="3" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition-all" placeholder="Penjelasan singkat mengenai API ini...">{{ old('desc') }}</textarea>
            @error('desc')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex justify-end gap-3 pt-4 border-t border-gray-100">
            <a href="{{ route('apis.index') }}" class="px-5 py-2.5 rounded-xl border border-gray-200 text-gray-600 font-medium hover:bg-gray-50 transition-colors">
                Batal
            </a>
            <button type="submit" class="bg-secondary hover:bg-blue-800 text-primary px-5 py-2.5 rounded-xl shadow-lg shadow-blue-900/20 font-medium transition-colors">
                Simpan API
            </button>
        </div>
    </form>
</div>
@endsection
