<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'

import { getPatients, type Patient } from '../services/patients'
import { getEtablissements, type Etablissement } from '../services/etablissements'
import {
  createConsultation,
  type ConsultationCreate,
} from '../services/consultations'

const router = useRouter()

const patients = ref<Patient[]>([])
const etablissements = ref<Etablissement[]>([])

const chargement = ref(true)
const envoi = ref(false)
const erreur = ref('')

const formulaire = ref({
  idPatient: '',
  idEtablissement: '',
  temperature: '',
  tensionSystolique: '',
  tensionDiastolique: '',
  poids: '',
  pouls: '',
})

async function chargerDonnees() {
  chargement.value = true
  erreur.value = ''

  try {
    const [listePatients, listeEtablissements] = await Promise.all([
      getPatients(),
      getEtablissements(),
    ])

    patients.value = listePatients
    etablissements.value = listeEtablissements
  } catch (error: any) {
    erreur.value =
      error.response?.data?.message ||
      'Impossible de charger les patients et les établissements.'
  } finally {
    chargement.value = false
  }
}

function convertirNombre(valeur: string | number): number | null {
  const texte = String(valeur).trim()

  if (texte === '') return null

  const nombre = Number(texte)
  return Number.isFinite(nombre) ? nombre : null
}

function nombreValide(
  valeur: string | number,
  nom: string,
): string | null {
  const texte = String(valeur).trim()

  if (texte === '') return null

  const nombre = Number(texte)

  if (!Number.isFinite(nombre) || nombre <= 0) {
    return `${nom} doit être un nombre supérieur à zéro.`
  }

  return null
}

async function enregistrerConsultation() {
  erreur.value = ''

  if (!formulaire.value.idPatient) {
    erreur.value = 'Veuillez sélectionner un patient.'
    return
  }

  if (!formulaire.value.idEtablissement) {
    erreur.value = 'Veuillez sélectionner un établissement.'
    return
  }

  const champsNumeriques = [
    { valeur: formulaire.value.temperature, nom: 'La température' },
    { valeur: formulaire.value.tensionSystolique, nom: 'La tension systolique' },
    { valeur: formulaire.value.tensionDiastolique, nom: 'La tension diastolique' },
    { valeur: formulaire.value.poids, nom: 'Le poids' },
    { valeur: formulaire.value.pouls, nom: 'Le pouls' },
  ]

  for (const champ of champsNumeriques) {
    const message = nombreValide(champ.valeur, champ.nom)

    if (message) {
      erreur.value = message
      return
    }
  }

  const donnees: ConsultationCreate = {
    idPatient: Number(formulaire.value.idPatient),
    idEtablissement: Number(formulaire.value.idEtablissement),
    temperature: convertirNombre(formulaire.value.temperature),
    tensionSystolique: convertirNombre(formulaire.value.tensionSystolique),
    tensionDiastolique: convertirNombre(formulaire.value.tensionDiastolique),
    poids: convertirNombre(formulaire.value.poids),
    pouls: convertirNombre(formulaire.value.pouls),
  }

  envoi.value = true

  try {
    await createConsultation(donnees)
    await router.push('/consultations')
  } catch (error: any) {
    console.error('Erreur création consultation :', error)

    erreur.value =
      error.response?.data?.message ||
      error.message ||
      'Une erreur est survenue pendant la création de la consultation.'
  } finally {
    envoi.value = false
  }
}

onMounted(chargerDonnees)
</script>

