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
        return { key: this.nextKey++, ...blank, ...row };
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