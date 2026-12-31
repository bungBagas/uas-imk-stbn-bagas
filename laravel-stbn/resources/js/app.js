import Alpine from 'alpinejs';

window.Alpine = Alpine;

/**
 * Komponen utama Portal STBN.
 *
 * Data startup berasal dari database (hanya status `published`) dan dikirim
 * PortalController melalui `window.STBN_STARTUPS` (lihat home.blade.php).
 */
Alpine.data('portalSTBN', () => ({
    // State UI
    mobileMenuOpen: false,
    search: '',
    selectedCategory: 'Semua',
    selectedStage: 'Semua',
    modalOpen: false,
    modalImageFailed: false,
    selectedStartup: null,

    // Daftar kategori untuk tombol filter
    categories: ['Semua', 'Kuliner', 'Fesyen & Kriya', 'Teknologi', 'Agri-Bisnis', 'Jasa'],

    // Data startup dari controller (fallback array kosong bila data belum tersedia)
    startups: window.STBN_STARTUPS || [],

    /**
     * Filter gabungan: pencarian teks + kategori + tahap inkubasi.
     * Ketiganya berjalan bersamaan (AND) sehingga hasil selalu relevan.
     */
    get filteredStartups() {
        const q = this.search.toLowerCase().trim();

        return this.startups.filter((startup) => {
            const matchSearch = !q
                || startup.nama_startup.toLowerCase().includes(q)
                || startup.nama_produk.toLowerCase().includes(q)
                || startup.kategori.toLowerCase().includes(q)
                || startup.tim_pendiri.toLowerCase().includes(q);

            const matchCategory = this.selectedCategory === 'Semua'
                || startup.kategori === this.selectedCategory;

            const matchStage = this.selectedStage === 'Semua'
                || startup.tahap_inkubasi === this.selectedStage;

            return matchSearch && matchCategory && matchStage;
        });
    },

    // Daftar slug yang lolos filter, dipakai kartu hasil render Blade (x-show)
    get visibleSlugs() {
        return this.filteredStartups.map((startup) => startup.slug);
    },

    // Reset semua filter ke kondisi awal
    resetFilters() {
        this.search = '';
        this.selectedCategory = 'Semua';
        this.selectedStage = 'Semua';
    },

    // Buka modal detail startup berdasarkan slug yang dipilih
    openModal(slug) {
        const found = this.startups.find((startup) => startup.slug === slug);

        if (!found) {
            return;
        }

        this.selectedStartup = found;
        this.modalImageFailed = false; // reset fallback gambar setiap kali modal dibuka
        this.modalOpen = true;
        document.body.style.overflow = 'hidden'; // cegah scroll latar belakang
    },

    // Tutup modal detail startup
    closeModal() {
        this.modalOpen = false;
        document.body.style.overflow = '';
    },

    // Kelas warna badge tahap inkubasi (Warm Gold khusus Pendanaan/Ekspansi)
    badgeStageClass(tahap) {
        const map = {
            'Ideasi': 'bg-sage text-forest',
            'Validasi': 'bg-sagemid text-forest',
            'Pendanaan': 'bg-gold text-goldink',
            'Ekspansi': 'bg-gold text-goldink',
        };

        return map[tahap] || 'bg-sage text-forest';
    },
}));

Alpine.start();
