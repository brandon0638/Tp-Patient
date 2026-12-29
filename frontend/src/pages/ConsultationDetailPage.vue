<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'

import {
  getConsultationById,
  type Consultation,
} from '../services/consultations'

import {
  getPatient,
  type Patient,
} from '../services/patients'

import {
  getOrdonnanceByConsultation,
  createOrdonnance,
  type Ordonnance,
  type LigneOrdonnance,
} from '../services/ordonnances'

import ConsultationQRCode from '../components/ConsultationQRCode.vue'

const route = useRoute()
const router = useRouter()

const consultation = ref<Consultation | null>(null)
const patient = ref<Patient | null>(null)
const ordonnance = ref<Ordonnance | null>(null)

const chargement = ref(true)
const erreur = ref('')
const erreurOrdonnance = ref('')

const afficherFormulaireOrdonnance = ref(false)
const envoiOrdonnance = ref(false)
const erreurCreationOrdonnance = ref('')

function nouvelleLigne(): LigneOrdonnance {
  return {
    medicament: '',
    posologie: '',
    duree: '',
    frequence: '',
  }
}

const lignesFormulaire = ref<LigneOrdonnance[]>([
  nouvelleLigne(),
])

function ajouterLigne() {
  lignesFormulaire.value.push(nouvelleLigne())
}

function supprimerLigne(index: number) {
  if (lignesFormulaire.value.length > 1) {
    lignesFormulaire.value.splice(index, 1)
  }
}

function annulerOrdonnance() {
  afficherFormulaireOrdonnance.value = false
  erreurCreationOrdonnance.value = ''
  lignesFormulaire.value = [nouvelleLigne()]
}

async function enregistrerOrdonnance() {
  erreurCreationOrdonnance.value = ''

  if (!consultation.value) {
    erreurCreationOrdonnance.value =
      'Aucune consultation sélectionnée.'
    return
  }

  if (lignesFormulaire.value.length === 0) {
    erreurCreationOrdonnance.value =
      'Veuillez ajouter au moins un médicament.'
    return
  }

  for (let i = 0; i < lignesFormulaire.value.length; i++) {
    const ligne = lignesFormulaire.value[i]

    if (
      !ligne.medicament.trim() ||
      !ligne.posologie.trim() ||
      !ligne.duree.trim() ||
      !ligne.frequence.trim()
    ) {
      erreurCreationOrdonnance.value =
        `Veuillez compléter tous les champs du médicament ${i + 1}.`
      return
    }
  }

  const donnees = {
    idConsultation: consultation.value.id,
    lignes: lignesFormulaire.value.map((ligne) => ({
      medicament: ligne.medicament.trim(),
      posologie: ligne.posologie.trim(),
      duree: ligne.duree.trim(),
      frequence: ligne.frequence.trim(),
    })),
  }

  envoiOrdonnance.value = true

  try {
    ordonnance.value = await createOrdonnance(donnees)

    afficherFormulaireOrdonnance.value = false
    lignesFormulaire.value = [nouvelleLigne()]
    } catch (error: any) {
    console.error('ERREUR CREATION ORDONNANCE :', error)
    console.error('STATUT HTTP :', error.response?.status)
    console.error('REPONSE BACKEND :', error.response?.data)

    erreurCreationOrdonnance.value =
        typeof error.response?.data === 'string'
        ? error.response.data
        : error.response?.data?.message ||
            JSON.stringify(error.response?.data) ||
            'Impossible d’enregistrer l’ordonnance.'
    } finally {
    envoiOrdonnance.value = false
  }
}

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

async function chargerDetail() {
  chargement.value = true
  erreur.value = ''
  erreurOrdonnance.value = ''

  const id = Number(route.params.id)

  if (!Number.isInteger(id) || id <= 0) {
    erreur.value = 'Identifiant de consultation invalide.'
    chargement.value = false
    return
  }

  try {
    consultation.value = await getConsultationById(id)

    patient.value = await getPatient(consultation.value.idPatient)

    try {
      ordonnance.value = await getOrdonnanceByConsultation(id)
    } catch (error: any) {
      if (error.response?.status === 404) {
        ordonnance.value = null
      } else {
        erreurOrdonnance.value =
          error.response?.data?.message ||
          'Impossible de charger l’ordonnance.'
      }
    }
  } catch (error: any) {
    erreur.value =
      error.response?.data?.message ||
      'Impossible de charger les détails de la consultation.'
  } finally {
    chargement.value = false
  }
}

