import { isEmpty, isEmptyArray, isNullOrUndefined } from './helpers.js'

export const requiredValidator = value => {
  if (isNullOrUndefined(value) || isEmptyArray(value) || value === false)
    return 'Bidang ini tidak boleh kosong'

  return !!String(value).trim().length || 'Bidang ini tidak boleh kosong'
}

export const emailValidator = value => {
  if (isEmpty(value))
    return true
  const re = /^(?:[^<>()[\]\\.,;:\s@"]+(?:\.[^<>()[\]\\.,;:\s@"]+)*|".+")@(?:\[\d{1,3}\.\d{1,3}\.\d{1,3}\.\d{1,3}\]|(?:[a-z\-\d]+\.)+[a-z]{2,})$/i
  if (Array.isArray(value))
    return value.every(val => re.test(String(val))) || 'Email tidak valid'

  return re.test(String(value)) || 'Email tidak valid'
}

export const passwordValidator = password => {
  const regExp = /(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?=.*[!@#$%&*()]).{8,}/
  const validPassword = regExp.test(password)

  return validPassword || 'Field must contain at least one uppercase, lowercase, special character and digit with min 8 chars'
}

export const confirmedValidator = (value, target) => value === target || 'Kombinasi password dan konfirmasi tidak sesuai'

export const betweenValidator = (value, min, max) => {
  const valueAsNumber = Number(String(value ?? '').replace(',', '.'))

  return (value) ? (Number(min) <= valueAsNumber && Number(max) >= valueAsNumber) || `Masukkan angka antara ${min} dan ${max}` : null
}

export const integerValidator = value => {
  if (isEmpty(value))
    return true
  if (Array.isArray(value))
    return value.every(val => /^-?\d+$/.test(String(val))) || 'Harus berupa angka'

  return /^-?\d+$/.test(String(value)) || 'Harus berupa angka'
}

// Menerima desimal dengan koma atau titik, maksimal 2 angka di belakang.
export const decimalValidator = value => {
  if (isEmpty(value))
    return true
  if (Array.isArray(value))
    return value.every(val => decimalValidator(val) === true) || 'Harus berupa angka'

  return /^\d+(?:[.,]\d{1,2})?$/.test(String(value).trim()) || 'Harus berupa angka (maks. 2 desimal)'
}

export const regexValidator = (value, regex) => {
  if (isEmpty(value))
    return true
  let regeX = regex
  if (typeof regeX === 'string')
    regeX = new RegExp(regeX)
  if (Array.isArray(value))
    return value.every(val => regexValidator(val, regeX))

  return regeX.test(String(value)) || 'The Regex field format is invalid'
}

export const alphaValidator = value => {
  if (isEmpty(value))
    return true

  return /^[A-Z]*$/i.test(String(value)) || 'The Alpha field may only contain alphabetic characters'
}

export const urlValidator = value => {
  if (isEmpty(value))
    return true
  const re = /^https?:\/\/[^\s$.?#].\S*$/

  return re.test(String(value)) || 'URL tidak valid'
}

export const lengthValidator = (value, length) => {
  if (isEmpty(value))
    return true

  return String(value).length === length || `"The length of the Characters field must be ${length} characters."`
}

export const alphaDashValidator = value => {
  if (isEmpty(value))
    return true
  const valueAsString = String(value)

  return /^[\w-]*$/.test(valueAsString) || 'All Character are not valid'
}
