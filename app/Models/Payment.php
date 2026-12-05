<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = ['transaction_id', 'jumlah_dibayar', 'metode', 'tanggal', 'status'];
    public function transaction() { return $this->belongsTo(Transaction::class); }
}
