import { hexToRgb } from '../../@core/utils/colorConverter.js'

const accents = ['primary', 'secondary', 'success', 'info', 'warning', 'error']
const weights = [0.2126, 0.7152, 0.0722]
const channels = hex => hexToRgb(hex)?.split(',').map(Number)

const luminance = rgb => rgb.reduce((sum, channel, i) => {
  const x = channel / 255
  
  return sum + weights[i] * (x <= 0.04045 ? x / 12.92 : ((x + 0.055) / 1.055) ** 2.4)
}, 0)

export function buttonColors({ dark, colors }) {
  const backgrounds = [luminance(channels(colors.surface)), luminance(channels(colors.background))]
  const limitingSurface = dark ? Math.max(...backgrounds) : Math.min(...backgrounds)
  const pole = dark ? 255 : 0

  const result = {
    'action-on-fill': dark ? '#191c2a' : '#ffffff',
    'action-muted': dark ? '#c3c5d2' : '#555b67',
    'action-muted-surface': dark ? '#414658' : '#e7e8ed',
  }

  for (const accent of accents) {
    const original = (typeof colors[accent] === 'string' && channels(colors[accent])) || channels(colors['on-surface'])

    // The extra contrast at rest leaves room for the tonal and interaction overlays.
    for (let step = 0; step <= 20; step++) {
      const rgb = original.map(c => Math.round(c + (pole - c) * step / 20))
      const light = luminance(rgb)
      const contrast = dark ? (light + 0.05) / (limitingSurface + 0.05) : (limitingSurface + 0.05) / (light + 0.05)
      if (contrast >= 8 || step === 20) {
        result[`action-${accent}`] = '#' + rgb.map(c => c.toString(16).padStart(2, '0')).join('')
        break
      }
    }
  }
  
  return result
}