function retournerListe() {
  router.push('/consultations')
}

onMounted(chargerDetail)
</script>

<template>
  <div class="page-container">
    <div class="page-heading">
      <div>
        <p class="eyebrow">SUIVI MÉDICAL</p>
        <h1>Détail de la consultation</h1>
        <p class="page-description" v-if="consultation">
          Consultation #{{ consultation.id }}
        </p>
      </div>

      <button
        class="button button-secondary"
        @click="retournerListe"
      >
        Retour aux consultations
      </button>
    </div>

    <div v-if="chargement" class="loading">
      Chargement des informations...
    </div>

    <div v-else-if="erreur" class="alert alert-error">
      {{ erreur }}
    </div>

    <template v-else-if="consultation">

      <!-- INFORMATIONS GENERALES -->

      <section class="detail-card">
        <div class="section-heading">
          <div>
            <h2>Informations générales</h2>
            <p>Informations principales de la consultation.</p>
          </div>
        </div>

        <div class="detail-grid">
          <div class="detail-item">
            <span class="detail-label">Référence</span>
            <strong>#{{ consultation.id }}</strong>
          </div>

          <div class="detail-item">
            <span class="detail-label">Date de consultation</span>
            <strong>{{ formaterDate(consultation.dateConsultation) }}</strong>
          </div>

          <div class="detail-item">
            <span class="detail-label">Identifiant du médecin</span>
            <strong>#{{ consultation.idMedecin }}</strong>
          </div>

          <div class="detail-item">
            <span class="detail-label">Identifiant de l'établissement</span>
            <strong>#{{ consultation.idEtablissement }}</strong>
          </div>
        </div>
      </section>

      <!-- INFORMATIONS PATIENT -->

      <section class="detail-card">
        <div class="section-heading">
          <div>
            <h2>Informations du patient</h2>
            <p>Patient concerné par cette consultation.</p>
          </div>
        </div>

        <div v-if="patient" class="detail-grid">
          <div class="detail-item">
            <span class="detail-label">Nom complet</span>
            <strong>{{ patient.nom }} {{ patient.prenom }}</strong>
          </div>

          <div class="detail-item">
            <span class="detail-label">Téléphone</span>
            <strong>{{ patient.telephone || 'Non renseigné' }}</strong>
          </div>

          <div class="detail-item">
            <span class="detail-label">Adresse</span>
            <strong>{{ patient.adresse || 'Non renseignée' }}</strong>
          </div>
        </div>

        <p v-else class="empty-state">
          Les informations du patient ne sont pas disponibles.
        </p>
      </section>

      <!-- PARAMETRES MEDICAUX -->

      <section class="detail-card">
        <div class="section-heading">
          <div>
            <h2>Paramètres médicaux</h2>
            <p>Mesures enregistrées pendant la consultation.</p>
          </div>
        </div>

        <div class="detail-grid">
          <div class="detail-item">
            <span class="detail-label">Température</span>
            <strong>
              {{ consultation.temperature ?? 'Non renseignée' }}
              <span v-if="consultation.temperature !== null">°C</span>
            </strong>
          </div>

          <div class="detail-item">
            <span class="detail-label">Tension artérielle</span>
            <strong>
              <template
                v-if="
                  consultation.tensionSystolique !== null &&
                  consultation.tensionDiastolique !== null
                "
              >
                {{ consultation.tensionSystolique }}/{{ consultation.tensionDiastolique }} mmHg
              </template>
              <template v-else>
                Non renseignée
              </template>
            </strong>
          </div>

          <div class="detail-item">
            <span class="detail-label">Poids</span>
            <strong>
              {{ consultation.poids ?? 'Non renseigné' }}
              <span v-if="consultation.poids !== null">kg</span>
            </strong>
          </div>

          <div class="detail-item">
            <span class="detail-label">Pouls</span>
            <strong>
              {{ consultation.pouls ?? 'Non renseigné' }}
              <span v-if="consultation.pouls !== null">BPM</span>
            </strong>
          </div>
        </div>
      </section>

      <!-- ORDONNANCE -->

      <section class="detail-card">
        <div class="section-heading">
          <div>
            <h2>Ordonnance</h2>
            <p>Médicaments prescrits pendant cette consultation.</p>
          </div>
        </div>

        <div v-if="erreurOrdonnance" class="alert alert-error">
          {{ erreurOrdonnance }}
        </div>

        <!-- ORDONNANCE EXISTANTE -->

        <div v-else-if="ordonnance">
          <div class="ordonnance-info">
            <span>Ordonnance #{{ ordonnance.id }}</span>
            <span>
              Créée le {{ formaterDate(ordonnance.dateCreation) }}
            </span>
          </div>

          <div
            v-if="ordonnance.lignes && ordonnance.lignes.length > 0"
            class="table-scroll"
          >
            <table class="table">
              <thead>
                <tr>
                  <th>Médicament</th>
                  <th>Posologie</th>
                  <th>Durée</th>
                  <th>Fréquence</th>
                </tr>
              </thead>

              <tbody>
                <tr
                  v-for="(ligne, index) in ordonnance.lignes"
                  :key="ligne.id ?? index"
                >
                  <td>{{ ligne.medicament }}</td>
                  <td>{{ ligne.posologie }}</td>
                  <td>{{ ligne.duree }}</td>
                  <td>{{ ligne.frequence }}</td>
                </tr>
              </tbody>
            </table>
          </div>

          <p v-else class="empty-state">
            Cette ordonnance ne contient aucune ligne.
          </p>
        </div>

        <!-- AUCUNE ORDONNANCE -->

        <div v-else>
          <p class="empty-state">
            Aucune ordonnance n'a encore été enregistrée pour cette consultation.
          </p>

          <div v-if="!afficherFormulaireOrdonnance" class="ordonnance-actions">
            <button
              type="button"
              class="button button-primary"
              @click="afficherFormulaireOrdonnance = true"
            >
              Ajouter une ordonnance
            </button>
          </div>

          <!-- FORMULAIRE DE CREATION -->

          <form
            v-else
            class="ordonnance-form"
            @submit.prevent="enregistrerOrdonnance"
          >
            <h3>Nouvelle ordonnance</h3>

            <div
              v-for="(ligne, index) in lignesFormulaire"
              :key="index"
              class="medicament-card"
            >
              <div class="medicament-heading">
                <h4>Médicament {{ index + 1 }}</h4>

                <button
                  v-if="lignesFormulaire.length > 1"
                  type="button"
                  class="remove-button"
                  @click="supprimerLigne(index)"
                  :disabled="envoiOrdonnance"
                >
                  Supprimer
                </button>
              </div>

              <div class="form-grid">
                <div class="form-field">
                  <label :for="`medicament-${index}`">
                    Nom du médicament *
                  </label>
                  <input
                    :id="`medicament-${index}`"
                    v-model="ligne.medicament"
                    type="text"
                    placeholder="Ex : Paracétamol"
                    required
                    :disabled="envoiOrdonnance"
                  >
                </div>

                <div class="form-field">
                  <label :for="`posologie-${index}`">
                    Posologie *
                  </label>
                  <input
                    :id="`posologie-${index}`"
                    v-model="ligne.posologie"
                    type="text"
                    placeholder="Ex : 1 comprimé"
                    required
                    :disabled="envoiOrdonnance"
                  >
                </div>

                <div class="form-field">
                  <label :for="`duree-${index}`">
                    Durée *
                  </label>
                  <input
                    :id="`duree-${index}`"
                    v-model="ligne.duree"
                    type="text"
                    placeholder="Ex : 5 jours"
                    required
                    :disabled="envoiOrdonnance"
                  >
                </div>

                <div class="form-field">
                  <label :for="`frequence-${index}`">
                    Fréquence *
                  </label>
                  <input
                    :id="`frequence-${index}`"
                    v-model="ligne.frequence"
                    type="text"
                    placeholder="Ex : 3 fois par jour"
                    required
                    :disabled="envoiOrdonnance"
                  >
                </div>
              </div>
            </div>

            <div v-if="erreurCreationOrdonnance" class="alert alert-error">
              {{ erreurCreationOrdonnance }}
            </div>

            <div class="ordonnance-actions">
              <button
                type="button"
                class="button button-secondary"
                @click="ajouterLigne"
                :disabled="envoiOrdonnance"
              >
                + Ajouter un médicament
              </button>
            </div>

            <div class="form-actions">
              <button
                type="button"
                class="button button-secondary"
                @click="annulerOrdonnance"
                :disabled="envoiOrdonnance"
              >
                Annuler
              </button>

              <button
                type="submit"
                class="button button-primary"
                :disabled="envoiOrdonnance"
              >
                {{
                  envoiOrdonnance
                    ? 'Enregistrement...'
                    : 'Enregistrer l’ordonnance'
                }}
              </button>
            </div>
          </form>
        </div>
      </section>

      <!-- QR CODE DE LA CONSULTATION -->

      <ConsultationQRCode
        :consultation-id="consultation.id"
      />

    </template>
  </div>
