<script setup>
defineProps({
  itemsPerPage: { type: Number, required: true },
  searchQuery: { type: String, default: '' },
  placeholder: { type: String, default: 'Cari data' },
})

defineEmits(['update:itemsPerPage', 'update:searchQuery'])

const pageSizes = [10, 25, 50, 100]
</script>

<template>
  <VCardText
    class="table-filter-bar"
    role="group"
    aria-label="Filter tabel"
  >
    <AppSelect
      class="table-filter-bar__size"
      label="Baris per halaman"
      :items="pageSizes"
      :model-value="itemsPerPage"
      @update:model-value="$emit('update:itemsPerPage', $event)"
    />
    <AppTextField
      class="table-filter-bar__search"
      label="Pencarian"
      prepend-inner-icon="tabler-search"
      :placeholder="placeholder"
      :model-value="searchQuery"
      @update:model-value="$emit('update:searchQuery', $event)"
    />
    <slot />
  </VCardText>
</template>

<style lang="scss">
.table-filter-bar {
  display: flex;
  flex-wrap: wrap;
  align-items: flex-end;
  gap: 1rem;

  &__size {
    flex: 0 1 9rem;
    max-inline-size: 9rem;
    min-inline-size: 0;
  }

  &__search,
 &__filter {
    flex: 1 1 14rem;
    max-inline-size: 22rem;
    min-inline-size: 0;
  }

  @media (max-width: 599.98px) {
    display: grid;
    gap: 0.75rem;
    grid-template-columns: minmax(0, 7rem) minmax(0, 1fr);

    &__size,
 &__search,
 &__filter {
      inline-size: 100%;
      max-inline-size: none;
    }
    > :nth-child(n + 3) { grid-column: 1 / -1; }
  }

  @media (max-width: 359.98px) {
    grid-template-columns: minmax(0, 1fr);
  }
}
</style>
