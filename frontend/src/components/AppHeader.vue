<script setup lang="ts">
import { useRouter } from 'vue-router'
import { logout, getRole } from '../services/auth'

const router = useRouter()

const role = getRole()

const estMedecin = role === 'MEDECIN'

const titreEspace = estMedecin
  ? 'ESPACE MÉDECIN'
  : 'ESPACE PATIENT'

const titrePrincipal = estMedecin
  ? 'Gestion des patients'
  : 'Mon espace médical'

const nomUtilisateur = estMedecin
  ? 'Médecin'
  : 'Patient'

const initiale = estMedecin ? 'M' : 'P'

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
      <span class="topbar-label">
        {{ titreEspace }}
      </span>

      <h2>{{ titrePrincipal }}</h2>
    </div>

    <div class="topbar-user">
      <div class="avatar">
        {{ initiale }}
      </div>

      <div class="user-info">
        <strong>{{ nomUtilisateur }}</strong>

        <span>
          {{ estMedecin ? 'Professionnel de santé' : 'Espace personnel' }}
        </span>
      </div>

      <button
        class="logout-button"
        @click="deconnecter"
      >
        Déconnexion
      </button>
    </div>
  </header>
</template>
