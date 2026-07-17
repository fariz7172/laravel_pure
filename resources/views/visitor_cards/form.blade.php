@extends('admin')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between mb-8 gap-4">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">{{ isset($visitorCard) ? 'Edit Kartu' : 'Tambah Kartu' }}</h1>
        <p class="text-sm text-gray-500 mt-1">Lengkapi form di bawah ini.</p>
    </div>
    <a href="{{ route('visitor_cards.index') }}" class="px-5 py-2.5 rounded-xl border border-gray-200 text-gray-600 font-medium hover:bg-gray-50 transition-all flex items-center gap-2 w-fit">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="bg-primary rounded-2xl shadow-sm border border-gray-100 p-6 lg:p-8 max-w-2xl">
    <form action="{{ isset($visitorCard) ? route('visitor_cards.update', $visitorCard) : route('visitor_cards.store') }}" method="POST">
        @csrf
        @if(isset($visitorCard))
            @method('PUT')
        @endif

        <div class="space-y-6">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Nomor Kartu (Visual) <span class="text-accent">*</span></label>
                <input type="text" name="card_number" value="{{ old('card_number', $visitorCard->card_number ?? '') }}" required
                    class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('card_number') ? 'border-accent bg-red-50' : 'border-gray-200' }} focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition-all"
                    placeholder="Contoh: V-001">
                @error('card_number') <p class="text-xs text-accent mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Kode RFID (Opsional)</label>
                <input type="text" name="rfid_code" value="{{ old('rfid_code', $visitorCard->rfid_code ?? '') }}"
                    class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition-all"
                    placeholder="Tap kartu ke reader...">
            </div>
            
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Status Kartu <span class="text-accent">*</span></label>
                <select name="status" required class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition-all">
                    <option value="AVAILABLE" {{ old('status', $visitorCard->status ?? '') == 'AVAILABLE' ? 'selected' : '' }}>Tersedia (Bisa Dipinjam)</option>
                    <option value="IN_USE" {{ old('status', $visitorCard->status ?? '') == 'IN_USE' ? 'selected' : '' }}>Sedang Digunakan</option>
                    <option value="LOST" {{ old('status', $visitorCard->status ?? '') == 'LOST' ? 'selected' : '' }}>Hilang / Rusak</option>
                </select>
                @error('status') <p class="text-xs text-accent mt-1">{{ $message }}</p> @enderror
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
