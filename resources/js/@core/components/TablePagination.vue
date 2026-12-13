<script setup>
const props = defineProps({
  page: {
    type: Number,
    required: true,
  },
  itemsPerPage: {
    type: Number,
    required: true,
  },
  totalItems: {
    type: Number,
    required: true,
  },
})

const emit = defineEmits(['update:page'])

const updatePage = value => {
  emit('update:page', value)
}
</script>

<template>
  <div>
    <VDivider />

    <div class="table-page-bar">
      <p
        class="text-body-2 mb-0"
        role="status"
      >
        {{ paginationMeta({ page, itemsPerPage }, totalItems) }}
      </p>

      <VPagination
        v-if="totalItems > itemsPerPage"
        aria-label="Navigasi halaman tabel"
        :model-value="page"
        active-color="primary"
        :length="Math.ceil(totalItems / itemsPerPage)"
        :total-visible="$vuetify.display.xs ? 1 : Math.min(Math.ceil(totalItems / itemsPerPage), 5)"
        @update:model-value="updatePage"
      />
    </div>
  </div>
</template>

<style scoped>
.table-page-bar { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 0.375rem 1rem; padding-block: 0.75rem; padding-inline: 1.5rem; }
.table-page-bar p { font-variant-numeric: tabular-nums; }

@media (max-width: 599.98px) {
  .table-page-bar { justify-content: center; padding-inline: 0.75rem; text-align: center; }
  .table-page-bar p { flex-basis: 100%; }
}
</style>
