@extends('admin')

@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="flex flex-col sm:flex-row sm:items-center justify-between mb-8 gap-4">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Master User Access</h1>
        <p class="text-sm text-gray-500 mt-1">Kelola data profil pengguna (usersprofile).</p>
    </div>
    <div class="flex items-center gap-2 sm:gap-3 flex-wrap justify-end">
        <button id="btnKirimMesin" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2.5 rounded-xl shadow-lg shadow-indigo-900/20 font-medium transition-all flex items-center gap-2">
            <i class="fas fa-upload"></i> Kirim Ke Mesin
        </button>
        <button id="btnFingerprint" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2.5 rounded-xl shadow-lg shadow-emerald-900/20 font-medium transition-all flex items-center gap-2">
            <i class="fas fa-fingerprint"></i> Fingerprint
        </button>
        <div class="relative inline-block text-left" id="excelDropdownWrapper">
            <button id="btnExcelDropdown" class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-4 sm:px-5 py-2.5 rounded-xl font-medium transition-all shadow-lg shadow-emerald-900/20">
                <i class="fas fa-file-excel"></i>
                <span class="hidden sm:inline">Excel / Data</span>
                <i class="fas fa-chevron-down text-xs ml-1"></i>
            </button>
            <div id="excelDropdownMenu" class="hidden absolute right-0 z-50 mt-2 w-48 rounded-xl bg-white shadow-xl ring-1 ring-black ring-opacity-5 focus:outline-none overflow-hidden">
                <div class="py-1">
                    <a href="{{ route('user_profiles.export') }}" class="text-gray-700 block px-4 py-3 text-sm hover:bg-gray-50 flex items-center gap-2">
                        <i class="fas fa-download text-emerald-600 w-4"></i> Export Data
                    </a>
                    <button id="btnImport" class="text-gray-700 w-full text-left block px-4 py-3 text-sm hover:bg-gray-50 flex items-center gap-2">
                        <i class="fas fa-upload text-blue-600 w-4"></i> Import (ZIP)
                    </button>
                </div>
            </div>
        </div>
        <a href="{{ route('user_profiles.create') }}" class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white px-4 sm:px-5 py-2.5 rounded-xl font-medium transition-all shadow-lg shadow-indigo-900/20">
            <i class="fas fa-plus"></i>
            <span class="hidden sm:inline">Tambah User</span>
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
                    <th class="px-6 py-4 w-10 text-center">
                        <input type="checkbox" id="selectAll" class="rounded border-gray-300 text-secondary focus:ring-secondary w-4 h-4 cursor-pointer">
                    </th>
                    <th class="px-6 py-4 font-semibold">Foto</th>
                    <th class="px-6 py-4 font-semibold">Nama / Identitas</th>
                    <th class="px-6 py-4 font-semibold">Tipe User</th>
                    <th class="px-6 py-4 font-semibold">Departemen / Branch</th>
                    <th class="px-6 py-4 font-semibold">Masa Berlaku</th>
                    <th class="px-6 py-4 font-semibold text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-sm divide-y divide-gray-50">
                @forelse($users as $user)
                <tr class="hover:bg-gray-50/80 transition-colors">
                    <td class="px-6 py-4 text-center">
                        <input type="checkbox" class="row-checkbox rounded border-gray-300 text-secondary focus:ring-secondary w-4 h-4 cursor-pointer" value="{{ $user->ID }}">
                    </td>
                    <td class="px-6 py-4">
                        @if($user->photo)
                            <img src="{{ route('user_profiles.photo', $user->ID) }}" class="w-10 h-10 rounded-full object-cover border-2 border-gray-200" alt="Photo">
                        @else
                            <div class="w-10 h-10 rounded-full bg-gray-200 flex items-center justify-center text-gray-400">
                                <i class="fas fa-user"></i>
                            </div>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <div class="font-semibold text-gray-800">{{ $user->NAME }}</div>
                        <div class="text-xs text-gray-500">ID: {{ $user->NoIdentitas ?? '-' }} | Card: {{ $user->Card ?? '-' }}</div>
                    </td>
                    <td class="px-6 py-4">
                        @if($user->user_type == 0)
                            <span class="px-2.5 py-1 text-xs font-semibold text-blue-700 bg-blue-100 rounded-lg">Staff/User</span>
                        @elseif($user->user_type == 1)
                            <span class="px-2.5 py-1 text-xs font-semibold text-purple-700 bg-purple-100 rounded-lg">Member</span>
                        @elseif($user->user_type == 2)
                            <span class="px-2.5 py-1 text-xs font-semibold text-orange-700 bg-orange-100 rounded-lg">Personal Trainer</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <div class="font-medium text-gray-800">{{ $user->department->name ?? 'Dept ('.$user->Depid.')' }}</div>
                        <div class="text-xs text-gray-500">{{ $user->company->company_name ?? 'Company ('.$user->company_id.')' }} | {{ $user->branch->name ?? 'Branch ('.$user->Branchid.')' }}</div>
                    </td>
                    <td class="px-6 py-4 text-gray-600">
                        {{ \Carbon\Carbon::parse($user->BEGIN_DATE)->format('d M Y') }} - 
                        {{ \Carbon\Carbon::parse($user->END_DATE)->format('d M Y') }}
                    </td>
                    <td class="px-6 py-4 text-right">
                        <div class="flex justify-end gap-2">
                            <a href="{{ route('user_profiles.edit', $user->ID) }}" class="text-blue-600 hover:text-blue-900 bg-blue-50 hover:bg-blue-100 px-3 py-1.5 rounded-lg transition-colors" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('user_profiles.destroy', $user->ID) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus user ini?');" class="inline">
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
                    <td colspan="7" class="px-6 py-12 text-center text-gray-500">Belum ada data User Profile.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($users->hasPages())
    <div class="px-6 py-4 border-t border-gray-100">
        {{ $users->links() }}
    </div>
    @endif
