<script setup>
import { Avatar as HldAvatar } from 'holiday-avatar'

const props = defineProps({
  photo: { type: String, default: null },
  name: { type: String, default: '' },
  sex: { type: String, default: '' },
  size: { type: [Number, String], default: 34 },
  rounded: { type: [Boolean, String], default: 'circle' },
})

// Foto bawaan aplikasi dianggap kosong agar avatar nice-avatar yang tampil.
const hasPhoto = computed(() => !!props.photo && !/(blank-profile|blank|default)\.png$/i.test(props.photo))

// Avatar pengganti foto: tampilan nice-avatar, tanpa kacamata/topi/aksesori.
const hash = value => {
  let h = 2166136261
  for (const char of String(value || 'pengguna')) {
    h ^= char.codePointAt(0)
    h = Math.imul(h, 16777619)
  }
  return h >>> 0
}
const seed = computed(() => hash(`${props.name}|${props.sex}`))
const config = computed(() => {
  const random = (() => {
    let state = seed.value || 1
    return () => {
      state ^= state << 13
      state ^= state >>> 17
      state ^= state << 5
      return (state >>> 0) / 4294967296
    }
  })()
  const pick = list => list[Math.floor(random() * list.length)]

  const label = String(props.sex || '').trim()
  const female = label
    ? /^(p|f|w|perempuan|wanita|female)$/i.test(label)
    : seed.value % 2 === 0

  return {
    sex: female ? 'female' : 'male',
    bgColor: `linear-gradient(45deg, ${pick(['#DCE4FF', '#D9F2EF', '#FFE4E1', '#EADCF8', '#FDF0D5', '#DFF3E3'])} 0%, ${pick(['#F6D6FF', '#CDEFFF', '#FFD9B7', '#D6E4FF'])} 100%)`,
    faceColor: pick(['#F9C9B6', '#F2C9A0', '#E8B08A', '#D99E78', '#C68642', '#AC6651', '#8D5524']),
    hairColor: '#000000',
    shirtColor: pick(['#9287FF', '#F48150', '#5DBE7D', '#4EA8DE', '#F2C14E', '#E76F8A', '#3AAFA9']),
    hairType: female ? pick(['femaleLong', 'femaleShort']) : pick(['normal', 'thick']),
    earSize: pick(['small', 'big']),
    eyeType: pick(['circle', 'oval', 'smile']),
    noseType: pick(['short', 'long', 'round']),
    mouthType: 'smile',
    shirtType: pick(['hoody', 'short', 'polo']),
    hatType: 'none',
    glassesType: 'none',
  }
})
const avatarKey = computed(() => `${props.name}|${props.sex}|${props.photo}|${props.size}|${props.rounded}`)
</script>

<template>
  <VAvatar :size="size" :rounded="rounded" color="transparent">
    <VImg v-if="hasPhoto" :src="photo" :alt="name" cover />
    <HldAvatar v-else v-bind="config" :key="avatarKey" shape="square" class="app-avatar__art" />
    <slot />
  </VAvatar>
</template>

<style scoped>
/* Potret 200x320 dipotong ke kepala; parent VAvatar yang menentukan bentuk. */
.app-avatar__art {
  position: absolute;
  inset: 0 auto auto 0;
  width: 100%;
  height: 140%;
  text-align: left;
}

.app-avatar__art :deep(div > div) {
  height: 100% !important;
}
</style>
