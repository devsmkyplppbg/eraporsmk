<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class NilaiPkl extends Model
{
    use HasUuids;
    protected $table = 'nilai_pkl';
	protected $primaryKey = 'nilai_pkl_id';
	protected $guarded = [];
    /**
     * Masukan nilai (koma atau titik) menjadi angka 0..100 maksimal 2 desimal.
     * Null berarti kosong atau tidak sah, sehingga nilai lama dihapus.
     */
    public static function angka($nilai)
	{
		if(is_string($nilai)){
			$nilai = str_replace(',', '.', trim($nilai));
		}
		if($nilai === NULL || $nilai === '' || !is_numeric($nilai)){
			return NULL;
		}
		$nilai = round((float) $nilai, 2);
		return ($nilai >= 0 && $nilai <= 100) ? $nilai : NULL;
	}
    public function scopeTerencana($query)
	{
		// Nilai hanya berlaku selama TP-nya masih ada di rencana penilaian PKL.
		return $query->whereExists(function($query){
			$query->selectRaw('1')->from('tp_pkl')
				->whereColumn('tp_pkl.tp_id', 'nilai_pkl.tp_id')
				->whereColumn('tp_pkl.pkl_id', 'nilai_pkl.pkl_id');
		});
	}
    public function praktik_kerja_lapangan()
	{
		return $this->belongsTo(PraktikKerjaLapangan::class, 'pkl_id', 'pkl_id');
	}
    public function tp_pkl()
	{
		return $this->belongsTo(TpPkl::class, 'tp_id', 'tp_id');
	}
	public function tp()
	{
		return $this->belongsTo(TujuanPembelajaran::class, 'tp_id', 'tp_id');
	}
}
