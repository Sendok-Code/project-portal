<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Allocation of a Pembayaran (payment) against a specific Tagihan line
 * (table `bayarmhsw2`). Sum of Jumlah across a Tagihan's allocations is
 * kept in sync with Tagihan.Dibayar.
 */
class PembayaranDetail extends Model
{
    protected $table = 'bayarmhsw2';
    protected $primaryKey = 'BayarMhsw2ID';
    public $incrementing = false;
    protected $keyType = 'int';

    const CREATED_AT = 'TanggalBuat';
    const UPDATED_AT = 'TanggalEdit';

    protected $fillable = [
        'BayarMhsw2Ref', 'BayarMhswID', 'BIPOTMhswID', 'BIPOTNamaID', 'Jumlah', 'NA',
    ];

    protected function casts(): array
    {
        return [
            'Jumlah' => 'integer',
        ];
    }

    public function pembayaran()
    {
        return $this->belongsTo(Pembayaran::class, 'BayarMhswID', 'BayarMhswID');
    }

    public function tagihan()
    {
        return $this->belongsTo(Tagihan::class, 'BIPOTMhswID', 'BIPOTMhswID');
    }

    /**
     * BayarMhsw2ID is a plain bigint PK with no AUTO_INCREMENT (legacy
     * schema), so callers must generate the next value before creating a row.
     */
    public static function nextId(): int
    {
        return (int) (static::max('BayarMhsw2ID') ?? 0) + 1;
    }
}
