<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Workshop extends Model
{
    use HasFactory;

    protected $attributes = [
        'status_note' => 'Terima kasih telah mendaftar. Silakan cek pengumuman secara berkala dan jangan lupa mengisi berkas pendaftaran.',
    ];

    protected $fillable = [
        'user_id',
        'institution',
        'payment',
        'twibbon',
        'ktm',
        'follow_story',
        'phone',
        'gender',
        'birth_date',
        'status',
        'status_note',
        'presence',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
