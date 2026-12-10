export default [
  {
    title: 'Pengaturan',
    icon: { icon: 'tabler-tool' },
    children: [
      {
        title: 'Umum',
        to: 'pengaturan-umum',
        icon: { icon: 'tabler-settings' },
        action: 'read',
        subject: 'Administrator',
      },
      {
        title: 'Akses Pengguna',
        to: 'pengaturan-pengguna',
        icon: { icon: 'tabler-lock' },
        action: 'read',
        subject: 'Administrator',
      },
      {
        title: 'Backup/Restore Database',
        to: 'pengaturan-backup-restore',
        icon: { icon: 'tabler-database' },
        action: 'read',
        subject: 'Administrator',
      },
    ],
  },
]
