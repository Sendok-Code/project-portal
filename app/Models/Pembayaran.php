<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * A payment transaction header (table `bayarmhsw`). TrxID: 1 = payment in,
 * -1 = withdrawal/refund ("tarik"). The amount is allocated against specific
 * Tagihan lines via PembayaranDetail rows.
 */
class Pembayaran extends Model
{
    protected $table = 'bayarmhsw';
    protected $primaryKey = 'BayarMhswID';
    public $incrementing = false;
    protected $keyType = 'string';

    const CREATED_AT = 'TanggalBuat';
    const UPDATED_AT = 'TanggalEdit';

    protected $fillable = [
        'BayarMhswRef', 'KodeID', 'COAID', 'TahunID', 'RekeningID', 'PMBID', 'MhswID', 'Autodebet',
        'TrxID', 'PMBMhswID', 'Bank', 'BuktiSetoran', 'Tanggal', 'Jumlah', 'JumlahLain', 'CicilanID',
        'Proses', 'Keterangan', 'Cetak', 'NA',
    ];

    protected function casts(): array
    {
        return [
            'Tanggal' => 'date',
            'Jumlah' => 'integer',
        ];
    }

    public function mahasiswa()
    {
        return $this->belongsTo(Mhsw::class, 'MhswID', 'MhswID');
    }

    public function tahun()
    {
        return $this->belongsTo(Tahun::class, 'TahunID', 'TahunID');
    }

    public function detail()
    {
        return $this->hasMany(PembayaranDetail::class, 'BayarMhswID', 'BayarMhswID');
    }

    /**
     * BayarMhswID is a plain string PK with no AUTO_INCREMENT (legacy
     * schema). Generates a sequential, human-readable receipt number.
     */
    public static function nextId(): string
    {
        $seq = (int) static::count() + 1;

        return 'BYR'.now()->format('Ymd').str_pad((string) $seq, 5, '0', STR_PAD_LEFT);
    }
}
