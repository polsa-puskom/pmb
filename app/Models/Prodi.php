<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prodi extends Model
{
    use HasFactory;

    protected $table = 'prodi';

    protected $fillable = [
        'nama_prodi',
        'jenjang',
        'kode_jurusan',
        'akreditasi',
        'tes_ujian',
        'ujian',
        'tes_wawancara',
        'tes_kesehatan',
        'biaya_pendaftaran',
        'nilai_dibawah',
    ];

    protected $hidden = [
        'created_at',
        'updated_at'
    ];

    public function getProdi()
    {
        return $this->hasMany(Form::class);
    }

    public static function getProdiById($id)
    {
        return static::where('id', $id)->first() ?: null;
    }

    // Relationship to RegistrationFee
    public function registrationFee()
    {
        return $this->hasOne(RegistrationFee::class);
    }

    // Get active registration fee for this prodi
    public function getActiveRegistrationFee()
    {
        $registrationFee = RegistrationFee::where('prodi_id', $this->id)
            ->where('is_active', true)
            ->first();
            
        return $registrationFee ? $registrationFee->total_fee : 0;
    }
}
