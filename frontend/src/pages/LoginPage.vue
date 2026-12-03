<script setup lang="ts">
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { loginMedecin } from '../services/auth'

const router = useRouter()
const chargement = ref(false)
const erreur = ref('')

async function connecter() {
  erreur.value = ''
  chargement.value = true

  try {
    await loginMedecin()
    await router.replace('/')
  } catch (error: any) {
    erreur.value =
      error.response?.data?.message ||
      error.response?.data ||
      error.message ||
      'Impossible de contacter le serveur.'
  } finally {
    chargement.value = false
  }
}
</script>

<template>
  <main class="login-page">
    <section class="login-card">
      <div class="login-logo">M</div>

      <div class="login-heading">
        <span class="eyebrow">ESPACE PROFESSIONNEL</span>
        <h1>Bienvenue sur MedCare</h1>
        <p>Connectez-vous pour gérer vos patients.</p>
      </div>

      <div class="login-doctor">
        <div class="avatar large">M</div>
        <div>
          <strong>Accès médecin</strong>
          <span>Authentification de test</span>
        </div>
      </div>

      <p v-if="erreur" class="alert alert-error">{{ erreur }}</p>

      <button
        class="button button-primary login-submit"
        :disabled="chargement"
        @click="connecter"
      >
        {{ chargement ? 'Connexion...' : 'Se connecter' }}
        <span>→</span>
      </button>

      <p class="login-note">
        Connexion de démonstration réservée au médecin.
      </p>
    </section>

    <div class="login-footer">
      MedCare · Gestion des patients
    </div>
  </main>
</template>