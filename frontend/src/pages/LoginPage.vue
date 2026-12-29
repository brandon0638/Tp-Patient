<script setup lang="ts">
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { login } from '../services/auth'

const router = useRouter()

const email = ref('')
const motDePasse = ref('')

const chargement = ref(false)
const erreur = ref('')

async function connecter() {
  erreur.value = ''
  chargement.value = true

  try {
    const role = await login(
      email.value.trim(),
      motDePasse.value,
    )

    if (role === 'MEDECIN') {
      await router.replace('/')
    } else {
      await router.replace('/patients')
    }
  } catch (error: any) {
    console.error('Erreur de connexion :', error)

    const reponse = error.response?.data

    erreur.value =
      typeof reponse === 'string'
        ? reponse
        : reponse?.message ||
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

        <p>
          Connectez-vous pour accéder à votre espace médical.
        </p>
      </div>

      <form @submit.prevent="connecter">
        <div class="form-grid" style="grid-template-columns: 1fr; gap: 16px; margin-top: 27px;">

          <div class="form-field">
            <label for="email">Adresse e-mail</label>

            <input
              id="email"
              v-model="email"
              type="email"
              placeholder="exemple@email.com"
              required
              autocomplete="username"
            />
          </div>

          <div class="form-field">
            <label for="motDePasse">Mot de passe</label>

            <input
              id="motDePasse"
              v-model="motDePasse"
              type="password"
              placeholder="Votre mot de passe"
              required
              autocomplete="current-password"
            />
          </div>

        </div>

        <p v-if="erreur" class="alert alert-error">
          {{ erreur }}
        </p>

        <button
          type="submit"
          class="button button-primary login-submit"
          :disabled="chargement"
        >
          {{ chargement ? 'Connexion...' : 'Se connecter' }}
          <span>→</span>
        </button>
      </form>

      <p class="login-note">
        Accès sécurisé réservé aux utilisateurs autorisés.
      </p>
    </section>

    <div class="login-footer">
      MedCare · Gestion des patients
    </div>
  </main>
</template>
