import Alpine from 'alpinejs';
import carousel from './components/carousel';
import imageLightbox from './components/image-lightbox';
import listEditor from './components/list-editor';
import photoGallery from './components/photo-gallery';
import scopeEditor from './components/scope-editor';
import sortableRows from './components/sortable-rows';
import whatsappForm from './components/whatsapp-form';

window.Alpine = Alpine;

// Logika Alpine yang panjang disimpan di sini (GUIDE bagian 8), dipanggil di Blade lewat x-data="nama"
Alpine.data('carousel', carousel);
Alpine.data('imageLightbox', imageLightbox);
Alpine.data('listEditor', listEditor);
Alpine.data('photoGallery', photoGallery);
Alpine.data('scopeEditor', scopeEditor);
Alpine.data('sortableRows', sortableRows);
Alpine.data('whatsappForm', whatsappForm);

Alpine.start();