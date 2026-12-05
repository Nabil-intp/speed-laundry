<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = ['kode', 'customer_id', 'service_id', 'berat', 'harga', 'subtotal', 'tanggal_masuk', 'tanggal_selesai', 'status'];
    public function customer() { return $this->belongsTo(Customer::class); }
    public function service() { return $this->belongsTo(Service::class); }
    public function payments() { return $this->hasMany(Payment::class); }
    public function getSisaAttribute() { return $this->subtotal - $this->payments->sum('jumlah_dibayar'); }
}
