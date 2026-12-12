export default [
  {
    title: 'Nilai Projek',
    icon: { icon: 'tabler-file-check' },
    children: [
      {
        title: 'Perencanaan',
        to: 'projek-perencanaan',
        icon: { icon: 'tabler-calendar-event' },
        action: 'read',
        subject: 'Projek',
      },
      {
        title: 'Penilaian',
        to: 'projek-penilaian',
        icon: { icon: 'tabler-clipboard-check' },
        action: 'read',
        subject: 'Projek',
      },
    ],
  },
]
