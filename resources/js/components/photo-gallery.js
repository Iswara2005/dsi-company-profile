// Pratinjau foto galeri (klik untuk memperbesar, panah untuk berpindah foto).
// Dipakai oleh resources/views/components/web/gallery-grid.blade.php
export default (photos) => ({
    photos,
    current: null,

    open(index) {
        this.current = index;
        document.body.classList.add('overflow-hidden');
        this.$nextTick(() => this.$refs.close.focus());
    },

    close() {
        this.current = null;
        document.body.classList.remove('overflow-hidden');
    },

    next() {
        this.current = (this.current + 1) % this.photos.length;
    },

    prev() {
        this.current = (this.current - 1 + this.photos.length) % this.photos.length;
    },
});