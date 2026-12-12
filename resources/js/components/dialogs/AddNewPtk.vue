<script setup>
const props = defineProps({
    isDialogVisible: {
        type: Boolean,
        required: true,
    },
    cardTitle: {
        type: String,
        required: true,
    },
    jenisGtk: {
        type: String,
        required: true,
    },
})
const updateModelValue = val => {
    emit('update:isDialogVisible', val)
}
const emit = defineEmits([
    'update:isDialogVisible',
    'close'
])
const isDialogPtk = ref(false)
const uploading = ref(false)
const template_excel = ref(null)
const errors = ref({
    template_excel: null,
    nama: {},
    nik: {},
    jenis_kelamin: {},
    tempat_lahir: {},
    tanggal_lahir: {},
    agama: {},
    email: {},
})
const importedData = ref([])
const onFileChange = async (val) => {
    uploading.value = true
    const data = new FormData();
    data.append('template_excel', val);
    await $api("/referensi/ptk/upload", {
        method: "POST",
        body: data,
        onResponse({ response }) {
            let getData = response._data;
            template_excel.value = null
            importedData.value = getData.imported_data
            if (getData.imported_data.length) {
                isDialogPtk.value = true
                updateModelValue(false)
            }
        }
    }).finally(() => { uploading.value = false })
}
const isiManual = () => {
    importedData.value = [{
        no: 1, nama: '', nuptk: '', nip: '', nik: '', jenis_kelamin: '', tempat_lahir: '', tanggal_lahir: '',
        agama: '', alamat_jalan: '', rt: '', rw: '', desa_kelurahan: '', kecamatan: '', kodepos: '', telp_hp: '', email: '',
    }]
    isDialogPtk.value = true
    updateModelValue(false)
}
const saving = ref(false)
const form = ref({
    nama: {},
    nuptk: {},
    nip: {},
    nik: {},
    jenis_kelamin: {},
    tempat_lahir: {},
    tanggal_lahir: {},
    agama: {},
    alamat_jalan: {},
    rt: {},
    rw: {},
    desa_kelurahan: {},
    kecamatan: {},
    kodepos: {},
    telp_hp: {},
    email: {},
})
const isNotifVisible = ref(false)
const notif = ref({
    color: null,
    title: null,
    text: null,
})
const onSubmit = async () => {
    const defaultForm = { jenis_gtk: props.jenisGtk, sekolah_id: $user.sekolah_id }
    importedData.value.forEach(el => {
        form.value.nama[el.no] = el.nama
        form.value.nuptk[el.no] = el.nuptk
        form.value.nip[el.no] = el.nip
        form.value.nik[el.no] = el.nik
        form.value.jenis_kelamin[el.no] = el.jenis_kelamin
        form.value.tempat_lahir[el.no] = el.tempat_lahir
        form.value.tanggal_lahir[el.no] = el.tanggal_lahir
        form.value.agama[el.no] = el.agama
        form.value.alamat_jalan[el.no] = el.alamat_jalan
        form.value.rt[el.no] = el.rt
        form.value.rw[el.no] = el.rw
        form.value.desa_kelurahan[el.no] = el.desa_kelurahan
        form.value.kecamatan[el.no] = el.kecamatan
        form.value.kodepos[el.no] = el.kodepos
        form.value.telp_hp[el.no] = el.telp_hp
        form.value.email[el.no] = el.email
    })
    const mergedForm = { ...defaultForm, ...form.value };
    if (saving.value) return
    saving.value = true
    await $api("/referensi/ptk/simpan", {
        method: "POST",
        body: mergedForm,
        onResponse({ response }) {
            let getData = response._data;
            if (getData.errors) {
                importedData.value.forEach(el => {
                    errors.value.nama[el.no] = getData.errors['nama.' + el.no]
                    errors.value.nik[el.no] = getData.errors['nik.' + el.no]
                    errors.value.jenis_kelamin[el.no] = getData.errors['jenis_kelamin.' + el.no]
                    errors.value.tempat_lahir[el.no] = getData.errors['tempat_lahir.' + el.no]
                    errors.value.tanggal_lahir[el.no] = getData.errors['tanggal_lahir.' + el.no]
                    errors.value.agama[el.no] = getData.errors['agama.' + el.no]
                    errors.value.email[el.no] = getData.errors['email.' + el.no]
                })
                //getData.errors
            } else {
                isDialogPtk.value = false
                notif.value = getData
                isNotifVisible.value = true
                errors.value = {
                    template_excel: null,
                    nama: {},
                    nik: {},
                    jenis_kelamin: {},
                    tempat_lahir: {},
                    tanggal_lahir: {},
                    agama: {},
                    email: {},
                }
            }
        }
    }).finally(() => { saving.value = false })
}
const onConfirmation = () => {
    emit('close')
    isNotifVisible.value = false
}
</script>

