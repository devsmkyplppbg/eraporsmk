export default [
  {
    title: 'Referensi',
    icon: { icon: 'tabler-list' },
    children: [
      {
        title: 'Referensi GTK',
        icon: { icon: 'tabler-school' },
        action: 'read',
        subject: 'Ref_Guru',
        children: [
          {
            title: 'Guru',
            to: 'referensi-gtk-guru',
            icon: { icon: 'tabler-school' },
            action: 'read',
            subject: 'Ref_Guru',
          },
          {
            title: 'Tendik',
            to: 'referensi-gtk-tendik',
            icon: { icon: 'tabler-school' },
            action: 'read',
            subject: 'Ref_Guru',
          },
          {
            title: 'Instruktur',
            to: 'referensi-gtk-instruktur',
            icon: { icon: 'tabler-school' },
            action: 'read',
            subject: 'Ref_Guru',
          },
          {
            title: 'Asesor',
            to: 'referensi-gtk-asesor',
            icon: { icon: 'tabler-school' },
            action: 'read',
            subject: 'Ref_Guru',
          },
        ]
      },
      {
        title: 'Rombongan Belajar',
        icon: { icon: 'tabler-building' },
        action: 'read',
        subject: 'Ref_Rombel',
        children: [
          {
            title: 'Reguler',
            to: 'referensi-rombongan-belajar-reguler',
            icon: { icon: 'tabler-building' },
            action: 'read',
            subject: 'Ref_Rombel',
          },
          {
            title: 'Matpel Pilihan',
            to: 'referensi-rombongan-belajar-matpel-pilihan',
            icon: { icon: 'tabler-building' },
            action: 'read',
            subject: 'Ref_Rombel',
          },
        ]
      },
      {
        title: 'Peserta Didik',
        icon: { icon: 'tabler-users' },
        children: [
          {
            title: 'PD Aktif',
            to: 'referensi-peserta-didik-aktif',
            icon: { icon: 'tabler-users' },
            action: 'read',
            subject: 'Ref_Siswa',
          },
          {
            title: 'PD Keluar',
            to: 'referensi-peserta-didik-keluar',
            icon: { icon: 'tabler-users' },
            action: 'read',
            subject: 'Ref_Siswa_Keluar',
            color: 'error',
          },
          {
            title: 'Password PD',
            to: 'referensi-peserta-didik-password',
            icon: { icon: 'tabler-heart-handshake' },
            action: 'read',
            subject: 'Password_pd',
            color: 'error',
          },
        ]
      },
      {
        title: 'Mata Pelajaran',
        to: 'referensi-mata-pelajaran',
        icon: { icon: 'tabler-list-check' },
        action: 'read',
        subject: 'Administrator',
      },
      {
        title: 'Ekstrakurikuler',
        to: 'referensi-ekstrakurikuler',
        icon: { icon: 'tabler-run' },
        action: 'read',
        subject: 'Administrator',
      },
      {
        title: 'DUDI',
        to: 'referensi-dudi',
        icon: { icon: 'tabler-briefcase' },
        action: 'read',
        subject: 'Administrator',
      },
      {
        title: 'Kompetensi Dasar',
        to: 'referensi-kompetensi-dasar',
        icon: { icon: 'tabler-hand-finger-right' },
        action: 'read',
        subject: 'Guru',
      },
      {
        title: 'Capaian Pembelajaran',
        to: 'referensi-capaian-pembelajaran',
        icon: { icon: 'tabler-hand-finger-right' },
        action: 'read',
        subject: 'Guru',
      },
      {
        title: 'Tujuan Pembelajaran',
        to: 'referensi-tujuan-pembelajaran',
        icon: { icon: 'tabler-hand-finger-right' },
        action: 'read',
        subject: 'Guru',
      },
      {
        title: 'Bobot Penilaian',
        to: 'referensi-bobot-penilaian',
        icon: { icon: 'tabler-hand-finger-right' },
        action: 'read',
        subject: 'Guru',
      },
      {
        title: 'Uji Kompetensi Keahlian',
        to: 'referensi-ukk',
        icon: { icon: 'tabler-hand-finger-right' },
        action: 'read',
        subject: 'Kaprog',
      },
    ],
  },
]
