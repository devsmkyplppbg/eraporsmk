export default [
  {
    title: 'Pengaturan',
    icon: { icon: 'ph-wrench-duotone' },
    children: [
      {
        title: 'Umum',
        to: 'pengaturan-umum',
        icon: { icon: 'ph-gear-duotone' },
        action: 'read',
        subject: 'Administrator',
      },
      {
        title: 'Akses Pengguna',
        to: 'pengaturan-pengguna',
        icon: { icon: 'ph-lock-key-duotone' },
        action: 'read',
        subject: 'Administrator',
      },
      {
        title: 'Backup/Restore Database',
        to: 'pengaturan-backup-restore',
        icon: { icon: 'ph-database-duotone' },
        action: 'read',
        subject: 'Administrator',
      },
    ],
  },
]
