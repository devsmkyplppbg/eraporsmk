<script setup>
import { themeConfig } from '@themeConfig'

defineProps({ title: { type: String, required: true }, description: { type: String, required: true }, icon: { type: String, required: true } })
</script>

<template>
  <main class="recovery-page auth-wrapper">
    <div class="recovery-wrap">
      <RouterLink class="recovery-brand" :to="{ name: 'login' }">
        <img :src="themeConfig.app.logo" alt="" height="28" />{{ themeConfig.app.title }}
      </RouterLink>
      <VCard class="recovery-panel" tag="section" flat aria-labelledby="recovery-title">
        <header>
          <VIcon :icon="icon" class="recovery-mark" size="28" aria-hidden="true" />
          <h1 id="recovery-title">{{ title }}</h1>
          <p>{{ description }}</p>
        </header>
        <div class="recovery-body"><slot /></div>
      </VCard>
      <RouterLink class="recovery-back" :to="{ name: 'login' }">
        <VIcon icon="tabler-arrow-left" size="18" aria-hidden="true" /> Kembali ke login
      </RouterLink>
    </div>
  </main>
</template>

<style scoped>
.recovery-page {
  display: grid;
  place-items: center;
  min-block-size: 100vh;
  min-block-size: 100dvh;
  padding: 1.5rem 1rem;
  background: linear-gradient(155deg, rgba(var(--v-theme-primary), 0.075), transparent 60%), rgb(var(--v-theme-background));
}
.recovery-wrap { inline-size: min(100%, 28rem); min-inline-size: 0; }
.recovery-brand, .recovery-back { display: inline-flex; align-items: center; gap: 0.625rem; min-block-size: 44px; }
.recovery-brand { margin-block-end: 0.75rem; color: rgb(var(--v-theme-on-surface)); font-size: 1.125rem; font-weight: 650; }
.recovery-panel { border: thin solid rgba(var(--v-theme-primary), 0.22); }
.recovery-panel header, .recovery-body { padding: clamp(1.125rem, 4vw, 1.75rem); }
.recovery-panel header { background-color: rgba(var(--v-theme-primary), 0.065); border-block-end: thin solid rgba(var(--v-border-color), var(--v-border-opacity)); }
.recovery-mark, .recovery-back { color: rgb(var(--v-action-primary)); }
.recovery-panel h1 { font-size: 1.5rem; margin-block: 0.75rem 0.375rem; line-height: 1.25; color: rgb(var(--v-theme-on-surface)); }
.recovery-panel p { margin: 0; line-height: 1.5; overflow-wrap: anywhere; }
.recovery-body :deep(form) { display: grid; gap: 1rem; }
.recovery-back { margin-block-start: 0.5rem; }
</style>
