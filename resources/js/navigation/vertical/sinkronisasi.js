export default [
  {
    title: 'Sinkronisasi',
    icon: { icon: 'ph-arrows-clockwise-duotone' },
    children: [
      {
        title: 'Tarik Dapodik',
        to: 'sinkronisasi-dapodik',
        icon: { icon: 'ph-download-simple-duotone' },
        action: 'read',
        subject: 'Administrator',
      },
      {
        title: 'Kirim Nilai ke Dapodik',
        to: 'sinkronisasi-kirim-nilai-dapodik',
        icon: { icon: 'ph-database-duotone' },
        action: 'read',
        subject: 'Administrator',
      },
      {
        title: 'Kirim Data e-Rapor',
        to: 'sinkronisasi-erapor',
        icon: { icon: 'ph-upload-simple-duotone' },
        action: 'read',
        subject: 'Administrator',
      },
    ],
  },
]
