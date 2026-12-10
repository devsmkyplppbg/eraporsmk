export default [
  {
    title: 'Sinkronisasi',
    icon: { icon: 'tabler-refresh' },
    children: [
      {
        title: 'Tarik Dapodik',
        to: 'sinkronisasi-dapodik',
        icon: { icon: 'tabler-download' },
        action: 'read',
        subject: 'Administrator',
      },
      {
        title: 'Kirim Nilai ke Dapodik',
        to: 'sinkronisasi-kirim-nilai-dapodik',
        icon: { icon: 'tabler-database' },
        action: 'read',
        subject: 'Administrator',
      },
      {
        title: 'Kirim Data e-Rapor',
        to: 'sinkronisasi-erapor',
        icon: { icon: 'tabler-upload' },
        action: 'read',
        subject: 'Administrator',
      },
    ],
  },
]
