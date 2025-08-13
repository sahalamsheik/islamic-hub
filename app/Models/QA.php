<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QA extends Model
{
    use HasFactory;
    protected $table = 'qas';
    protected $fillable = ['asked_by','question','answered_by','answer','status'];

    public function asker(){ return $this->belongsTo(User::class,'asked_by'); }
    public function answerer(){ return $this->belongsTo(User::class,'answered_by'); }
}
