<script setup>
defineProps({
  title: { type: String, required: true },
  subtitle: { type: String, default: '' },
  semester: { type: String, default: '' },
})
</script>

<template>
  <header class="home-heading">
    <div class="home-heading__identity">
      <slot />
      <div class="home-heading__copy">
        <h2>{{ title }}</h2>
        <p v-if="subtitle">
          {{ subtitle }}
        </p>
      </div>
    </div>
    <p
      v-if="semester"
      class="home-heading__term"
    >
      <VIcon
        icon="tabler-calendar"
        size="20"
        aria-hidden="true"
      />
      <span><small>Semester</small>{{ semester }}</span>
    </p>
  </header>
</template>

<style scoped>
.home-heading {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  padding: var(--home-inset);
  border-block-end: var(--home-line);
  background-color: rgb(var(--v-action-primary));
  background-image: linear-gradient(110deg, rgb(var(--v-action-primary)) 20%, rgb(var(--v-action-info)));
  color: rgb(var(--v-action-on-fill));
  gap: 0.875rem 1.5rem;
  overflow-wrap: anywhere;
}
.home-heading__identity { display: flex; flex: 1 1 16rem; align-items: center; gap: 1rem; min-inline-size: 0; }
.home-heading__copy { min-inline-size: 0; }
.home-heading h2 {
  margin: 0;
  color: inherit;
  font-size: clamp(1.5rem, 1.15rem + 1vw, 2rem);
  font-weight: 650;
  letter-spacing: -0.02em;
  line-height: 1.2;
}
.home-heading__copy p { margin: 0.375rem 0 0; line-height: 1.45; }
.home-heading__term { display: flex; align-items: center; margin: 0; font-variant-numeric: tabular-nums; font-weight: 600; gap: 0.625rem; min-inline-size: 0; }
.home-heading__term .v-icon { flex: none; color: inherit; }
.home-heading__term small { display: block; font-size: 0.8125rem; font-weight: 400; }

@media (max-width: 599.98px) {
  .home-heading__term { flex-basis: 100%; }
  .home-heading__term small { display: inline; margin-inline-end: 0.375rem; }
}
</style>
