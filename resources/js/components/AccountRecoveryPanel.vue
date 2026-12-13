<script setup>
import { themeConfig } from '@themeConfig'
import AuthPageLayout from '@/components/AuthPageLayout.vue'
import { useGenerateImageVariant } from '@core/composable/useGenerateImageVariant'
import recoveryLight from '@images/pages/auth-v2-forgot-password-illustration-light.png'
import recoveryDark from '@images/pages/auth-v2-forgot-password-illustration-dark.png'

defineProps({ title: { type: String, required: true }, description: { type: String, default: '' } })

const illustration = useGenerateImageVariant(recoveryLight, recoveryDark)
</script>

<template>
  <AuthPageLayout
    class="recovery-page"
    :illustration="illustration"
  >
    <section
      class="recovery-panel"
      aria-labelledby="recovery-title"
    >
      <div class="recovery-brand d-md-none">
        <img
          :src="themeConfig.app.logo"
          alt=""
          height="22"
        >{{ themeConfig.app.title }}
      </div>
      <header>
        <h1 id="recovery-title">
          {{ title }}
        </h1>
        <p v-if="description">
          {{ description }}
        </p>
      </header>
      <div class="recovery-body">
        <slot />
      </div>
      <RouterLink
        class="recovery-back"
        :to="{ name: 'login' }"
      >
        <VIcon
          icon="tabler-arrow-left"
          size="18"
          aria-hidden="true"
        /> Kembali ke login
      </RouterLink>
    </section>
  </AuthPageLayout>
</template>

<style scoped>
.recovery-page { --auth-art-width: min(25rem, 40dvh); }
.recovery-panel { inline-size: min(100%, 23rem); min-inline-size: 0; }

.recovery-brand,
 .recovery-back { display: inline-flex; align-items: center; gap: 0.625rem; }
.recovery-brand { font-size: 1rem; font-weight: 650; margin-block-end: 2rem; }
.recovery-panel h1 { margin: 0; font-size: clamp(1.25rem, 2vw, 1.5rem); line-height: 1.3; text-wrap: balance; }
.recovery-panel header p { color: rgba(var(--v-theme-on-surface), var(--v-medium-emphasis-opacity)); font-size: 0.9375rem; line-height: 1.6; margin-block: 0.625rem 0; margin-inline: 0; max-inline-size: 38ch; overflow-wrap: anywhere; }
.recovery-body { margin-block-start: clamp(1.5rem, 4dvh, 2rem); }
.recovery-body :deep(form) { display: grid; gap: 1.25rem; }
.recovery-body :deep(.app-text-field) { display: grid; row-gap: 0.25rem; }

.recovery-body :deep(.v-field__input),
 .recovery-body :deep(.v-btn),
 .recovery-back { min-block-size: 2.75rem; }
.recovery-back { color: rgb(var(--v-action-primary)); font-size: 0.875rem; margin-block-start: 1rem; text-underline-offset: 0.2em; }
.recovery-back:hover { text-decoration: underline; }
.recovery-back:focus-visible { outline: 2px solid currentcolor; outline-offset: 2px; }

@media (max-height: 40rem) {
  .recovery-brand { margin-block-end: 1rem; }
  .recovery-body { margin-block-start: 1.25rem; }
}
</style>
