<div class="mx-auto max-w-5xl space-y-6">
    <div class="animate-fade-up">
        <div class="flex flex-wrap items-center gap-2 text-sm text-slate-500 dark:text-slate-400">
            <a href="<?php echo e(route('admin.dashboard')); ?>" class="font-medium text-teal-600 hover:underline">Dashboard</a>
            <span>/</span>
            <span>Pengaturan</span>
        </div>
        <h1 class="mt-3 font-display text-3xl font-bold text-navy-800 dark:text-white">Pengaturan Sekolah</h1>
        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Konfigurasi lokasi, jam absensi, dan geofence.</p>
    </div>

    <form wire:submit.prevent="simpan" class="space-y-6">
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            <div class="card p-6 animate-fade-up stagger-1">
                <h2 class="mb-5 font-display text-lg font-bold text-navy-800 dark:text-white">Informasi Sekolah</h2>
                <div class="space-y-5">
                    <div>
                        <label for="schoolName" class="label">Nama Sekolah <span class="text-red-500">*</span></label>
                        <input id="schoolName" type="text" wire:model="schoolName" class="input" placeholder="Nama sekolah" required>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['schoolName'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-xs text-red-500"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <div>
                        <label class="label">Logo Sekolah (opsional)</label>
                        <div class="flex items-center gap-4">
                            <div class="flex h-20 w-20 items-center justify-center overflow-hidden rounded-xl border border-slate-200 bg-slate-100 dark:border-navy-700 dark:bg-navy-800">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($logoUrl): ?>
                                    <img src="<?php echo e($logoUrl); ?>" alt="Logo" class="h-full w-full object-cover">
                                <?php elseif($logo): ?>
                                    <img src="<?php echo e($logo->temporaryUrl()); ?>" alt="Preview" class="h-full w-full object-cover">
                                <?php else: ?>
                                    <svg class="h-8 w-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                            <div class="flex-1">
                                <input type="file" wire:model="logo" accept="image/png,image/jpeg,image/webp"
                                       class="block w-full text-sm text-slate-600 file:mr-4 file:rounded-lg file:border-0 file:px-4 file:py-2 file:text-sm file:font-semibold file:bg-teal-500 file:text-white hover:file:bg-teal-600 dark:text-slate-300">
                                <p class="mt-1 text-xs text-slate-400">PNG, JPG, atau WebP. Maks 1MB.</p>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['logo'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-xs text-red-500"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($logoUrl): ?>
                                    <label class="mt-2 inline-flex items-center gap-2">
                                        <input type="checkbox" wire:model.live="removeLogo" class="rounded border-slate-300 text-teal-500 focus:ring-teal-500">
                                        <span class="text-sm text-slate-600 dark:text-slate-400">Hapus logo saat disimpan</span>
                                    </label>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <button type="button" wire:click="$toggle('attendanceEnabled')"
                                class="relative inline-flex h-6 w-11 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-teal-500 focus:ring-offset-2"
                                :class="$wire.attendanceEnabled ? 'bg-teal-500' : 'bg-slate-300 dark:bg-navy-600'"
                                role="switch" :aria-checked="$wire.attendanceEnabled" aria-label="Aktifkan absensi">
                            <span class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"
                                  :class="$wire.attendanceEnabled ? 'translate-x-5' : 'translate-x-0'"></span>
                        </button>
                        <span class="text-sm font-medium text-slate-700 dark:text-slate-300">Aktifkan Absensi</span>
                    </div>
                </div>
            </div>

            <div class="card p-6 animate-fade-up stagger-2">
                <h2 class="mb-5 font-display text-lg font-bold text-navy-800 dark:text-white">Pengaturan Geofence</h2>
                <div class="space-y-5">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="latitude" class="label">Latitude <span class="text-red-500">*</span></label>
                            <input id="latitude" type="number" step="any" wire:model="latitude" class="input" required>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['latitude'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-xs text-red-500"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        <div>
                            <label for="longitude" class="label">Longitude <span class="text-red-500">*</span></label>
                            <input id="longitude" type="number" step="any" wire:model="longitude" class="input" required>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['longitude'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-xs text-red-500"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>
                    <div>
                        <label for="geofenceRadius" class="label">Radius Geofence (meter) <span class="text-red-500">*</span></label>
                        <input id="geofenceRadius" type="number" wire:model="geofenceRadius" class="input" min="10" max="5000" required>
                        <p class="mt-1 text-xs text-slate-400">Siswa/Guru harus berada dalam radius ini untuk absen.</p>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['geofenceRadius'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-xs text-red-500"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="card p-6 animate-fade-up stagger-3">
            <h2 class="mb-3 font-display text-lg font-bold text-navy-800 dark:text-white">Lokasi Sekolah</h2>
            <p class="mb-4 text-sm text-slate-500 dark:text-slate-400">Klik pada peta untuk mengatur lokasi, atau geser marker.</p>
            <div wire:ignore
                x-data="{
                    lat: parseFloat($wire.latitude) || -6.175392,
                    lng: parseFloat($wire.longitude) || 106.827153,
                    radius: parseInt($wire.geofenceRadius) || 100,
                    map: null, marker: null, circle: null,
                    isLocating: false,
                    loadLeaflet() {
                        return new Promise((resolve) => {
                            if (typeof L !== 'undefined') { resolve(); return; }
                            if (!document.querySelector('link[href*=leaflet]')) {
                                const link = document.createElement('link');
                                link.rel = 'stylesheet';
                                link.href = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css';
                                document.head.appendChild(link);
                            }
                            if (!document.querySelector('script[src*=leaflet]')) {
                                const script = document.createElement('script');
                                script.src = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js';
                                script.onload = resolve;
                                document.head.appendChild(script);
                            } else {
                                const check = setInterval(() => { if (typeof L !== 'undefined') { clearInterval(check); resolve(); } }, 50);
                            }
                        });
                    },
                    init() {
                        this.loadLeaflet().then(() => {
                            this.map = L.map('map').setView([this.lat, this.lng], 16);
                            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                                attribution: '&copy; OpenStreetMap'
                            }).addTo(this.map);
                            this.marker = L.marker([this.lat, this.lng], { draggable: true }).addTo(this.map);
                            this.circle = L.circle([this.lat, this.lng], {
                                color: '#00b4a6', fillColor: '#00b4a6', fillOpacity: 0.1, radius: this.radius
                            }).addTo(this.map);
                            this.marker.on('dragend', () => {
                                const p = this.marker.getLatLng();
                                $wire.set('latitude', p.lat.toFixed(8));
                                $wire.set('longitude', p.lng.toFixed(8));
                                this.circle.setLatLng(p);
                            });
                            this.map.on('click', (e) => {
                                this.marker.setLatLng(e.latlng);
                                this.circle.setLatLng(e.latlng);
                                $wire.set('latitude', e.latlng.lat.toFixed(8));
                                $wire.set('longitude', e.latlng.lng.toFixed(8));
                            });
                            $wire.watch('latitude', v => { if(v) { const p = [parseFloat(v), parseFloat($wire.longitude)]; this.marker.setLatLng(p); this.circle.setLatLng(p); this.map.setView(p); }});
                            $wire.watch('geofenceRadius', v => { if(v) this.circle.setRadius(parseInt(v) || 100); });
                        });
                    },
                    getLocation() {
                        if (!navigator.geolocation) {
                            alert('Browser Anda tidak mendukung geolokasi.');
                            return;
                        }
                        this.isLocating = true;
                        navigator.geolocation.getCurrentPosition(
                            (position) => {
                                this.isLocating = false;
                                const p = [position.coords.latitude, position.coords.longitude];
                                $wire.set('latitude', position.coords.latitude.toFixed(8));
                                $wire.set('longitude', position.coords.longitude.toFixed(8));
                                this.marker.setLatLng(p);
                                this.circle.setLatLng(p);
                                this.map.setView(p, 18);
                            },
                            (error) => {
                                this.isLocating = false;
                                alert('Tidak dapat mengambil lokasi Anda: ' + error.message);
                            },
                            { 
                                enableHighAccuracy: true,
                                timeout: 15000,
                                maximumAge: 0 
                            }
                        );
                    }
                }"
                x-init="init"
            >
                <div class="mb-4 flex justify-end">
                    <button type="button" @click="getLocation()" :disabled="isLocating" class="btn bg-teal-500 hover:bg-teal-600 text-white border-0 inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-medium transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                        <svg x-show="!isLocating" class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        <svg x-show="isLocating" style="display: none;" class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path></svg>
                        <span x-text="isLocating ? 'Mencari...' : 'Lokasi Saya Secara Akurat'"></span>
                    </button>
                </div>
                <div id="map" class="h-[400px] rounded-xl z-0"></div>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            <div class="card p-6 animate-fade-up stagger-4">
                <h2 class="mb-5 font-display text-lg font-bold text-navy-800 dark:text-white">Jam Absensi Siswa</h2>
                <div class="space-y-5">
                    <div>
                        <label for="studentToleranceMinutes" class="label">Toleransi Keterlambatan (menit)</label>
                        <input id="studentToleranceMinutes" type="number" wire:model="studentToleranceMinutes" class="input" min="0" max="60">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['studentToleranceMinutes'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-xs text-red-500"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="label">Jam Masuk (Senin-Jumat)</label>
                            <input type="time" wire:model="studentCheckInTimes.monday" class="input">
                        </div>
                        <div>
                            <label class="label">Jam Pulang (Senin-Jumat)</label>
                            <input type="time" wire:model="studentCheckOutTimes.monday" class="input">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="label">Jam Masuk (Sabtu)</label>
                            <input type="time" wire:model="studentCheckInTimes.saturday" class="input">
                        </div>
                        <div>
                            <label class="label">Jam Pulang (Sabtu)</label>
                            <input type="time" wire:model="studentCheckOutTimes.saturday" class="input">
                        </div>
                    </div>
                </div>
            </div>

            <div class="card p-6 animate-fade-up stagger-5">
                <h2 class="mb-5 font-display text-lg font-bold text-navy-800 dark:text-white">Jam Absensi Guru</h2>
                <div class="space-y-5">
                    <div>
                        <label for="teacherToleranceMinutes" class="label">Toleransi Keterlambatan (menit)</label>
                        <input id="teacherToleranceMinutes" type="number" wire:model="teacherToleranceMinutes" class="input" min="0" max="60">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['teacherToleranceMinutes'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="mt-1 text-xs text-red-500"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="label">Jam Masuk (Senin-Jumat)</label>
                            <input type="time" wire:model="teacherCheckInTimes.monday" class="input">
                        </div>
                        <div>
                            <label class="label">Jam Pulang (Senin-Jumat)</label>
                            <input type="time" wire:model="teacherCheckOutTimes.monday" class="input">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="label">Jam Masuk (Sabtu)</label>
                            <input type="time" wire:model="teacherCheckInTimes.saturday" class="input">
                        </div>
                        <div>
                            <label class="label">Jam Pulang (Sabtu)</label>
                            <input type="time" wire:model="teacherCheckOutTimes.saturday" class="input">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="btn btn-xl btn-primary" wire:loading.attr="disabled" wire:target="simpan">
                <svg wire:loading wire:target="simpan" class="h-5 w-5 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path></svg>
                <span wire:loading.remove wire:target="simpan">Simpan Pengaturan</span>
                <span wire:loading wire:target="simpan">Menyimpan...</span>
            </button>
        </div>
    </form>
</div>
<?php /**PATH C:\laragon\www\smartabsen\resources\views/livewire/pengaturan/edit.blade.php ENDPATH**/ ?>