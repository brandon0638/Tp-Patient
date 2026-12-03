import api from './api'

export async function loginMedecin() {
  const response = await api.get('/login', {
    params: { role: 'MEDECIN' },
  })

  sessionStorage.setItem('medecinConnecte', 'true')
  return response.data
}

export async function logout() {
  try {
    const response = await api.get('/logout')
    return response.data
  } finally {
    sessionStorage.removeItem('medecinConnecte')
  }
}

export function estConnecte(): boolean {
  return sessionStorage.getItem('medecinConnecte') === 'true'
}