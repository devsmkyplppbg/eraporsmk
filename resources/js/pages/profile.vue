<script setup>
definePage({
  meta: {
    action: 'read',
    subject: 'Web',
    title: 'Profil Pengguna',
  },
})

const loadingBody = ref(true)
const refVForm = ref()
const profilePhotoPath = ref()
const jenisKelamin = ref($user.jenis_kelamin)
const showNotif = ref(false)

const notif = ref({
  color: '',
  title: '',
  text: '',
})

const form = ref({
  userId: null,
  name: null,
  email: null,
  ssoEmail: null,
  password: null,
  password_confirmation: null,
  photo: null,
})

onMounted(async () => {
  await fetchData()
})

const fetchData = async () => {
  try {
    const response = await useApi(createUrl('/auth/user'))
    let getData = response.data.value
    form.value.userId = getData.user_id
    form.value.name = getData.name
    form.value.email = getData.email
    form.value.ssoEmail = getData.sso_email
    profilePhotoPath.value = getData.profile_photo_path
    jenisKelamin.value = getData.jenis_kelamin
  } catch (error) {
    console.error(error)
  } finally {
    loadingBody.value = false
  }
}

const ssoLoading = ref(false)

const tautkanSso = () => {
  window.location.href = '/sso/redirect?to=' + encodeURIComponent('/profile')
}

const putuskanSso = async () => {
  ssoLoading.value = true
  await $api('/setting/putuskan-sso', {
    method: 'POST',
    body: { user_id: form.value.userId },
    onResponse({ response }) {
      const getData = response._data

      ssoLoading.value = false
      form.value.ssoEmail = null
      showNotif.value = true
      notif.value = getData
      setTimeout(() => { showNotif.value = false }, 5000)
    },
    onResponseError() { ssoLoading.value = false },
  })
}

const onFormSubmit = () => {
  refVForm.value?.validate().then(({ valid: isValid }) => {
    if (isValid) {
      submitForm()
    }
  })
}

const errors = ref({
  name: undefined,
  email: undefined,
  password: undefined,
  password_confirmation: undefined,
  photo: undefined,
})

const bus = useEventBus('erapor')

const submitForm = async () => {
  errors.value = {
    name: undefined,
    email: undefined,
    password: undefined,
    password_confirmation: undefined,
    photo: undefined,
  }

  const dataForm = new FormData()

  dataForm.append('data', 'user')
  dataForm.append('name', (form.value.name) ? form.value.name : '')
  dataForm.append('email', (form.value.email) ? form.value.email : '')
  dataForm.append('password', (form.value.password) ? form.value.password : '')
  dataForm.append('password_confirmation', (form.value.password_confirmation) ? form.value.password_confirmation : '')
  dataForm.append('photo', (form.value.photo) ? form.value.photo : '')
  await $api('/auth/user', {
    method: 'POST',
    body: dataForm,
    onResponse({ request, response, options }) {
      let getData = response._data
      if (getData.errors) {
        errors.value = getData.errors
      } else {
        showNotif.value = true
        notif.value = getData
        form.value.photo = null
        form.value.password = null
        form.value.password_confirmation = null
        profilePhotoPath.value = getData.user.profile_photo_path
        useCookie("profilePhotoPath").value = profilePhotoPath.value
        try {
          bus.emit(profilePhotoPath.value)
        } catch (error) {
        }
        setTimeout(() => {
          showNotif.value = false
        }, 5000)
      }
    },
  })
}
</script>

