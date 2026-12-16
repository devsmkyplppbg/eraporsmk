<script setup>
definePage({
  meta: {
    layout: 'blank',
    public: true,
    title: 'Login SSO',
  },
})

const route = useRoute()
const status = ref('loading')
const pesan = ref('')

const selesai = async () => {
  const code = route.query.code ? String(route.query.code) : ''
  if (!code) {
    status.value = 'error'
    pesan.value = 'Kode login SSO tidak ditemukan. Silakan ulangi login.'
    
    return
  }
  try {
    const res = await $api('/auth/sso/exchange', {
      method: 'POST',
      body: { code },
    })

    const { accessToken, userData, sekolah, semester, userAbility, roles } = res

    useCookie('userAbilityRules').value = userAbility
    useCookie('userData').value = userData
    useCookie('accessToken').value = accessToken
    useCookie('sekolah').value = sekolah
    useCookie('semester').value = semester
    useCookie('roles').value = roles
    useCookie('profilePhotoPath').value = userData.profile_photo_path
    localStorage.removeItem('adminAsal')
    sessionStorage.setItem('loginWelcome', JSON.stringify({ nama: userData.name, role: roles.join(', ') }))

    const to = route.query.to && String(route.query.to).startsWith('/') && !String(route.query.to).startsWith('//')
      ? String(route.query.to)
      : '/'

    await nextTick()
    if (window.opener && !window.opener.closed) {
      window.opener.location.href = to
      window.close()
      
      return
    }
    window.location.replace(to)
  } catch (err) {
    status.value = 'error'
    pesan.value = err?.data?.message || err?.data?.errors?.code?.[0] || 'Gagal masuk dengan SSO. Silakan ulangi login.'
  }
}

onMounted(selesai)
</script>

<template>
  <div class="auth-wrapper d-flex align-center justify-center pa-4">
    <VCard
      max-width="440"
      class="pa-6 text-center w-100"
    >
      <template v-if="status === 'loading'">
        <VProgressCircular
          indeterminate
          color="primary"
          size="48"
          class="mb-4"
        />
        <h1 class="public-page-title mb-1">
          Menghubungkan akun SSO
        </h1>
        <p class="text-body-2 mb-0">
          Mohon tunggu, sesi login sedang disiapkan.
        </p>
      </template>
      <template v-else>
        <VIcon
          icon="tabler-alert-circle"
          color="error"
          size="52"
          class="mb-4"
        />
        <h1 class="public-page-title mb-2">
          Login SSO gagal
        </h1>
        <p class="text-body-2 mb-6">
          {{ pesan }}
        </p>
        <VBtn
          block
          :to="{ name: 'login' }"
        >
          Kembali ke halaman login
        </VBtn>
      </template>
    </VCard>
  </div>
</template>
