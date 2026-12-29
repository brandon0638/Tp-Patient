
<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import {
  getConsultations,
  type Consultation,
} from '../services/consultations'

const router = useRouter()

const consultations = ref<Consultation[]>([])
const chargement = ref(true)
const erreur = ref('')

function formaterDate(date: string | number[] | null) {
  if (!date) return 'Non renseignée'

  let valeur: Date

  if (Array.isArray(date)) {
    const [annee, mois, jour, heure = 0, minute = 0, seconde = 0] = date
    valeur = new Date(annee, mois - 1, jour, heure, minute, seconde)
  } else {
    valeur = new Date(date)
  }

  if (Number.isNaN(valeur.getTime())) return 'Date invalide'

  return valeur.toLocaleString('fr-FR', {
    day: '2-digit',
    month: 'long',
    year: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
  })
}

async function chargerConsultations() {
  chargement.value = true
  erreur.value = ''

  try {
    consultations.value = await getConsultations()
  } catch (error: any) {
    erreur.value =
      error.response?.data?.message ||
      'Impossible de charger les consultations.'
  } finally {
    chargement.value = false
  }
}

function voirDetail(id: number) {
  router.push(`/consultations/${id}`)
}

function nouvelleConsultation() {
  router.push('/consultations/nouvelle')
}

onMounted(chargerConsultations)
</script>

<template>
  <div class="page-container">
    <div class="page-heading">
      <div>
        <p class="eyebrow">SUIVI MÉDICAL</p>
        <h1>Consultations</h1>
        <p class="page-description">
          Consultez les consultations enregistrées.
        </p>
      </div>

      <button
        class="button button-primary"
        @click="nouvelleConsultation"
      >
        + Nouvelle consultation
      </button>
    </div>

    <div class="stats-grid">
      <div class="stat-card">
        <span class="stat-label">Total des consultations</span>
        <strong class="stat-value">{{ consultations.length }}</strong>
      </div>
    </div>

    <div v-if="chargement" class="loading">
      Chargement des consultations...
    </div>

    <div v-else-if="erreur" class="alert alert-error">
      {{ erreur }}
      <button
        class="button button-secondary"
        @click="chargerConsultations"
      >
        Réessayer
      </button>
    </div>

    <div v-else class="table-card">
      <div class="table-header">
        <div>
          <h2>Historique des consultations</h2>
          <p>{{ consultations.length }} consultation(s)</p>
        </div>
      </div>

      <div v-if="consultations.length === 0" class="empty-state">
        Aucune consultation enregistrée pour le moment.
      </div>

      <div v-else class="table-scroll">
        <table class="table">
          <thead>
            <tr>
              <th>Référence</th>
              <th>Patient</th>
              <th>Établissement</th>
              <th>Date</th>
              <th>Action</th>
            </tr>
          </thead>

          <tbody>
            <tr
              v-for="consultation in consultations"
              :key="consultation.id"
            >
              <td>#{{ consultation.id }}</td>
              <td>Patient #{{ consultation.idPatient }}</td>
              <td>Établissement #{{ consultation.idEtablissement }}</td>
              <td>{{ formaterDate(consultation.dateConsultation) }}</td>
              <td>
                <button
                  class="button button-secondary"
                  @click="voirDetail(consultation.id)"
                >
                  Voir le détail
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</template>

<style scoped>

.page-container {
  display: flex;
  flex-direction: column;
  gap: 24px;
}

.page-heading {
  margin-bottom: 0;
}

.stats-grid {
  grid-template-columns: repeat(3, minmax(0, 1fr));
}

.stat-card {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: 11px;
  padding: 21px;
}

.stat-label {
  color: var(--muted);
  font-size: 11px;
}

.stat-value {
  color: var(--text);
}

.table-card {
  overflow: hidden;
}

.table-header {
  padding: 20px 20px 0;
}

.table-header h2 {
  margin: 0;
  color: var(--text);
  font-size: 15px;
}

.table-header p {
  margin-top: 5px;
  color: var(--muted);
  font-size: 11px;
}

.table-scroll {
  width: 100%;
  overflow-x: auto;
}

.table th,
.table td {
  padding: 13px 17px;
}

.table th {
  color: #8995a4;
  font-size: 9px;
  text-transform: uppercase;
}

.table td {
  color: #647285;
  font-size: 11px;
}

.button {
  min-height: 41px;
  padding: 0 17px;
  border-radius: 7px;
  font-size: 11px;
}

.button-primary {
  color: white;
  background: var(--primary);
}

.button-primary:hover {
  background: var(--primary-dark);
}

.button-secondary {
  color: #647285;
  background: white;
  border: 1px solid var(--border);
}

.button-secondary:hover {
  background: #f8fafb;
}

.empty-state {
  padding: 35px 15px;
  color: var(--muted);
  text-align: center;
}

.alert-error {
  color: #a84444;
  background: #fff0f0;
  border: 1px solid #f4d9d9;
  padding: 12px 15px;
  border-radius: 7px;
}

@media (max-width: 700px) {
  .stats-grid {
    grid-template-columns: 1fr;
  }
}

</style>
