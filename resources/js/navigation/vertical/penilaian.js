export default [
  {
    title: 'Nilai Akademik',
    icon: { icon: 'tabler-list-check' },
    children: [
      {
        title: 'Asesmen Sumatif',
        to: 'nilai-akademik-asesmen-sumatif',
        icon: { icon: 'tabler-clipboard-check' },
        action: 'read',
        subject: 'Guru',
      },
      {
        title: 'Nilai Akhir',
        to: 'nilai-akademik-nilai-akhir',
        icon: { icon: 'tabler-report' },
        action: 'read',
        subject: 'Guru',
      },
      {
        title: 'Capaian Kompetensi',
        to: 'nilai-akademik-capaian-kompetensi',
        icon: { icon: 'tabler-target-arrow' },
        action: 'read',
        subject: 'Guru',
      },
      {
        title: 'Penilaian Sikap',
        to: 'nilai-akademik-nilai-sikap',
        icon: { icon: 'tabler-user-check' },
        action: 'read',
        subject: 'Guru',
      },
      {
        title: 'Nilai Ekstrakurikuler',
        to: 'nilai-akademik-ekstrakurikuler',
        icon: { icon: 'tabler-trophy' },
        action: 'read',
        subject: 'Ekskul',
      },
    ],
  },
]
