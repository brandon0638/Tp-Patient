<script setup lang="ts">
import { onMounted, ref } from 'vue'
import { getPatients, type Patient } from '../services/patients'
import { getRole } from '../services/auth'

const role = getRole()
const estMedecin = role === 'MEDECIN'

const patients = ref<Patient[]>([])
const chargement = ref(true)
const erreur = ref('')

const totalHommes = () =>
  patients.value.filter(
    p => p.sexe?.toLowerCase() === 'homme'
  ).length

const totalFemmes = () =>
  patients.value.filter(
    p => p.sexe?.toLowerCase() === 'femme'
  ).length

onMounted(async () => {
  try {
    patients.value = await getPatients()
  } catch (error: any) {
    erreur.value =
      error.response?.data?.message ||
      error.response?.data ||
      error.message ||
      'Impossible de charger les données.'
  } finally {
    chargement.value = false
  }
})
</script>

<template>
  <section>
    <div class="page-heading">
      <div>
        <span class="eyebrow">
          {{ estMedecin ? 'VUE GÉNÉRALE' : 'ESPACE PERSONNEL' }}
        </span>

        <h1>Tableau de bord</h1>

        <p>
          {{
            estMedecin
              ? 'Bienvenue dans votre espace de gestion médicale.'
              : 'Bienvenue dans votre espace médical personnel.'
          }}
        </p>
      </div>

      
    <div v-if="estMedecin" class="row" style="gap: 10px;">
      <RouterLink
        to="/consultations"
        class="button button-secondary"
      >
        Voir les consultations
      </RouterLink>

      <RouterLink
        to="/consultations/nouvelle"
        class="button button-primary"
      >
        + Nouvelle consultation
      </RouterLink>
    </div>

    </div>

    <div v-if="chargement" class="loading">
      Chargement des données...
    </div>

    <div v-else-if="erreur" class="alert alert-error">
      {{ erreur }}
    </div>

    <template v-else-if="estMedecin">
      <!-- TABLEAU DE BORD MÉDECIN -->

      <div class="stats-grid">
        <article class="stat-card">
          <div class="stat-top">
            <span class="stat-icon blue">♧</span>
            <span class="stat-caption">Dossier médical</span>
          </div>

          <strong class="stat-value">
            {{ patients.length }}
          </strong>

          <span class="stat-label">
            Patients enregistrés
          </span>
        </article>

        <article class="stat-card">
          <div class="stat-top">
            <span class="stat-icon violet">♂</span>
            <span class="stat-caption">Répartition</span>
          </div>

          <strong class="stat-value">
            {{ totalHommes() }}
          </strong>

          <span class="stat-label">
            Patients hommes
          </span>
        </article>

        <article class="stat-card">
          <div class="stat-top">
            <span class="stat-icon rose">♀</span>
            <span class="stat-caption">Répartition</span>
          </div>

          <strong class="stat-value">
            {{ totalFemmes() }}
          </strong>

          <span class="stat-label">
            Patientes femmes
          </span>
        </article>
      </div>

      <div class="section-heading">
        <div>
          <h2>Patients récemment enregistrés</h2>
          <p>Consultez les derniers dossiers disponibles.</p>
        </div>

        <RouterLink to="/patients" class="text-link">
          Voir tous les patients →
        </RouterLink>
      </div>

      <div class="table-card">
        <div class="table-scroll">
          <table>
            <thead>
              <tr>
                <th>Patient</th>
                <th>Téléphone</th>
                <th>Sexe</th>
                <th>Adresse</th>
                <th></th>
              </tr>
            </thead>

            <tbody>
              <tr
                v-for="patient in patients.slice(0, 5)"
                :key="patient.id"
              >
                <td>
                  <div class="patient-cell">
                    <div class="patient-avatar">
                      {{ patient.prenom?.charAt(0) }}{{ patient.nom?.charAt(0) }}
                    </div>

                    <div>
                      <strong>{{ patient.nom }} {{ patient.prenom }}</strong>
                      <span>Dossier #{{ patient.id }}</span>
                    </div>
                  </div>
                </td>

                <td>{{ patient.telephone || 'Non renseigné' }}</td>
                <td>{{ patient.sexe || '—' }}</td>
                <td>{{ patient.adresse || '—' }}</td>

                <td>
                  <RouterLink
                    :to="`/patients/${patient.id}`"
                    class="table-action"
                  >
                    Voir →
                  </RouterLink>
                </td>
              </tr>

              <tr v-if="patients.length === 0">
                <td colspan="5" class="empty-state">
                  Aucun patient enregistré.
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </template>

    <template v-else>
      <!-- TABLEAU DE BORD PATIENT -->

      <div class="section-heading">
        <div>
          <h2>Mon dossier médical</h2>
          <p>Retrouvez les informations de votre dossier personnel.</p>
        </div>
      </div>

      <div v-if="patients.length > 0" class="table-card">
        <div class="table-scroll">
          <table>
            <thead>
              <tr>
                <th>Nom complet</th>
                <th>Date de naissance</th>
                <th>Sexe</th>
                <th>Téléphone</th>
                <th>Adresse</th>
                <th></th>
              </tr>
            </thead>

            <tbody>
              <tr
                v-for="patient in patients"
                :key="patient.id"
              >
                <td>
                  <div class="patient-cell">
                    <div class="patient-avatar">
                      {{ patient.prenom?.charAt(0) }}{{ patient.nom?.charAt(0) }}
                    </div>

                    <div>
                      <strong>{{ patient.nom }} {{ patient.prenom }}</strong>
                      <span>Mon dossier #{{ patient.id }}</span>
                    </div>
                  </div>
                </td>

                <td>{{ patient.dateNaissance || '—' }}</td>
                <td>{{ patient.sexe || '—' }}</td>
                <td>{{ patient.telephone || '—' }}</td>
                <td>{{ patient.adresse || '—' }}</td>

                <td>
                  <RouterLink
                    :to="`/patients/${patient.id}`"
                    class="table-action"
                  >
                    Consulter →
                  </RouterLink>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <div v-else class="empty-state">
        Aucun dossier médical associé à votre compte.
      </div>
    </template>
  </section>
</template>
