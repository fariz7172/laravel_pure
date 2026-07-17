@extends('admin')

@section('content')
<div class="mb-8">
    <div class="flex items-center gap-3 mb-2">
        <a href="{{ route('device_gates.index') }}" class="text-gray-500 hover:text-gray-700"><i class="fas fa-arrow-left"></i></a>
        <h1 class="text-2xl font-bold text-gray-800">Tambah Device Gate</h1>
    </div>
</div>

<div class="bg-primary rounded-2xl shadow-sm border border-gray-100 overflow-hidden max-w-4xl">
    <form action="{{ route('device_gates.store') }}" method="POST" class="p-6 md:p-8">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div><label class="block text-sm font-semibold mb-2">Nama Perangkat</label><input type="text" name="name" class="w-full px-4 py-2 border rounded-xl" value="{{ old('name') }}"></div>
            <div><label class="block text-sm font-semibold mb-2">IP Address</label><input type="text" name="ip" class="w-full px-4 py-2 border rounded-xl" value="{{ old('ip') }}"></div>
            <div><label class="block text-sm font-semibold mb-2">Serial Number (SN)</label><input type="text" name="sn" class="w-full px-4 py-2 border rounded-xl" value="{{ old('sn') }}"></div>
            <div>
                <label class="block text-sm font-semibold mb-2">Tipe Perangkat</label>
                <select name="type" class="w-full px-4 py-2 border rounded-xl bg-white">
                    <option value="50" {{ old('type', 50) == 50 ? 'selected' : '' }}>Face</option>
                    <option value="0" {{ old('type') == 0 && old('type') !== null ? 'selected' : '' }}>Fingerprint</option>
                    <option value="1" {{ old('type') == 1 ? 'selected' : '' }}>Soyal</option>
                </select>
            </div>
            <div><label class="block text-sm font-semibold mb-2">Node ID</label><input type="number" name="nodeid" class="w-full px-4 py-2 border rounded-xl" value="{{ old('nodeid', 0) }}"></div>
            <div><label class="block text-sm font-semibold mb-2">Flag Status (0=Disconnect, 1=Connect)</label><input type="number" name="flagstatus" class="w-full px-4 py-2 border rounded-xl" value="{{ old('flagstatus', 1) }}"></div>
            <div class="md:col-span-2"><label class="block text-sm font-semibold mb-2">Deskripsi</label><input type="text" name="description" class="w-full px-4 py-2 border rounded-xl" value="{{ old('description') }}"></div>
        </div>
        <div class="flex justify-end gap-3"><button type="submit" class="bg-secondary text-white px-5 py-2.5 rounded-xl">Simpan</button></div>
    </form>
</div>
@endsection
