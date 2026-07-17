@extends('admin')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between mb-8 gap-4">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">{{ $blacklist->exists ? 'Edit Blacklist' : 'Tambah Blacklist' }}</h1>
        <p class="text-sm text-gray-500 mt-1">Blokir orang dari area gedung berdasarkan identitas mereka.</p>
    </div>
    <a href="{{ route('blacklists.index') }}" class="px-5 py-2.5 rounded-xl border border-gray-200 text-gray-600 font-medium hover:bg-gray-50 transition-all flex items-center gap-2 w-fit">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

@if(session('error'))
<div class="mb-6 px-4 py-3 bg-red-50 text-red-700 rounded-xl border border-red-200 flex items-center gap-3">
    <i class="fas fa-exclamation-circle"></i>
    <span>{{ session('error') }}</span>
</div>
@endif

<div class="bg-primary rounded-2xl shadow-sm border border-gray-100 overflow-hidden max-w-3xl">
    <form action="{{ $blacklist->exists ? route('blacklists.update', $blacklist->blacklist_id) : route('blacklists.store') }}" method="POST" class="p-6 sm:p-8 space-y-6">
        @csrf
        @if($blacklist->exists)
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
            <div class="sm:col-span-1">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Tipe Identitas <span class="text-accent">*</span></label>
                <select name="identity_type" id="identity_type" required class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition-all">
                    <option value="KTP" {{ old('identity_type', $blacklist->identity_type) == 'KTP' ? 'selected' : '' }}>KTP</option>
                    <option value="SIM" {{ old('identity_type', $blacklist->identity_type) == 'SIM' ? 'selected' : '' }}>SIM</option>
                    <option value="PASSPORT" {{ old('identity_type', $blacklist->identity_type) == 'PASSPORT' ? 'selected' : '' }}>PASSPORT</option>
                    <option value="OTHER" {{ old('identity_type', $blacklist->identity_type) == 'OTHER' ? 'selected' : '' }}>LAINNYA</option>
                </select>
                @error('identity_type') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            
            <div class="sm:col-span-2">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Nomor Identitas (NIK/Dll) <span class="text-accent">*</span></label>
                <input type="text" name="identity_no" id="identity_no" value="{{ old('identity_no', $blacklist->identity_no) }}" required
                    class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition-all"
                    placeholder="Contoh: 3201...">
                <div id="search_indicator" class="hidden mt-1 text-xs text-blue-600 font-semibold"><i class="fas fa-spinner fa-spin"></i> Mencari data...</div>
                <div id="search_msg" class="mt-1 text-xs"></div>
                @error('identity_no') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Orang (Opsional)</label>
            <input type="text" name="visitor_name" id="visitor_name" value="{{ old('visitor_name', $blacklist->visitor_name) }}"
                class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition-all"
                placeholder="Nama jika diketahui">
            @error('visitor_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Alasan Blacklist <span class="text-accent">*</span></label>
            <textarea name="reason" rows="3" required
                class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition-all"
                placeholder="Deskripsikan alasan pemblokiran...">{{ old('reason', $blacklist->reason) }}</textarea>
            @error('reason') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Tanggal Mulai (Opsional)</label>
                <input type="date" name="start_date" value="{{ old('start_date', $blacklist->start_date ? $blacklist->start_date->format('Y-m-d') : '') }}"
                    class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition-all">
                @error('start_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Tanggal Berakhir (Opsional)</label>
                <input type="date" name="end_date" value="{{ old('end_date', $blacklist->end_date ? $blacklist->end_date->format('Y-m-d') : '') }}"
                    class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition-all">
                <p class="text-xs text-gray-500 mt-1">Kosongkan jika blokir permanen.</p>
                @error('end_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>
        
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Catatan Tambahan / Remarks (Opsional)</label>
            <textarea name="remarks" rows="2"
                class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition-all">{{ old('remarks', $blacklist->remarks) }}</textarea>
        </div>

        <div class="pt-4 border-t border-gray-100 flex items-center justify-between">
            <label class="flex items-center gap-3 cursor-pointer">
                <div class="relative">
                    <input type="checkbox" name="is_active" value="1" class="sr-only peer" {{ old('is_active', $blacklist->exists ? $blacklist->is_active : true) ? 'checked' : '' }}>
                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-red-500"></div>
                </div>
                <span class="text-sm font-semibold text-gray-700">Status Blacklist Aktif</span>
            </label>
            
            <button type="submit" class="px-6 py-2.5 bg-secondary text-primary font-semibold rounded-xl shadow-md hover:bg-blue-800 transition-all flex items-center gap-2">
                <i class="fas fa-save"></i> Simpan Data
            </button>
        </div>
    </form>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const identityInput = document.getElementById('identity_no');
        const typeSelect = document.getElementById('identity_type');
        const nameInput = document.getElementById('visitor_name');
        const indicator = document.getElementById('search_indicator');
        const msg = document.getElementById('search_msg');
        
        let timeout = null;

        identityInput.addEventListener('keyup', function() {
            clearTimeout(timeout);
            const val = this.value.trim();
            
            if (val.length < 3) {
                msg.innerHTML = '';
                return;
            }

            indicator.classList.remove('hidden');
            msg.innerHTML = '';
            
            timeout = setTimeout(() => {
                fetch(`{{ route('visitors.search') }}?identity_no=${val}`)
                    .then(response => response.json())
                    .then(data => {
                        indicator.classList.add('hidden');
                        
                        if (data.found) {
                            nameInput.value = data.data.full_name || '';
                            if (data.data.identity_type) {
                                typeSelect.value = data.data.identity_type;
                            }
                            msg.innerHTML = '<span class="text-green-600 font-semibold"><i class="fas fa-check"></i> Data tamu ditemukan! Nama diisi otomatis.</span>';
                        } else {
                            msg.innerHTML = '<span class="text-secondary"><i class="fas fa-info-circle"></i> NIK tidak ditemukan di data tamu (Orang Baru).</span>';
                        }
                    })
                    .catch(err => {
                        indicator.classList.add('hidden');
                        console.error(err);
                    });
            }, 500); // 500ms debounce
        });
    });
</script>
@endsection
