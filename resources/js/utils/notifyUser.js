import { h } from 'vue'
import { toast } from 'vue3-toastify'
import 'vue3-toastify/dist/index.css'
import '@styles/toast.scss'

export function notifyUser(type, title, message) {
  return toast(() => h('div', { class: 'erapor-toast__copy' }, [h('strong', title), h('span', message)]), {
    type,
    role: type === 'error' || type === 'warning' ? 'alert' : 'status',
    position: toast.POSITION.TOP_RIGHT,
    autoClose: type === 'error' ? false : 6500,
    closeOnClick: false,
    pauseOnHover: true,
    pauseOnFocusLoss: true,
    toastClassName: 'erapor-toast',
    transition: { enter: 'erapor-toast-in', exit: 'erapor-toast-out', collapse: false },
    closeButton: ({ closeToast }) => h('button', {
      type: 'button', class: 'erapor-toast__close', 'aria-label': 'Tutup notifikasi', onClick: closeToast,
    }, [h('span', { class: 'tabler-x', 'aria-hidden': 'true' })]),
  })
}
