<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = ['nama', 'jenis', 'harga_per_kg', 'estimasi', 'deskripsi'];
    public function transactions() { return $this->hasMany(Transaction::class); }
}
