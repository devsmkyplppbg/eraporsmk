export default [
  {
    title: 'Wali Kelas',
    icon: { icon: 'ph-copy-duotone' },
    children: [
      {
        title: 'Catatan Sikap',
        to: 'walas-catatan-sikap',
        icon: { icon: 'ph-hand-pointing-duotone' },
        action: 'read',
        subject: 'Wali',
      },
      {
        title: 'Praktik Kerja Lapangan',
        to: 'walas-pkl',
        icon: { icon: 'ph-hand-pointing-duotone' },
        action: 'read',
        subject: 'Wali',
      },
      {
        title: 'Ketidakhadiran',
        to: 'walas-ketidakhadiran',
        icon: { icon: 'ph-hand-pointing-duotone' },
        action: 'read',
        subject: 'Wali',
      },
      {
        title: 'Nilai Ekstrakurikuler',
        to: 'walas-nilai-ekstrakurikuler',
        icon: { icon: 'ph-hand-pointing-duotone' },
        action: 'read',
        subject: 'Wali',
      },
      {
        title: 'Kokurikuler',
        to: 'walas-kokurikuler',
        icon: { icon: 'ph-hand-pointing-duotone' },
        action: 'read',
        subject: 'Wali',
      },
      {
        title: 'Catatan Wali Kelas',
        to: 'walas-catatan-walas',
        icon: { icon: 'ph-hand-pointing-duotone' },
        action: 'read',
        subject: 'Wali',
      },
      {
        title: 'Kenaikan Kelas',
        to: 'walas-kenaikan-kelas',
        icon: { icon: 'ph-hand-pointing-duotone' },
        subject: 'Kenaikan',
        action: 'read',
      },
      {
        title: 'Cetak Rapor',
        to: 'walas-cetak-rapor',
        icon: { icon: 'ph-hand-pointing-duotone' },
        action: 'read',
        subject: 'Wali',
      },
      {
        title: 'Unduh Leger',
        to: 'walas-unduh-legger',
        icon: { icon: 'ph-hand-pointing-duotone' },
        action: 'read',
        subject: 'Wali',
      },
    ],
  },
  {
    title: 'Wali Kelas (Matpil)',
    icon: { icon: 'ph-copy-duotone' },
    children: [
      {
        title: 'Unduh Leger',
        to: 'walas-unduh-legger-matpil',
        icon: { icon: 'ph-hand-pointing-duotone' },
        action: 'read',
        subject: 'Pilihan',
      },
    ]
  },
]