</div>

<!-- Modal Kirim Mesin -->
<div id="modalKirimMesin" class="fixed inset-0 z-50 hidden bg-gray-900/50 backdrop-blur-sm flex items-center justify-center">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-2xl mx-4 transform transition-all flex flex-col max-h-[90vh]">
        <div class="p-6 border-b border-gray-100 flex justify-between items-center shrink-0">
            <h3 class="text-lg font-bold text-gray-800">Kirim Ke Mesin</h3>
            <button class="close-modal text-gray-400 hover:text-gray-600 transition-colors"><i class="fas fa-times text-xl"></i></button>
        </div>
        <div class="p-6 overflow-y-auto">
            <div class="mb-4 flex items-center gap-3 bg-indigo-50 text-indigo-700 p-3 rounded-xl border border-indigo-100 shrink-0">
                <i class="fas fa-info-circle text-xl"></i>
                <p class="text-sm">Anda akan mengirimkan profil <span id="countKirimMesin" class="font-bold text-lg">0</span> pengguna ke mesin.</p>
            </div>
            
            <div class="flex flex-col sm:flex-row gap-4 mb-4 shrink-0">
                <div class="w-full sm:w-1/2">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Filter Device Group</label>
                    <select id="filterDeviceGroup" class="w-full px-4 py-2.5 bg-white border border-gray-200 rounded-xl focus:ring-2 focus:ring-secondary/50 focus:border-secondary outline-none transition-all">
                        <option value="">-- Tampilkan Semua Group --</option>
                        @foreach($deviceGroups as $group)
                            <option value="{{ $group->id }}">{{ $group->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="w-full sm:w-1/2 flex items-end">
                    <p class="text-sm text-gray-500 mb-3 px-2"><i class="fas fa-filter text-gray-400 mr-1"></i> Gunakan filter untuk mencari mesin dengan cepat.</p>
                </div>
            </div>
            
            <label class="block text-sm font-semibold text-gray-700 mb-2 flex justify-between items-center">
                <span>Pilih Mesin / Device Gate</span>
                <button type="button" id="selectAllDevicesBtn" class="text-indigo-600 hover:text-indigo-800 text-xs font-medium">Pilih Semua Tampil</button>
            </label>
            <div class="h-64 overflow-y-auto border border-gray-200 rounded-xl bg-gray-50 p-3 shadow-inner">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                    @forelse($devices as $device)
                    <label class="device-item flex items-center gap-3 p-3 bg-white border border-gray-100 hover:border-indigo-300 rounded-xl cursor-pointer transition-all shadow-sm" data-group-id="{{ $device->groupid }}">
                        <input type="checkbox" name="devices[]" value="{{ $device->id }}" class="device-checkbox rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 w-5 h-5 cursor-pointer">
                        <div class="flex-1 min-w-0">
                            <div class="font-bold text-gray-800 text-sm truncate">{{ $device->name }}</div>
                            <div class="text-xs text-gray-500 mt-0.5 truncate">SN: <span class="font-medium text-gray-700">{{ $device->sn ?? '-' }}</span> <span class="mx-1">•</span> IP: <span class="font-medium text-gray-700">{{ $device->ip ?? '-' }}</span></div>
                        </div>
                    </label>
                    @empty
                    <div class="col-span-2 text-sm text-gray-500 p-8 text-center bg-white rounded-xl border border-gray-100">Belum ada data mesin/gate yang terdaftar.</div>
                    @endforelse
                </div>
            </div>
        </div>
        
        <!-- Progress Area (Hidden by default) -->
        <div id="progressArea" class="hidden px-6 pb-4 shrink-0">
            <div class="flex justify-between items-center mb-2 text-sm font-semibold">
                <span class="text-indigo-700" id="progressText">Mempersiapkan...</span>
                <span class="text-indigo-600 bg-indigo-100 px-2 py-0.5 rounded-lg" id="progressPercent">0%</span>
            </div>
            <div class="w-full bg-gray-200 rounded-full h-3 overflow-hidden shadow-inner">
                <div id="progressBar" class="bg-gradient-to-r from-indigo-500 to-indigo-600 h-full rounded-full transition-all duration-300 relative" style="width: 0%">
                    <div class="absolute inset-0 bg-white/20 animate-pulse"></div>
                </div>
            </div>
        </div>

        <div class="p-5 bg-gray-50 rounded-b-2xl flex justify-between items-center border-t border-gray-100 shrink-0">
            <button class="close-modal px-5 py-2.5 font-medium text-gray-600 bg-white border border-gray-200 hover:bg-gray-50 rounded-xl transition-all shadow-sm">Batal</button>
            <div class="flex gap-2">
                <button type="button" id="btnHapusData" class="px-5 py-2.5 font-medium bg-red-600 hover:bg-red-700 text-white rounded-xl transition-all shadow-lg shadow-red-900/20 flex items-center gap-2">
                    <i class="fas fa-trash"></i> Hapus Data
                </button>
                <button type="button" id="btnSubmitKirim" class="px-5 py-2.5 font-medium bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl transition-all shadow-lg shadow-indigo-900/20 flex items-center gap-2">
                    <i class="fas fa-paper-plane"></i> Kirim Data
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Fingerprint -->
<div id="modalFingerprint" class="fixed inset-0 z-50 hidden bg-gray-900/50 backdrop-blur-sm flex items-center justify-center">
    <div class="bg-white rounded-2xl shadow-xl w-full max-w-md mx-4 transform transition-all">
        <div class="p-6 border-b border-gray-100 flex justify-between items-center">
            <h3 class="text-lg font-bold text-gray-800">Pindai Fingerprint</h3>
            <button class="close-modal text-gray-400 hover:text-gray-600 transition-colors"><i class="fas fa-times text-xl"></i></button>
        </div>
        <div class="p-6">
            <div class="mb-6 flex items-center gap-3 bg-emerald-50 text-emerald-700 p-3 rounded-xl border border-emerald-100">
                <i class="fas fa-fingerprint text-xl"></i>
                <p class="text-sm">Persiapkan mesin sidik jari untuk <span id="countFingerprint" class="font-bold text-lg">0</span> pengguna terpilih.</p>
            </div>
            
            <div class="flex justify-center my-8">
                <div class="relative">
                    <div class="absolute inset-0 bg-emerald-400 rounded-full blur-xl opacity-20 animate-pulse"></div>
                    <i class="fas fa-fingerprint text-7xl text-emerald-500 relative z-10 animate-bounce"></i>
                </div>
            </div>
            <p class="text-center text-sm text-gray-500">Silakan pilih mesin dan mulai proses scan sidik jari.</p>
        </div>
        <div class="p-6 bg-gray-50 rounded-b-2xl flex justify-end gap-3 border-t border-gray-100">
            <button class="close-modal px-5 py-2.5 font-medium text-gray-600 bg-white border border-gray-200 hover:bg-gray-50 rounded-xl transition-all shadow-sm">Tutup</button>
            <button class="px-5 py-2.5 font-medium bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl transition-all shadow-lg shadow-emerald-900/20 flex items-center gap-2">
                <i class="fas fa-play"></i> Mulai Scan
            </button>
        </div>
    </div>
</div>

<!-- Modal Import Excel -->
<div id="modalImport" class="fixed inset-0 z-[100] flex items-center justify-center hidden">
    <!-- backdrop -->
    <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity"></div>
    
    <!-- modal content -->
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md mx-4 relative z-10 overflow-hidden flex flex-col max-h-[90vh]">
        <div class="p-6 pb-0 mb-4 shrink-0">
            <div class="flex justify-between items-start">
                <div>
                    <h3 class="text-xl font-bold text-gray-800 mb-1">Import Data Excel & Foto</h3>
                    <p class="text-sm text-gray-500 mb-3">Upload file Excel, dan ZIP foto (Opsional).</p>
                    <a href="{{ route('user_profiles.export') }}" class="inline-flex items-center gap-2 text-sm text-indigo-600 hover:text-indigo-800 font-medium">
                        <i class="fas fa-download"></i> Download Template Kosong
                    </a>
                </div>
                <button type="button" class="close-modal-import text-gray-400 hover:text-gray-600 transition-colors">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
        </div>
        <form action="{{ route('user_profiles.import') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="px-6 pb-6 overflow-y-auto mt-4">
                <div class="mb-5">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Pilih File (.xlsx, .csv, atau .zip)</label>
                    <input type="file" name="file" accept=".xlsx,.xls,.csv,.zip" required class="w-full text-sm text-gray-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 transition-all border border-gray-200 rounded-xl cursor-pointer">
                </div>
                
                <div class="text-sm text-emerald-700 bg-emerald-50 p-4 rounded-xl border border-emerald-200">
                    <div class="flex gap-3">
                        <i class="fas fa-info-circle mt-0.5"></i>
                        <div>
                            <span class="font-bold">Info Baru (Sangat Mudah!):</span><br>
                            1. Jika ingin <b>Upload Data Teks</b>: Pilih file <b>.xlsx</b>.<br>
                            2. Jika ingin <b>Upload Foto Masal</b> (Tanpa Data): Pilih file <b>.zip</b> yang HANYA berisi foto-foto. Sistem akan otomatis memasangkan foto tersebut ke pengguna yang memiliki <b>MemberNo</b> sama dengan nama file fotonya (misal: <code>1212.jpg</code>).
                        </div>
                    </div>
                </div>
            </div>
            <div class="p-5 bg-gray-50 rounded-b-2xl flex justify-end gap-3 border-t border-gray-100 shrink-0">
                <button type="button" class="close-modal-import px-5 py-2.5 font-medium text-gray-600 bg-white border border-gray-200 hover:bg-gray-50 rounded-xl transition-all shadow-sm">Batal</button>
                <button type="submit" class="px-5 py-2.5 font-medium bg-blue-600 hover:bg-blue-700 text-white rounded-xl transition-all shadow-lg shadow-blue-900/20 flex items-center gap-2">
                    <i class="fas fa-upload"></i> Unggah File
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const selectAll = document.getElementById('selectAll');
        const checkboxes = document.querySelectorAll('.row-checkbox');
        
        // Fitur Pilih Semua
        if (selectAll) {
            selectAll.addEventListener('change', function() {
                checkboxes.forEach(cb => {
                    cb.checked = selectAll.checked;
                });
            });
        }
        
        // Ambil array ID yang dipilih
        function getSelectedIds() {
            return Array.from(checkboxes)
                .filter(cb => cb.checked)
                .map(cb => cb.value);
        }

        // Logika Modal
        const btnKirimMesin = document.getElementById('btnKirimMesin');
        const btnFingerprint = document.getElementById('btnFingerprint');
        const modalKirimMesin = document.getElementById('modalKirimMesin');
        const modalFingerprint = document.getElementById('modalFingerprint');
        const closeModals = document.querySelectorAll('.close-modal');

        function openModal(modal, countElId) {
            const selected = getSelectedIds();
            if (selected.length === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Oopss!',
                    text: 'Silakan beri centang pada minimal 1 pengguna terlebih dahulu.',
                    confirmButtonColor: '#4f46e5'
                });
                return;
            }
            document.getElementById(countElId).textContent = selected.length;
            modal.classList.remove('hidden');
        }

        if (btnKirimMesin) btnKirimMesin.addEventListener('click', () => openModal(modalKirimMesin, 'countKirimMesin'));
        if (btnFingerprint) btnFingerprint.addEventListener('click', () => openModal(modalFingerprint, 'countFingerprint'));

        closeModals.forEach(btn => {
            btn.addEventListener('click', () => {
                modalKirimMesin.classList.add('hidden');
                modalFingerprint.classList.add('hidden');
            });
        });

        // Logika Import Excel Modal & Dropdown
        const btnExcelDropdown = document.getElementById('btnExcelDropdown');
        const excelDropdownMenu = document.getElementById('excelDropdownMenu');
        const excelDropdownWrapper = document.getElementById('excelDropdownWrapper');

        if (btnExcelDropdown) {
            btnExcelDropdown.addEventListener('click', (e) => {
                e.stopPropagation();
                excelDropdownMenu.classList.toggle('hidden');
            });
            document.addEventListener('click', (e) => {
                if (excelDropdownWrapper && !excelDropdownWrapper.contains(e.target)) {
                    excelDropdownMenu.classList.add('hidden');
                }
            });
        }

        const btnImport = document.getElementById('btnImport');
        const modalImport = document.getElementById('modalImport');
        const closeImportModals = document.querySelectorAll('.close-modal-import');

        if (btnImport) {
            btnImport.addEventListener('click', () => {
                modalImport.classList.remove('hidden');
                if (excelDropdownMenu) excelDropdownMenu.classList.add('hidden');
            });
        }
        closeImportModals.forEach(btn => {
            btn.addEventListener('click', () => {
                modalImport.classList.add('hidden');
            });
        });

        // Filter Logic
        const filterGroup = document.getElementById('filterDeviceGroup');
        const deviceItems = document.querySelectorAll('.device-item');
        
        if (filterGroup) {
            filterGroup.addEventListener('change', function() {
                const selectedGroupId = this.value;
                deviceItems.forEach(item => {
                    const itemGroupId = item.getAttribute('data-group-id');
                    if (selectedGroupId === "" || selectedGroupId === itemGroupId) {
                        item.style.display = 'flex';
                    } else {
                        item.style.display = 'none';
                    }
                });
            });
        }

        // Select All Devices (Tampil Saja)
        const selectAllDevicesBtn = document.getElementById('selectAllDevicesBtn');
        if (selectAllDevicesBtn) {
            selectAllDevicesBtn.addEventListener('click', function() {
                let anyUnchecked = false;
                const visibleCheckboxes = [];
                
                deviceItems.forEach(item => {
                    if (item.style.display !== 'none') {
                        const cb = item.querySelector('.device-checkbox');
                        if (cb) {
                            visibleCheckboxes.push(cb);
                            if (!cb.checked) anyUnchecked = true;
                        }
                    }
                });

                // Toggle logic: If any visible is unchecked, check all. Else uncheck all.
                visibleCheckboxes.forEach(cb => {
                    cb.checked = anyUnchecked;
                });
            });
        }

        // --- AJAX Submission Logic (Sequential Batching) ---
        const btnSubmitKirim = document.getElementById('btnSubmitKirim');
        const btnHapusData = document.getElementById('btnHapusData');

        async function submitSync(actionType) {
            const selectedUsers = getSelectedIds();
            const selectedDevices = Array.from(document.querySelectorAll('.device-checkbox:checked')).map(cb => cb.value);

            if (selectedUsers.length === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Oopss!',
                    text: 'Pilih minimal 1 pengguna.',
                    confirmButtonColor: '#4f46e5'
                });
                return;
            }
            if (selectedDevices.length === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Oopss!',
                    text: 'Pilih minimal 1 mesin tujuan.',
                    confirmButtonColor: '#4f46e5'
                });
                return;
            }

            const isDelete = actionType === 'delete';
            const confirmMsg = isDelete ? 'Yakin ingin MENGHAPUS data dari mesin?' : 'Yakin ingin MENGIRIM data ke mesin?';
            
            const result = await Swal.fire({
                title: 'Konfirmasi',
                text: confirmMsg,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: isDelete ? '#dc2626' : '#4f46e5',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Lanjutkan!',
                cancelButtonText: 'Batal'
            });

            if (!result.isConfirmed) return;

            // --- LOCK UI ---
            const btn = isDelete ? btnHapusData : btnSubmitKirim;
            const originalText = btn.innerHTML;
            btnHapusData.disabled = true;
            btnHapusData.classList.add('opacity-50', 'cursor-not-allowed');
            btnSubmitKirim.disabled = true;
            btnSubmitKirim.classList.add('opacity-50', 'cursor-not-allowed');
            
            document.querySelectorAll('.close-modal, .device-checkbox, #selectAllDevicesBtn, #filterDeviceGroup').forEach(el => {
                el.disabled = true;
                el.classList.add('opacity-50', 'cursor-not-allowed');
            });
            
            // SHOW PROGRESS BAR
            const progressArea = document.getElementById('progressArea');
            const progressBar = document.getElementById('progressBar');
            const progressText = document.getElementById('progressText');
            const progressPercent = document.getElementById('progressPercent');
            
            progressArea.classList.remove('hidden');
            progressBar.style.width = '0%';
            progressPercent.textContent = '0%';
            
            let successCount = 0;
            const total = selectedUsers.length;

            // --- CHUNKING PROCESS ---
            for (let i = 0; i < total; i++) {
                const userId = selectedUsers[i];
                progressText.textContent = `Memproses User ${i+1} dari ${total}...`;
                
                try {
                    const res = await fetch('{{ route("user_profiles.sync") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify({
                            users: [userId], // KIRIM 1 PER 1
                            devices: selectedDevices,
                            action: actionType
                        })
                    });
                    
                    const data = await res.json();
                    if (data.success) {
                        successCount++;
                    }
                } catch (err) {
                    console.error('Error on user ' + userId, err);
                }

                // Update Progress UI
                const percent = Math.round(((i + 1) / total) * 100);
                progressBar.style.width = percent + '%';
                progressPercent.textContent = percent + '%';
            }

            // --- UNLOCK UI ---
            setTimeout(() => {
                btnHapusData.disabled = false;
                btnHapusData.classList.remove('opacity-50', 'cursor-not-allowed');
                btnSubmitKirim.disabled = false;
                btnSubmitKirim.classList.remove('opacity-50', 'cursor-not-allowed');
                
                document.querySelectorAll('.close-modal, .device-checkbox, #selectAllDevicesBtn, #filterDeviceGroup').forEach(el => {
                    el.disabled = false;
                    el.classList.remove('opacity-50', 'cursor-not-allowed');
                });

                // Reset Progress
                progressArea.classList.add('hidden');
                progressBar.style.width = '0%';
                
                Swal.fire({
                    icon: 'success',
                    title: 'Selesai!',
                    text: `Berhasil memproses ${successCount} dari ${total} pengguna ke dalam ${selectedDevices.length} mesin.`,
                    confirmButtonColor: '#4f46e5'
                }).then(() => {
                    document.getElementById('modalKirimMesin').classList.add('hidden');
                });
            }, 600);
        }

        if (btnSubmitKirim) btnSubmitKirim.addEventListener('click', () => submitSync('register'));
        if (btnHapusData) btnHapusData.addEventListener('click', () => submitSync('delete'));
    });
</script>
@endsection
