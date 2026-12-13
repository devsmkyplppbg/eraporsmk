<script setup>
import { useGenerateImageVariant } from '@core/composable/useGenerateImageVariant'
import pages401 from '@images/pages/401.png'
import miscMaskDark from '@images/pages/misc-mask-dark.png'
import miscMaskLight from '@images/pages/misc-mask-light.png'

definePage({
  alias: '/pages/misc/not-authorized',
  meta: {
    layout: 'blank',
    public: true,
  },
})

const authThemeMask = useGenerateImageVariant(miscMaskLight, miscMaskDark)
</script>

<template>
  <div class="misc-wrapper">
    <ErrorHeader
      status-code="401"
      title="Akses tidak diizinkan"
      description="Akun Anda tidak memiliki akses ke halaman ini."
    />

    <VBtn
      prepend-icon="tabler-arrow-left"
      class="mb-11"
      to="/"
    >
      Kembali ke Beranda
    </VBtn>

    <div class="misc-avatar w-100 text-center">
      <VImg
        :src="pages401"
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
