<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use App\Models\PesertaDidik;
use App\Models\Pembelajaran;
use App\Models\RombonganBelajar;
use App\Models\Semester;

class LeggerNilaiKurmerExport implements FromView, ShouldAutoSize
{
    use Exportable;
    public function query(array $data)
    {
        $this->rombongan_belajar = $data['rombongan_belajar'];
        $this->rombongan_belajar_id = $data['rombongan_belajar_id'];
        $this->merdeka = $data['merdeka'];
        $this->sekolah_id = $data['sekolah_id'];
		$this->semester_id = $data['semester_id'];
		
        return $this;
    }
	public function view(): View
    {
        $data_siswa = PesertaDidik::whereHas('anggota_rombel', function($query){
            $query->where('rombongan_belajar_id', $this->rombongan_belajar_id);
        })->with([
            'anggota_rombel' => function($query){
                $query->where('rombongan_belajar_id', $this->rombongan_belajar_id);
                $query->with(['absensi']);
            },
            'anggota_pilihan' => function($query){
                $query->where('semester_id', $this->semester_id);
            }
        ])->orderByRaw('LOWER(nama) ASC')->get();
		$all_pembelajaran = Pembelajaran::with(['rombongan_belajar'])->where(function($query){
            $query->whereHas('rombongan_belajar', function($query){
                $query->where('sekolah_id', $this->sekolah_id);
                $query->where('semester_id', $this->semester_id);
                $query->where('guru_id', $this->rombongan_belajar->guru_id);
            });
            $query->whereNotNull('kelompok_id');
            $query->whereNotNull('no_urut');
            $query->whereNull('induk_pembelajaran_id');
        })->orderBy('kelompok_id', 'asc')->orderBy('no_urut', 'asc')->get();
		$semester = Semester::find($this->semester_id);
		// rata-rata nilai akhir semua mapel per siswa untuk ranking
		$rata_rata = [];
		foreach ($data_siswa as $siswa) {
			$nilai_list = [];
			foreach ($all_pembelajaran as $pembelajaran) {
				if ($this->merdeka) {
					$anggota_id = $pembelajaran->rombongan_belajar->jenis_rombel == 1
						? $siswa->anggota_rombel->anggota_rombel_id
						: ($siswa->anggota_pilihan->anggota_rombel_id ?? null);
					$nilai = $anggota_id
						? $pembelajaran->nilai_akhir_kurmer()->where('anggota_rombel_id', $anggota_id)->first()
						: null;
				} else {
					$anggota_id = $pembelajaran->rombongan_belajar->jenis_rombel == 1
						? $siswa->anggota_rombel->anggota_rombel_id
						: ($siswa->anggota_pilihan->anggota_rombel_id ?? null);
					$nilai = $anggota_id
						? $pembelajaran->nilai_akhir_pengetahuan()->where('anggota_rombel_id', $anggota_id)->first()
						: null;
				}
				if ($nilai) {
					$nilai_list[] = $nilai->nilai;
				}
			}
			$rata_rata[$siswa->peserta_didik_id] = count($nilai_list) ? array_sum($nilai_list) / count($nilai_list) : null;
		}
		// ranking: nilai rata-rata tertinggi peringkat 1; nilai sama peringkat sama (competition ranking). Tanpa nilai (tidak ada mapel dinilai) tidak diranking.
		$sorted = collect($rata_rata)->filter(fn($rata) => $rata !== null)->sortDesc();
		$ranking = [];
		$posisi = 0;
		$nilai_sebelumnya = null;
		$peringkat_sebelumnya = null;
		foreach ($sorted as $peserta_didik_id => $rata) {
			$posisi++;
			$peringkat = ($nilai_sebelumnya !== null && (float) $rata === (float) $nilai_sebelumnya)
				? $peringkat_sebelumnya
				: $posisi;
			$ranking[$peserta_didik_id] = $peringkat;
			$nilai_sebelumnya = $rata;
			$peringkat_sebelumnya = $peringkat;
		}
		$params = array(
			'data_siswa' => $data_siswa,
			'all_pembelajaran'	=> $all_pembelajaran,
            'rombongan_belajar' => RombonganBelajar::with(['sekolah'])->find($this->rombongan_belajar_id),
            'merdeka' => $this->merdeka,
            'tahun_ajaran' => $semester->nama,
			'ranking' => $ranking,
			'rata_rata' => $rata_rata,
		);
		return view('laporan.legger_nilai_kurmer', $params);
    }
}
