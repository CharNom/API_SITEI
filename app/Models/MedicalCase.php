<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MedicalCase extends Model
{
    protected $fillable = [
    'user_id', 
    'tanggal_tindakan', 
    'jenis_kelamin', 
    'umur', 
    'diagnosis', 
    'tindakan', 
    'jenis_kasus', 
    'jenis_anestesi', 
    'dpjp_name', 
    'catatan', 
    'status'
    ];

    protected $casts = [
        'diagnosis' => 'array',
        'tanggal_tindakan' => 'date'
    ];

    public function user() {
      return $this->belongsTo(User::class, 'user_id');
    }
}
