// Editor daftar cakupan layanan di form CMS: tambah, hapus, dan pindah baris.
// Dipakai oleh resources/views/components/admin/scope-editor.blade.php.
// Rincian ditulis satu baris = satu poin; server mengubahnya menjadi daftar (StoreBusinessActivityRequest).
export default (initial = []) => ({
    rows: [],
    nextKey: 0,

    init() {
        const list = Array.isArray(initial) ? initial : Object.values(initial);
        this.rows = list.map((row) => this.makeRow(row));
    },

    // Rincian dari server berupa daftar; di textarea ditampilkan satu baris per poin
    makeRow(row = {}) {
        const items = Array.isArray(row.items) ? row.items.join('\n') : (row.items ?? '');

        return { key: this.nextKey++, title: row.title ?? '', description: row.description ?? '', items };
    },

    add() {
        this.rows.push(this.makeRow());
    },

    remove(index) {
        this.rows.splice(index, 1);
    },

    move(index, step) {
        const target = index + step;
        if (target < 0 || target >= this.rows.length) return;

        [this.rows[index], this.rows[target]] = [this.rows[target], this.rows[index]];
    },
});