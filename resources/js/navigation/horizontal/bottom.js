export default [
  {
    title: 'Lainnya',
    icon: { icon: 'tabler-menu' },
    children: [
      {
        icon: { icon: 'tabler-user' },
        to: 'profile',
        title: 'Profil Pengguna',
        subject: 'Web',
        action: 'read',
      },
      {
        icon: { icon: 'tabler-download' },
        to: 'unduhan',
        title: 'Pusat Unduhan',
        subject: 'Web',
        action: 'read',
      },
      {
        icon: { icon: 'tabler-device-laptop' },
        to: 'changelog',
        title: ' Daftar Perubahan',
        subject: 'Administrator',
        action: 'read',
      },
      {
        icon: { icon: 'tabler-terminal' },
        to: 'check-update',
        title: 'Cek Pembaharuan',
        subject: 'Administrator',
        action: 'read',
      },
    ]
  }
]
