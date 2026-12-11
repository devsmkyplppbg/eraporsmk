<script setup>
import { useConfigStore } from '@core/stores/config'
import { AppContentLayoutNav } from '@layouts/enums'
import PemilihRombelWalas from '@/components/PemilihRombelWalas.vue'
import { toast } from 'vue3-toastify'
import 'vue3-toastify/dist/index.css'

const DefaultLayoutWithHorizontalNav = defineAsyncComponent(() => import('./components/DefaultLayoutWithHorizontalNav.vue'))
const DefaultLayoutWithVerticalNav = defineAsyncComponent(() => import('./components/DefaultLayoutWithVerticalNav.vue'))
const configStore = useConfigStore()

// ℹ️ Nav type follows the user's choice at every breakpoint, so a horizontal
// layout picked on desktop is not reverted to vertical after a reload.

const { layoutAttrs, injectSkinClasses } = useSkins()

injectSkinClasses()

// Heartbeat ringan agar pengguna yang membuka aplikasi tetap terdeteksi online.
const heartbeat = async () => {
  try {
    await $api('/presence/heartbeat', { method: 'POST' })
  } catch (error) {
    console.error('heartbeat', error)
  }
}
let heartbeatTimer
onMounted(() => {
  heartbeat()
  heartbeatTimer = setInterval(heartbeat, 30000)
})
onBeforeUnmount(() => clearInterval(heartbeatTimer))

// Pesan selamat datang disimpan sebelum login memuat ulang halaman.
onMounted(() => {
  const welcome = sessionStorage.getItem('loginWelcome')

  if (!welcome)
    return
  sessionStorage.removeItem('loginWelcome')
  const { nama, role } = JSON.parse(welcome)
  toast(
    `<strong>Selamat Datang ${nama}</strong><br>Anda telah berhasil masuk sebagai <strong>${role}</strong>. Sekarang Anda dapat mulai berselancar di Aplikasi e-Rapor SMK!`, {
    closeOnClick: false,
    autoClose: 5000,
    position: toast.POSITION.TOP_RIGHT,
    dangerouslyHTMLString: true,
  })
})

// SECTION: Loading Indicator
const isFallbackStateActive = ref(false)
const refLoadingIndicator = ref(null)

watch([
  isFallbackStateActive,
  refLoadingIndicator,
], () => {
  if (isFallbackStateActive.value && refLoadingIndicator.value)
    refLoadingIndicator.value.fallbackHandle()
  if (!isFallbackStateActive.value && refLoadingIndicator.value)
    refLoadingIndicator.value.resolveHandle()
}, { immediate: true })
// !SECTION
</script>

<template>
  <Component v-bind="layoutAttrs"
    :is="configStore.appContentLayoutNav === AppContentLayoutNav.Vertical ? DefaultLayoutWithVerticalNav : DefaultLayoutWithHorizontalNav">
    <AppLoadingIndicator ref="refLoadingIndicator" />

    <PemilihRombelWalas />

    <RouterView v-slot="{ Component }">
      <transition name="zoom-fade">
        <Suspense :timeout="0" @fallback="isFallbackStateActive = true" @resolve="isFallbackStateActive = false">
          <Component :is="Component" />
        </Suspense>
      </transition>
    </RouterView>
  </Component>
</template>

<style lang="scss">
// As we are using `layouts` plugin we need its styles to be imported
@use "@layouts/styles/default-layout";

.zoom-fade-enter-active,
.zoom-fade-leave-active {
  transition: transform 0.35s, opacity 0.28s ease-in-out;
}

.zoom-fade-enter {
  transform: scale(0.97);
  opacity: 0;
}

.zoom-fade-leave-to {
  transform: scale(1.03);
  opacity: 0;
}
</style>
