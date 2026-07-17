@extends('admin')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between mb-8 gap-4">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Tamu Aktif (Belum Check-Out)</h1>
        <p class="text-sm text-gray-500 mt-1">Daftar pengunjung yang saat ini masih berada di dalam gedung.</p>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('visits.history') }}" class="px-5 py-2.5 rounded-xl border border-gray-200 text-gray-600 font-medium hover:bg-gray-50 transition-all flex items-center gap-2">
            <i class="fas fa-history"></i> Histori Kunjungan
        </a>
        <a href="{{ route('visits.create') }}" class="bg-secondary hover:bg-blue-800 text-primary px-5 py-2.5 rounded-xl shadow-lg shadow-blue-900/20 font-medium transition-all flex items-center gap-2">
            <i class="fas fa-sign-in-alt"></i> Check-In Tamu Baru
        </a>
    </div>
</div>

<div class="bg-primary p-4 rounded-xl shadow-sm border border-gray-100 mb-6">
    <form action="{{ route('visits.index') }}" method="GET" class="flex flex-col sm:flex-row items-end gap-4">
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

@if(session('success'))
<div class="mb-6 px-4 py-3 bg-green-50 text-green-700 rounded-xl border border-green-200 flex items-center gap-3">
    <i class="fas fa-check-circle"></i>
    <span>{{ session('success') }}</span>
</div>
@endif
@if(session('error'))
<div class="mb-6 px-4 py-3 bg-red-50 text-red-700 rounded-xl border border-red-200 flex items-center gap-3">
    <i class="fas fa-exclamation-circle"></i>
    <span>{{ session('error') }}</span>
</div>
@endif

<div class="bg-primary rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse whitespace-nowrap">
            <thead>
                <tr class="bg-gray-50/50 text-gray-500 text-xs uppercase tracking-wider border-b border-gray-100">
                    <th class="px-6 py-4 font-semibold">Tamu</th>
                    <th class="px-6 py-4 font-semibold">Tujuan Perusahaan</th>
                    <th class="px-6 py-4 font-semibold">Kartu</th>
                    <th class="px-6 py-4 font-semibold">Waktu Masuk</th>
                    <th class="px-6 py-4 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-sm divide-y divide-gray-50">
                @forelse($activeVisits as $visit)
                <tr class="hover:bg-gray-50/80 transition-colors">
                    <td class="px-6 py-4">
                        <div class="font-semibold text-gray-800">{{ $visit->visitor->full_name }}</div>
                        <div class="text-xs text-gray-500">{{ $visit->visitor->identity_type }}: {{ $visit->visitor->identity_no }}</div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="font-medium text-gray-800">{{ $visit->company->company_name }}</div>
                        <div class="text-xs text-gray-500">Host: {{ $visit->host_name ?? '-' }} ({{ $visit->purpose->purpose_name ?? '-' }})</div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="inline-flex items-center px-2.5 py-1 text-xs font-semibold text-secondary bg-secondary/10 rounded-lg border border-secondary/20">
                            <i class="fas fa-id-card mr-1.5"></i> {{ $visit->card->card_number ?? '-' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-gray-600">
                        {{ \Carbon\Carbon::parse($visit->check_in_time)->format('d M Y, H:i') }}
                    </td>
                    <td class="px-6 py-4 text-right">
                        <form action="{{ route('visits.checkout', $visit) }}" method="POST" onsubmit="return confirm('Proses Check-Out untuk tamu {{ $visit->visitor->full_name }} dan kembalikan kartu {{ $visit->card->card_number ?? '' }}?');">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="bg-accent hover:bg-red-700 text-white px-4 py-2 rounded-xl text-sm font-medium transition-colors shadow-sm">
                                Check-Out
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center">
                        <div class="text-gray-400 mb-2"><i class="fas fa-clipboard-check text-4xl"></i></div>
                        <div class="text-gray-500 font-medium">Tidak ada tamu yang sedang berkunjung.</div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
