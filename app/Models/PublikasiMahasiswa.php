<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PublikasiMahasiswa extends Model
{
    use HasFactory;

    protected $table = 'publikasi_mahasiswa_fti';

    protected $fillable = [
        'nm_mhs',
        'nim',
        'tahun',
        'judul_karya',
        'kegiatan',
        'jenis_publikasi',
        'file_upload'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /**
     * Get the formatted jenis publikasi attribute
     */
    public function getFormattedJenisPublikasiAttribute()
    {
        return match($this->jenis_publikasi) {
            'buku' => 'Buku',
            'jurnal_artikel' => 'Jurnal / Artikel',
            'media_massa' => 'Media Massa',
            default => ucfirst($this->jenis_publikasi)
        };
    }

    /**
     * Get the formatted kegiatan attribute
     */
    public function getFormattedKegiatanAttribute()
    {
        return match($this->kegiatan) {
            'Publikasi' => 'Publikasi',
            'Karya' => 'Karya',
            'Produk' => 'Produk',
            'Hki' => 'HKI',
            default => $this->kegiatan
        };
    }

    /**
     * Get the file URL
     */
    public function getFileUrlAttribute()
    {
        return $this->file_upload ? asset('storage/' . $this->file_upload) : null;
    }

    /**
     * Get the file name only
     */
    public function getFileNameAttribute()
    {
        return $this->file_upload ? basename($this->file_upload) : null;
    }

    /**
     * Get badge class for jenis publikasi
     */
    public function getJenisPublikasiBadgeClassAttribute()
    {
        return match($this->jenis_publikasi) {
            'buku' => 'badge-danger',
            'jurnal_artikel' => 'badge-success',
            'media_massa' => 'badge-info',
            default => 'badge-secondary'
        };
    }

    /**
     * Get badge class for kegiatan
     */
    public function getKegiatanBadgeClassAttribute()
    {
        return match($this->kegiatan) {
            'Publikasi' => 'badge-primary',
            'Karya' => 'badge-success',
            'Produk' => 'badge-info',
            'Hki' => 'badge-warning',
            default => 'badge-secondary'
        };
    }
}
