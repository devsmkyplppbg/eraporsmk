import assert from 'node:assert/strict'
import test from 'node:test'
import { avatarSource } from '../../resources/js/utils/avatarSource.js'

const portrait = code => `/images/avatars/potret-${code}.svg`

test('foto asli diprioritaskan; foto yang gagal digantikan, bukan foto berikutnya', () => {
  const photo = '/storage/profile-photos/pd-default.png?v=2'
  assert.equal(avatarSource(photo, 'P'), photo)
  assert.equal(avatarSource(photo, 'P', photo), portrait('p'))
  assert.equal(avatarSource('/storage/baru.jpg', 'P', photo), '/storage/baru.jpg')
})

test('placeholder dan variasi kode PTK/PD memakai potret yang sama di setiap halaman', () => {
  for (const label of ['L', 'laki-laki', ' Laki laki ', 'M', 'pria', 'Male'])
    assert.equal(avatarSource('/images/avatars/blank-profile.png?v=2#foto', label), portrait('l'))
  for (const label of ['P', ' perempuan ', 'W', 'wanita', 'F', 'Female'])
    assert.equal(avatarSource('blank.png', label), portrait('p'))
})

test('akun tanpa data dan nilai tak dikenal tetap netral', () => {
  for (const sex of [undefined, null, '', ' ', '-', 'tidak diketahui'])
    assert.equal(avatarSource(null, sex), portrait('netral'))
})

test('nilai foto sesi yang bukan teks tidak menghalangi potret bawaan siswa', () => {
  for (const photo of [null, undefined, {}, false, 0])
    assert.equal(avatarSource(photo, 'P'), portrait('p'))
  assert.equal(avatarSource({}, {}), portrait('netral'))
})
