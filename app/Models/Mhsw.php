<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Mhsw extends Authenticatable
{
    protected $table = 'mhsw';
    protected $primaryKey = 'MhswID';
    public $incrementing = false;
    protected $keyType = 'string';

    // Legacy schema tracks record creation/edit via TanggalBuat/TanggalEdit
    // instead of created_at/updated_at, so point Eloquent's timestamps at them.
    const CREATED_AT = 'TanggalBuat';
    const UPDATED_AT = 'TanggalEdit';

    /**
     * Fields intentionally left out of $fillable: auth/identity columns
     * (MhswID, Login, Password, LevelID, token, KDPIN, PasswordMicrosoft),
     * audit columns (LoginBuat/TanggalBuat/LoginEdit/TanggalEdit), and
     * access-control flags (Blokir, akses_terakhir). These must be set
     * explicitly by controllers/services, never via mass assignment.
     */
    protected $guarded = [
        'MhswID', 'Login', 'Password', 'LevelID', 'token', 'KDPIN', 'PasswordMicrosoft',
        'LoginBuat', 'TanggalBuat', 'LoginEdit', 'TanggalEdit', 'Blokir', 'akses_terakhir',
    ];

    protected $hidden = [
        'Password', 'PasswordMicrosoft', 'token', 'KDPIN', 'email_vrf_code',
    ];

    protected function casts(): array
    {
        return [
            'TanggalMasuk' => 'date',
            'TanggalLahir' => 'date',
            'TanggalLulus' => 'date',
            'TanggalBuat' => 'datetime',
            'TanggalEdit' => 'datetime',
            'IPK' => 'decimal:2',
            'IPKAsalPT' => 'decimal:2',
            'Blokir' => 'string',
        ];
    }

    /**
     * Legacy passwords are stored as raw MD5 (varchar(32)), not bcrypt.
     * Auth::attempt()'s default hash check won't work against this column,
     * so login flows must call this explicitly (see AuthController).
     */
    public function checkPassword(string $plain): bool
    {
        return hash_equals((string) $this->Password, md5($plain));
    }

    public function setPasswordAttribute(string $plain): void
    {
        $this->attributes['Password'] = md5($plain);
    }

    public function prodi()
    {
        return $this->belongsTo(Prodi::class, 'ProdiID', 'ProdiID');
    }

    public function program()
    {
        return $this->belongsTo(Program::class, 'ProgramID', 'ProgramID');
    }

    public function statusMhsw()
    {
        return $this->belongsTo(StatusMhsw::class, 'StatusMhswID', 'StatusMhswID');
    }

    public function statusAwal()
    {
        return $this->belongsTo(StatusAwal::class, 'StatusAwalID', 'StatusAwalID');
    }

    public function agama()
    {
        return $this->belongsTo(Agama::class, 'Agama', 'Agama');
    }

    public function krs()
    {
        return $this->hasMany(Krs::class, 'MhswID', 'MhswID');
    }

    public function khs()
    {
        return $this->hasMany(Khs::class, 'MhswID', 'MhswID');
    }

    public function tagihan()
    {
        return $this->hasMany(Tagihan::class, 'MhswID', 'MhswID');
    }

    public function pembayaran()
    {
        return $this->hasMany(Pembayaran::class, 'MhswID', 'MhswID');
    }

    public function kkn()
    {
        return $this->hasMany(Kkn::class, 'MhswID', 'MhswID');
    }

    public function wisudawan()
    {
        return $this->hasMany(Wisudawan::class, 'MhswID', 'MhswID');
    }

    public function konsentrasi()
    {
        return $this->belongsTo(Konsentrasi::class, 'KonsentrasiID', 'KonsentrasiID');
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'KelasID', 'KelasID');
    }

    public function ajuanCuti()
    {
        return $this->hasMany(AjuanCuti::class, 'MhswID', 'MhswID');
    }

    public function prosesStatusMhsw()
    {
        return $this->hasMany(ProsesStatusMhsw::class, 'MhswID', 'MhswID');
    }

    public function penasehatAkademik()
    {
        return $this->belongsTo(Dosen::class, 'PenasehatAkademik', 'Login');
    }

    public function ta()
    {
        return $this->hasOne(Ta::class, 'MhswID', 'MhswID')->where('NA', 'N');
    }

    /**
     * The legacy `mhsw` table has ~40 NOT NULL columns with no database
     * default (a quirk of the original schema). Fill them with a neutral
     * empty value on creation so inserts don't fail under strict SQL mode.
     */
    protected static function booted(): void
    {
        static::saving(function (Mhsw $mhsw) {
            $stringDefaults = [
                'KDPIN', 'TahunGantiStatus', 'Skripsi', 'KelasID', 'TanggalLahirIjazah',
                'InstansiIbu', 'InstansiAyah', 'PangkatGolAyah', 'NIPAyah', 'PenghasilanAyah',
                'PenghasilanIbu', 'PangkatGolIbu', 'NIPIbu', 'Instansi', 'Jabatan', 'AlamatKantor',
                'TeleponKantor', 'PropinsiAsalID', 'TotalSKSPindah', 'SKPenyetaraan', 'NomerAlumni',
                'token', 'origin', 'NIK', 'LINE', 'email_vrf_code', 'FileIjazah', 'Instagram',
                'Whatsapp', 'UkuranJaket', 'Foto2', 'PasswordMicrosoft', 'id_registrasi_mahasiswa',
                'jenis_daftar_PDDIKTI',
            ];
            foreach ($stringDefaults as $attribute) {
                if (blank($mhsw->{$attribute})) {
                    $mhsw->{$attribute} = '';
                }
            }

            $textDefaults = ['FotoWisuda', 'Website', 'Catatan', 'AKM_PDDIKTI', 'error_desc'];
            foreach ($textDefaults as $attribute) {
                if (blank($mhsw->{$attribute})) {
                    $mhsw->{$attribute} = '';
                }
            }

            $intDefaults = ['KurikulumID', 'TotalSKS_', 'akses_terakhir', 'totalSKS_PDDIKTI', 'BIPOTID'];
            foreach ($intDefaults as $attribute) {
                if (is_null($mhsw->{$attribute})) {
                    $mhsw->{$attribute} = 0;
                }
            }

            if (is_null($mhsw->KonversiNilai)) {
                $mhsw->KonversiNilai = 0;
            }
        });
    }
}
