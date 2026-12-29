import api from './api'

export type Role = 'MEDECIN' | 'PATIENT'

interface SessionUtilisateur {
  userId: number
  role: Role
  idMedecin: number | null
  idPatient: number | null
  connecte: boolean
}

// Indique si la session a déjà été vérifiée auprès du backend.
let sessionVerifiee = false

// Connexion réelle
export async function login(
  email: string,
  motDePasse: string,
): Promise<Role> {
  const params = new URLSearchParams()

  params.append('email', email)
  params.append('motDePasse', motDePasse)

  const response = await api.post('/login', params)
  const message = String(response.data)

  const resultat = message.match(/\b(MEDECIN|PATIENT)\b/i)

  if (!resultat) {
    throw new Error(message || 'Identifiants incorrects.')
  }

  // Vérifier le rôle réel auprès du backend.
  sessionVerifiee = false

  const utilisateur = await verifierSession()

  if (!utilisateur) {
    throw new Error('Impossible de vérifier votre session.')
  }

  return utilisateur.role
}

// Vérifier la session auprès du backend
export async function verifierSession(): Promise<SessionUtilisateur | null> {
  try {
    const response = await api.get<SessionUtilisateur>('/me')

    const utilisateur = response.data

    if (
      !utilisateur.connecte ||
      (utilisateur.role !== 'MEDECIN' &&
        utilisateur.role !== 'PATIENT')
    ) {
      sessionStorage.removeItem('role')
      sessionVerifiee = true
      return null
    }

    // Le rôle vient maintenant du backend.
    sessionStorage.setItem('role', utilisateur.role)

    sessionVerifiee = true

    return utilisateur
  } catch (error) {
    // Session expirée ou utilisateur non connecté.
    sessionStorage.removeItem('role')
    sessionVerifiee = true

    return null
  }
}

// Vérifier la session une seule fois au démarrage.
export async function initialiserSession(): Promise<boolean> {
  if (sessionVerifiee) {
    return estConnecte()
  }

  const utilisateur = await verifierSession()

  return utilisateur !== null
}

// Déconnexion
export async function logout(): Promise<void> {
  try {
    await api.get('/logout')
  } finally {
    sessionStorage.removeItem('role')
    sessionVerifiee = true
  }
}

// Récupérer le rôle local
export function getRole(): Role | null {
  const role = sessionStorage.getItem('role')

  if (role === 'MEDECIN' || role === 'PATIENT') {
    return role
  }

  return null
}

export function estConnecte(): boolean {
  return getRole() !== null
}

export function estMedecin(): boolean {
  return getRole() === 'MEDECIN'
}

export function estPatient(): boolean {
  return getRole() === 'PATIENT'
}
