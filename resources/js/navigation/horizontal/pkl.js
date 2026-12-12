export default [
  {
    title: 'Praktik Kerja Lapangan',
    icon: { icon: 'tabler-briefcase' },
    children: [
      {
        title: 'Perencanaan',
        to: 'pkl-perencanaan',
        icon: { icon: 'tabler-calendar-event' },
        action: 'read',
        subject: 'Pkl',
      },
      {
        title: 'Penilaian',
        to: 'pkl-penilaian',
        icon: { icon: 'tabler-clipboard-check' },
        action: 'read',
        subject: 'Pkl',
      },
      {
        title: 'Ketidakhadiran',
        to: 'pkl-ketidakhadiran',
        icon: { icon: 'tabler-calendar-x' },
        action: 'read',
        subject: 'Pkl',
      },
      {
        title: 'Daftar Nilai',
        to: 'pkl-nilai',
        icon: { icon: 'tabler-report' },
        action: 'read',
        subject: 'Pkl',
      },
    ],
  },
]
