import api from './api'

export interface Etablissement {
  id: number
  nom: string
  adresse: string | null
  telephone: string | null
}

export async function getEtablissements(): Promise<Etablissement[]> {
  const response = await api.get('/etablissements')
  return response.data
}