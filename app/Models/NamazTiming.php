<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NamazTiming extends Model
{
    use HasFactory;
    protected $fillable = ['country_code','timings_json'];

    protected $casts = [
        'timings_json' => 'array',
    ];
}
