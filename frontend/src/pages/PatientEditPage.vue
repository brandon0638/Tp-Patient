<script setup lang="ts">
import { onMounted, ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import PatientForm from '../components/PatientForm.vue'

import {
  getPatient,
  modifierPatient,
  type Patient,
} from '../services/patients'

import { getRole } from '../services/auth'

const route = useRoute()
const router = useRouter()

const estMedecin = getRole() === 'MEDECIN'

const patient = ref<Patient | null>(null)
const chargement = ref(false)
const chargementPage = ref(true)
const erreur = ref('')

async function charger() {
  if (!estMedecin) {
    await router.replace('/patients')
    return
  }

  try {
    patient.value = await getPatient(Number(route.params.id))

    if (!patient.value) {
      erreur.value = 'Patient introuvable.'
    }
  } catch (error: any) {
    erreur.value =
      error.response?.data?.message ||
      error.response?.data ||
      error.message ||
      'Impossible de charger le dossier.'
  } finally {
    chargementPage.value = false
  }
}

async function enregistrer(
  donnees: Omit<Patient, 'id'> | Patient
) {
  if (!estMedecin || !patient.value) {
    await router.replace('/patients')
    return
  }

  chargement.value = true
  erreur.value = ''

  try {
    await modifierPatient({
      ...donnees,
      id: patient.value.id,
    } as Patient)

    await router.push(`/patients/${patient.value.id}`)
  } catch (error: any) {
    erreur.value =
      error.response?.data?.message ||
      error.response?.data ||
      error.message ||
      'Impossible de modifier le patient.'
  } finally {
    chargement.value = false
  }
}

onMounted(charger)
</script>

<template>
  <section v-if="estMedecin">
    <div class="page-heading">
      <div>
        <span class="eyebrow">DOSSIER MÉDICAL</span>
        <h1>Modifier un patient</h1>
        <p>Actualisez les informations du dossier.</p>
      </div>
    </div>

    <div v-if="chargementPage" class="loading">
      Chargement du dossier...
    </div>

    <p v-else-if="erreur" class="alert alert-error">
      {{ erreur }}
    </p>

    <PatientForm
      v-else-if="patient"
      mode="edit"
      :patient="patient"
      :chargement="chargement"
      @submit="enregistrer"
    />
  </section>
</template>
