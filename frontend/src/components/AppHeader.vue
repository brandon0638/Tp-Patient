<script setup lang="ts">
import { useRouter } from 'vue-router'
import { logout } from '../services/auth'

const router = useRouter()

async function deconnecter() {
  try {
    await logout()
  } catch (error) {
    console.error('Erreur de déconnexion :', error)
  } finally {
    router.replace('/login')
  }
}
</script>

<template>
  <header class="topbar">
    <div>
      <span class="topbar-label">ESPACE MÉDECIN</span>
      <h2>Gestion des patients</h2>
    </div>

    <div class="topbar-user">
      <div class="avatar">M</div>

      <div class="user-info">
        <strong>Médecin</strong>
        <span>Administrateur</span>
      </div>

      <button class="logout-button" @click="deconnecter">
        Déconnexion
      </button>
    </div>
  </header>
</template>