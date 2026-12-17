<script setup>
import { useConfigStore } from '@core/stores/config'
import { AppContentLayoutNav } from '@layouts/enums'
import PemilihRombelWalas from '@/components/PemilihRombelWalas.vue'
import { notifyUser } from '@/utils/notifyUser'

const DefaultLayoutWithHorizontalNav = defineAsyncComponent(() => import('./components/DefaultLayoutWithHorizontalNav.vue'))
const DefaultLayoutWithVerticalNav = defineAsyncComponent(() => import('./components/DefaultLayoutWithVerticalNav.vue'))
const configStore = useConfigStore()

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

  notifyUser('success', `Selamat datang, ${nama}`, `Anda masuk sebagai ${role}.`)
})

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
</script>

<template>
  <Component
    v-bind="layoutAttrs"
    :is="configStore.appContentLayoutNav === AppContentLayoutNav.Vertical ? DefaultLayoutWithVerticalNav : DefaultLayoutWithHorizontalNav"
    :data-area="$route.path.split('/')[1] || 'beranda'"
  >
    <AppLoadingIndicator ref="refLoadingIndicator" />

    <PemilihRombelWalas />

    <RouterView v-slot="{ Component }">
      <Transition name="app-transition-fade">
        <Suspense
          :timeout="0"
          @fallback="isFallbackStateActive = true"
          @resolve="isFallbackStateActive = false"
        >
          <Component :is="Component" />
        </Suspense>
      </Transition>
    </RouterView>
  </Component>
</template>

<style lang="scss">
// As we are using `layouts` plugin we need its styles to be imported
@use "@layouts/styles/default-layout";
</style>
