// Form yang menyusun pesan lalu membuka WhatsApp (tidak dikirim ke server).
// Dipakai oleh resources/views/components/web/whatsapp-form.blade.php
export default (number, company) => ({
    number,
    company,
    name: '',
    topic: '',
    message: '',

    send() {
        let text = 'Halo ' + this.company + ', saya ' + this.name.trim() + '.';

        if (this.topic) {
            text += '\nBidang yang ditanyakan: ' + this.topic;
        }

        text += '\n\n' + this.message.trim();

        window.open('https://wa.me/' + this.number + '?text=' + encodeURIComponent(text), '_blank', 'noopener');
    },
});