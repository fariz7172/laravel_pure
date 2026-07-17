@extends('admin')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between mb-8 gap-4">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Manajemen API</h1>
        <p class="text-sm text-gray-500 mt-1">Daftar API yang tersedia.</p>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('apis.create') }}" class="bg-secondary hover:bg-blue-800 text-primary px-5 py-2.5 rounded-xl shadow-lg shadow-blue-900/20 font-medium transition-all flex items-center gap-2">
            <i class="fas fa-plus"></i> Tambah API Baru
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
                    <th class="px-6 py-4 font-semibold">Nama / URL</th>
                    <th class="px-6 py-4 font-semibold">Deskripsi</th>
                    <th class="px-6 py-4 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-sm divide-y divide-gray-50">
                @forelse($apis as $api)
                <tr class="hover:bg-gray-50/80 transition-colors">
                    <td class="px-6 py-4">{{ $api->id }}</td>
                    <td class="px-6 py-4">
                        <div class="font-medium text-gray-800 truncate max-w-xs" title="{{ $api->name }}">{{ $api->name }}</div>
                    </td>
                    <td class="px-6 py-4 text-gray-600 truncate max-w-sm" title="{{ $api->desc }}">
                        {{ $api->desc }}
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex justify-end gap-2">
                            <a href="{{ route('apis.edit', $api) }}" class="text-blue-600 hover:text-blue-900 bg-blue-50 hover:bg-blue-100 px-3 py-1.5 rounded-lg transition-colors">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form action="{{ route('apis.destroy', $api) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus API ini?');" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900 bg-red-50 hover:bg-red-100 px-3 py-1.5 rounded-lg transition-colors">
                                    <i class="fas fa-trash"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-12 text-center">
                        <div class="text-gray-400 mb-2"><i class="fas fa-server text-4xl"></i></div>
                        <div class="text-gray-500 font-medium">Belum ada data API.</div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
