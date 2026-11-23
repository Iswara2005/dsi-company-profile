// Geser-dan-lepas (drag & drop) untuk mengurutkan baris tabel di CMS, memakai fitur bawaan browser.
// Dipakai oleh resources/views/components/admin/table.blade.php (prop "sortable").
// Urutan baru dikirim lewat form biasa (tanpa fetch), lalu halaman dimuat ulang.
export default () => ({
    dragged: null,
    before: '',

    start(event) {
        const row = event.target.closest('tr[data-id]');
        if (!row) return;

        this.dragged = row;
        this.before = this.ids().join(',');
        event.dataTransfer.effectAllowed = 'move';
        event.dataTransfer.setData('text/plain', row.dataset.id); // dibutuhkan Firefox

        // Ditunda satu frame agar bayangan yang ikut kursor tidak ikut transparan
        requestAnimationFrame(() => row.classList.add('opacity-40'));
    },

    // Baris yang sedang digeser langsung dipindah ke atas/bawah baris yang dilewati kursor
    over(event) {
        if (!this.dragged) return;

        const row = event.target.closest('tr[data-id]');
        if (!row || row === this.dragged) return;

        const box = row.getBoundingClientRect();
        const after = event.clientY > box.top + box.height / 2;

        row.parentNode.insertBefore(this.dragged, after ? row.nextSibling : row);
    },

    end() {
        if (!this.dragged) return;

        this.dragged.classList.remove('opacity-40');
        this.dragged = null;

        // Simpan hanya jika urutannya benar-benar berubah
        if (this.ids().join(',') !== this.before) this.save();
    },

    ids() {
        return [...this.$el.querySelectorAll('tbody tr[data-id]')].map((row) => row.dataset.id);
    },

    save() {
        const form = this.$el.querySelector('form');
        const inputs = this.ids().map((id) => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'ids[]';
            input.value = id;

            return input;
        });

        form.querySelector('[data-inputs]').replaceChildren(...inputs);
        form.submit();
    },
});