<script setup>
definePage({
  meta: {
    action: 'read',
    subject: 'Administrator',
    title: 'Cek Pembaharuan',
  },
})

const loadingBody = ref(true)
const data = shallowRef(null)
async function fetchData() {
  loadingBody.value = true
  try {
    data.value = await $api('/setting/check-update')
  } catch {
    data.value = null
  } finally {
    loadingBody.value = false
  }
}
onMounted(fetchData)
</script>

<template>
  <div>
    <VCard>
      <VCardItem class="pb-4">
        <VCardTitle>Cek Pembaharuan Aplikasi</VCardTitle>
      </VCardItem>
      <VDivider />
      <VCardText
        v-if="loadingBody"
        role="status"
      >
        <VProgressLinear
          indeterminate
          aria-label="Memeriksa pembaruan aplikasi"
        />
      </VCardText>
      <VCardText
        v-else-if="!data"
        class="update-state"
        role="alert"
      >
        Status pembaruan belum dapat dimuat.
        <VBtn
          variant="text"
          prepend-icon="tabler-refresh"
          @click="fetchData"
        >
          Coba lagi
        </VBtn>
      </VCardText>
      <VCardText
        v-else-if="data.tersedia"
        class="update-guide"
      >
        <p class="update-state mb-4">
          <VIcon
            icon="tabler-download"
            size="20"
          />Pembaruan aplikasi tersedia.
        </p>
        <template v-if="data.win">
          <ol type="a">
            <li>
              <strong>Manual</strong>
              <ul>
                <li>Buka Command Prompt (CMD) Run as Administrator</li>
                <li>Ketik <code>cd C:\eRaporSMK\dataweb</code> [enter]</li>
                <li>
                  Ketik <code>php artisan app:version --force</code>. Tunggu sampai proses update versi aplikasi
                  selesai.
                </li>
                <li>Pastikan di akhir informasi di Command Prompt, versi aplikasi sudah berubah</li>
                <li>Cek kembali aplikasi e-Rapor SMK, jika ada yang gagal silahkan laporkan ke Tim Helpdesk</li>
              </ul>
            </li>
            <li>
              <strong>Menggunakan file .bat</strong>
              <ul>
                <li>
                  Silahkan download file <strong>updater e-Rapor SMK v8.0.0.bat</strong> <a
                    href="https://drive.google.com/drive/folders/1gjKuWR0-17xa8m5v2WNvqRvmnMgqDk8a?usp=drive_link"
                    target="_blank"
                    rel="noopener noreferrer"
                  >disini</a>.
                </li>
                <li>
                  Buka file <strong>updater e-Rapor SMK v8.0.0.bat</strong> dengan cara klik kanan dan pilih Run as
                  Administartor.
                </li>
                <li>Tunggu sampai proses update versi aplikasi selesai.</li>
              </ul>
            </li>
          </ol>
        </template>
        <template v-else>
          <ul class="ps-4">
            <li>
              Buka aplikasi Putty, jika belum ada, silahkan unduh <a
                href="https://www.chiark.greenend.org.uk/~sgtatham/putty/latest.html"
                target="_blank"
                rel="noopener noreferrer"
              >disini</a>
              kemudian install
            </li>
            <li>Login ke SSH menggunakan username & password yang dimiliki</li>
            <li>
              Masuk ke root direktori aplikasi e-Rapor SMK di install.(Contoh <code>cd /var/www/html/erapor</code>
              [enter])
            </li>
            <li>
              Ketik <code>php artisan app:version --force</code>. Tunggu sampai proses update versi aplikasi selesai.
            </li>
            <li>Pastikan di akhir informasi di SSH, versi aplikasi sudah berubah</li>
            <li>Cek kembali aplikasi e-Rapor SMK, jika ada yang gagal silahkan laporkan ke Tim Helpdesk</li>
          </ul>
        </template>
      </VCardText>
      <VCardText
        v-else-if="!data.cekDiff?.invert"
        class="update-state"
        role="status"
      >
        <VIcon
          icon="tabler-circle-check"
          size="20"
        />Tidak ada pembaruan aplikasi.
      </VCardText>
      <VCardText
        v-if="!loadingBody && data?.cekDiff?.invert"
        class="update-guide"
      >
        <p class="update-state mb-4">
          <VIcon
            icon="tabler-brand-github"
            size="20"
          />Pembaruan tersedia di GitHub.
        </p>
        <p>Silahkan lakukan <code>git pull</code> atau <code>php artisan app:version --force</code></p>
      </VCardText>
    </VCard>
  </div>
</template>

<style scoped>
.update-state { display: flex; flex-wrap: wrap; align-items: center; gap: 0.5rem 0.75rem; }
.update-state .v-icon { color: rgb(var(--area-ink)); }
.update-guide { overflow-wrap: anywhere; }
.update-guide :is(ul, ol) { padding-inline-start: 1.35rem; }
.update-guide li + li { margin-block-start: 0.375rem; }
.update-guide a { color: rgb(var(--v-action-primary)); text-decoration: underline; text-underline-offset: 0.15em; }
</style>
