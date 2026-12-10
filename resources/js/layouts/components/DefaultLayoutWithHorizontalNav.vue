<script setup>
import navItems from '@/navigation/horizontal';
import { themeConfig } from '@themeConfig';
// Components
import Footer from '@/layouts/components/Footer.vue';
import NavbarShortcuts from '@/layouts/components/NavbarShortcuts.vue';
import NavbarThemeSwitcher from '@/layouts/components/NavbarThemeSwitcher.vue';
import UserProfile from '@/layouts/components/UserProfile.vue';
import { HorizontalNavLayout } from '@layouts';
</script>

<template>
  <HorizontalNavLayout :nav-items="navItems">
    <!-- 👉 navbar -->
    <template #navbar>
      <RouterLink to="/" class="app-logo d-flex align-center gap-x-3">
        <img :src="themeConfig.app.logo" height="24" />
        <h1 class="app-title text-truncate">
          {{ themeConfig.app.title }}<span class="d-none d-md-inline"> &raquo; {{ $sekolah?.nama }} | {{ $semester?.nama }}</span>
        </h1>
      </RouterLink>
      <VSpacer />

      <NavbarThemeSwitcher />
      <NavbarShortcuts class="me-2" />
      <UserProfile />
    </template>

    <!-- 👉 Pages -->
    <slot />

    <!-- 👉 Footer -->
    <template #footer>
      <Footer />
    </template>
  </HorizontalNavLayout>
</template>
