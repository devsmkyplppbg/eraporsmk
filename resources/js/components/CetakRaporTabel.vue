<script setup>
import { buatZipPdf } from '@/utils/zipPdf'
import { fileUrl } from '@/utils/fileUrl'

const props = defineProps({
  siswa: { type: Array, default: () => [] },
  form: { type: Object, required: true },
  namaRombel: { type: String, default: '' },
})

const dokumen = computed(() => {
  const f = props.form

  // Kurikulum lama tanpa rapor semester di server: jangan tawarkan tautan yang 404.
  const akademik = f.is_new_ppa
    ? item => fileUrl(`/cetak/rapor-akademik/${item.peserta_didik_id}/${f.sekolah_id}/${f.semester_id}`)
    : (f.merdeka || f.is_ppa)
      ? item => fileUrl(`/cetak/rapor-nilai-akhir/${item.anggota_rombel.anggota_rombel_id}/${f.sekolah_id}/${f.semester_id}`)
      : null

  return [
    { kunci: 'depan', label: 'Halaman Depan', url: item => fileUrl(`/cetak/rapor-cover/${item.peserta_didik_id}/${f.sekolah_id}/${f.semester_id}`) },
    akademik && { kunci: 'akademik', label: 'Rapor Akademik', url: akademik },
    f.merdeka && !f.is_new_ppa && { kunci: 'p5', label: 'Rapor P5', url: item => fileUrl(`/cetak/rapor-p5/${item.anggota_rombel.anggota_rombel_id}/${f.semester_id}`) },
    { kunci: 'pendukung', label: 'Dokumen Pendukung', url: item => fileUrl(`/cetak/rapor-pelengkap/${item.peserta_didik_id}/${f.sekolah_id}/${f.semester_id}`) },
  ].filter(Boolean)
})

const labelPdf = (doc, siswa) => `Buka PDF ${doc.label} untuk ${siswa.nama} (tab baru)`

