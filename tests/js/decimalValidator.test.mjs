import assert from 'node:assert/strict'
import test from 'node:test'
import { betweenValidator, decimalValidator } from '../../resources/js/@core/utils/validators.js'

test('nilai PKL menerima desimal dengan koma maupun titik, maksimal 2 angka', () => {
  for (const nilai of ['85', '85,5', '85.5', '85,25', 85.5, 0, 100])
    assert.equal(decimalValidator(nilai), true, String(nilai))
  for (const nilai of ['85,255', 'abc', '-1', '85,', '1e2'])
    assert.notEqual(decimalValidator(nilai), true, String(nilai))
  assert.equal(decimalValidator(''), true)
})

test('batas 0-100 membaca koma sebagai desimal', () => {
  assert.equal(betweenValidator('85,5', 0, 100), true)
  assert.equal(betweenValidator('100,5', 0, 100), 'Masukkan angka antara 0 dan 100')
})
