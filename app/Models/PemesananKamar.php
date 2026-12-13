<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class PemesananKamar extends Model
{
    protected $table = 'pemesanan_kamar';
    public $timestamps = false;
    protected $fillable = ['user_id', 'email', 'nama_kamar', 'lantai', 'tipe_kamar_id', 'catatan'];
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function tipeKamar(): BelongsTo { return $this->belongsTo(TipeKamar::class, 'tipe_kamar_id'); }
}