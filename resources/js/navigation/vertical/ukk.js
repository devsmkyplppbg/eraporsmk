export default [
  {
    title: 'Nilai UKK',
    icon: { icon: 'tabler-password-user' },
    children: [
      {
        title: 'Perencanaan',
        to: 'ukk-perencanaan',
        icon: { icon: 'tabler-calendar-event' },
        action: 'read',
        subject: 'Kaprog',
      },
      {
        title: 'Penilaian',
        to: 'ukk-penilaian',
        icon: { icon: 'tabler-clipboard-check' },
        action: 'read',
        subject: 'Internal',
      },
    ],
  },
]
