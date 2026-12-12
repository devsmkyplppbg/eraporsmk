const { readdirSync, readFileSync, writeFileSync } = require('node:fs')
const { join, resolve } = require('node:path')
const { getIcons, getIconsCSS } = require('@iconify/utils')
const tabler = require('@iconify-json/tabler/icons.json')

const root = resolve(__dirname, '../../../..')
const names = new Set()
function collect(file) {
  for (const match of readFileSync(file, 'utf8').matchAll(/\btabler-([a-z0-9]+(?:-[a-z0-9]+)*)\b/g))
    names.add(match[1])
}
function scan(dir) {
  for (const item of readdirSync(dir, { withFileTypes: true })) {
    const path = join(dir, item.name)
    if (item.isDirectory()) scan(path)
    else if (item.isFile() && item.name !== 'icons.css' && /\.(?:vue|[cm]?[jt]sx?|s?css|php|json)$/.test(item.name)) collect(path)
  }
}

if (process.argv.includes('--all')) {
  for (const name of Object.keys(tabler.icons)) names.add(name)
  for (const name of Object.keys(tabler.aliases || {})) names.add(name)
} else {
  for (const dir of ['resources/js', 'resources/styles', 'resources/views', 'app', 'config', 'database/seeders']) scan(join(root, dir))
  collect(join(root, 'themeConfig.js'))
}

const required = [...names].sort()
for (const name of required) {
  if (!tabler.icons[name] && !tabler.aliases?.[name]) throw new Error(`Ikon Tabler tidak ditemukan: ${name}`)
}
const subset = getIcons(tabler, required)
for (const icon of Object.values(subset.icons)) icon.body = icon.body.replaceAll('stroke-width="2"', 'stroke-width="1.5"')
const sets = [
  [subset, required],
  [require('@iconify-json/mdi/icons.json'), ['close-circle', 'language-javascript', 'language-typescript']],
  [require('@iconify-json/fa/icons.json'), ['circle']],
]
const css = sets.map(([set, icons]) => getIconsCSS(set, icons, { iconSelector: '.{prefix}-{name}', mode: 'mask' })).join('\n')
writeFileSync(join(__dirname, 'icons.css'), css)
console.log(`${required.length} ikon Tabler, ${Buffer.byteLength(css)} byte CSS ikon`)
