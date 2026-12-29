<script setup lang="ts">
import { ref } from 'vue'
import {
  createOrdonnance,
  type LigneOrdonnance,
} from '../services/ordonnances'

const props = defineProps<{
  consultationId: number
}>()

const emit = defineEmits<{
  saved: []
  cancel: []
}>()

const lignes = ref<LigneOrdonnance[]>([
  {
    medicament: '',
    posologie: '',
    duree: '',
    frequence: '',
  },
])

const envoi = ref(false)
const erreur = ref('')
const succes = ref('')

function ajouterMedicament() {
  lignes.value.push({
    medicament: '',
    posologie: '',
    duree: '',
    frequence: '',
  })
}

function supprimerMedicament(index: number) {
  if (lignes.value.length > 1) {
    lignes.value.splice(index, 1)
  }
}

async function enregistrerOrdonnance() {
  erreur.value = ''
  succes.value = ''

  for (let i = 0; i < lignes.value.length; i++) {
    const ligne = lignes.value[i]

    if (
      !ligne.medicament.trim() ||
      !ligne.posologie.trim() ||
      !ligne.duree.trim() ||
      !ligne.frequence.trim()
    ) {
      erreur.value = `Veuillez compléter tous les champs du médicament ${i + 1}.`
      return
    }
  }

  envoi.value = true

  try {
    await createOrdonnance({
      idConsultation: props.consultationId,
      lignes: lignes.value.map((ligne) => ({
        medicament: ligne.medicament.trim(),
        posologie: ligne.posologie.trim(),
        duree: ligne.duree.trim(),
        frequence: ligne.frequence.trim(),
      })),
    })

    succes.value = 'Ordonnance enregistrée avec succès.'
    emit('saved')
  } catch (error: any) {
    console.error('Erreur création ordonnance :', error)

    erreur.value =
      error.response?.data?.message ||
      'Impossible d’enregistrer l’ordonnance.'
  } finally {
    envoi.value = false
  }
}
</script>

<template>
  <section class="ordonnance-form">
    <div class="form-heading">
      <div>
        <h3>Nouvelle ordonnance</h3>
        <p>Ajoutez les médicaments prescrits au patient.</p>
      </div>
    </div>

    <div v-if="erreur" class="alert-error">
      {{ erreur }}
    </div>

    <div v-if="succes" class="alert-success">
      {{ succes }}
    </div>

    <form @submit.prevent="enregistrerOrdonnance">
      <div
        v-for="(ligne, index) in lignes"
        :key="index"
        class="medicament-card"
      >
        <div class="medicament-heading">
          <h4>Médicament {{ index + 1 }}</h4>

          <button
            v-if="lignes.length > 1"
            type="button"
            class="remove-button"
            @click="supprimerMedicament(index)"
          >
            Supprimer
          </button>
        </div>

        <div class="form-grid">
          <div class="form-field">
            <label>Médicament *</label>
            <input
              v-model="ligne.medicament"
              type="text"
              placeholder="Ex : Paracétamol"
              required
            />
          </div>

          <div class="form-field">
            <label>Posologie *</label>
            <input
              v-model="ligne.posologie"
              type="text"
              placeholder="Ex : 1 comprimé"
              required
            />
          </div>

          <div class="form-field">
            <label>Durée *</label>
            <input
              v-model="ligne.duree"
              type="text"
              placeholder="Ex : 5 jours"
              required
            />
          </div>

          <div class="form-field">
            <label>Fréquence *</label>
            <input
              v-model="ligne.frequence"
              type="text"
              placeholder="Ex : 3 fois par jour"
              required
            />
          </div>
        </div>
      </div>

      <button
        type="button"
        class="add-button"
        @click="ajouterMedicament"
      >
        + Ajouter un médicament
      </button>

      <div class="form-actions">
        <button
          type="button"
          class="cancel-button"
          :disabled="envoi"
          @click="emit('cancel')"
        >
          Annuler
        </button>

        <button
          type="submit"
          class="save-button"
          :disabled="envoi"
        >
          {{ envoi ? 'Enregistrement...' : 'Enregistrer l’ordonnance' }}
        </button>
      </div>
    </form>
  </section>
</template>

<style scoped>
.ordonnance-form {
  margin-top: 24px;
  padding: 24px;
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: 11px;
}

.form-heading h3 {
  margin: 0 0 7px;
  color: var(--text);
  font-size: 17px;
}

.form-heading p {
  margin: 0 0 22px;
  color: var(--muted);
  font-size: 13px;
}

.medicament-card {
  padding: 18px;
  margin-top: 15px;
  border: 1px solid var(--border);
  border-radius: 9px;
}

.medicament-heading {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 17px;
}

.medicament-heading h4 {
  margin: 0;
  color: var(--text);
  font-size: 14px;
}

.form-grid {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 17px;
}

.form-field {
  display: flex;
  flex-direction: column;
  gap: 7px;
}

.form-field label {
  color: #536175;
  font-size: 12px;
  font-weight: 600;
}

.form-field input {
  width: 100%;
  height: 42px;
  padding: 0 11px;
  border: 1px solid var(--border);
  border-radius: 7px;
  outline: none;
}

.form-field input:focus {
  border-color: var(--primary);
}

.add-button,
.remove-button,
.cancel-button,
.save-button {
  border: 0;
  border-radius: 7px;
  padding: 10px 14px;
  cursor: pointer;
  font-size: 12px;
  font-weight: 600;
}

.add-button {
  margin-top: 17px;
  color: var(--primary);
  background: #eaf4f1;
}

.remove-button {
  color: #a84444;
  background: #fff0f0;
}

.form-actions {
  display: flex;
  justify-content: flex-end;
  gap: 10px;
  margin-top: 22px;
  padding-top: 18px;
  border-top: 1px solid var(--border);
}

.cancel-button {
  color: #647285;
  background: white;
  border: 1px solid var(--border);
}

.save-button {
  color: white;
  background: var(--primary);
}

.save-button:disabled {
  opacity: .6;
  cursor: not-allowed;
}

.alert-error,
.alert-success {
  padding: 12px;
  margin-bottom: 15px;
  border-radius: 7px;
  font-size: 13px;
}

.alert-error {
  color: #a84444;
  background: #fff0f0;
}

.alert-success {
  color: #236b62;
  background: #eaf4f1;
}

@media (max-width: 700px) {
  .form-grid {
    grid-template-columns: 1fr;
  }

  .ordonnance-form {
    padding: 16px;
  }
}
</style>