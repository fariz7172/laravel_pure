@extends('admin')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between mb-8 gap-4">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">{{ isset($purpose) ? 'Edit Tujuan' : 'Tambah Tujuan' }}</h1>
        <p class="text-sm text-gray-500 mt-1">Lengkapi form di bawah ini.</p>
    </div>
    <a href="{{ route('purposes.index') }}" class="px-5 py-2.5 rounded-xl border border-gray-200 text-gray-600 font-medium hover:bg-gray-50 transition-all flex items-center gap-2 w-fit">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="bg-primary rounded-2xl shadow-sm border border-gray-100 p-6 lg:p-8 max-w-2xl">
    <form action="{{ isset($purpose) ? route('purposes.update', $purpose) : route('purposes.store') }}" method="POST">
        @csrf
        @if(isset($purpose))
            @method('PUT')
        @endif

        <div class="space-y-6">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Tujuan Kunjungan <span class="text-accent">*</span></label>
                <input type="text" name="purpose_name" value="{{ old('purpose_name', $purpose->purpose_name ?? '') }}" required
                    class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('purpose_name') ? 'border-accent bg-red-50' : 'border-gray-200' }} focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition-all"
                    placeholder="Contoh: Meeting, Interview">
                @error('purpose_name') <p class="text-xs text-accent mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Deskripsi (Opsional)</label>
                <textarea name="description" rows="3"
                    class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition-all">{{ old('description', $purpose->description ?? '') }}</textarea>
            </div>
            
            <div class="flex items-center mt-2">
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" class="sr-only peer" {{ old('is_active', $purpose->is_active ?? true) ? 'checked' : '' }}>
                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-secondary/20 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-secondary"></div>
                    <span class="ml-3 text-sm font-medium text-gray-700">Aktif</span>
                </label>
            </div>
        </div>

        <div class="border-t border-gray-100 pt-6 mt-6 flex justify-end">
            <button type="submit" class="bg-secondary hover:bg-blue-800 text-primary px-6 py-3 rounded-xl shadow-lg shadow-blue-900/20 font-medium transition-all w-full sm:w-auto">
                <i class="fas fa-save mr-2"></i> Simpan
            </button>
        </div>
    </form>
</div>
@endsection
