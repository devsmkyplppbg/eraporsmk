import assert from 'node:assert/strict'
import test from 'node:test'
import { resolveNavLayout } from '../../resources/js/@layouts/navigationPreference.js'

test('admin tanpa preferensi mengikuti ukuran layar, peran lain mengikuti tema', () => {
  for (const admin of ['Administrator', 'Super Administrator']) {
    assert.equal(resolveNavLayout(null, ['Guru', admin], false, 'vertical'), 'horizontal')
    assert.equal(resolveNavLayout(null, [admin], true, 'horizontal'), 'vertical')
  }
  assert.equal(resolveNavLayout(null, ['Guru'], false, 'vertical'), 'vertical')
  assert.equal(resolveNavLayout(null, undefined, false, 'vertical'), 'vertical')
})

test('pilihan manual menang saat ukuran berubah; nilai yang tidak dikenal diabaikan', () => {
  for (const compact of [true, false]) {
    for (const saved of ['vertical', 'horizontal'])
      assert.equal(resolveNavLayout(saved, ['Administrator'], compact, 'vertical'), saved)
  }
  assert.equal(resolveNavLayout('lama', ['Administrator'], false, 'vertical'), 'horizontal')
})
