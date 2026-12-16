<script setup>
import { useConfigStore } from '@core/stores/config'
import { PerfectScrollbar } from 'vue3-perfect-scrollbar'

const props = defineProps({
  togglerIcon: {
    type: String,
    required: false,
    default: 'tabler-layout-grid-add',
  },
  shortcuts: {
    type: Array,
    required: true,
  },
})

const configStore = useConfigStore()
</script>

<template>
  <IconBtn aria-label="Pilih tata letak navigasi">
    <VIcon :icon="props.togglerIcon" />

    <VMenu
      activator="parent"
      offset="12px"
      location="bottom end"
    >
      <VCard
        :width="$vuetify.display.smAndDown ? 330 : 380"
        max-width="calc(100vw - 2rem)"
        max-height="560"
        class="d-flex flex-column"
      >
        <VCardItem class="py-3">
          <h6 class="text-base font-weight-medium">
            Tata letak navigasi
          </h6>
        </VCardItem>

        <VDivider />

        <PerfectScrollbar :options="{ wheelPropagation: false }">
          <VRow class="ma-0 mt-n1">
            <VCol
              v-for="(shortcut, index) in props.shortcuts"
              :key="shortcut.title"
              cols="6"
              class="border-t pa-0"
              :class="(index + 1) % 2 ? 'border-e' : ''"
            >
              <button
                type="button"
                class="shortcut-icon w-100 h-100 text-center pa-4 pa-sm-6"
                :aria-pressed="configStore.appContentLayoutNav === shortcut.value"
                @click="configStore.appContentLayoutNav = shortcut.value"
              >
                <VAvatar
                  variant="tonal"
                  size="50"
                >
                  <VIcon
                    size="26"
                    color="high-emphasis"
                    :icon="shortcut.icon"
                  />
                </VAvatar>
                <span class="d-flex align-center justify-center gap-1 text-base font-weight-medium mt-3">
                  {{ shortcut.title }}
                  <VIcon
                    v-if="configStore.appContentLayoutNav === shortcut.value"
                    icon="tabler-check"
                    size="18"
                    aria-hidden="true"
                  />
                </span>
              </button>
            </VCol>
          </VRow>
        </PerfectScrollbar>
      </VCard>
    </VMenu>
  </IconBtn>
</template>

<style lang="scss">
.shortcut-icon { color: rgb(var(--v-theme-on-surface)); }

.shortcut-icon:hover {
  background-color: rgba(var(--v-theme-on-surface), var(--v-hover-opacity));
}

.shortcut-icon[aria-pressed="true"] {
  background-color: rgba(var(--v-theme-primary), var(--v-selected-opacity));
  color: rgb(var(--v-action-primary));
}
</style>
