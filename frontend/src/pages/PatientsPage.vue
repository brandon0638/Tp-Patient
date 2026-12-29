<script setup lang="ts">
import { computed, onMounted, ref } from 'vue'

import {
  getPatients,
  supprimerPatient,
  type Patient,
} from '../services/patients'

import { getRole } from '../services/auth'

const role = getRole()
const estMedecin = role === 'MEDECIN'

const patients = ref<Patient[]>([])
const recherche = ref('')
const chargement = ref(true)
const erreur = ref('')
const message = ref('')

const patientsFiltres = computed(() => {
  const terme = recherche.value.trim().toLowerCase()

  if (!terme) {
    return patients.value
  }

  return patients.value.filter(patient =>
    [
      patient.nom,
      patient.prenom,
      patient.telephone,
      patient.adresse,
      String(patient.id),
    ].some(value =>
      String(value ?? '').toLowerCase().includes(terme)
    )
  )
})

async function chargerPatients() {
  chargement.value = true
  erreur.value = ''

  try {
    patients.value = await getPatients()
  } catch (error: any) {
    erreur.value =
      error.response?.data?.message ||
      error.response?.data ||
      error.message ||
      'Impossible de charger les patients.'
  } finally {
    chargement.value = false
  }
}

async function supprimer(patient: Patient) {
  if (!estMedecin) return

  const confirme = window.confirm(
    `Voulez-vous vraiment supprimer le dossier de ${patient.nom} ${patient.prenom} ?`
  )

  if (!confirme) return

  try {
    await supprimerPatient(patient.id)

    message.value = 'Le patient a été supprimé.'

    await chargerPatients()
  } catch (error: any) {
    erreur.value =
      error.response?.data?.message ||
      error.response?.data ||
      error.message ||
      'Impossible de supprimer ce patient.'
  }
}

onMounted(chargerPatients)
</script>

<template>
  <section>
    <div class="page-heading">
      <div>
        <span class="eyebrow">
          {{ estMedecin ? 'DOSSIERS MÉDICAUX' : 'ESPACE PERSONNEL' }}
        </span>

        <h1>
          {{ estMedecin ? 'Patients' : 'Mon dossier' }}
        </h1>

        <p>
          {{
            estMedecin
              ? 'Consultez et gérez les dossiers de vos patients.'
              : 'Consultez les informations de votre dossier médical.'
          }}
        </p>
      </div>

      <RouterLink
        v-if="estMedecin"
        to="/patients/nouveau"
        class="button button-primary"
      >
        + Ajouter un patient
      </RouterLink>
    </div>

    <div class="list-toolbar">
      <div class="search-box">
        <span>⌕</span>

        <input
          v-model="recherche"
          type="search"
          :placeholder="
            estMedecin
              ? 'Rechercher par nom, téléphone ou adresse...'
              : 'Rechercher dans mon dossier...'
          "
        />
      </div>

      <span class="result-count">
        {{ patientsFiltres.length }}
        {{ patientsFiltres.length > 1 ? 'résultats' : 'résultat' }}
      </span>
    </div>

    <p v-if="message" class="alert alert-success">
      {{ message }}
    </p>

    <p v-if="erreur" class="alert alert-error">
      {{ erreur }}
    </p>

    <div v-if="chargement" class="loading">
      Chargement des patients...
    </div>

    <div v-else class="table-card">
      <div class="table-scroll">
        <table>
          <thead>
            <tr>
              <th>{{ estMedecin ? 'Patient' : 'Mon identité' }}</th>
              <th>Date de naissance</th>
              <th>Sexe</th>
              <th>Téléphone</th>
              <th>Adresse</th>
              <th>Actions</th>
            </tr>
          </thead>

          <tbody>
            <tr
              v-for="patient in patientsFiltres"
              :key="patient.id"
            >
              <td>
                <div class="patient-cell">
                  <div class="patient-avatar">
                    {{ patient.prenom?.charAt(0) }}{{ patient.nom?.charAt(0) }}
                  </div>

                  <div>
                    <strong>
                      {{ patient.nom }} {{ patient.prenom }}
                    </strong>

                    <span>
                      {{ estMedecin ? 'Référence' : 'Mon dossier' }}
                      #{{ patient.id }}
                    </span>
                  </div>
                </div>
              </td>

              <td>{{ patient.dateNaissance || '—' }}</td>

              <td>
                <span class="sex-label">
                  {{ patient.sexe || '—' }}
                </span>
              </td>

              <td>{{ patient.telephone || '—' }}</td>

              <td>{{ patient.adresse || '—' }}</td>

              <td>
                <div class="action-group">
                  <RouterLink
                    :to="`/patients/${patient.id}`"
                    class="icon-action"
                    title="Consulter"
                  >
                    Voir
                  </RouterLink>

                  <template v-if="estMedecin">
                    <RouterLink
                      :to="`/patients/${patient.id}/modifier`"
                      class="icon-action"
                      title="Modifier"
                    >
                      Modifier
                    </RouterLink>

                    <button
                      class="icon-action danger"
                      title="Supprimer"
                      @click="supprimer(patient)"
                    >
                      Supprimer
                    </button>
                  </template>
                </div>
              </td>
            </tr>

            <tr v-if="patientsFiltres.length === 0">
              <td colspan="6" class="empty-state">
                {{
                  recherche
                    ? 'Aucun résultat pour cette recherche.'
                    : estMedecin
                      ? 'Aucun patient enregistré.'
                      : 'Aucun dossier médical associé à votre compte.'
                }}
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </section>
</template>