<template>
  <div class="page-container">
    <div class="page-heading">
      <div>
        <p class="eyebrow">SUIVI MÉDICAL</p>
        <h1>Nouvelle consultation</h1>
        <p class="page-description">
          Enregistrez une consultation et les paramètres du patient.
        </p>
      </div>
    </div>

    <div v-if="chargement" class="loading">
      Chargement des données...
    </div>

    <div v-else class="form-card">
      <div v-if="erreur" class="alert alert-error">
        {{ erreur }}
      </div>

      <form @submit.prevent="enregistrerConsultation">
        <section class="form-section">
          <h2>Informations générales</h2>

          <div class="form-grid">
            <div class="form-field">
              <label for="patient">Patient *</label>
              <select id="patient" v-model="formulaire.idPatient" required>
                <option value="" disabled>Sélectionner un patient</option>
                <option
                  v-for="patient in patients"
                  :key="patient.id"
                  :value="String(patient.id)"
                >
                  {{ patient.nom }} {{ patient.prenom }}
                </option>
              </select>

              <p v-if="patients.length === 0" class="field-help">
                Aucun patient disponible.
              </p>
            </div>

            <div class="form-field">
              <label for="etablissement">Établissement *</label>
              <select
                id="etablissement"
                v-model="formulaire.idEtablissement"
                required
              >
                <option value="" disabled>Sélectionner un établissement</option>
                <option
                  v-for="etablissement in etablissements"
                  :key="etablissement.id"
                  :value="String(etablissement.id)"
                >
                  {{ etablissement.nom }}
                </option>
              </select>

              <p v-if="etablissements.length === 0" class="field-help">
                Aucun établissement disponible.
              </p>
            </div>
          </div>
        </section>

        <section class="form-section">
          <h2>Paramètres médicaux</h2>

          <div class="form-grid">
            <div class="form-field">
              <label for="temperature">Température (°C)</label>
              <input
                id="temperature"
                v-model="formulaire.temperature"
                type="number"
                step="0.1"
                min="0.1"
                placeholder="Ex : 37.5"
              />
            </div>

            <div class="form-field">
              <label for="poids">Poids (kg)</label>
              <input
                id="poids"
                v-model="formulaire.poids"
                type="number"
                step="0.1"
                min="0.1"
                placeholder="Ex : 65"
              />
            </div>

            <div class="form-field">
              <label for="tensionSystolique">Tension systolique (mmHg)</label>
              <input
                id="tensionSystolique"
                v-model="formulaire.tensionSystolique"
                type="number"
                min="0.1"
                placeholder="Ex : 120"
              />
            </div>

            <div class="form-field">
              <label for="tensionDiastolique">Tension diastolique (mmHg)</label>
              <input
                id="tensionDiastolique"
                v-model="formulaire.tensionDiastolique"
                type="number"
                min="0.1"
                placeholder="Ex : 80"
              />
            </div>

            <div class="form-field">
              <label for="pouls">Pouls (BPM)</label>
              <input
                id="pouls"
                v-model="formulaire.pouls"
                type="number"
                min="0.1"
                placeholder="Ex : 72"
              />
            </div>
          </div>
        </section>

        <div class="form-actions">
          <button
            type="button"
            class="button button-secondary"
            @click="router.push('/consultations')"
            :disabled="envoi"
          >
            Annuler
          </button>

          <button
            type="submit"
            class="button button-primary"
            :disabled="envoi || patients.length === 0 || etablissements.length === 0"
          >
            {{ envoi ? 'Enregistrement...' : 'Enregistrer la consultation' }}
          </button>
        </div>
      </form>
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

.form-card {
  padding: 25px;
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: 11px;
}

.form-section + .form-section {
  padding-top: 23px;
  margin-top: 25px;
  border-top: 1px solid var(--border);
}

.form-section h2 {
  margin: 0 0 20px;
  font-size: 15px;
  color: var(--text);
}

.form-grid {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 22px;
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

.form-field input,
.form-field select {
  width: 100%;
  height: 43px;
  padding: 0 12px;
  color: #354357;
  background: white;
  border: 1px solid #e4e9ed;
  border-radius: 7px;
  outline: none;
  font-size: 11px;
  transition: .2s;
}

.form-field input:focus,
.form-field select:focus {
  border-color: #76a99f;
  box-shadow: 0 0 0 3px #eaf4f1;
}

.field-help {
  margin: 0;
  color: var(--muted);
  font-size: 10px;
}

.form-actions {
  display: flex;
  justify-content: flex-end;
  gap: 10px;
  padding-top: 25px;
  margin-top: 25px;
  border-top: 1px solid var(--border);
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

.alert-error {
  color: #a84444;
  background: #fff0f0;
  border: 1px solid #f4d9d9;
  padding: 12px 15px;
  border-radius: 7px;
  margin-bottom: 18px;
}

.loading {
  padding: 35px;
  color: var(--muted);
  text-align: center;
  font-size: 12px;
}

@media (max-width: 700px) {
  .form-grid {
    grid-template-columns: 1fr;
  }

  .form-card {
    padding: 17px;
  }
}
</style>