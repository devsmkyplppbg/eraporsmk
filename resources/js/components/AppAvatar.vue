<script setup>
import { Avatar as HldAvatar } from 'holiday-avatar'

const props = defineProps({
  photo: { type: String, default: null },
  name: { type: String, default: '' },
  sex: { type: String, default: '' },
  size: { type: [Number, String], default: 34 },
  rounded: { type: Boolean, default: false },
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
const seed = hash(`${props.name}|${props.sex}`)
const random = (() => {
  let state = seed || 1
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
  : seed % 2 === 0

const config = {
  sex: female ? 'female' : 'male',
  bgColor: `linear-gradient(45deg, ${pick(['#DCE4FF', '#D9F2EF', '#FFE4E1', '#EADCF8', '#FDF0D5', '#DFF3E3'])} 0%, ${pick(['#F6D6FF', '#CDEFFF', '#FFD9B7', '#D6E4FF'])} 100%)`,
  faceColor: pick(['#F9C9B6', '#F2C9A0', '#E8B08A', '#D99E78', '#C68642', '#AC6651', '#8D5524']),
  hairColor: pick(['#1C1C1C', '#3B2A20', '#5B3A29', '#7A4A2B', '#A06A3F', '#C79B3B', '#4A312C']),
  shirtColor: pick(['#9287FF', '#F48150', '#5DBE7D', '#4EA8DE', '#F2C14E', '#E76F8A', '#3AAFA9']),
  hairType: female ? pick(['femaleLong', 'femaleShort']) : pick(['normal', 'thick', 'mohawk']),
  earSize: pick(['small', 'big']),
  eyeType: pick(['circle', 'oval', 'smile']),
  noseType: pick(['short', 'long', 'round']),
  mouthType: pick(['laugh', 'smile', 'peace']),
  shirtType: pick(['hoody', 'short', 'polo']),
  hatType: 'none',
  glassesType: 'none',
}
</script>

<template>
  <VAvatar :size="size" :rounded="rounded" color="transparent">
    <VImg v-if="hasPhoto" :src="photo" :alt="name" cover />
    <HldAvatar v-else v-bind="config" shape="circle" class="app-avatar__art" style="width: 100%; height: 100%" />
    <slot />
  </VAvatar>
</template>

<style scoped>
.app-avatar__art {
  display: block;
}
</style>