<template>
  <div>
    <VRow>
      <VCol cols="12">
        <VCard>
          <VCardItem>
            <VCardTitle>Informasi Profil Pengguna</VCardTitle>
            <p class="text-body-2 text-medium-emphasis mt-1 mb-0">
              Perbaharui informasi profil dan alamat email akun Anda jika diperlukan.
            </p>
          </VCardItem>
          <VDivider />
          <VCardText v-if="showNotif">
            <VAlert
              border="bottom"
              :color="notif.color"
              variant="tonal"
            >
              <strong>{{ notif.title }}</strong> {{ notif.text }}
            </VAlert>
          </VCardText>
          <VCardText
            v-if="loadingBody"
            class="text-center"
          >
            <VProgressCircular
              :size="60"
              indeterminate
              color="error"
            />
          </VCardText>
          <VCardText v-else>
            <VForm
              ref="refVForm"
              @submit.prevent="onFormSubmit"
            >
              <VRow>
                <VCol
                  cols="12"
                  md="8"
                >
                  <VRow>
                    <VCol cols="12">
                      <VRow no-gutters>
                        <VCol
                          cols="12"
                          md="3"
                          class="d-flex align-items-center"
                        >
                          <label
                            class="v-label text-body-2 text-high-emphasis"
                            for="app-text-field-name"
                          >Nama Lengkap</label>
                        </VCol>
                        <VCol
                          cols="12"
                          md="9"
                        >
                          <AppTextField
                            id="name"
                            v-model="form.name"
                            placeholder="Nama Lengkap"
                            persistent-placeholder
                            :error-messages="errors.name"
                          />
                        </VCol>
                      </VRow>
                    </VCol>
                    <VCol cols="12">
                      <VRow no-gutters>
                        <VCol
                          cols="12"
                          md="3"
                          class="d-flex align-items-center"
                        >
                          <label
                            class="v-label text-body-2 text-high-emphasis"
                            for="app-text-field-email"
                          >Email</label>
                        </VCol>
                        <VCol
                          cols="12"
                          md="9"
                        >
                          <AppTextField
                            id="email"
                            v-model="form.email"
                            type="email"
                            placeholder="Email"
                            persistent-placeholder
                            :error-messages="errors.email"
                          />
                        </VCol>
                      </VRow>
                    </VCol>
                    <VCol cols="12">
                      <VRow no-gutters>
                        <VCol
                          cols="12"
                          md="3"
                          class="d-flex align-items-center"
                        >
                          <label
                            class="v-label text-body-2 text-high-emphasis"
                            for="app-text-field-password"
                          >Kata Sandi Baru</label>
                        </VCol>
                        <VCol
                          cols="12"
                          md="9"
                        >
                          <AppTextField
                            id="password"
                            v-model="form.password"
                            type="password"
                            placeholder="Kosongkan jika tidak ingin mengganti kata sandi"
                            persistent-placeholder
                            :error-messages="errors.password"
                          />
                        </VCol>
                      </VRow>
                    </VCol>
                    <VCol cols="12">
                      <VRow no-gutters>
                        <VCol
                          cols="12"
                          md="3"
                          class="d-flex align-items-center"
                        >
                          <label
                            class="v-label text-body-2 text-high-emphasis"
                            for="app-text-field-password_confirmation"
                          >Konfirmasi Kata Sandi</label>
                        </VCol>
                        <VCol
                          cols="12"
                          md="9"
                        >
                          <AppTextField
                            id="password_confirmation"
                            v-model="form.password_confirmation"
                            type="password"
                            placeholder="Kosongkan jika tidak ingin mengganti kata sandi"
                            persistent-placeholder
                            :error-messages="errors.password_confirmation"
                          />
                        </VCol>
                      </VRow>
                    </VCol>
                    <VCol
                      offset-md="3"
                      cols="12"
                      md="9"
                      class="d-flex gap-4 flex-wrap align-center"
                    >
                      <VBtn
                        prepend-icon="tabler-device-floppy"
                        type="submit"
                      >
                        Simpan
                      </VBtn>
                      <VBtn
                        prepend-icon="tabler-link"
                        color="on-surface"
                        variant="outlined"
                        type="button"
                        :disabled="ssoLoading || !!form.ssoEmail"
                        @click="tautkanSso"
                      >
                        Tautkan SSO
                      </VBtn>
                      <VBtn
                        prepend-icon="tabler-unlink"
                        color="warning"
                        variant="flat"
                        type="button"
                        :loading="ssoLoading"
                        :disabled="ssoLoading || !form.ssoEmail"
                        @click="putuskanSso"
                      >
                        Putuskan SSO
                      </VBtn>
                      <span class="text-caption text-medium-emphasis text-break">Email SSO: {{ form.ssoEmail || 'belum ditautkan' }}</span>
                    </VCol>
                  </VRow>
                </VCol>
                <VCol
                  cols="12"
                  md="4"
                  class="text-center"
                >
                  <AppAvatar
                    :photo="profilePhotoPath"
                    :name="form.name"
                    :sex="jenisKelamin"
                    :size="$vuetify.display.smAndDown ? 128 : 200"
                    class="mx-auto mb-4"
                  />
                  <VFileInput
                    v-model="form.photo"
                    :error-messages="errors.photo"
                    accept="image/*"
                    label="Unggah Foto Profil"
                  />
                </VCol>
              </VRow>
            </VForm>
          </VCardText>
        </VCard>
      </VCol>
    </VRow>
  </div>
</template>
