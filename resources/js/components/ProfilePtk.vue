<script setup>
const props = defineProps({
    item: {
        type: Object,
        required: true,
    }
})
</script>
<template>
    <div class="d-flex align-center gap-x-4">
        <AppAvatar :photo="item.photo" :name="item.nama_lengkap" :sex="item.jenis_kelamin" />
        <div class="d-flex flex-column">
            <h6 class="text-base">{{ item.nama_lengkap }}</h6>
            <div class="text-sm">
                {{ item.email }}
            </div>
        </div>
    </div>
</template>
