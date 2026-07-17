@extends('admin')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between mb-8 gap-4">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Daftar Blacklist</h1>
        <p class="text-sm text-gray-500 mt-1">Kelola data tamu yang dilarang memasuki area gedung.</p>
    </div>
    <a href="{{ route('blacklists.create') }}" class="px-5 py-2.5 bg-accent text-white rounded-xl font-medium hover:bg-red-600 transition-all shadow-lg shadow-red-500/30 flex items-center gap-2 w-fit">
        <i class="fas fa-ban"></i> Tambah Blacklist
    </a>
</div>

@if(session('success'))
<div class="mb-6 px-4 py-3 bg-green-50 text-green-700 rounded-xl border border-green-200 flex items-center gap-3">
    <i class="fas fa-check-circle"></i>
    <span>{{ session('success') }}</span>
</div>
@endif

<div class="bg-primary rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse whitespace-nowrap">
            <thead>
                <tr class="bg-gray-50/50 text-gray-500 text-xs uppercase tracking-wider border-b border-gray-100">
                    <th class="px-6 py-4 font-semibold">Identitas</th>
                    <th class="px-6 py-4 font-semibold">Nama</th>
                    <th class="px-6 py-4 font-semibold">Alasan</th>
                    <th class="px-6 py-4 font-semibold">Masa Berlaku</th>
                    <th class="px-6 py-4 font-semibold text-center">Status</th>
                    <th class="px-6 py-4 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-sm divide-y divide-gray-50">
                @forelse($blacklists as $b)
                <tr class="hover:bg-gray-50/80 transition-colors">
                    <td class="px-6 py-4">
                        <div class="font-semibold text-gray-800">{{ $b->identity_no }}</div>
                        <div class="text-xs text-gray-500">{{ $b->identity_type }}</div>
                    </td>
                    <td class="px-6 py-4 text-gray-700 font-medium">
                        {{ $b->visitor_name ?? '-' }}
                    </td>
                    <td class="px-6 py-4 text-gray-600 max-w-xs truncate" title="{{ $b->reason }}">
                        {{ Str::limit($b->reason, 40) }}
                    </td>
                    <td class="px-6 py-4 text-gray-600">
                        @if($b->start_date && $b->end_date)
                            {{ $b->start_date->format('d M Y') }} - {{ $b->end_date->format('d M Y') }}
                        @elseif($b->start_date)
                            Sejak {{ $b->start_date->format('d M Y') }}
                        @elseif($b->end_date)
                            Hingga {{ $b->end_date->format('d M Y') }}
                        @else
                            <span class="text-accent font-semibold">Permanen</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-center">
                        @if($b->is_active)
                            <span class="inline-flex items-center px-2.5 py-1 text-xs font-semibold text-red-600 bg-red-50 rounded-lg border border-red-200">
                                Aktif (Diblokir)
                            </span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-1 text-xs font-semibold text-gray-600 bg-gray-100 rounded-lg border border-gray-200">
                                Nonaktif
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('blacklists.edit', $b->blacklist_id) }}" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('blacklists.destroy', $b->blacklist_id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data blacklist ini secara permanen?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 text-red-500 hover:bg-red-50 rounded-lg transition-colors" title="Hapus">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center">
                        <div class="text-gray-400 mb-2"><i class="fas fa-user-shield text-4xl"></i></div>
                        <div class="text-gray-500 font-medium">Tidak ada data blacklist.</div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($blacklists->hasPages())
    <div class="px-6 py-4 border-t border-gray-100">
        {{ $blacklists->links() }}
    </div>
    @endif
</div>
@endsection
