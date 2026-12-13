export default [
  {
    title: 'Wali Kelas',
    icon: { icon: 'tabler-copy' },
    children: [
      {
        title: 'Catatan Sikap',
        to: 'walas-catatan-sikap',
        icon: { icon: 'tabler-user-check' },
        action: 'read',
        subject: 'Wali',
      },
      {
        title: 'Praktik Kerja Lapangan',
        to: 'walas-pkl',
        icon: { icon: 'tabler-briefcase' },
        action: 'read',
        subject: 'Wali',
      },
      {
        title: 'Ketidakhadiran',
        to: 'walas-ketidakhadiran',
        icon: { icon: 'tabler-calendar-x' },
        action: 'read',
        subject: 'Wali',
      },
      {
        title: 'Nilai Ekstrakurikuler',
        to: 'walas-nilai-ekstrakurikuler',
        icon: { icon: 'tabler-trophy' },
        action: 'read',
        subject: 'Wali',
      },
      {
        title: 'Kokurikuler',
        to: 'walas-kokurikuler',
        icon: { icon: 'tabler-puzzle' },
        action: 'read',
        subject: 'Wali',
      },
      {
        title: 'Catatan Wali Kelas',
        to: 'walas-catatan-walas',
        icon: { icon: 'tabler-notes' },
        action: 'read',
        subject: 'Wali',
      },
      {
        title: 'Kenaikan Kelas',
        to: 'walas-kenaikan-kelas',
        icon: { icon: 'tabler-stairs-up' },
        subject: 'Kenaikan',
        action: 'read',
      },
      {
        title: 'Cetak Rapor',
        to: 'walas-cetak-rapor',
        icon: { icon: 'tabler-printer' },
        action: 'read',
        subject: 'Wali',
      },
      {
        title: 'Unduh Leger',
        to: 'walas-unduh-legger',
        icon: { icon: 'tabler-download' },
        action: 'read',
        subject: 'Wali',
      },
    ],
  },
  {
    title: 'Wali Kelas (Matpil)',
    icon: { icon: 'tabler-copy' },
    children: [
      {
        title: 'Unduh Leger',
        to: 'walas-unduh-legger-matpil',
        icon: { icon: 'tabler-download' },
        action: 'read',
        subject: 'Pilihan',
      },
    ],
  },
  {
    // Admin saja: Cetak Rapor kelas mana pun (isi sama dengan Wali Kelas → Cetak Rapor, termasuk ZIP)
    title: 'Cetak Rapor Kelas',
    to: 'cetak-rapor-kelas',
    icon: { icon: 'tabler-printer' },
    action: 'read',
    subject: 'Administrator',
  },
  {
    // Admin saja: transkrip Kelas X–XII (siswa aktif & alumni)
    title: 'Transkrip Nilai',
    icon: { icon: 'tabler-certificate' },
    action: 'read',
    subject: 'Administrator',
    children: [
      {
        title: 'Semua Kelas',
        to: 'transkrip-nilai',
        icon: { icon: 'tabler-files' },
        action: 'read',
        subject: 'Administrator',
      },
      {
        title: 'Kelas XII',
        to: 'transkrip-nilai-kelas-xii',
        icon: { icon: 'tabler-school' },
        action: 'read',
        subject: 'Administrator',
      },
    ],
  },
]
