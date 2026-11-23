// Carousel geser manual. Dipakai oleh resources/views/components/web/carousel.blade.php
export default () => ({
    canScroll: false,
    atStart: true,
    atEnd: false,

    init() {
        this.$nextTick(() => this.update());
    },

    update() {
        const track = this.$refs.track;

        this.canScroll = track.scrollWidth > track.clientWidth + 1;
        this.atStart = track.scrollLeft <= 1;
        this.atEnd = track.scrollLeft + track.clientWidth >= track.scrollWidth - 1;
    },

    move(direction) {
        const card = this.$refs.track.firstElementChild;

        if (! card) {
            return;
        }

        // 24 = jarak antar kartu (gap-6)
        this.$refs.track.scrollBy({ left: direction * (card.offsetWidth + 24), behavior: 'smooth' });
    },
});