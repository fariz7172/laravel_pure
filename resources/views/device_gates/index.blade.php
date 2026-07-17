@extends('admin')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between mb-8 gap-4">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Manajemen Device Gate</h1>
        <p class="text-sm text-gray-500 mt-1">Daftar perangkat gerbang yang tersedia.</p>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('device_gates.create') }}" class="bg-secondary hover:bg-blue-800 text-primary px-5 py-2.5 rounded-xl shadow-lg shadow-blue-900/20 font-medium transition-all flex items-center gap-2">
            <i class="fas fa-plus"></i> Tambah Device Gate
        </a>
    </div>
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
                    <th class="px-6 py-4 font-semibold">ID</th>
                    <th class="px-6 py-4 font-semibold">Nama Perangkat</th>
                    <th class="px-6 py-4 font-semibold">Status</th>
                    <th class="px-6 py-4 font-semibold">IP Address</th>
                    <th class="px-6 py-4 font-semibold">SN</th>
                    <th class="px-6 py-4 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-sm divide-y divide-gray-50">
                @forelse($gates as $gate)
                <tr class="hover:bg-gray-50/80 transition-colors">
                    <td class="px-6 py-4">{{ $gate->id }}</td>
                    <td class="px-6 py-4 font-medium text-gray-800">{{ $gate->name }}</td>
                    <td class="px-6 py-4">
                        @if($gate->flagstatus == 1)
                            <span class="inline-flex items-center px-2.5 py-1 text-xs font-semibold text-green-700 bg-green-100 rounded-lg border border-green-200">
                                <i class="fas fa-wifi mr-1"></i> Connected
                            </span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-1 text-xs font-semibold text-red-700 bg-red-100 rounded-lg border border-red-200">
                                <i class="fas fa-exclamation-triangle mr-1"></i> Not Connected
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-gray-600">{{ $gate->ip }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ $gate->sn }}</td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex justify-end gap-2">
                            <form action="{{ route('device_gates.open', $gate) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin membuka gate ini secara paksa (Open Gate)?');" class="inline">
                                @csrf
                                <button type="submit" class="text-green-600 hover:text-green-900 bg-green-50 hover:bg-green-100 px-3 py-1.5 rounded-lg transition-colors" title="Buka Gate">
                                    <i class="fas fa-door-open"></i>
                                </button>
                            </form>
                            <form action="{{ route('device_gates.reboot', $gate) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin merestart mesin ini (Reboot)?');" class="inline">
                                @csrf
                                <button type="submit" class="text-orange-600 hover:text-orange-900 bg-orange-50 hover:bg-orange-100 px-3 py-1.5 rounded-lg transition-colors" title="Reboot Mesin">
                                    <i class="fas fa-power-off"></i>
                                </button>
                            </form>
                            <a href="{{ route('device_gates.edit', $gate) }}" class="text-blue-600 hover:text-blue-900 bg-blue-50 hover:bg-blue-100 px-3 py-1.5 rounded-lg transition-colors" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('device_gates.destroy', $gate) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus perangkat ini?');" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900 bg-red-50 hover:bg-red-100 px-3 py-1.5 rounded-lg transition-colors">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-gray-500">Belum ada data Device Gate.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Script Auto-Refresh Tabel (AJAX) -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Lakukan pengecekan setiap 5 detik (5000 ms)
        setInterval(function() {
            fetch(window.location.href)
                .then(response => response.text())
                .then(html => {
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');
                    
                    // Ambil isi <tbody> terbaru dari server dan timpa <tbody> yang lama
                    const newTbody = doc.querySelector('tbody').innerHTML;
                    document.querySelector('tbody').innerHTML = newTbody;
                })
                .catch(err => console.error('Gagal mengambil data terbaru:', err));
        }, 5000);
    });
</script>
@endsection
