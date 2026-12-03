import api from './api'

export interface Patient {
  id: number
  nom: string
  prenom: string
  dateNaissance: string | null
  sexe: string | null
  adresse: string | null
  telephone: string | null
}

/**
 * Convertit les différents formats possibles de LocalDate
 * renvoyés par Java en YYYY-MM-DD pour le champ HTML date.
 */
function normaliserDate(date: any): string | null {
  if (!date) return null

  // Exemple : "2001-09-20"
  if (typeof date === 'string') {
    return date.substring(0, 10)
  }

  // Exemple : [2001, 9, 20]
  if (Array.isArray(date) && date.length >= 3) {
    const annee = String(date[0])
    const mois = String(date[1]).padStart(2, '0')
    const jour = String(date[2]).padStart(2, '0')

    return `${annee}-${mois}-${jour}`
  }

  // Autre représentation éventuelle
  if (typeof date === 'object' && date.year && date.monthValue && date.dayOfMonth) {
    const mois = String(date.monthValue).padStart(2, '0')
    const jour = String(date.dayOfMonth).padStart(2, '0')

    return `${date.year}-${mois}-${jour}`
  }

  return null
}

function normaliserPatient(patient: any): Patient {
  return {
    ...patient,
    dateNaissance: normaliserDate(patient.dateNaissance),
  }
}

function creerParametres(patient: Partial<Patient>) {
  const params = new URLSearchParams()

  if (patient.id !== undefined) {
    params.append('patient.id', String(patient.id))
  }

  params.append('patient.nom', patient.nom || '')
  params.append('patient.prenom', patient.prenom || '')

  // Ne pas envoyer une date vide à LocalDate.parse() en Java.
  if (patient.dateNaissance) {
    params.append('patient.dateNaissance', patient.dateNaissance)
  }

  params.append('patient.sexe', patient.sexe || '')
  params.append('patient.adresse', patient.adresse || '')
  params.append('patient.telephone', patient.telephone || '')

  return params
}

export async function getPatients(): Promise<Patient[]> {
  const response = await api.get('/patients')

  return response.data.map((patient: any) =>
    normaliserPatient(patient),
  )
}

export async function getPatient(id: number): Promise<Patient> {
  const response = await api.get('/patients/detail', {
    params: { id },
  })

  if (!response.data) {
    throw new Error('Patient introuvable.')
  }

  return normaliserPatient(response.data)
}

export async function ajouterPatient(
  patient: Omit<Patient, 'id'>,
): Promise<Patient> {
  const response = await api.post(
    '/patients',
    creerParametres(patient),
  )

  return normaliserPatient(response.data)
}

export async function modifierPatient(patient: Patient) {
  const response = await api.post(
    '/patients/update',
    creerParametres(patient),
  )

  return response.data
}

export async function supprimerPatient(id: number) {
  const params = new URLSearchParams()
  params.append('id', String(id))

  const response = await api.post('/patients/delete', params)

  return response.data
}