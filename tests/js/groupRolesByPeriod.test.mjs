import assert from 'node:assert/strict'
import test from 'node:test'
import { groupRolesByPeriod } from '../../resources/js/utils/groupRolesByPeriod.js'

const guru = { id: 3, name: 'guru', display_name: 'Guru' }
const waka = { id: 7, name: 'waka', display_name: 'Waka Kurikulum' }
const assignment = (name, role_id) => ({ name, pivot: { role_id } })

test('mengelompokkan peran tanpa mencampur semester atau memakai label sebagai nama aksi hapus', () => {
  const ganjil = '2026/2027 Ganjil'
  const genap = '2026/2027 Genap'
  const periods = groupRolesByPeriod([
    assignment(ganjil, 3), assignment(genap, 7), assignment(ganjil, 7),
  ], [waka, guru])

  assert.deepEqual(Object.entries(periods), [[ganjil, [guru, waka]], [genap, [waka]]])
})

test('akun tanpa penugasan tetap kosong; peran di luar katalog tetap terlihat tanpa aksi hapus', () => {
  assert.deepEqual(Object.entries(groupRolesByPeriod([], [guru])), [])
  const period = '2025/2026 Genap'
  assert.deepEqual(groupRolesByPeriod([assignment(period, 8)], [])[period], [
    { id: 8, display_name: 'Peran tidak dikenal' },
  ])
})
