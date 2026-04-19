<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TestMaster extends Model
{
    use HasFactory;

    protected $table = 'test_masters';

    protected $fillable = [
        'test_name',
        'slug',
        'category',
        'description',
        'is_active'
    ];

    public function test()
    {
        return $this->hasMany(Test::class, 'test_master_id');
    }
}
