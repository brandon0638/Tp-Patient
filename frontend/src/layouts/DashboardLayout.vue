<template>
  <div class="app-layout">
    <AppSidebar />

    <div class="main-area">
      <AppHeader />

      <main class="page-content">
        <RouterView />
      </main>

      <footer class="footer">
        MedCare · Gestion des patients
      </footer>
    </div>
  </div>
</template>

<script setup lang="ts">
import AppSidebar from '../components/AppSidebar.vue'
import AppHeader from '../components/AppHeader.vue'
</script>
