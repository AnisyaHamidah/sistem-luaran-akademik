<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MahasiswaHki extends Model
{
    use HasFactory;

    protected $table = 'mahasiswa_hki_fti';

    protected $fillable = [
        'nm_mhs',
        'nim',
        'tahun',
        'judul_karya',
        'kegiatan', // default selalu 'HKI' di controller
        'file_upload'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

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
}
