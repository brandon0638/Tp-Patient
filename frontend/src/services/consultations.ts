import api from './api'

export interface Consultation {
  id: number
  idPatient: number
  idMedecin: number
  idEtablissement: number
  dateConsultation: string | number[] | null
  temperature: number | null
  tensionSystolique: number | null
  tensionDiastolique: number | null
  poids: number | null
  pouls: number | null
}

export interface ConsultationCreate {
  idPatient: number
  idEtablissement: number
  temperature?: number | null
  tensionSystolique?: number | null
  tensionDiastolique?: number | null
  poids?: number | null
  pouls?: number | null
}

// Récupérer toutes les consultations
export async function getConsultations(): Promise<Consultation[]> {
  const response = await api.get('/consultations')
  return response.data
}

// Récupérer une consultation par son ID
export async function getConsultationById(
  id: number,
): Promise<Consultation> {
  const response = await api.get('/consultations/detail', {
    params: { id },
  })

  return response.data
}

// Récupérer les consultations d'un patient
export async function getConsultationsByPatient(
  idPatient: number,
): Promise<Consultation[]> {
  const response = await api.get('/consultations/patient', {
    params: { id: idPatient },
  })

  return response.data
}

// Créer une consultation
export async function createConsultation(
  consultation: ConsultationCreate,
): Promise<Consultation> {
  const response = await api.post('/consultations', consultation)
  return response.data
}
