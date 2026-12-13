@php
    $sections = [
        'Panduan e-Rapor SMK' => [
            'Instalasi aplikasi e-Rapor SMK' => 'https://drive.google.com/file/d/16Y8zR9aGE5B7pJUqMh9f15t0dmglom53/view?usp=sharing',
            'Panduan penggunaan untuk admin' => 'https://drive.google.com/file/d/1qo7zEbzcfCPGEtvoq3Lip_bZ3XE8c0uU/view?usp=drive_link',
            'Panduan penggunaan untuk guru' => 'https://drive.google.com/file/d/1r0lyGxrSZs45KcItw1lk6Jkn2nby8hff/view?usp=drive_link',
        ],
        'Panduan dan pedoman kurikulum' => [
            'Permen Nomor 12 Tahun 2024 tentang Kurikulum pada PAUD Dikdasmen' => 'https://drive.google.com/file/d/11Cg3Sx83yP8eskY4_P-MWVUaX3_uZqCC/view?usp=drive_link',
            'Panduan Pembelajaran dan Asesmen Kurikulum Merdeka' => 'https://drive.google.com/file/d/1VWJ3MGrc9q12z3VOAfTO8WwxbGuaw_WN/view?usp=share_link',
            'Panduan Penguatan Projek Profil Pelajar Pancasila' => 'https://drive.google.com/file/d/104vUWWHkAaXit-nxiTXDLP4ktM7zJX6K/view?usp=sharing',
            'Dimensi, Elemen, dan Subelemen Profil Pelajar Pancasila pada Kurikulum Merdeka' => 'https://drive.google.com/file/d/1uCrllxH1uPdGp1A0AenWiGkdvA0f1isV/view?usp=share_link',
            'Pedoman Pembelajaran dan Asesmen Kurikulum 2013' => 'https://drive.google.com/file/d/19tP2LIclhq0a5phMsBnlVQuzdZynPeRV/view?usp=share_link',
        ],
        'Kurikulum Merdeka untuk SMK' => [
            'Standar Nasional Pendidikan' => 'https://bit.ly/PP57SNP',
            'Standar Kompetensi Lulusan' => 'https://bit.ly/permendikbudristek5SKL',
            'Standar Isi' => 'https://bit.ly/permedikbudristek7StandarIsi',
            'Standar Proses' => 'https://bit.ly/permendikbudristek16StandarProses',
            'Standar Penilaian' => 'https://bit.ly/permendikbudristek21StandarPenilaian',
            'Spektrum Keahlian, Struktur Kurikulum, dan Linieritas' => 'https://bit.ly/PerubahanKepmendikbudristek56',
            'Konsentrasi Keahlian' => 'https://bit.ly/SKKaBSKAP024KonsentrasiKeahlian',
            'Capaian Pembelajaran' => 'https://bit.ly/SKKaBSKAP033CapaianPembelajaran',
            'Panduan Pembelajaran dan Asesmen' => 'https://bit.ly/panduanPembelajarandanAsesmen',
            'Panduan Pengembangan KOS' => 'https://bit.ly/PanduanPengembanganKOS',
            'Panduan P5' => 'https://bit.ly/PanduanP5',
            'Dimensi, Elemen, dan Subelemen Profil Pelajar Pancasila' => 'https://bit.ly/kepKaBSKAP9DimensiElemenSubelemenProfilPelajarPancasila',
            'Buku Saku Kurikulum Merdeka' => 'https://bit.ly/BukusakuKurikulumMerdeka',
            'Platform Merdeka Mengajar' => 'https://bit.ly/platformMerdekaMengajar',
            'Pusat Penguatan Karakter' => 'https://bit.ly/PusatPenguatanKarakter',
            'Satuan Pendidikan Pelaksana Implementasi Kurikulum Merdeka' => 'https://bit.ly/SKKaBSKAP044SatpenIKM',
            'Panduan Implementasi BK' => 'https://bit.ly/PanduanImplementasiBK',
            'Pedoman dan Instrumen UKK SMK Tahun 2025' => 'https://drive.google.com/file/d/1dkKy_uf83UtCwOLyzJYuRa6MMgoWcvdJ/view?usp=sharing',
        ],
    ];
@endphp
@foreach ($sections as $heading => $links)
    <section class="download-section" aria-labelledby="download-group-{{ $loop->index }}">
        <h2 id="download-group-{{ $loop->index }}">{{ $heading }}</h2>
        <ul>
            @foreach ($links as $title => $url)
                <li><a href="{{ $url }}" target="_blank" rel="noopener noreferrer">{{ $title }}<span class="tabler-external-link" aria-hidden="true"></span></a></li>
            @endforeach
        </ul>
    </section>
@endforeach