// Susun ZIP di browser agar satu kelas tidak menunggu dalam satu permintaan server.
const zip = ref({ jalan: false, label: '', selesai: 0, total: 0, sekarang: '', gagal: [] })
const hasilZip = ref({ tampil: false, pesan: '', gagal: [] })
const bersihkanNama = teks => String(teks || '').replace(/[\\/:*?"<>|]+/g, ' ').replace(/\s+/g, ' ').trim()

const unduhZip = async doc => {
  const siswa = props.siswa
  if (!siswa.length || zip.value.jalan) return
  zip.value = { jalan: true, label: doc.label, selesai: 0, total: siswa.length, sekarang: '', gagal: [] }

  const berkas = new Array(siswa.length)
  let antre = 0

  // 3 PDF sekaligus: cukup cepat tanpa membebani server.
  const pekerja = async () => {
    while (antre < siswa.length) {
      const i = antre++
      const item = siswa[i]

      zip.value.sekarang = item.nama
      try {
        const res = await fetch(doc.url(item), { credentials: 'same-origin' })
        const jenis = res.headers.get('content-type') || ''
        if (!res.ok || !jenis.includes('pdf')) throw new Error(`HTTP ${res.status}`)
        berkas[i] = {
          nama: `${String(i + 1).padStart(2, '0')}. ${bersihkanNama(item.nama)} - ${doc.label}.pdf`,
          isi: new Uint8Array(await res.arrayBuffer()),
        }
      } catch (e) {
        zip.value.gagal.push(item.nama)
      } finally {
        zip.value.selesai++
      }
    }
  }

  await Promise.all([pekerja(), pekerja(), pekerja()])

  const ada = berkas.filter(Boolean)
  if (ada.length) {
    const tautan = document.createElement('a')

    tautan.href = URL.createObjectURL(buatZipPdf(ada))
    tautan.download = `${doc.label} - ${bersihkanNama(props.namaRombel) || 'Kelas'}.zip`
    document.body.appendChild(tautan)
    tautan.click()
    tautan.remove()
    setTimeout(() => URL.revokeObjectURL(tautan.href), 60000)
  }
  hasilZip.value = {
    tampil: true,
    pesan: ada.length
      ? `${ada.length} PDF ${doc.label} berhasil dimasukkan ke ZIP.`
      : `Tidak ada PDF ${doc.label} yang berhasil dibuat.`,
    gagal: [...zip.value.gagal],
  }
  zip.value.jalan = false
}
</script>

<template>
  <template v-if="siswa.length">
    <VCardText class="pt-0">
      <p class="text-body-2 mb-2">
        Unduh PDF satu kelas berdasarkan jenis dokumen:
      </p>
      <div
        class="d-flex flex-wrap gap-2"
        role="group"
        aria-label="Unduh satu kelas"
      >
        <VBtn
          v-for="doc in dokumen"
          :key="doc.kunci"
          variant="outlined"
          color="on-surface"
          prepend-icon="tabler-file-zip"
          :disabled="zip.jalan"
          :loading="zip.jalan && zip.label === doc.label"
          @click="unduhZip(doc)"
        >
          {{ doc.label }} (ZIP)
        </VBtn>
      </div>
      <div
        v-if="zip.jalan"
        class="mt-3"
      >
        <VProgressLinear
          :model-value="zip.total ? (zip.selesai / zip.total) * 100 : 0"
          color="primary"
          height="8"
          rounded
        />
        <div class="text-caption mt-1">
          Menyiapkan {{ zip.label }}: {{ zip.selesai }} / {{ zip.total }} ({{ zip.sekarang }}). Jangan tutup halaman ini.
        </div>
      </div>
    </VCardText>
    <VTable v-if="$vuetify.display.smAndUp">
      <thead>
        <tr>
          <th scope="col">
            Peserta Didik
          </th>
          <th
            v-for="doc in dokumen"
            :key="doc.kunci"
            scope="col"
            class="text-center"
          >
            {{ doc.label }}
          </th>
        </tr>
      </thead>
      <tbody>
        <tr
          v-for="item in siswa"
          :key="item.peserta_didik_id"
        >
          <td>
            <ProfileSiswa :item="item" />
          </td>
          <td
            v-for="doc in dokumen"
            :key="doc.kunci"
            class="text-center"
          >
            <VBtn
              icon="tabler-file-type-pdf"
              variant="text"
              color="on-surface"
              :aria-label="labelPdf(doc, item)"
              :title="labelPdf(doc, item)"
              :href="doc.url(item)"
              target="_blank"
              rel="noopener noreferrer"
            />
          </td>
        </tr>
      </tbody>
    </VTable>
    <ul
      v-else
      class="student-documents"
    >
      <li
        v-for="item in siswa"
        :key="item.peserta_didik_id"
      >
        <ProfileSiswa :item="item" />
        <div class="student-documents__links">
          <VBtn
            v-for="doc in dokumen"
            :key="doc.kunci"
            variant="text"
            color="on-surface"
            size="small"
            prepend-icon="tabler-file-type-pdf"
            :aria-label="labelPdf(doc, item)"
            :href="doc.url(item)"
            target="_blank"
            rel="noopener noreferrer"
          >
            {{ doc.label }}
          </VBtn>
        </div>
      </li>
    </ul>
  </template>
  <VCardText
    v-else
    class="text-medium-emphasis"
  >
    Tidak ada rapor untuk ditampilkan.
  </VCardText>
  <VDialog
    v-model="hasilZip.tampil"
    max-width="480"
  >
    <DialogCloseBtn @click="hasilZip.tampil = false" />
    <VCard>
      <VCardTitle class="pt-4">
        Unduh ZIP
      </VCardTitle>
      <VCardText>
        <div>{{ hasilZip.pesan }}</div>
        <div
          v-if="hasilZip.gagal.length"
          class="mt-3 text-error"
        >
          {{ hasilZip.gagal.length }} PDF gagal dibuat. Buka PDF siswa berikut satu per satu:
          <ul class="mt-1 ms-4">
            <li
              v-for="nama in hasilZip.gagal"
              :key="nama"
            >
              {{ nama }}
            </li>
          </ul>
        </div>
      </VCardText>
      <VCardActions>
        <VSpacer />
        <VBtn
          prepend-icon="tabler-x"
          color="primary"
          @click="hasilZip.tampil = false"
        >
          Tutup
        </VBtn>
      </VCardActions>
    </VCard>
  </VDialog>
</template>

<style scoped>
.student-documents {
  padding: 0;
  margin: 0;
  list-style: none;
}

.student-documents > li {
  padding: 1rem;
  border-block-start: thin solid rgba(var(--v-border-color), var(--v-border-opacity));
}

.student-documents__links {
  display: flex;
  flex-wrap: wrap;
  gap: 0.5rem;
  margin-block-start: 0.5rem;
}
</style>
