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
    <div
      v-if="$vuetify.display.mdAndUp"
      class="auth-screen__scene"
      aria-hidden="true"
    >
      <div class="auth-screen__brand">
        <img
          :src="themeConfig.app.logo"
          alt=""
          height="20"
        >{{ themeConfig.app.title }}
      </div>
      <div class="auth-screen__canvas">
        <VImg
          :src="illustration"
          class="auth-illustration"
          alt=""
        />
      </div>
      <img
        class="auth-screen__mask flip-in-rtl"
        :src="mask"
        alt=""
        width="100"
        height="280"
      >
    </div>
    <div class="auth-screen__form auth-card-v2">
      <slot />
    </div>
  </main>
</template>

<style scoped>
:global(html:has(.auth-screen)) { overflow-y: auto; }

.auth-screen {
  display: grid;
  background: rgb(var(--v-theme-surface));
  color: rgb(var(--v-theme-on-surface));
  min-block-size: 100vh;
  min-block-size: 100dvh;
}
.auth-screen__scene { position: relative; background: rgb(var(--v-theme-background)); }
.auth-screen__brand { position: absolute; z-index: 1; display: flex; align-items: center; font-size: 1.0625rem; font-weight: 700; gap: 0.5rem; inset-block: 2rem auto; inset-inline: 2.25rem auto; }
.auth-screen__canvas { position: absolute; z-index: 1; display: grid; inset-block: 4.5rem 2rem; inset-inline: clamp(2rem, 6vw, 6.25rem); place-items: center; }
.auth-illustration { inline-size: 100%; max-block-size: 100%; max-inline-size: var(--auth-art-width, 38.3125rem); }
.auth-screen__mask { position: absolute; inline-size: 100%; inset-block: auto 0; inset-inline: 0; max-block-size: 100%; }

.auth-screen__form {
  display: grid;
  min-inline-size: 0;
  padding-block: clamp(0.75rem, 3dvh, 2.25rem);
  padding-inline: clamp(1.25rem, 4vw, 3rem);
  place-items: center;
}

@media (min-width: 960px) { .auth-screen { grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); } }

@media (min-width: 1280px) {
  .auth-screen { grid-template-columns: minmax(0, 7fr) minmax(0, 5fr); }
}

@media (max-height: 40rem) { .auth-screen__form { padding-block: 0.375rem; } }
</style>
