// Penampil foto layar penuh: zoom, geser, cubit dua jari, dan pintasan keyboard.
// Dipakai oleh resources/views/components/web/image-lightbox.blade.php
export default () => ({
    show: false,
    src: '',
    title: '',
    loaded: false,
    scale: 1,
    x: 0,
    y: 0,
    min: 1,
    max: 5,
    dragging: false,
    start: { x: 0, y: 0 },
    pointers: {},
    lastDistance: 0,

    openWith(detail) {
        this.src = detail.src;
        this.title = detail.title;
        this.loaded = false;
        this.reset();
        this.show = true;
        this.$nextTick(() => this.$refs.close.focus());
    },

    close() {
        this.show = false;
    },

    reset() {
        this.scale = 1;
        this.x = 0;
        this.y = 0;
    },

    setScale(value) {
        this.scale = Math.min(this.max, Math.max(this.min, value));
        this.clamp();
    },

    zoomIn() {
        this.setScale(this.scale + 0.5);
    },

    zoomOut() {
        this.setScale(this.scale - 0.5);
    },

    toggleZoom() {
        if (this.scale > 1) {
            this.reset();
        } else {
            this.setScale(2.5);
        }
    },

    // Batasi geseran agar foto tidak keluar dari area tampil
    clamp() {
        if (this.scale <= 1) {
            this.x = 0;
            this.y = 0;

            return;
        }

        const maxX = Math.max(0, (this.$refs.img.offsetWidth * this.scale - this.$refs.stage.clientWidth) / 2);
        const maxY = Math.max(0, (this.$refs.img.offsetHeight * this.scale - this.$refs.stage.clientHeight) / 2);

        this.x = Math.min(maxX, Math.max(-maxX, this.x));
        this.y = Math.min(maxY, Math.max(-maxY, this.y));
    },

    onWheel(event) {
        this.setScale(this.scale * (event.deltaY < 0 ? 1.15 : 1 / 1.15));
    },

    pointerDown(event) {
        this.pointers[event.pointerId] = { x: event.clientX, y: event.clientY };
        event.currentTarget.setPointerCapture(event.pointerId);
        this.dragging = true;
        this.start = { x: event.clientX - this.x, y: event.clientY - this.y };
        this.lastDistance = 0;
    },

    pointerMove(event) {
        if (! this.pointers[event.pointerId]) {
            return;
        }

        this.pointers[event.pointerId] = { x: event.clientX, y: event.clientY };
        const points = Object.values(this.pointers);

        if (points.length === 2) {
            const distance = Math.hypot(points[0].x - points[1].x, points[0].y - points[1].y);

            if (this.lastDistance) {
                this.setScale(this.scale * distance / this.lastDistance);
            }

            this.lastDistance = distance;

            return;
        }

        if (this.scale > 1) {
            this.x = event.clientX - this.start.x;
            this.y = event.clientY - this.start.y;
            this.clamp();
        }
    },

    pointerUp(event) {
        delete this.pointers[event.pointerId];
        this.lastDistance = 0;
        this.dragging = Object.keys(this.pointers).length > 0;

        const remaining = Object.values(this.pointers)[0];

        if (remaining) {
            this.start = { x: remaining.x - this.x, y: remaining.y - this.y };
        }
    },

    onKey(event) {
        if (! this.show) {
            return;
        }

        if (event.key === 'Escape') {
            this.close();
        } else if (event.key === '+' || event.key === '=') {
            this.zoomIn();
        } else if (event.key === '-') {
            this.zoomOut();
        } else if (event.key === '0') {
            this.reset();
        }
    },
});