import { useCookie } from '@core/composable/useCookie'

// Cetak/unduh dibuka lewat window.open, jadi token dikirim sebagai query.
export const fileUrl = url => {
  const token = useCookie('accessToken').value

  return token ? `${url}${url.includes('?') ? '&' : '?'}token=${encodeURIComponent(token)}` : url
}
