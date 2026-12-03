<script setup lang="ts">
import { reactive, ref, watch } from 'vue'
import type { Patient } from '../services/patients'

const props = defineProps<{
  patient?: Patient
  mode: 'create' | 'edit'
  chargement?: boolean
}>()

const emit = defineEmits<{
  submit: [patient: Omit<Patient, 'id'> | Patient]
}>()

const formulaire = reactive({
  id: 0,
  nom: '',
  prenom: '',
  dateNaissance: '',
  sexe: '',
  adresse: '',
  telephone: '',
})

const erreur = ref('')

watch(
  () => props.patient,
  (patient) => {
    if (!patient) return

    Object.assign(formulaire, {
      id: patient.id,
      nom: patient.nom || '',
      prenom: patient.prenom || '',
      dateNaissance: patient.dateNaissance || '',
      sexe: patient.sexe || '',
      adresse: patient.adresse || '',
      telephone: patient.telephone || '',
    })
  },
  { immediate: true },
)

function envoyer() {
  erreur.value = ''

  if (!formulaire.nom.trim() || !formulaire.prenom.trim()) {
    erreur.value = 'Le nom et le prénom sont obligatoires.'
    return
  }

  if (formulaire.dateNaissance) {
    const date = new Date(`${formulaire.dateNaissance}T00:00:00`)

    if (Number.isNaN(date.getTime()) || date > new Date()) {
      erreur.value = 'Veuillez saisir une date de naissance valide.'
      return
    }
  }

  const donnees = {
    ...formulaire,
    nom: formulaire.nom.trim(),
    prenom: formulaire.prenom.trim(),
    dateNaissance: formulaire.dateNaissance || null,
    sexe: formulaire.sexe || null,
    adresse: formulaire.adresse.trim() || null,
    telephone: formulaire.telephone.trim() || null,
  }

  if (props.mode === 'edit') {
    emit('submit', donnees)
  } else {
    const { id, ...nouveauPatient } = donnees
    emit('submit', nouveauPatient)
  }
}
</script>

<template>
  <form class="form-card" @submit.prevent="envoyer">
    <div class="form-section-heading">
      <div>
        <h2>Informations personnelles</h2>
        <p>Renseignez les informations du patient.</p>
      </div>
    </div>

    <p v-if="erreur" class="alert alert-error">{{ erreur }}</p>

    <div class="form-grid">
      <div class="form-field">
        <label for="nom">Nom <span>*</span></label>
        <input id="nom" v-model="formulaire.nom" required maxlength="100" />
      </div>

      <div class="form-field">
        <label for="prenom">Prénom <span>*</span></label>
        <input id="prenom" v-model="formulaire.prenom" required maxlength="100" />
      </div>

      <div class="form-field">
        <label for="dateNaissance">Date de naissance</label>
        <input
          id="dateNaissance"
          v-model="formulaire.dateNaissance"
          type="date"
          :max="new Date().toISOString().slice(0, 10)"
        />
      </div>

      <div class="form-field">
        <label for="sexe">Sexe</label>
        <select id="sexe" v-model="formulaire.sexe">
          <option value="">Sélectionner</option>
          <option value="Homme">Homme</option>
          <option value="Femme">Femme</option>
        </select>
      </div>

      <div class="form-field">
        <label for="telephone">Téléphone</label>
        <input
          id="telephone"
          v-model="formulaire.telephone"
          type="tel"
          maxlength="30"
          placeholder="Ex : 0341234567"
        />
      </div>

      <div class="form-field">
        <label for="adresse">Adresse</label>
        <input
          id="adresse"
          v-model="formulaire.adresse"
          maxlength="255"
          placeholder="Adresse du patient"
        />
      </div>
    </div>

    <div class="form-actions">
      <RouterLink to="/patients" class="button button-secondary">
        Annuler
      </RouterLink>

      <button
        type="submit"
        class="button button-primary"
        :disabled="chargement"
      >
        {{ chargement ? 'Enregistrement...' : mode === 'create' ? 'Enregistrer le patient' : 'Enregistrer les modifications' }}
      </button>
    </div>
  </form>
</template>