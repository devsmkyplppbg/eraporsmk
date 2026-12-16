<script setup>
const props = defineProps({
  statusCode: {
    type: [
      String,
      Number,
    ],
    required: false,
  },
  title: {
    type: String,
    required: false,
  },
  description: {
    type: String,
    required: false,
  },
})
</script>

<template>
  <div class="text-center">
    <p
      v-if="props.statusCode"
      class="header-title font-weight-medium mb-2"
    >
      {{ props.statusCode }}
    </p>
    <h1
      v-if="props.title"
      class="public-page-title mb-2"
    >
      {{ props.title }}
    </h1>
    <p
      v-if="props.description"
      class="text-body-1 mb-6"
    >
      {{ props.description }}
    </p>
  </div>
</template>

<style lang="scss" scoped>
.header-title {
  font-size: clamp(3rem, 5vw, 6rem);
  line-height: clamp(3rem, 5vw, 6rem);
}
</style>
