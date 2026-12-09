export default [
  {
    title: 'Referensi',
    icon: { icon: 'ph-list-duotone' },
    children: [
      {
        title: 'Referensi GTK',
        icon: { icon: 'ph-graduation-cap-duotone' },
        action: 'read',
        subject: 'Ref_Guru',
        children: [
          {
            title: 'Guru',
            to: 'referensi-gtk-guru',
            icon: { icon: 'ph-graduation-cap-duotone' },
            action: 'read',
            subject: 'Ref_Guru',
          },
          {
            title: 'Tendik',
            to: 'referensi-gtk-tendik',
            icon: { icon: 'ph-graduation-cap-duotone' },
            action: 'read',
            subject: 'Ref_Guru',
          },
          {
            title: 'Instruktur',
            to: 'referensi-gtk-instruktur',
            icon: { icon: 'ph-graduation-cap-duotone' },
            action: 'read',
            subject: 'Ref_Guru',
          },
          {
            title: 'Asesor',
            to: 'referensi-gtk-asesor',
            icon: { icon: 'ph-graduation-cap-duotone' },
            action: 'read',
            subject: 'Ref_Guru',
          },
        ]
      },
      {
        title: 'Rombongan Belajar',
        icon: { icon: 'ph-buildings-duotone' },
        action: 'read',
        subject: 'Ref_Rombel',
        children: [
          {
            title: 'Reguler',
            to: 'referensi-rombongan-belajar-reguler',
            icon: { icon: 'ph-buildings-duotone' },
            action: 'read',
            subject: 'Ref_Rombel',
          },
          {
            title: 'Matpel Pilihan',
            to: 'referensi-rombongan-belajar-matpel-pilihan',
            icon: { icon: 'ph-buildings-duotone' },
            action: 'read',
            subject: 'Ref_Rombel',
          },
        ]
      },
      {
        title: 'Peserta Didik',
        icon: { icon: 'ph-users-three-duotone' },
        children: [
          {
            title: 'PD Aktif',
            to: 'referensi-peserta-didik-aktif',
            icon: { icon: 'ph-users-three-duotone' },
            action: 'read',
            subject: 'Ref_Siswa',
          },
          {
            title: 'PD Keluar',
            to: 'referensi-peserta-didik-keluar',
            icon: { icon: 'ph-users-three-duotone' },
            action: 'read',
            subject: 'Ref_Siswa_Keluar',
            color: 'error',
          },
          {
            title: 'Password PD',
            to: 'referensi-peserta-didik-password',
            icon: { icon: 'ph-hand-heart-duotone' },
            action: 'read',
            subject: 'Password_pd',
            color: 'error',
          },
        ]
      },
      {
        title: 'Mata Pelajaran',
        to: 'referensi-mata-pelajaran',
        icon: { icon: 'ph-list-checks-duotone' },
        action: 'read',
        subject: 'Administrator',
      },
      {
        title: 'Ekstrakurikuler',
        to: 'referensi-ekstrakurikuler',
        icon: { icon: 'ph-person-simple-run-duotone' },
        action: 'read',
        subject: 'Administrator',
      },
      {
        title: 'DUDI',
        to: 'referensi-dudi',
        icon: { icon: 'ph-briefcase-duotone' },
        action: 'read',
        subject: 'Administrator',
      },
      {
        title: 'Kompetensi Dasar',
        to: 'referensi-kompetensi-dasar',
        icon: { icon: 'ph-hand-pointing-duotone' },
        action: 'read',
        subject: 'Guru',
      },
      {
        title: 'Capaian Pembelajaran',
        to: 'referensi-capaian-pembelajaran',
        icon: { icon: 'ph-hand-pointing-duotone' },
        action: 'read',
        subject: 'Guru',
      },
      {
        title: 'Tujuan Pembelajaran',
        to: 'referensi-tujuan-pembelajaran',
        icon: { icon: 'ph-hand-pointing-duotone' },
        action: 'read',
        subject: 'Guru',
      },
      {
        title: 'Bobot Penilaian',
        to: 'referensi-bobot-penilaian',
        icon: { icon: 'ph-hand-pointing-duotone' },
        action: 'read',
        subject: 'Guru',
      },
      {
        title: 'Uji Kompetensi Keahlian',
        to: 'referensi-ukk',
        icon: { icon: 'ph-hand-pointing-duotone' },
        action: 'read',
        subject: 'Kaprog',
      },
    ],
  },
]
