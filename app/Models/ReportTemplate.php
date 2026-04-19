<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ReportTemplate extends Model
{
    use HasFactory;

    protected $fillable = [
        'franchises_id',
        'header_image',
        'footer_image',
    ];

    public function franchise()
    {
        return $this->belongsTo(Franchise::class, 'franchises_id');
    }
}
