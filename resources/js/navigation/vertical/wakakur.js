export default [
  {
    title: 'Monitoring',
    icon: { icon: 'tabler-chart-histogram' },
    children: [
      {
        icon: { icon: 'tabler-chart-bar' },
        title: 'Nilai Akademik',
        to: 'monitoring-penilaian',
        subject: 'Waka',
        action: 'read',
      },
      {
        icon: { icon: 'tabler-puzzle' },
        title: 'Nilai Projek',
        to: 'monitoring-nilai-projek',
        subject: 'Waka',
        action: 'read',
      },
      {
        icon: { icon: 'tabler-trophy' },
        title: 'Nilai Ekstrakurikuler',
        to: 'monitoring-nilai-ekskul',
        subject: 'Waka',
        action: 'read',
      },
      {
        icon: { icon: 'tabler-certificate' },
        title: 'Nilai UKK',
        to: 'monitoring-nilai-ukk',
        subject: 'Waka',
        action: 'read',
      },
      {
        icon: { icon: 'tabler-briefcase' },
        title: 'Nilai PKL',
        to: 'monitoring-nilai-pkl',
        subject: 'Waka',
        action: 'read',
      },
      {
        icon: { icon: 'tabler-printer' },
        title: 'Cetak Rapor Semester',
        to: 'monitoring-cetak-rapor',
        subject: 'Waka',
        action: 'read',
      },
      {
        icon: { icon: 'tabler-download' },
        title: 'Unduh Leger',
        to: 'monitoring-unduh-legger',
        subject: 'Waka',
        action: 'read',
      },
    ],
  },
]
