<script setup lang="ts">
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import PatientForm from '../components/PatientForm.vue'
import {
  ajouterPatient,
  type Patient,
} from '../services/patients'
import { getRole } from '../services/auth'

const router = useRouter()

const estMedecin = getRole() === 'MEDECIN'

const chargement = ref(false)
const erreur = ref('')

async function enregistrer(
  donnees: Omit<Patient, 'id'> | Patient
) {
  if (!estMedecin) {
    await router.replace('/patients')
    return
  }

  chargement.value = true
  erreur.value = ''

  try {
    await ajouterPatient(donnees)
    await router.push('/patients')
  } catch (error: any) {
    erreur.value =
      error.response?.data?.message ||
      error.response?.data ||
      error.message ||
      'Impossible d’ajouter le patient.'
  } finally {
    chargement.value = false
  }
}
</script>

<template>
  <section v-if="estMedecin">
    <div class="page-heading">
      <div>
        <span class="eyebrow">NOUVEAU DOSSIER</span>
        <h1>Ajouter un patient</h1>
        <p>Créez un nouveau dossier médical.</p>
      </div>
    </div>

    <p v-if="erreur" class="alert alert-error">
      {{ erreur }}
    </p>

    <PatientForm
      mode="create"
      :chargement="chargement"
      @submit="enregistrer"
    />
  </section>
</template>
