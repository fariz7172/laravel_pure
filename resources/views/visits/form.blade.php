@extends('admin')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between mb-8 gap-4">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Form Check-In Tamu</h1>
        <p class="text-sm text-gray-500 mt-1">Registrasi tamu baru dan berikan kartu akses masuk.</p>
    </div>
    <a href="{{ route('visits.index') }}" class="px-5 py-2.5 rounded-xl border border-gray-200 text-gray-600 font-medium hover:bg-gray-50 transition-all flex items-center gap-2 w-fit">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

@if($errors->any())
<div class="mb-6 px-4 py-3 bg-red-50 text-red-700 rounded-xl border border-red-200 flex flex-col gap-1">
    <div class="font-semibold flex items-center gap-2"><i class="fas fa-exclamation-triangle"></i> Terjadi Kesalahan:</div>
    <ul class="list-disc list-inside text-sm ml-6">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

@if(session('error'))
<div class="mb-6 px-4 py-3 bg-red-50 text-red-700 rounded-xl border border-red-200 flex items-center gap-3">
    <i class="fas fa-exclamation-circle"></i>
    <span>{{ session('error') }}</span>
</div>
@endif

<form action="{{ route('visits.store') }}" method="POST">
    @csrf
    
    <input type="hidden" name="face_descriptor" id="face_descriptor" value="">
    <input type="hidden" name="photo_data" id="photo_data" value="">
    
    <!-- BAGIAN WEBCAM FACE RECOGNITION -->
    <div class="mb-8 bg-primary rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50 flex justify-between items-center">
            <h2 class="font-semibold text-gray-800 flex items-center gap-2"><i class="fas fa-camera text-secondary"></i> Pindai Wajah (Face Recognition)</h2>
            <div id="face-status" class="text-xs font-semibold px-3 py-1 rounded-full bg-yellow-100 text-yellow-700">
                <i class="fas fa-spinner fa-spin"></i> Memuat AI...
            </div>
        </div>
        <div class="p-6 flex flex-col items-center relative">
            <div class="relative rounded-2xl overflow-hidden bg-gray-900 border-4 border-gray-100 shadow-inner w-full max-w-md aspect-video flex justify-center items-center">
                <video id="webcam" autoplay muted playsinline class="absolute top-0 left-0 w-full h-full object-cover"></video>
                <canvas id="overlay" class="absolute top-0 left-0 w-full h-full z-10"></canvas>
            </div>
            <p class="mt-4 text-sm text-gray-500 text-center max-w-lg">
                Silakan arahkan wajah tamu ke kamera. Jika wajah pernah terdaftar, form akan terisi otomatis. Jika belum, profil wajah akan disimpan sebagai Tamu Baru.
            </p>
        </div>
    </div>
    
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        
        <!-- BAGIAN 1: IDENTITAS TAMU -->
        <div class="bg-primary rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50">
                <h2 class="font-semibold text-gray-800 flex items-center gap-2"><i class="fas fa-user-circle text-secondary"></i> Data Identitas Tamu</h2>
            </div>
            <div class="p-6 space-y-5">
                
                <div class="grid grid-cols-3 gap-4">
                    <div class="col-span-1">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Tipe Identitas <span class="text-accent">*</span></label>
                        <select name="identity_type" id="identity_type" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition-all">
                            <option value="KTP" {{ old('identity_type') == 'KTP' ? 'selected' : '' }}>KTP</option>
                            <option value="SIM" {{ old('identity_type') == 'SIM' ? 'selected' : '' }}>SIM</option>
                            <option value="PASSPORT" {{ old('identity_type') == 'PASSPORT' ? 'selected' : '' }}>PASSPORT</option>
                        </select>
                    </div>
                    <div class="col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Nomor Identitas (NIK) <span class="text-accent">*</span></label>
                        <div class="relative">
                            <input type="text" name="identity_no" id="identity_no" value="{{ old('identity_no') }}" required
                                class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition-all"
                                placeholder="Ketik NIK untuk mencari...">
                            <div id="search_indicator" class="absolute right-3 top-3 text-secondary hidden">
                                <i class="fas fa-circle-notch fa-spin"></i>
                            </div>
                        </div>
                        <p id="search_msg" class="text-xs text-gray-500 mt-1">Ketik NIK. Jika tamu pernah berkunjung, data akan terisi otomatis.</p>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap Tamu <span class="text-accent">*</span></label>
                    <input type="text" name="full_name" id="full_name" value="{{ old('full_name') }}" required
                        class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition-all"
                        placeholder="Nama sesuai KTP">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">No. Handphone</label>
                    <input type="text" name="phone" id="phone" value="{{ old('phone') }}"
                        class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition-all"
                        placeholder="081xxx">
                </div>
                
                <div class="p-4 bg-yellow-50 rounded-xl border border-yellow-200 flex items-start gap-3 mt-2">
                    <input type="checkbox" name="identity_held" id="identity_held" value="1" class="mt-1 w-4 h-4 text-secondary rounded border-gray-300 focus:ring-secondary" checked>
                    <label for="identity_held" class="text-sm text-yellow-800">
                        <span class="font-semibold block">Tahan Kartu Identitas</span>
                        Centang ini jika Resepsionis menahan kartu identitas (KTP/SIM) tamu sebagai jaminan peminjaman kartu akses.
                    </label>
                </div>

            </div>
        </div>

        <!-- BAGIAN 2: DETAIL KUNJUNGAN & KARTU -->
        <div class="space-y-8">
            <div class="bg-primary rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50">
                    <h2 class="font-semibold text-gray-800 flex items-center gap-2"><i class="fas fa-building text-secondary"></i> Detail Kunjungan</h2>
                </div>
                <div class="p-6 space-y-5">
                    
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Perusahaan Tujuan <span class="text-accent">*</span></label>
                        <select name="company_id" required class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition-all bg-white">
                            <option value="">-- Pilih Perusahaan --</option>
                            @foreach($companies as $company)
                                <option value="{{ $company->company_id }}" {{ old('company_id') == $company->company_id ? 'selected' : '' }}>
                                    {{ $company->company_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Host (Ditemui)</label>
                            <input type="text" name="host_name" value="{{ old('host_name') }}"
                                class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition-all"
                                placeholder="Nama pegawai...">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Tujuan Kunjungan</label>
                            <select name="purpose_id" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition-all bg-white">
                                <option value="">-- Pilih Tujuan --</option>
                                @foreach($purposes as $purpose)
                                    <option value="{{ $purpose->purpose_id }}" {{ old('purpose_id') == $purpose->purpose_id ? 'selected' : '' }}>
                                        {{ $purpose->purpose_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Kartu Visitor (Akses) <span class="text-accent">*</span></label>
                        <select name="card_id" required class="w-full px-4 py-2.5 rounded-xl border-2 border-secondary/30 bg-secondary/5 focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all font-semibold text-secondary">
                            <option value="">-- Pilih Kartu Tersedia --</option>
                            @foreach($cards as $card)
                                <option value="{{ $card->card_id }}" {{ old('card_id') == $card->card_id ? 'selected' : '' }}>
                                    {{ $card->card_number }} (Tersedia)
                                </option>
                            @endforeach
                        </select>
                        @if($cards->isEmpty())
                            <p class="text-xs text-accent mt-2"><i class="fas fa-exclamation-triangle"></i> Tidak ada kartu yang tersedia! Silakan tambahkan atau kembalikan kartu dari tamu lain.</p>
                        @endif
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Catatan Kunjungan (Opsional)</label>
                        <textarea name="notes" rows="2"
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:outline-none focus:ring-2 focus:ring-secondary/50 focus:border-secondary transition-all"
                            placeholder="Membawa barang paketan, dsb...">{{ old('notes') }}</textarea>
                    </div>

                </div>
            </div>

            <!-- SUBMIT BUTTON -->
            <button type="submit" id="submit_btn" class="w-full bg-secondary hover:bg-blue-800 text-primary py-4 rounded-xl shadow-xl shadow-blue-900/20 font-bold text-lg transition-all flex items-center justify-center gap-3" {{ $cards->isEmpty() ? 'disabled' : '' }}>
                <i class="fas fa-sign-in-alt"></i> PROSES CHECK-IN TAMU
            </button>
            
        </div>
    </div>
</form>

<!-- AJAX Auto-Fill Script -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const identityInput = document.getElementById('identity_no');
        const indicator = document.getElementById('search_indicator');
        const msg = document.getElementById('search_msg');
        
        const submitBtn = document.getElementById('submit_btn');
        
        let timeout = null;

        function checkBlacklistStatus(data) {
            if (data.is_blacklisted) {
                msg.innerHTML = `<div class="mt-2 p-3 bg-red-100 text-red-800 rounded-xl border border-red-300 font-bold flex items-start gap-2">
                    <i class="fas fa-ban mt-1 text-red-600 text-lg"></i>
                    <div>
                        PERINGATAN: Tamu ini berada dalam daftar BLACKLIST!<br>
                        <span class="text-xs font-normal">Alasan: ${data.blacklist_reason || 'Tidak ada alasan.'}</span>
                    </div>
                </div>`;
                submitBtn.disabled = true;
                submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
                return true;
            } else {
                submitBtn.disabled = {{ $cards->isEmpty() ? 'true' : 'false' }};
                submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                return false;
            }
        }

        identityInput.addEventListener('keyup', function() {
            clearTimeout(timeout);
            const val = this.value.trim();
            
            if (val.length < 3) return; // Minimal 3 karakter

            indicator.classList.remove('hidden');
            
            timeout = setTimeout(() => {
                fetch(`{{ route('visitors.search') }}?identity_no=${val}`)
                    .then(response => response.json())
                    .then(data => {
                        indicator.classList.add('hidden');
                        
                        const isBlocked = checkBlacklistStatus(data);

                        if (data.found) {
                            document.getElementById('full_name').value = data.data.full_name || '';
                            document.getElementById('phone').value = data.data.phone_number || '';
                            
                            if (!isBlocked) {
                                msg.innerHTML = '<span class="text-green-600 font-semibold"><i class="fas fa-check"></i> Data tamu ditemukan! Field otomatis terisi.</span>';
                            }
                        } else {
                            if (!isBlocked) {
                                msg.innerHTML = '<span class="text-secondary"><i class="fas fa-info-circle"></i> Tamu baru. Silakan lengkapi data di bawah.</span>';
                            }
                        }
                    })
                    .catch(err => {
                        indicator.classList.add('hidden');
                        console.error(err);
                    });
            }, 500); // 500ms delay debounce
        });
    });
</script>

<!-- Face API Script -->
<script src="{{ asset('js/face-api.min.js') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', async function() {
        const video = document.getElementById('webcam');
        const overlay = document.getElementById('overlay');
        const statusBadge = document.getElementById('face-status');
        const descriptorInput = document.getElementById('face_descriptor');
        const photoInput = document.getElementById('photo_data'); // Input foto
        
        // Auto-fill target elements
        const identityInput = document.getElementById('identity_no');
        const nameInput = document.getElementById('full_name');
        const phoneInput = document.getElementById('phone');
        
        let faceMatcher = null;
        let isFilledByFace = false;
        
        // Canvas off-screen khusus untuk snapshot WebP
        const snapCanvas = document.createElement('canvas');
        const snapCtx = snapCanvas.getContext('2d');

        try {
            await Promise.all([
                faceapi.nets.ssdMobilenetv1.loadFromUri('/models'),
                faceapi.nets.faceLandmark68Net.loadFromUri('/models'),
                faceapi.nets.faceRecognitionNet.loadFromUri('/models')
            ]);
            
            const response = await fetch('{{ route('visitors.faces') }}');
            const data = await response.json();
            
            if (data.length > 0) {
                const labeledDescriptors = data.map(v => {
                    const descArray = new Float32Array(Object.values(v.face_descriptor));
                    const labelData = JSON.stringify({
                        identity_no: v.identity_no,
                        full_name: v.full_name,
                        phone: v.phone
                    });
                    return new faceapi.LabeledFaceDescriptors(labelData, [descArray]);
                });
                
                faceMatcher = new faceapi.FaceMatcher(labeledDescriptors, 0.45); // 0.45 distance threshold (lebih ketat agar akurat)
            }
            
            statusBadge.innerHTML = '<i class="fas fa-check-circle"></i> AI Siap';
            statusBadge.className = 'text-xs font-semibold px-3 py-1 rounded-full bg-green-100 text-green-700';

            navigator.mediaDevices.getUserMedia({ 
                video: { 
                    width: { ideal: 1280 },
                    height: { ideal: 720 } 
                } 
            })
                .then(stream => {
                    video.srcObject = stream;
                })
                .catch(err => {
                    statusBadge.innerHTML = '<i class="fas fa-video-slash"></i> Kamera Ditolak';
                    statusBadge.className = 'text-xs font-semibold px-3 py-1 rounded-full bg-red-100 text-red-700';
                    console.error("Camera access denied", err);
                });

        } catch (e) {
            console.error("Error loading models", e);
            statusBadge.innerHTML = '<i class="fas fa-exclamation-triangle"></i> Gagal Memuat AI';
            statusBadge.className = 'text-xs font-semibold px-3 py-1 rounded-full bg-red-100 text-red-700';
        }

        video.addEventListener('play', () => {
            const displaySize = { width: video.clientWidth, height: video.clientHeight };
            faceapi.matchDimensions(overlay, displaySize);
            
            // Sesuaikan ukuran kanvas snapshot dengan ukuran video asli
            snapCanvas.width = video.videoWidth;
            snapCanvas.height = video.videoHeight;
            
            setInterval(async () => {
                if (video.paused || video.ended) return;
                
                const detection = await faceapi.detectSingleFace(video).withFaceLandmarks().withFaceDescriptor();
                
                const ctx = overlay.getContext('2d');
                ctx.clearRect(0, 0, overlay.width, overlay.height);

                if (detection) {
                    const resizedDetections = faceapi.resizeResults(detection, displaySize);
                    
                    descriptorInput.value = JSON.stringify(Array.from(detection.descriptor));
                    
                    let isNewFace = false;

                    if (faceMatcher) {
                        const match = faceMatcher.findBestMatch(detection.descriptor);
                        
                        let labelText = "Wajah Baru";
                        let boxColor = "#3b82f6"; // blue-500

                        if (match.label !== "unknown") {
                            const visitorData = JSON.parse(match.label);
                            labelText = visitorData.full_name + " (" + Math.round((1 - match.distance) * 100) + "%)";
                            boxColor = "#22c55e"; // green-500
                            
                            // Auto-fill form ONCE to prevent overwriting user's manual edits
                            if (!isFilledByFace) {
                                identityInput.value = visitorData.identity_no;
                                nameInput.value = visitorData.full_name;
                                phoneInput.value = visitorData.phone || '';
                                
                                // Trigger keyup event to trigger blacklist AJAX check
                                identityInput.dispatchEvent(new Event('keyup'));
                                
                                document.getElementById('search_msg').innerHTML = '<span class="text-green-600 font-semibold"><i class="fas fa-camera"></i> Wajah dikenali! Mengecek data...</span>';
                                isFilledByFace = true;
                            }
                        } else {
                            isNewFace = true;
                        }

                        const box = resizedDetections.detection.box;
                        const drawBox = new faceapi.draw.DrawBox(box, { label: labelText, boxColor: boxColor });
                        drawBox.draw(overlay);
                    } else {
                        isNewFace = true;
                        // Jika belum ada data sama sekali di DB
                        const box = resizedDetections.detection.box;
                        const drawBox = new faceapi.draw.DrawBox(box, { label: "Wajah Baru", boxColor: "#3b82f6" });
                        drawBox.draw(overlay);
                    }
                    
                    // Ambil snapshot gambar jika wajah baru (format JPEG)
                    if (isNewFace) {
                        snapCanvas.width = video.videoWidth;
                        snapCanvas.height = video.videoHeight;
                        snapCtx.drawImage(video, 0, 0, snapCanvas.width, snapCanvas.height);
                        // Kualitas 0.6 (60%) JPEG agar ukurannya sangat kecil (di bawah 100kb)
                        const dataUrl = snapCanvas.toDataURL('image/jpeg', 0.6);
                        photoInput.value = dataUrl;
                    }
                }
            }, 300); // scan every 300ms
        });
        
        identityInput.addEventListener('input', function() {
            if (this.value === '') isFilledByFace = false;
        });
    });
</script>
@endsection
