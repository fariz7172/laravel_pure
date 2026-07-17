@extends('admin')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between mb-8 gap-4">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Histori Kunjungan</h1>
        <p class="text-sm text-gray-500 mt-1">Daftar riwayat kunjungan tamu yang sudah selesai (Check-Out).</p>
    </div>
    <a href="{{ route('visits.index') }}" class="px-5 py-2.5 rounded-xl border border-gray-200 text-gray-600 font-medium hover:bg-gray-50 transition-all flex items-center gap-2 w-fit">
        <i class="fas fa-arrow-left"></i> Kembali ke Tamu Aktif
    </a>
</div>

<div class="bg-primary p-4 rounded-xl shadow-sm border border-gray-100 mb-6">
    <form action="{{ route('visits.history') }}" method="GET" class="flex flex-col sm:flex-row items-end gap-4">
        <div>
            <label class="block text-xs font-semibold text-gray-500 mb-1">Mulai Tanggal</label>
            <input type="date" name="start_date" value="{{ $start_date ?? '' }}" class="px-3 py-2 border rounded-lg focus:outline-none focus:ring-1 focus:ring-secondary text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold text-gray-500 mb-1">Sampai Tanggal</label>
            <input type="date" name="end_date" value="{{ $end_date ?? '' }}" class="px-3 py-2 border rounded-lg focus:outline-none focus:ring-1 focus:ring-secondary text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold text-gray-500 mb-1">Tujuan Kunjungan</label>
            <select name="purpose_id" class="px-3 py-2 border rounded-lg focus:outline-none focus:ring-1 focus:ring-secondary text-sm bg-white">
                <option value="">-- Semua Tujuan --</option>
                @foreach($purposes as $purpose)
                    <option value="{{ $purpose->purpose_id }}" {{ (isset($purpose_id) && $purpose_id == $purpose->purpose_id) ? 'selected' : '' }}>
                        {{ $purpose->purpose_name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <button type="submit" class="bg-secondary text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-800 transition-colors">
                <i class="fas fa-filter mr-1"></i> Filter
            </button>
        </div>
    </form>
</div>

<div class="bg-primary rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="px-6 py-5 border-b border-gray-100 flex flex-col sm:flex-row justify-between sm:items-center gap-4">
        <h2 class="text-lg font-semibold text-gray-800">Log Data Kunjungan</h2>
        
        <!-- Filter / Pencarian Sederhana -->
        <div class="flex items-center gap-3">
            <button class="px-4 py-2 border border-gray-200 text-gray-600 text-sm font-medium rounded-xl hover:bg-gray-50 transition flex items-center gap-2">
                <i class="fas fa-download text-xs"></i> Export Excel
            </button>
        </div>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse whitespace-nowrap">
            <thead>
                <tr class="bg-gray-50/50 text-gray-500 text-xs uppercase tracking-wider border-b border-gray-100">
                    <th class="px-6 py-4 font-semibold">Tamu</th>
                    <th class="px-6 py-4 font-semibold">Tujuan</th>
                    <th class="px-6 py-4 font-semibold">Kartu (Saat Kunjungan)</th>
                    <th class="px-6 py-4 font-semibold">Waktu Masuk</th>
                    <th class="px-6 py-4 font-semibold">Waktu Keluar</th>
                    <th class="px-6 py-4 font-semibold">Status</th>
                </tr>
            </thead>
            <tbody class="text-sm divide-y divide-gray-50">
                @forelse($history as $visit)
                <tr class="hover:bg-gray-50/80 transition-colors">
                    <td class="px-6 py-4">
                        <div class="font-semibold text-gray-800">{{ $visit->visitor->full_name ?? 'Unknown' }}</div>
                        <div class="text-xs text-gray-500">{{ $visit->visitor->identity_type ?? '-' }}: {{ $visit->visitor->identity_no ?? '-' }}</div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="font-medium text-gray-800">{{ $visit->company->company_name ?? '-' }}</div>
                        <div class="text-xs text-gray-500">Host: {{ $visit->host_name ?? '-' }}</div>
                    </td>
                    <td class="px-6 py-4 text-gray-600">
                        {{ $visit->card->card_number ?? 'Tanpa Kartu' }}
                    </td>
                    <td class="px-6 py-4 text-gray-600">
                        {{ \Carbon\Carbon::parse($visit->check_in_time)->format('d M Y, H:i') }}
                    </td>
                    <td class="px-6 py-4 text-gray-600">
                        {{ $visit->check_out_time ? \Carbon\Carbon::parse($visit->check_out_time)->format('d M Y, H:i') : '-' }}
                    </td>
                    <td class="px-6 py-4">
                        @if($visit->status == 'CHECKED_OUT')
                            <span class="inline-flex items-center px-2.5 py-1 text-xs font-semibold text-gray-600 bg-gray-100 rounded-lg border border-gray-200">
                                Selesai
                            </span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-1 text-xs font-semibold text-red-600 bg-red-100 rounded-lg border border-red-200">
                                Dibatalkan
                            </span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center">
                        <div class="text-gray-400 mb-2"><i class="fas fa-history text-4xl"></i></div>
                        <div class="text-gray-500 font-medium">Belum ada riwayat kunjungan.</div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <!-- Pagination -->
    @if($history->hasPages())
    <div class="px-6 py-4 border-t border-gray-100">
        {{ $history->links() }}
    </div>
    @endif
</div>
@endsection
