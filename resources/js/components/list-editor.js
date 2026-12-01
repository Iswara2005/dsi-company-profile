// Editor daftar baris di form CMS (misi, keunggulan): tambah, hapus, dan pindah baris.
// Dipakai oleh resources/views/components/admin/repeater.blade.php.
// 'blank' = isi baris baru, mis. { text: '' }; baris dari server digabung di atasnya.
export default (initial = [], blank = {}) => ({
    rows: [],
    nextKey: 0,

    init() {
        const list = Array.isArray(initial) ? initial : Object.values(initial);
        this.rows = list.map((row) => this.makeRow(row));
    },

    makeRow(row = {}) {
        const merged = { key: this.nextKey++, ...blank, ...row };

        // saved_url = foto yang sudah tersimpan, dipakai untuk mengembalikan pratinjau jika pilihan file dibatalkan
        return { ...merged, saved_url: merged.image_url ?? '' };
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

    // Pratinjau foto di baris yang punya isian bertipe 'image'
    pickImage(row, event) {
        const file = event.target.files[0];
        row.image_url = file ? URL.createObjectURL(file) : row.saved_url;
    },
});