</template>

<style scoped>
.page-container {
  display: flex;
  flex-direction: column;
  gap: 20px;
}

.page-heading {
  margin-bottom: 0;
}

.detail-card {
  max-width: 950px;
  padding: 25px;
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: 11px;
}

.section-heading {
  margin-bottom: 20px;
}

.section-heading h2 {
  margin: 0;
  font-size: 15px;
  color: var(--text);
}

.section-heading p {
  margin: 5px 0 0;
  color: var(--muted);
  font-size: 11px;
}

.detail-grid,
.form-grid {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 22px;
}

.detail-item span,
.detail-item strong {
  display: block;
}

.detail-item span {
  margin-bottom: 8px;
  color: #98a3b0;
  font-size: 10px;
}

.detail-item strong {
  color: #344256;
  font-size: 12px;
}

.ordonnance-info {
  display: flex;
  justify-content: space-between;
  gap: 12px;
  flex-wrap: wrap;
  margin-bottom: 18px;
  color: #647285;
  font-size: 11px;
}

.table-scroll {
  width: 100%;
  overflow-x: auto;
}

.table th {
  color: #8995a4;
  font-size: 9px;
}

.table td {
  color: #647285;
  font-size: 11px;
}

.empty-state {
  padding: 25px 15px;
  color: var(--muted);
  text-align: center;
}

