<!-- Modal detail startup: dibuka lewat openModal(slug), ditutup lewat tombol/backdrop/Escape -->
<div x-show="modalOpen" x-cloak class="fixed inset-0 z-50" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <!-- Backdrop -->
    <div class="absolute inset-0 bg-forest/60 backdrop-blur-[2px]" @click="closeModal()" x-show="modalOpen" x-transition.opacity></div>

    <!-- Panel modal -->
    <div class="relative min-h-full flex items-end sm:items-center justify-center p-0 sm:p-6">
        <div class="w-full sm:max-w-3xl bg-white rounded-t-2xl sm:rounded-2xl border border-line shadow-2xl overflow-hidden max-h-[92vh] overflow-y-auto"
            @click.outside="closeModal()"
            x-show="modalOpen"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
            x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">

            <!-- Header modal -->
            <div class="sticky top-0 bg-white/95 backdrop-blur border-b border-line px-5 sm:px-6 py-4 flex items-start justify-between gap-4 z-10">
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex px-2.5 py-1 rounded-full bg-mint text-forest text-[11px] font-semibold border border-sage" x-text="selectedStartup?.kategori"></span>
                        <span class="inline-flex px-2.5 py-1 rounded-full text-[11px] font-bold" :class="badgeStageClass(selectedStartup?.tahap_inkubasi)" x-text="selectedStartup?.tahap_inkubasi"></span>
                        <span class="text-xs text-slateink" x-text="'Angkatan ' + (selectedStartup?.tahun_angkatan || '-')"></span>
                    </div>
                    <h2 id="modal-title" class="mt-2 font-display text-2xl font-bold text-forest leading-snug" x-text="selectedStartup?.nama_produk"></h2>
                    <p class="mt-1 text-sm font-semibold text-emerald" x-text="selectedStartup?.nama_startup"></p>
                </div>
                <button type="button" @click="closeModal()" class="shrink-0 inline-flex items-center justify-center w-11 h-11 rounded-lg border border-line text-slateink hover:bg-mint hover:text-forest transition" aria-label="Tutup detail startup">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Body modal -->
            <div class="p-5 sm:p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Gambar produk dengan fallback bila URL kosong/gagal dimuat -->
                    <div class="rounded-xl overflow-hidden border border-line bg-sage relative min-h-[240px]">
                        <template x-if="selectedStartup && selectedStartup.gambar_url && !modalImageFailed">
                            <img :src="selectedStartup.gambar_url" :alt="'Foto produk ' + (selectedStartup.nama_produk || '')"
                                class="w-full h-64 md:h-full min-h-[240px] object-cover"
                                x-on:error="modalImageFailed = true">
                        </template>
                        <template x-if="!selectedStartup || !selectedStartup.gambar_url || modalImageFailed">
                            <div class="w-full h-64 md:h-full min-h-[240px] bg-gradient-to-br from-mint via-sage to-sagemid flex flex-col items-center justify-center text-forest px-6 text-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 text-emerald" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                </svg>
                                <p class="mt-3 text-xs font-semibold uppercase tracking-wide text-emerald">Inkubator STBN</p>
                                <p class="mt-1 font-display font-bold text-lg leading-snug" x-text="selectedStartup?.nama_produk || 'Produk Startup'"></p>
                            </div>
                        </template>
                    </div>

                    <div class="flex flex-col">
                        <p class="text-sm font-semibold text-emerald uppercase tracking-wide">Deskripsi Produk</p>
                        <p class="mt-2 text-[15px] leading-7 text-slateink" x-text="selectedStartup?.deskripsi"></p>

                        <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="p-4 rounded-xl bg-mint border border-sage">
                                <p class="text-xs font-semibold text-emerald uppercase tracking-wide">Tim Pendiri</p>
                                <p class="mt-1 text-sm font-semibold text-forest leading-6" x-text="selectedStartup?.tim_pendiri"></p>
                            </div>
                            <div class="p-4 rounded-xl bg-mint border border-sage">
                                <p class="text-xs font-semibold text-emerald uppercase tracking-wide">Program Studi</p>
                                <p class="mt-1 text-sm font-semibold text-forest leading-6" x-text="selectedStartup?.prodi"></p>
                            </div>
                        </div>

                        <div class="mt-4 p-4 rounded-xl bg-[#F8FAFC] border border-line">
                            <p class="text-xs font-semibold text-emerald uppercase tracking-wide">Tahun Angkatan Inkubator</p>
                            <p class="mt-1 text-sm text-slateink" x-text="(selectedStartup?.tahun_angkatan || '-') + ' · Tahap ' + (selectedStartup?.tahap_inkubasi || '-')"></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer modal -->
            <div class="px-5 sm:px-6 py-4 border-t border-line bg-[#F8FAFC] flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-3">
                <button type="button" @click="closeModal()" class="min-h-[44px] px-5 rounded-lg border border-line bg-white text-forest text-sm font-semibold hover:bg-mint transition">
                    Tutup
                </button>
                <!-- Tombol demo hanya tampil bila startup memiliki tautan_demo -->
                <template x-if="selectedStartup?.tautan_demo">
                    <a :href="selectedStartup.tautan_demo" target="_blank" rel="noopener noreferrer"
                        class="min-h-[44px] px-5 rounded-lg bg-emerald text-white text-sm font-semibold inline-flex items-center justify-center gap-2 hover:bg-forest transition">
                        Kunjungi Demo Produk
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                        </svg>
                    </a>
                </template>
            </div>
        </div>
    </div>
</div>
