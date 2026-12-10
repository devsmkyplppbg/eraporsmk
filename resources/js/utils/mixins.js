const userData = useCookie('userData')
const sekolah = useCookie("sekolah");
const semester = useCookie("semester");
const roles = useCookie("roles");
const profilePhotoPath = useCookie("profilePhotoPath");

// Login mengisi cookie lalu pindah halaman lewat router (tanpa muat ulang), sedangkan modul ini
// sudah dievaluasi lebih dulu. Proxy membuat pembacaan $user/$sekolah/$semester/$roles selalu
// mengambil nilai cookie terbaru tanpa perlu mengubah seluruh pemanggil.
const liveCookie = cookie => new Proxy({}, {
    get(_, key) {
        const value = cookie.value

        if (value == null)
            return undefined
        const prop = value[key]

        return typeof prop === 'function' ? prop.bind(value) : prop
    },
    has(_, key) {
        const value = cookie.value

        return value != null && typeof value === 'object' && key in value
    },
    ownKeys() {
        return cookie.value && typeof cookie.value === 'object' ? Object.keys(cookie.value) : []
    },
    getOwnPropertyDescriptor(_, key) {
        const value = cookie.value

        if (value != null && typeof value === 'object' && key in value)
            return { enumerable: true, configurable: true, value: value[key] }
    },
})

export const $user = liveCookie(userData)
export const $sekolah = liveCookie(sekolah)
export const $semester = liveCookie(semester)
export const $roles = liveCookie(roles)
export const $profilePhotoPath = liveCookie(profilePhotoPath)
export const tingkatKelas = [
    {
        title: 'Kelas 10',
        value: 10,
    },
    {
        title: 'Kelas 11',
        value: 11,
    },
    {
        title: 'Kelas 12',
        value: 12,
    },
    {
        title: 'Kelas 13',
        value: 13,
    },
]
export const dataKompetensi = [
    {
        value: 1,
        title: 'Pengetahuan',
    },
    {
        value: 2,
        title: 'Keterampilan',
    },
    {
        value: 3,
        title: 'Pusat Keunggulan',
    },
]
export const dataCapaian = [
    {
        value: '0',
        title: 'Tidak tercapai',
    },
    {
        value: '1',
        title: 'Tercapai',
    }
]
export const bentukPenilaian = [
    {
        value: 'asesmen',
        title: 'Nilai Asesmen',
    },
    {
        value: 'akhir',
        title: 'Nilai Akhir',
    }
]
