<script setup lang="ts">
import { computed, onMounted, ref } from 'vue'
import {
  getPatients,
  supprimerPatient,
  type Patient,
} from '../services/patients'

const patients = ref<Patient[]>([])
const recherche = ref('')
const chargement = ref(true)
const erreur = ref('')
const message = ref('')

const patientsFiltres = computed(() => {
  const terme = recherche.value.trim().toLowerCase()

  if (!terme) return patients.value

  return patients.value.filter(patient =>
    [
      patient.nom,
      patient.prenom,
      patient.telephone,
      patient.adresse,
      String(patient.id),
    ].some(value => value?.toLowerCase().includes(terme)),
  )
})

async function chargerPatients() {
  chargement.value = true
  erreur.value = ''

  try {
    patients.value = await getPatients()
  } catch (error: any) {
    erreur.value = error.response?.data || error.message
  } finally {
    chargement.value = false
  }
}

async function supprimer(patient: Patient) {
  const confirme = window.confirm(
    `Voulez-vous vraiment supprimer le dossier de ${patient.nom} ${patient.prenom} ?`,
  )

  if (!confirme) return

  try {
    await supprimerPatient(patient.id)
    message.value = 'Le patient a été supprimé.'
    await chargerPatients()
  } catch (error: any) {
    erreur.value = error.response?.data || error.message
  }
}

onMounted(chargerPatients)
</script>

<template>
  <section>
    <div class="page-heading">
      <div>
        <span class="eyebrow">DOSSIERS MÉDICAUX</span>
        <h1>Patients</h1>
        <p>Consultez et gérez les dossiers de vos patients.</p>
      </div>

      <RouterLink to="/patients/nouveau" class="button button-primary">
        + Ajouter un patient
      </RouterLink>
    </div>

    <div class="list-toolbar">
      <div class="search-box">
        <span>⌕</span>
        <input
          v-model="recherche"
          type="search"
          placeholder="Rechercher par nom, téléphone ou adresse..."
        />
      </div>

      <span class="result-count">
        {{ patientsFiltres.length }} résultat(s)
      </span>
    </div>

    <p v-if="message" class="alert alert-success">{{ message }}</p>
    <p v-if="erreur" class="alert alert-error">{{ erreur }}</p>

    <div v-if="chargement" class="loading">Chargement des patients...</div>

    <div v-else class="table-card">
      <div class="table-scroll">
        <table>
          <thead>
            <tr>
              <th>Patient</th>
              <th>Date de naissance</th>
              <th>Sexe</th>
              <th>Téléphone</th>
              <th>Adresse</th>
              <th>Actions</th>
            </tr>
          </thead>

          <tbody>
            <tr v-for="patient in patientsFiltres" :key="patient.id">
              <td>
                <div class="patient-cell">
                  <div class="patient-avatar">
                    {{ patient.prenom?.charAt(0) }}{{ patient.nom?.charAt(0) }}
                  </div>
                  <div>
                    <strong>{{ patient.nom }} {{ patient.prenom }}</strong>
                    <span>Référence #{{ patient.id }}</span>
                  </div>
                </div>
              </td>

              <td>{{ patient.dateNaissance || '—' }}</td>
              <td>
                <span class="sex-label">{{ patient.sexe || '—' }}</span>
              </td>
              <td>{{ patient.telephone || '—' }}</td>
              <td>{{ patient.adresse || '—' }}</td>

              <td>
                <div class="action-group">
                  <RouterLink
                    :to="`/patients/${patient.id}`"
                    class="icon-action"
                    title="Consulter"
                  >Voir</RouterLink>

                  <RouterLink
                    :to="`/patients/${patient.id}/modifier`"
                    class="icon-action"
                    title="Modifier"
                  >Modifier</RouterLink>

                  <button
                    class="icon-action danger"
                    title="Supprimer"
                    @click="supprimer(patient)"
                  >Supprimer</button>
                </div>
              </td>
            </tr>

            <tr v-if="patientsFiltres.length === 0">
              <td colspan="6" class="empty-state">
                Aucun patient ne correspond à votre recherche.
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </section>
</template>