<script setup>
import { useGenerateImageVariant } from '@core/composable/useGenerateImageVariant'
import maskLight from '@images/pages/misc-mask-light.png'
import maskDark from '@images/pages/misc-mask-dark.png'
import { themeConfig } from '@themeConfig'

defineProps({ illustration: { type: String, required: true } })
const mask = useGenerateImageVariant(maskLight, maskDark)
</script>

<template>
  <main class="auth-screen">
    <div v-if="$vuetify.display.mdAndUp" class="auth-screen__scene" aria-hidden="true">
      <div class="auth-screen__brand"><img :src="themeConfig.app.logo" alt="" height="20">{{ themeConfig.app.title }}</div>
      <div class="auth-screen__canvas"><VImg :src="illustration" class="auth-illustration" alt="" /></div>
      <img class="auth-screen__mask flip-in-rtl" :src="mask" alt="" width="100" height="280">
    </div>
    <div class="auth-screen__form auth-card-v2"><slot /></div>
  </main>
</template>

<style scoped>
:global(html:has(.auth-screen)) { overflow-y: auto; }
.auth-screen {
  display: grid;
  min-block-size: 100vh;
  min-block-size: 100dvh;
  color: rgb(var(--v-theme-on-surface));
  background: rgb(var(--v-theme-surface));
}
.auth-screen__scene { position: relative; background: rgb(var(--v-theme-background)); }
.auth-screen__brand { position: absolute; inset: 2rem auto auto 2.25rem; z-index: 1; display: flex; align-items: center; gap: 0.5rem; font-size: 1.0625rem; font-weight: 700; }
.auth-screen__canvas { position: absolute; z-index: 1; inset: 4.5rem clamp(2rem, 6vw, 6.25rem) 2rem; display: grid; place-items: center; }
.auth-illustration { inline-size: 100%; max-inline-size: var(--auth-art-width, 38.3125rem); max-block-size: 100%; }
.auth-screen__mask { position: absolute; inset: auto 0 0; inline-size: 100%; max-block-size: 100%; }
.auth-screen__form {
  display: grid;
  place-items: center;
  min-inline-size: 0;
  padding-inline: clamp(1.25rem, 4vw, 3rem);
  padding-block: clamp(0.75rem, 3dvh, 2.25rem);
}
@media (min-width: 960px) { .auth-screen { grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); } }
@media (min-width: 1280px) {
  .auth-screen { grid-template-columns: minmax(0, 7fr) minmax(0, 5fr); }
  .auth-screen.login-page { grid-template-columns: minmax(0, 2fr) minmax(0, 1fr); }
}
@media (max-height: 40rem) { .auth-screen__form { padding-block: 0.375rem; } }
</style>