.ordonnance-form {
  margin-top: 20px;
}

.ordonnance-form h3 {
  margin: 0 0 20px;
  color: var(--text);
  font-size: 14px;
}

.medicament-card {
  padding: 20px;
  margin-bottom: 16px;
  background: #f8faf9;
  border: 1px solid var(--border);
  border-radius: 9px;
}

.medicament-heading {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 18px;
}

.medicament-heading h4 {
  margin: 0;
  color: var(--text);
  font-size: 12px;
}

.form-field {
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.form-field label {
  color: #536175;
  font-size: 11px;
  font-weight: 700;
}

.form-field input {
  width: 100%;
  height: 42px;
  padding: 0 12px;
  color: #354357;
  background: white;
  border: 1px solid #e4e9ed;
  border-radius: 7px;
  outline: none;
  font-size: 12px;
}

.form-field input:focus {
  border-color: #76a99f;
  box-shadow: 0 0 0 3px #eaf4f1;
}

.form-field input:disabled {
  background: #f1f3f4;
}

.ordonnance-actions {
  display: flex;
  justify-content: flex-start;
  margin-top: 15px;
}

.form-actions {
  display: flex;
  justify-content: flex-end;
  gap: 10px;
  padding-top: 20px;
  margin-top: 20px;
  border-top: 1px solid var(--border);
}

.remove-button {
  padding: 7px 11px;
  color: #a84444;
  background: #fff0f0;
  border: 1px solid #f4d9d9;
  border-radius: 6px;
  font-size: 10px;
  cursor: pointer;
}

.remove-button:disabled {
  opacity: 0.5;
  cursor: not-allowed;
}

.loading {
  padding: 35px;
  color: var(--muted);
  text-align: center;
  font-size: 12px;
}

.alert-error {
  color: #a84444;
  background: #fff0f0;
  border: 1px solid #f4d9d9;
  padding: 12px 15px;
  border-radius: 7px;
}

.button {
  min-height: 41px;
  padding: 0 17px;
  border-radius: 7px;
  font-size: 11px;
  cursor: pointer;
}

.button-primary {
  color: white;
  background: var(--primary);
  border: 1px solid var(--primary);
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

.button:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

@media (max-width: 700px) {
  .detail-grid,
  .form-grid {
    grid-template-columns: 1fr;
  }

  .detail-card {
    padding: 17px;
  }

  .form-actions {
    flex-direction: column;
  }

  .form-actions button {
    width: 100%;
  }
}
</style>
