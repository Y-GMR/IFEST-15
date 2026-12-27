<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    use HasFactory;

    public const CTF_SIZE = 3;

    protected $attributes = [
        'status_note' => 'Terima kasih telah mendaftar. Silakan cek pengumuman secara berkala dan jangan lupa mengisi berkas pendaftaran.',
    ];

    protected $fillable = [
        'name',
        'institution',
        'address',
        'competition',
        'teacher_name',
        'teacher_phone',
        'link_proj',
        'link_deploy',
        'payment',
        'follow_story_twibbon',
        'ktm',
        'student_card',
        'approval_letter',
        'status',
        'status_note',
        'user_id'
    ];

    public function members()
    {
        return $this->hasMany(Member::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
