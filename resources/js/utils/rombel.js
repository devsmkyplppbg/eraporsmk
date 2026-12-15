// jenis_rombel 16 = rombel mata pelajaran pilihan, namanya sama dengan rombel reguler
// (dua "X TKJ"), jadi wajib diberi penanda supaya bisa dibedakan saat memilih.
export const labelRombel = item => Number(item.jenis_rombel) === 16
  ? `${item.nama} (Matpel Pilihan)`
  : item.nama
