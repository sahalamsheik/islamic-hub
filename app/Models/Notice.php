<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notice extends Model
{
    use HasFactory;
    protected $fillable = ['title','body','country','posted_by'];

    public function postedBy(){ return $this->belongsTo(User::class,'posted_by'); }
}
