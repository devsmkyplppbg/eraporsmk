// Hanya data PTK/PD yang menentukan potret. Nama dan peran tidak menyatakan jenis kelamin.
export function avatarSource(photo, sex, failedPhoto = '') {
  const src = typeof photo === 'string' ? photo.trim() : ''
  if (src && src !== failedPhoto && !/(?:^|\/)(?:blank-profile|blank|default)\.png(?:[?#].*)?$/i.test(src))
    return src

  const value = typeof sex === 'string' ? sex.trim().toLowerCase() : ''
  if (/^(?:l|m|pria|male|laki[\s-]*laki)$/.test(value)) return '/images/avatars/potret-l.svg'
  if (/^(?:[pfw]|wanita|female|perempuan)$/.test(value)) return '/images/avatars/potret-p.svg'
  
  return '/images/avatars/potret-netral.svg'
}
