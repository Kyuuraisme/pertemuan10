<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class transaksiBuku extends Model
{
    protected $table = 'transaksi_buku';
    protected $Fillable = ['id_user', 'nama_buku', 'tanggal_transaksi', 'total_harga', 'status','id_user'];
    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }
    
}
