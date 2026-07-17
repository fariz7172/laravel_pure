@extends('admin')

@section('content')
<div class="mb-8">
    <div class="flex items-center gap-3 mb-2">
        <a href="{{ route('device_groups.index') }}" class="text-gray-500 hover:text-gray-700"><i class="fas fa-arrow-left"></i></a>
        <h1 class="text-2xl font-bold text-gray-800">Edit Device Group</h1>
    </div>
</div>

<div class="bg-primary rounded-2xl shadow-sm border border-gray-100 overflow-hidden max-w-2xl">
    <form action="{{ route('device_groups.update', $device_group) }}" method="POST" class="p-6 md:p-8">
        @csrf
        @method('PUT')
        <div class="mb-6"><label class="block text-sm font-semibold mb-2">Nomor Group</label><input type="text" name="number" class="w-full px-4 py-2 border rounded-xl" value="{{ old('number', $device_group->number) }}"></div>
        <div class="mb-6"><label class="block text-sm font-semibold mb-2">Nama Group</label><input type="text" name="name" class="w-full px-4 py-2 border rounded-xl" value="{{ old('name', $device_group->name) }}"></div>
        <div class="mb-6"><label class="block text-sm font-semibold mb-2">Deskripsi</label><textarea name="description" rows="3" class="w-full px-4 py-2 border rounded-xl">{{ old('description', $device_group->description) }}</textarea></div>
        
        <div class="mb-6">
            <label class="block text-sm font-semibold mb-2">Pilih Device Gate (Bisa lebih dari 1)</label>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 max-h-60 overflow-y-auto p-4 border rounded-xl bg-gray-50">
                @foreach($gates as $gate)
                <label class="flex items-center space-x-3 cursor-pointer">
                    <input type="checkbox" name="device_gates[]" value="{{ $gate->id }}" class="form-checkbox h-5 w-5 text-secondary rounded border-gray-300" {{ in_array($gate->id, $selectedGates) ? 'checked' : '' }}>
                    <span class="text-sm text-gray-700 font-medium">{{ $gate->name }} (SN: {{ $gate->sn }})</span>
                </label>
                @endforeach
            </div>
        </div>

        <div class="mb-6">
            <label class="block text-sm font-semibold mb-2">Pilih Perusahaan / Company (Bisa lebih dari 1)</label>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 max-h-60 overflow-y-auto p-4 border rounded-xl bg-gray-50">
                @foreach($companies as $company)
                <label class="flex items-center space-x-3 cursor-pointer">
                    <input type="checkbox" name="companies[]" value="{{ $company->company_id }}" class="form-checkbox h-5 w-5 text-secondary rounded border-gray-300" {{ in_array($company->company_id, $selectedCompanies) ? 'checked' : '' }}>
                    <span class="text-sm text-gray-700 font-medium">{{ $company->company_name }}</span>
                </label>
                @endforeach
            </div>
        </div>

        <div class="flex justify-end gap-3"><button type="submit" class="bg-secondary text-white px-5 py-2.5 rounded-xl">Simpan Perubahan</button></div>
    </form>
</div>
@endsection
