export default [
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
]
