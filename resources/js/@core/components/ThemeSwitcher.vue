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

onBeforeUnmount(() => clearTimeout(timer))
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
.theme-toggle :deep(.v-icon) {
  transition: transform 0.35s cubic-bezier(0.4, 0, 0.2, 1);
}

.theme-toggle.is-dark :deep(.v-icon) {
  transform: rotate(180deg);
}
</style>

<style>
/* Hanya aktif ~350ms selama pergantian tema, supaya tidak mengganggu animasi lain. */
html.theme-transition,
html.theme-transition body,
html.theme-transition .v-application,
html.theme-transition .v-card,
html.theme-transition .v-sheet,
html.theme-transition .v-list,
html.theme-transition .v-field,
html.theme-transition .v-table {
  transition: background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease;
}
</style>
