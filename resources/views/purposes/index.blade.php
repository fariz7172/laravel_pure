@extends('admin')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between mb-8 gap-4">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Master Tujuan (Purpose)</h1>
        <p class="text-sm text-gray-500 mt-1">Kelola daftar alasan/tujuan kunjungan tamu.</p>
    </div>
    <a href="{{ route('purposes.create') }}" class="bg-secondary hover:bg-blue-800 text-primary px-5 py-2.5 rounded-xl shadow-lg shadow-blue-900/20 font-medium transition-all flex items-center gap-2 w-fit">
        <i class="fas fa-plus"></i> Tambah Tujuan
    </a>
</div>

@if(session('success'))
<div class="mb-6 px-4 py-3 bg-green-50 text-green-700 rounded-xl border border-green-200 flex items-center gap-3">
    <i class="fas fa-check-circle"></i>
    <span>{{ session('success') }}</span>
</div>
@endif

<div class="bg-primary rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="px-6 py-5 border-b border-gray-100 flex flex-col sm:flex-row justify-between sm:items-center gap-4">
        <h2 class="text-lg font-semibold text-gray-800">Daftar Tujuan Kunjungan</h2>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse whitespace-nowrap">
            <thead>
                <tr class="bg-gray-50/50 text-gray-500 text-xs uppercase tracking-wider border-b border-gray-100">
                    <th class="px-6 py-4 font-semibold">Tujuan</th>
                    <th class="px-6 py-4 font-semibold">Deskripsi</th>
                    <th class="px-6 py-4 font-semibold">Status</th>
                    <th class="px-6 py-4 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-sm divide-y divide-gray-50">
                @forelse($purposes as $purpose)
                <tr class="hover:bg-gray-50/80 transition-colors group">
                    <td class="px-6 py-4 font-semibold text-gray-800">{{ $purpose->purpose_name }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ $purpose->description ?? '-' }}</td>
                    <td class="px-6 py-4">
                        @if($purpose->is_active)
                            <span class="inline-flex items-center px-2.5 py-1 text-xs font-semibold text-secondary bg-secondary/10 rounded-lg">Aktif</span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-1 text-xs font-semibold text-gray-500 bg-gray-100 rounded-lg">Nonaktif</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex justify-end gap-2 opacity-100 sm:opacity-0 sm:group-hover:opacity-100 transition-opacity">
                            <a href="{{ route('purposes.edit', $purpose) }}" class="p-2 text-gray-400 hover:text-secondary hover:bg-secondary/10 rounded-lg transition" title="Edit">
                                <i class="fas fa-pen text-sm"></i>
                            </a>
                            <form action="{{ route('purposes.destroy', $purpose) }}" method="POST" onsubmit="return confirm('Hapus tujuan ini?');" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 text-gray-400 hover:text-accent hover:bg-accent/10 rounded-lg transition" title="Delete">
                                    <i class="fas fa-trash text-sm"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-8 text-center text-gray-500">Belum ada data.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
