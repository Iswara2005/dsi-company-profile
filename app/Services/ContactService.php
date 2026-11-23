<?php

namespace App\Services;

use App\Helpers\UploadHelper;
use App\Models\ContactPage;
use Illuminate\Http\UploadedFile;
use Throwable;

class ContactService
{
    // ---------- Admin ----------

    /**
     * Data kontak (hanya satu data). Jika tabel masih kosong, yang dikembalikan adalah
     * isi awal dari config/company.php (belum tersimpan) agar website tidak kosong.
     */
    public function contact(): ContactPage
    {
        return ContactPage::first() ?? new ContactPage($this->defaults());
    }

    /**
     * @param  array<string, mixed>  $data  isian teks (hero, alamat, link peta, telepon, WhatsApp, email)
     */
    public function update(array $data, ?UploadedFile $image = null, bool $removeImage = false): ContactPage
    {
        $contact = $this->contact();
        $oldPath = $contact->hero_image;
        $newPath = null;

        try {
            if ($image) {
                $newPath = $data['hero_image'] = UploadHelper::store($image, 'contact');
            } elseif ($removeImage) {
                $data['hero_image'] = null;
            }

            $contact->fill($data)->save();
        } catch (Throwable $e) {
            UploadHelper::delete($newPath); // bersihkan file yatim, lalu lempar ulang
            throw $e;
        }

        // Hapus file lama hanya setelah DB berhasil
        if (array_key_exists('hero_image', $data)) {
            UploadHelper::delete($oldPath);
        }

        return $contact;
    }

    /**
     * Isi awal dari config/company.php. Dipakai seeder dan sebagai cadangan
     * selama tabel contact_pages masih kosong.
     */
    public function defaults(): array
    {
        $hero = config('company.heroes.contact');

        return [
            'hero_image' => $hero['image'],
            'hero_title' => $hero['title'],
            'hero_description' => $hero['description'],
            'address' => config('company.address'),
            'maps_url' => config('company.maps_url'),
            'maps_embed_url' => config('company.maps_embed_url'),
            'phone' => config('company.phone'),
            'whatsapp_number' => config('company.whatsapp.number'),
            'email' => config('company.email'),
        ];
    }

    // ---------- Halaman publik ----------

    /**
     * Data kontak untuk view publik (halaman Kontak, footer, dan ajakan menghubungi). Bentuk:
     * hero (image, title, description, button), address, maps_url, maps_embed_url,
     * phone, phone_link, whatsapp_number, email.
     */
    public function content(): array
    {
        $contact = $this->contact();

        return [
            'hero' => [
                'image' => $contact->hero_image_url,
                'title' => $contact->hero_title,
                'description' => $contact->hero_description,
                'button' => null,
            ],
            'address' => $contact->address,
            'maps_url' => $contact->maps_url,
            'maps_embed_url' => $contact->maps_embed_url,
            'phone' => $contact->phone,
            'phone_link' => $contact->phone_link,
            'whatsapp_number' => $contact->whatsapp_number,
            'email' => $contact->email,
        ];
    }
}
