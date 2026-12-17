<script setup>
import { useConfigStore } from '@core/stores/config'

const configStore = useConfigStore()

const isDark = computed(() => configStore.theme === 'dark')

let timer

// Satu klik langsung berganti tema: tidak ada menu pilihan.
// Kelas sementara di <html> memberi transisi warna yang halus saat tema berganti.
const toggleTheme = () => {
  const root = document.documentElement

  root.classList.add('theme-transition')
  configStore.theme = isDark.value ? 'light' : 'dark'

  clearTimeout(timer)
  timer = setTimeout(() => root.classList.remove('theme-transition'), 350)
}

onBeforeUnmount(() => {
  clearTimeout(timer)
  document.documentElement.classList.remove('theme-transition')
})
</script>

<template>
  <IconBtn
    aria-label="Ganti tema terang atau gelap"
    class="theme-toggle"
    :class="{ 'is-dark': isDark }"
    color="rgba(var(--v-theme-on-surface), var(--v-high-emphasis-opacity))"
    @click="toggleTheme"
  >
    <VIcon :icon="isDark ? 'tabler-moon-stars' : 'tabler-sun-high'" />

    <VTooltip
      activator="parent"
      open-delay="1000"
      scroll-strategy="close"
    >
      {{ isDark ? 'Mode gelap, klik untuk mode terang' : 'Mode terang, klik untuk mode gelap' }}
    </VTooltip>
  </IconBtn>
</template>

<style scoped>
@media (prefers-reduced-motion: no-preference) {
  .theme-toggle :deep(.v-icon) { transition: transform 180ms ease-out; }
  .theme-toggle.is-dark :deep(.v-icon) { transform: rotate(180deg); }
}
</style>

<style>
@media (prefers-reduced-motion: no-preference) {
  html.theme-transition,
  html.theme-transition :is(body, .v-application, .v-card, .v-sheet, .v-list, .v-field, .v-table) {
    transition: background-color 180ms ease-out, color 180ms ease-out, border-color 180ms ease-out;
  }
}
</style>
