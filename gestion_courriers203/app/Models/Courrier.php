<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Courrier extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference',
        'type',
        'subject',
        'description',
        'service_id',
        'employer_id',
        'status',
        'courrier_status',
        'priority',
        'date_reception',
        'date_envoi',
        'date_limite',
        'deadline',
        'date_traitement',
        'fichier',  // ✅ استعمل fichier (مفرد)
    ];

    protected $casts = [
        'date_reception' => 'date',
        'date_envoi' => 'date',
        'date_limite' => 'date',
        'deadline' => 'date',
        'date_traitement' => 'date',
        'fichier' => 'array',  // ✅ تحويل JSON إلى مصفوفة
    ];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function employer()
    {
        return $this->belongsTo(Employer::class);
    }

    public function documents()
    {
        return $this->hasMany(Document::class);
    }
}