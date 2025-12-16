<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class KaryaDosen extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'karya_dosens';

    protected $fillable = [
        'nama_dosen',
        'judul_karya',
        'prodi',
        'jenis_karya',
        'tahun_pembuatan',
        'deskripsi',
        'file_karya',
    ];

    protected $dates = [
        'deleted_at'
    ];

    protected $casts = [
        'tahun_pembuatan' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the file URL for karya
     */
    public function getFileUrlAttribute()
    {
        if ($this->file_karya) {
            return asset('storage/' . $this->file_karya);
        }
        return null;
    }

    /**
     * Get the file name only
     */
    public function getFileNameAttribute()
    {
        if ($this->file_karya) {
            return basename($this->file_karya);
        }
        return null;
    }

    /**
     * Scope untuk filter berdasarkan program studi
     */
    public function scopeByProdi($query, $prodi)
    {
        return $query->where('prodi', $prodi);
    }

    /**
     * Scope untuk filter berdasarkan jenis karya
     */
    public function scopeByJenisKarya($query, $jenisKarya)
    {
        return $query->where('jenis_karya', $jenisKarya);
    }

    /**
     * Scope untuk filter berdasarkan tahun
     */
    public function scopeByTahun($query, $tahun)
    {
        return $query->where('tahun_pembuatan', $tahun);
    }
}
