<script setup>
import { useGenerateImageVariant } from '@core/composable/useGenerateImageVariant'
import misc404 from '@images/pages/404.png'
import miscMaskDark from '@images/pages/misc-mask-dark.png'
import miscMaskLight from '@images/pages/misc-mask-light.png'

const authThemeMask = useGenerateImageVariant(miscMaskLight, miscMaskDark)

definePage({
  alias: '/pages/misc/not-found/:404(.*)',
  meta: {
    layout: 'blank',
    public: true,
    title: 'Laman tidak ditemukan!',
  },
})
</script>

<template>
  <div class="misc-wrapper">
    <ErrorHeader
      status-code="404"
      title="Halaman tidak ditemukan"
      description="Kami tidak dapat menemukan halaman yang Anda cari."
    />

    <VBtn
      prepend-icon="tabler-arrow-left"
      to="/"
      class="mb-11"
    >
      Kembali ke Beranda
    </VBtn>

    <div class="misc-avatar w-100 text-center">
      <VImg
        :src="misc404"
        alt=""
        :max-height="$vuetify.display.smAndDown ? 350 : 500"
        class="mx-auto"
      />
    </div>

    <img
      class="misc-footer-img d-none d-md-block"
      :src="authThemeMask"
      alt=""
      height="320"
    >
  </div>
</template>

<style lang="scss">
@use "@core-scss/template/pages/misc";
</style>
