<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pegawai extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'pegawai';

    protected $fillable = [
        'nip',
        'nama_lengkap',
        'jenis_kelamin',
        'jabatan_id',
        'skpd_id',
        'unit_kerja_id',
        'nama_golongan',
        'nama_pangkat',
        'alamat_lengkap',
    ];

    public function jabatan()
    {
        return $this->belongsTo(Jabatan::class, 'jabatan_id');
    }

    public function skpd()
    {
        return $this->belongsTo(Skpd::class, 'skpd_id');
    }

    protected $hidden = [
        'id',
        'skpd_id',
        'unit_kerja_id',
        'jabatan_id',
    ];

    public function unitKerja()
    {
        return $this->belongsTo(UnitKerja::class, 'unit_kerja_id');
    }
}