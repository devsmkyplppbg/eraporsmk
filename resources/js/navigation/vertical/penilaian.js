export default [
  {
    title: 'Nilai Akademik',
    icon: { icon: 'ph-list-checks-duotone' },
    children: [
      {
        title: 'Asesmen Sumatif',
        to: 'nilai-akademik-asesmen-sumatif',
        icon: { icon: 'ph-hand-pointing-duotone' },
        action: 'read',
        subject: 'Guru',
      },
      {
        title: 'Nilai Akhir',
        to: 'nilai-akademik-nilai-akhir',
        icon: { icon: 'ph-hand-pointing-duotone' },
        action: 'read',
        subject: 'Guru',
      },
      {
        title: 'Capaian Kompetensi',
        to: 'nilai-akademik-capaian-kompetensi',
        icon: { icon: 'ph-hand-pointing-duotone' },
        action: 'read',
        subject: 'Guru',
      },
      {
        title: 'Penilaian Sikap',
        to: 'nilai-akademik-nilai-sikap',
        icon: { icon: 'ph-hand-pointing-duotone' },
        action: 'read',
        subject: 'Guru',
      },
      {
        title: 'Nilai Ekstrakurikuler',
        to: 'nilai-akademik-ekstrakurikuler',
        icon: { icon: 'ph-hand-pointing-duotone' },
        action: 'read',
        subject: 'Ekskul',
      },
    ],
  },
]
