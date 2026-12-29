import api from './api'

export interface LigneOrdonnance {
  id?: number
  idOrdonnance?: number
  medicament: string
  posologie: string
  duree: string
  frequence: string
}

export interface Ordonnance {
  id: number
  idConsultation: number
  dateCreation: string | number[] | null
  lignes: LigneOrdonnance[]
}

export interface OrdonnanceCreate {
  idConsultation: number
  lignes: LigneOrdonnance[]
}

// Créer une ordonnance avec ses médicaments
export async function createOrdonnance(
  ordonnance: OrdonnanceCreate,
): Promise<Ordonnance> {
  const response = await api.post('/ordonnances', ordonnance)
  return response.data
}

// Récupérer l'ordonnance d'une consultation
export async function getOrdonnanceByConsultation(
  idConsultation: number,
): Promise<Ordonnance> {
  const response = await api.get('/ordonnances/consultation', {
    params: { id: idConsultation },
  })

  return response.data
}