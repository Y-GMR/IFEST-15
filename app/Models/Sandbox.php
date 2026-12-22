<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sandbox extends Model
{
    use HasFactory;

    public const PERSONAL_RULES = [
        'grade' => 'required|integer|in:10,11,12',
        'institution' => 'required|string|max:255',
        'phone' => 'required|string|max:20',
        'gender' => 'required|in:pria,perempuan',
        'birth_date' => 'required|date|before:today',
    ];

    protected $attributes = [
        'status_note' => 'Terima kasih telah mendaftar. Silakan cek pengumuman secara berkala dan jangan lupa mengisi berkas pendaftaran.',
    ];

    protected $fillable = [
        'user_id',
        'grade',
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
