import assert from 'node:assert/strict'
import test from 'node:test'
import { themes } from '../../resources/js/plugins/vuetify/theme.js'
import { buttonColors } from '../../resources/js/plugins/vuetify/buttonColors.js'

const rgb = hex => {
  const digits = hex.slice(1)
  const pairs = digits.length === 3 ? [...digits].map(c => c + c) : digits.match(/../g)
  return pairs.map(channel => Number.parseInt(channel, 16))
}
const blend = (back, ink, alpha) => back.map((c, i) => c + (ink[i] - c) * alpha)
const luminance = color => color.reduce((sum, value, i) => {
  const c = value / 255
  return sum + [0.2126, 0.7152, 0.0722][i] * (c <= 0.04045 ? c / 12.92 : ((c + 0.055) / 1.055) ** 2.4)
}, 0)
function readable(foreground, background, context) {
  const a = luminance(foreground), b = luminance(background)
  const ratio = (Math.max(a, b) + 0.05) / (Math.min(a, b) + 0.05)
  assert.ok(ratio >= 4.5, `${context}: ${ratio.toFixed(3)}:1`)
}

for (const [name, theme] of Object.entries(themes)) {
  test(`teks aksi tetap terbaca di permukaan, isian, dan lapisan interaksi tema ${name}`, () => {
    for (const primary of [theme.colors.primary, '#ffffff', '#000000', '#777777', '#ffe200']) {
      const palette = buttonColors({ ...theme, colors: { ...theme.colors, primary } })
      const label = rgb(palette['action-on-fill'])
      for (const tone of ['primary', 'secondary', 'info', 'success', 'warning', 'error']) {
        const accent = rgb(palette[`action-${tone}`])
        for (const surface of [theme.colors.background, theme.colors.surface]) {
          readable(accent, rgb(surface), `${tone} text`)
          readable(accent, blend(blend(rgb(surface), accent, 0.08), accent, 0.16), `${tone} tonal terpilih + fokus`)
        }
        readable(label, blend(accent, label, 0.16), `${tone} solid terpilih + fokus`)
      }
      const muted = rgb(palette['action-muted'])
      for (const background of [palette['action-muted-surface'], theme.colors.surface, theme.colors.background])
        readable(muted, rgb(background), 'nonaktif')
    }
  })
}
