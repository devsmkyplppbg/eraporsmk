export default [
  {
    title: 'Penilaian',
    icon: { icon: 'ph-list-checks-duotone' },
    children: [
      {
        title: 'Nilai Akademik',
        icon: { icon: 'ph-list-checks-duotone' },
        action: 'read',
        subject: 'Guru',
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
      {
        title: 'Nilai UKK',
        icon: { icon: 'ph-password-duotone' },
        children: [
          {
            title: 'Perencanaan',
            to: 'ukk-perencanaan',
            icon: { icon: 'ph-hand-pointing-duotone' },
            action: 'read',
            subject: 'Kaprog',
          },
          {
            title: 'Penilaian',
            to: 'ukk-penilaian',
            icon: { icon: 'ph-hand-pointing-duotone' },
            action: 'read',
            subject: 'Internal',
          },
        ],
      },
      {
        title: 'Nilai Projek',
        icon: { icon: 'ph-file-duotone' },
        children: [
          {
            title: 'Perencanaan',
            to: 'projek-perencanaan',
            icon: { icon: 'ph-hand-pointing-duotone' },
            action: 'read',
            subject: 'Projek',
          },
          {
            title: 'Penilaian',
            to: 'projek-penilaian',
            icon: { icon: 'ph-hand-pointing-duotone' },
            action: 'read',
            subject: 'Projek',
          },
        ],
      },
    ]
  }
]
