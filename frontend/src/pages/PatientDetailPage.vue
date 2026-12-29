<script setup lang="ts">
import { onMounted, ref } from 'vue'
import { useRoute } from 'vue-router'
import {
  getPatient,
  type Patient,
} from '../services/patients'
import { getRole } from '../services/auth'
import PatientQRCode from '../components/PatientQRCode.vue'

const route = useRoute()

const estMedecin = getRole() === 'MEDECIN'

const patient = ref<Patient | null>(null)
const chargement = ref(true)
const erreur = ref('')

onMounted(async () => {
  try {
    patient.value = await getPatient(Number(route.params.id))

    if (!patient.value) {
      erreur.value = 'Patient introuvable ou accès non autorisé.'
    }
  } catch (error: any) {
    erreur.value =
      error.response?.data?.message ||
      error.response?.data ||
      error.message ||
      'Impossible de charger le dossier.'
  } finally {
    chargement.value = false
  }
})
</script>

<template>
  <section>
    <div class="page-heading">
      <div>
        <span class="eyebrow">DOSSIER MÉDICAL</span>

        <h1>
          {{ estMedecin ? 'Détails du patient' : 'Mon dossier médical' }}
        </h1>

        <p>
          {{
            estMedecin
              ? 'Consultez les informations personnelles du patient.'
              : 'Consultez vos informations personnelles.'
          }}
        </p>
      </div>

      <RouterLink
        v-if="patient && estMedecin"
        :to="`/patients/${patient.id}/modifier`"
        class="button button-primary"
      >
        Modifier le dossier
      </RouterLink>
    </div>

    <div v-if="chargement" class="loading">
      Chargement du dossier...
    </div>

    <p v-else-if="erreur" class="alert alert-error">
      {{ erreur }}
    </p>

    <div v-else-if="patient" class="detail-card">
      <div class="detail-profile">
        <div class="patient-avatar profile-avatar">
          {{ patient.prenom?.charAt(0) }}{{ patient.nom?.charAt(0) }}
        </div>

        <div>
          <h2>{{ patient.nom }} {{ patient.prenom }}</h2>

          <span class="detail-reference">
            {{ estMedecin ? 'Référence du dossier' : 'Mon dossier' }}
            #{{ patient.id }}
          </span>
        </div>
      </div>

      <div class="detail-divider"></div>

      <h3>Informations personnelles</h3>

      <div class="detail-grid">
        <div class="detail-item">
          <span>Nom</span>
          <strong>{{ patient.nom }}</strong>
        </div>

        <div class="detail-item">
          <span>Prénom</span>
          <strong>{{ patient.prenom }}</strong>
        </div>

        <div class="detail-item">
          <span>Date de naissance</span>
          <strong>{{ patient.dateNaissance || 'Non renseignée' }}</strong>
        </div>

        <div class="detail-item">
          <span>Sexe</span>
          <strong>{{ patient.sexe || 'Non renseigné' }}</strong>
        </div>

        <div class="detail-item">
          <span>Téléphone</span>
          <strong>{{ patient.telephone || 'Non renseigné' }}</strong>
        </div>

        <div class="detail-item">
          <span>Adresse</span>
          <strong>{{ patient.adresse || 'Non renseignée' }}</strong>
        </div>
      </div>

      <div class="detail-divider"></div>

      <!-- <PatientQRCode
        :patient-id="patient.id"
      /> -->

      <div class="form-actions">
        <RouterLink
          to="/patients"
          class="button button-secondary"
        >
          Retour
        </RouterLink>
      </div>
    </div>
  </section>
</template>