<template>
    <VDialog :model-value="props.isDialogVisible" @update:model-value="updateModelValue" max-width="500" :persistent="uploading">
        <DialogCloseBtn :disabled="uploading" @click="updateModelValue(false)" />
        <VCard>
            <VCardItem class="pb-5">
                <VCardTitle>{{ cardTitle }}</VCardTitle>
            </VCardItem>
            <VDivider />
            <VCardText>
                <VRow>
                    <VCol cols="12">
                        <VRow no-gutters>
                            <VCol cols="12" md="3" class="d-flex align-items-center">
                                <label class="v-label text-body-2 text-high-emphasis">Unduh Template</label>
                            </VCol>
                            <VCol cols="12" md="9">
                                <VBtn prepend-icon="tabler-download" block variant="outlined" color="on-surface" :href="`/excel/format_excel_${props.jenisGtk}.xlsx`"
                                    target="_blank">
                                    Unduh Template</VBtn>
                            </VCol>
                        </VRow>
                    </VCol>
                    <VCol cols="12">
                        <VRow no-gutters>
                            <VCol cols="12" md="3" class="d-flex align-items-center">
                                <label class="v-label text-body-2 text-high-emphasis">Unggah
                                    Template</label>
                            </VCol>
                            <VCol cols="12" md="9">
                                <VFileInput id="template_excel" v-model="template_excel"
                                    :error-messages="errors.template_excel" @update:model-value="onFileChange"
                                    accept="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel"
                                    label="Unggah Template Excel" />
                            </VCol>
                        </VRow>
                    </VCol>
                    <VCol cols="12">
                        <VRow no-gutters>
                            <VCol cols="12" md="3" class="d-flex align-items-center">
                                <label class="v-label text-body-2 text-high-emphasis">Tanpa Excel</label>
                            </VCol>
                            <VCol cols="12" md="9">
                                <VBtn prepend-icon="tabler-user-plus" block color="secondary" variant="flat"
                                    @click="isiManual">Isi Data Manual</VBtn>
                            </VCol>
                        </VRow>
                    </VCol>
                </VRow>
            </VCardText>
            <VOverlay v-model="uploading" contained persistent scroll-strategy="none"
                class="align-center justify-center">
                <VProgressCircular indeterminate />
            </VOverlay>
        </VCard>
    </VDialog>
    <VDialog v-model="isDialogPtk" fullscreen :scrim="false" :persistent="saving" transition="dialog-bottom-transition">
        <VCard>
            <VToolbar color="surface" class="sticky-header">
                <DialogCloseBtn :disabled="saving" @click="isDialogPtk = false" />
                <VToolbarTitle :title="cardTitle">{{ cardTitle }}</VToolbarTitle>
                <template #append>
                    <VBtn type="button" color="primary" variant="flat" prepend-icon="tabler-device-floppy"
                        :loading="saving" :disabled="saving" @click="onSubmit">Simpan</VBtn>
                </template>
            </VToolbar>
            <VTable v-if="$vuetify.display.smAndUp" class="permission-table mb-6">
                <thead>
                    <tr>
                        <th class="text-center">No</th>
                        <th class="text-center">Nama</th>
                        <th class="text-center">NUPTK</th>
                        <th class="text-center">NIP</th>
                        <th class="text-center">NIK</th>
                        <th class="text-center">L/P</th>
                        <th class="text-center">Tempat Lahir</th>
                        <th class="text-center">Tanggal Lahir</th>
                        <th class="text-center">Agama</th>
                        <th class="text-center">Alamat Jalan</th>
                        <th class="text-center">RT</th>
                        <th class="text-center">RW</th>
                        <th class="text-center">Desa/Kelurahan</th>
                        <th class="text-center">Kecamatan</th>
                        <th class="text-center">Kodepos</th>
                        <th class="text-center">Telp/HP</th>
                        <th class="text-center">Email</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="item in importedData">
                        <td class="text-center">{{ item.no }}</td>
                        <td>
                            <AppTextField v-model="item.nama" placeholder="nama" style="inline-size: 15.625rem;"
                                :error-messages="errors.nama[item.no]" />
                        </td>
                        <td>
                            <AppTextField v-model="item.nuptk" placeholder="nuptk" style="inline-size: 11rem;" />
                        </td>
                        <td>
                            <AppTextField v-model="item.nip" placeholder="nip" style="inline-size: 11rem;" />
                        </td>
                        <td>
                            <AppTextField v-model="item.nik" placeholder="nik" style="inline-size: 11rem;"
                                :error-messages="errors.nik[item.no]" />
                        </td>
                        <td>
                            <AppTextField v-model="item.jenis_kelamin" placeholder="L/P" style="inline-size: 3rem;"
                                :error-messages="errors.jenis_kelamin[item.no]" />
                        </td>
                        <td>
                            <AppTextField v-model="item.tempat_lahir" placeholder="tempat_lahir"
                                style="inline-size: 9rem;" :error-messages="errors.tempat_lahir[item.no]" />
                        </td>
                        <td>
                            <AppTextField v-model="item.tanggal_lahir" placeholder="tanggal_lahir"
                                style="inline-size: 7rem;" :error-messages="errors.tanggal_lahir[item.no]" />
                        </td>
                        <td>
                            <AppTextField v-model="item.agama" placeholder="agama" style="inline-size: 5rem;"
                                :error-messages="errors.agama[item.no]" />
                        </td>
                        <td>
                            <AppTextField v-model="item.alamat_jalan" placeholder="alamat_jalan"
                                style="inline-size: 10rem;" />
                        </td>
                        <td>
                            <AppTextField v-model="item.rt" placeholder="RT" style="inline-size: 3rem;" />
                        </td>
                        <td>
                            <AppTextField v-model="item.rw" placeholder="RW" style="inline-size: 3rem;" />
                        </td>
                        <td>
                            <AppTextField v-model="item.desa_kelurahan" placeholder="desa_kelurahan"
                                style="inline-size: 10rem;" />
                        </td>
                        <td>
                            <AppTextField v-model="item.kecamatan" placeholder="kecamatan"
                                style="inline-size: 10rem;" />
                        </td>
                        <td>
                            <AppTextField v-model="item.kodepos" placeholder="kodepos" style="inline-size: 5rem;" />
                        </td>
                        <td>
                            <AppTextField v-model="item.telp_hp" placeholder="telp_hp" style="inline-size: 10rem;" />
                        </td>
                        <td>
                            <AppTextField v-model="item.email" placeholder="email" style="inline-size: 15rem;"
                                :error-messages="errors.email[item.no]" />
                        </td>
                    </tr>
                </tbody>
            </VTable>
            <VCardText v-else>
                <VCard v-for="item in importedData" :key="item.no" variant="outlined" class="mb-4">
                    <VCardItem class="pb-2">
                        <VCardTitle class="text-body-2">Data {{ item.no }}</VCardTitle>
                    </VCardItem>
                    <VDivider />
                    <VCardText>
                        <VRow>
                            <VCol cols="12">
                                <AppTextField v-model="item.nama" label="Nama" :error-messages="errors.nama[item.no]" />
                            </VCol>
                            <VCol cols="6">
                                <AppTextField v-model="item.nuptk" label="NUPTK" />
                            </VCol>
                            <VCol cols="6">
                                <AppTextField v-model="item.nip" label="NIP" />
                            </VCol>
                            <VCol cols="12">
                                <AppTextField v-model="item.nik" label="NIK (16 digit, opsional)"
                                    :error-messages="errors.nik[item.no]" />
                            </VCol>
                            <VCol cols="4">
                                <AppTextField v-model="item.jenis_kelamin" label="L/P"
                                    :error-messages="errors.jenis_kelamin[item.no]" />
                            </VCol>
                            <VCol cols="8">
                                <AppTextField v-model="item.tempat_lahir" label="Tempat Lahir"
                                    :error-messages="errors.tempat_lahir[item.no]" />
                            </VCol>
                            <VCol cols="12">
                                <AppTextField v-model="item.tanggal_lahir" label="Tanggal Lahir (YYYY-MM-DD)"
                                    :error-messages="errors.tanggal_lahir[item.no]" />
                            </VCol>
                            <VCol cols="12">
                                <AppTextField v-model="item.agama" label="Agama" :error-messages="errors.agama[item.no]" />
                            </VCol>
                            <VCol cols="12">
                                <AppTextField v-model="item.alamat_jalan" label="Alamat Jalan" />
                            </VCol>
                            <VCol cols="4">
                                <AppTextField v-model="item.rt" label="RT" />
                            </VCol>
                            <VCol cols="4">
                                <AppTextField v-model="item.rw" label="RW" />
                            </VCol>
                            <VCol cols="4">
                                <AppTextField v-model="item.kodepos" label="Kodepos" />
                            </VCol>
                            <VCol cols="12">
                                <AppTextField v-model="item.desa_kelurahan" label="Desa/Kelurahan" />
                            </VCol>
                            <VCol cols="12">
                                <AppTextField v-model="item.kecamatan" label="Kecamatan" />
                            </VCol>
                            <VCol cols="12">
                                <AppTextField v-model="item.telp_hp" label="Telp/HP" />
                            </VCol>
                            <VCol cols="12">
                                <AppTextField v-model="item.email" label="Email (opsional)"
                                    :error-messages="errors.email[item.no]" />
                            </VCol>
                        </VRow>
                    </VCardText>
                </VCard>
            </VCardText>
        </VCard>
    </VDialog>
    <VDialog :model-value="isNotifVisible" @update:model-value="onConfirmation" max-width="500">
        <DialogCloseBtn @click="onConfirmation" />
        <VCard>
            <VCardText class="text-center px-5 px-sm-10 py-6">
                <VAvatar variant="outlined" :color="notif.color" class="my-4" size="88" aria-hidden="true">
                    <VIcon :icon="(notif.color == 'success') ? 'tabler-checks' : 'tabler-alert-circle'" size="38" />
                </VAvatar>
                <h1 class="text-h4 mb-4">
                    {{ notif.title }}
                </h1>
                <p>{{ notif.text }}</p>
                <VBtn prepend-icon="tabler-check" color="success" @click="onConfirmation">
                    Ok
                </VBtn>
            </VCardText>
        </VCard>
    </VDialog>
</template>
<style lang="scss">
.permission-table {
    td {
        border-block-end: 1px solid rgba(var(--v-border-color), var(--v-border-opacity));
        padding-block: 0.5rem;

        &:not(:first-child) {
            padding-inline: 0.5rem;
        }

        .v-label {
            white-space: nowrap;
        }
    }
}

</style>
