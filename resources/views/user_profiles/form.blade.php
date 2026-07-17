@extends('admin')

@section('content')
<div class="flex items-center mb-8 gap-4">
    <a href="{{ route('user_profiles.index') }}" class="w-10 h-10 bg-white border border-gray-200 rounded-xl flex items-center justify-center text-gray-500 hover:text-secondary hover:border-secondary transition-colors">
        <i class="fas fa-arrow-left"></i>
    </a>
    <div>
        <h1 class="text-2xl font-bold text-gray-800">{{ isset($user_profile) ? 'Edit User Profile' : 'Tambah User Profile' }}</h1>
        <p class="text-sm text-gray-500 mt-1">Formulir untuk {{ isset($user_profile) ? 'memperbarui' : 'menambahkan' }} data user access.</p>
    </div>
</div>

@if($errors->any())
<div class="mb-6 px-4 py-3 bg-red-50 text-red-700 rounded-xl border border-red-200">
    <strong class="font-bold">Gagal menyimpan! Ada isian yang tidak valid:</strong>
    <ul class="list-disc pl-5 mt-2 text-sm">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="bg-primary rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="p-6 sm:p-8">
        <form action="{{ isset($user_profile) ? route('user_profiles.update', $user_profile->ID) : route('user_profiles.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if(isset($user_profile))
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Nama -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap <span class="text-red-500">*</span></label>
                    <input type="text" name="NAME" value="{{ old('NAME', $user_profile->NAME ?? '') }}" required
                        class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition-all">
                </div>

                <!-- Tipe User -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Tipe User <span class="text-red-500">*</span></label>
                    <select name="user_type" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 bg-white focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition-all">
                        <option value="0" {{ old('user_type', $user_profile->user_type ?? '') == '0' ? 'selected' : '' }}>Staff/User</option>
                        <option value="1" {{ old('user_type', $user_profile->user_type ?? '') == '1' ? 'selected' : '' }}>Member</option>
                        <option value="2" {{ old('user_type', $user_profile->user_type ?? '') == '2' ? 'selected' : '' }}>Personal Trainer</option>
                    </select>
                </div>

                <!-- Departemen -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Departemen <span class="text-red-500">*</span></label>
                    <select name="Depid" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 bg-white focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition-all">
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}" {{ old('Depid', $user_profile->Depid ?? '') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Perusahaan (Company) -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Perusahaan (Company) <span class="text-red-500">*</span></label>
                    <select name="company_id" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 bg-white focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition-all">
                        @foreach($companies as $company)
                            <option value="{{ $company->company_id }}" {{ old('company_id', $user_profile->company_id ?? '') == $company->company_id ? 'selected' : '' }}>{{ $company->company_name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Branch -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Branch / Cabang <span class="text-red-500">*</span></label>
                    <select name="Branchid" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 bg-white focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition-all">
                        @foreach($branches as $branch)
                            <option value="{{ $branch->id }}" {{ old('Branchid', $user_profile->Branchid ?? '') == $branch->id ? 'selected' : '' }}>{{ $branch->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Nomor Identitas -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Nomor Identitas</label>
                    <input type="text" name="NoIdentitas" value="{{ old('NoIdentitas', $user_profile->NoIdentitas ?? '') }}"
                        class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition-all">
                </div>

                <!-- Card -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Nomer Kartu (Card)</label>
                    <input type="text" name="Card" value="{{ old('Card', $user_profile->Card ?? '') }}"
                        class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition-all">
                </div>

                   <!-- Birthday -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Tanggal Lahir (Birthday)</label>
                    <input type="date" name="BIRTHDAY" value="{{ old('BIRTHDAY', $user_profile->BIRTHDAY ?? '') }}"
                        class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition-all">
                </div>
                
                <!-- Begin Date -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Berlaku Mulai <span class="text-red-500">*</span></label>
                    <input type="datetime-local" name="BEGIN_DATE" value="{{ old('BEGIN_DATE', isset($user_profile) ? \Carbon\Carbon::parse($user_profile->BEGIN_DATE)->format('Y-m-d\TH:i') : \Carbon\Carbon::now()->format('Y-m-d\TH:i')) }}" required
                        class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition-all">
                </div>

                <!-- End Date -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Berlaku Sampai <span class="text-red-500">*</span></label>
                    <input type="datetime-local" name="END_DATE" value="{{ old('END_DATE', isset($user_profile) ? \Carbon\Carbon::parse($user_profile->END_DATE)->format('Y-m-d\TH:i') : '2079-12-31T23:59') }}" required
                        class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition-all">
                </div>

             

                <!-- Password -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
                    <input type="text" name="PASSWORD" value="{{ old('PASSWORD', $user_profile->PASSWORD ?? '') }}"
                        class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition-all">
                </div>

                <!-- MemberNo -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Member No</label>
                    <input type="text" name="MemberNo" value="{{ old('MemberNo', $user_profile->MemberNo ?? '') }}"
                        class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition-all">
                </div>



                <!-- Foto Upload -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Foto Wajah (Maks 5MB)</label>
                    <input type="file" name="photo_file" accept="image/*"
                        class="w-full px-4 py-2 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition-all bg-white">
                    @if(isset($user_profile) && $user_profile->photo)
                        <div class="mt-2 text-sm text-green-600"><i class="fas fa-check-circle"></i> Foto sudah tersedia di database. Unggah file baru untuk mengganti.</div>
                    @endif
                </div>

            </div>

            <!-- Submit Button -->
            <div class="mt-8 pt-6 border-t border-gray-100 flex justify-end">
                <button type="submit" class="bg-secondary hover:bg-blue-800 text-primary px-8 py-3 rounded-xl shadow-lg shadow-blue-900/20 font-semibold transition-all">
                    {{ isset($user_profile) ? 'Simpan Perubahan' : 'Simpan Data' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
