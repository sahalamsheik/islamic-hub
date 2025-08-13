<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Masjid extends Model
{
    use HasFactory;
    protected $fillable = [
        'name','address','contact_number','committee_info','latitude','longitude','added_by'
    ];

    public function addedBy()
    {
        return $this->belongsTo(User::class,'added_by');
    }
}
