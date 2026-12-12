<script setup>
import { themeConfig } from '@themeConfig'

defineProps({ title: { type: String, required: true }, description: { type: String, required: true } })
</script>

<template>
  <main class="recovery-page auth-wrapper">
    <VCard class="recovery-panel" tag="section" flat aria-labelledby="recovery-title">
      <header>
        <div class="recovery-brand"><img :src="themeConfig.app.logo" alt="" height="22" />{{ themeConfig.app.title }}</div>
        <h1 id="recovery-title">{{ title }}</h1>
        <p>{{ description }}</p>
      </header>
      <div class="recovery-body"><slot /></div>
      <footer>
        <RouterLink class="recovery-back" :to="{ name: 'login' }">
          <VIcon icon="tabler-arrow-left" size="18" aria-hidden="true" /> Kembali ke login
        </RouterLink>
      </footer>
    </VCard>
  </main>
</template>

<style scoped>
.recovery-page {
  display: grid;
  place-items: center;
  min-block-size: 100vh;
  min-block-size: 100dvh;
  padding: 1rem;
  background-color: rgb(var(--v-theme-background));
}
.recovery-panel {
  --inset: clamp(1.25rem, 5vw, 2rem);
  inline-size: min(100%, 27rem);
  min-inline-size: 0;
  border: thin solid rgba(var(--v-border-color), var(--v-border-opacity));
}
.recovery-panel header { padding: var(--inset) var(--inset) 0; }
.recovery-brand, .recovery-back { display: inline-flex; align-items: center; gap: 0.5rem; }
.recovery-brand { color: rgb(var(--v-theme-on-surface)); font-size: 1rem; font-weight: 600; }
.recovery-panel h1 { margin-block: 1.5rem 0.375rem; font-size: clamp(1.25rem, 3vw, 1.5rem); line-height: 1.3; }
.recovery-panel p { margin: 0; font-size: 0.9375rem; line-height: 1.5; overflow-wrap: anywhere; }
.recovery-body { padding: 1.25rem var(--inset) var(--inset); }
.recovery-body :deep(form) { display: grid; gap: 1rem; }
.recovery-body :deep(button[type="submit"]), .recovery-back { min-block-size: 44px; }
.recovery-panel footer { padding: 0.25rem var(--inset); border-block-start: thin solid rgba(var(--v-border-color), var(--v-border-opacity)); }
.recovery-back { color: rgb(var(--v-action-primary)); font-size: 0.875rem; }
</style>
