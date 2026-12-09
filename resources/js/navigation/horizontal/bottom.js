export default [
  {
    title: 'Lainnya',
    icon: { icon: 'ph-list-duotone' },
    children: [
      {
        icon: { icon: 'ph-user-duotone' },
        to: 'profile',
        title: 'Profil Pengguna',
        subject: 'Web',
        action: 'read',
      },
      {
        icon: { icon: 'ph-download-simple-duotone' },
        to: 'unduhan',
        title: 'Pusat Unduhan',
        subject: 'Web',
        action: 'read',
      },
      {
        icon: { icon: 'ph-laptop-duotone' },
        to: 'changelog',
        title: ' Daftar Perubahan',
        subject: 'Administrator',
        action: 'read',
      },
      {
        icon: { icon: 'ph-terminal-window-duotone' },
        to: 'check-update',
        title: 'Cek Pembaharuan',
        subject: 'Administrator',
        action: 'read',
      },
    ]
  }
]
