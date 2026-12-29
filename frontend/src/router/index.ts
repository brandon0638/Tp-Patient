import {
  createRouter,
  createWebHistory,
} from 'vue-router'

import {
  initialiserSession,
  getRole,
  type Role,
} from '../services/auth'

import LoginPage from '../pages/LoginPage.vue'
import DashboardLayout from '../layouts/DashboardLayout.vue'
import DashboardPage from '../pages/DashboardPage.vue'
import PatientsPage from '../pages/PatientsPage.vue'
import PatientDetailPage from '../pages/PatientDetailPage.vue'
import PatientCreatePage from '../pages/PatientCreatePage.vue'
import PatientEditPage from '../pages/PatientEditPage.vue'
import ConsultationsPage from '../pages/ConsultationsPage.vue'
import ConsultationCreatePage from '../pages/ConsultationCreatePage.vue'
import ConsultationDetailPage from '../pages/ConsultationDetailPage.vue'

const router = createRouter({
  history: createWebHistory(),

  routes: [
    {
      path: '/login',
      name: 'login',
      component: LoginPage,
    },

    {
      path: '/',
      component: DashboardLayout,
      meta: {
        requiresAuth: true,
      },

      children: [
        {
          path: '',
          name: 'dashboard',
          component: DashboardPage,
          meta: {
            roles: ['MEDECIN', 'PATIENT'],
          },
        },

        {
          path: 'patients',
          name: 'patients',
          component: PatientsPage,
          meta: {
            roles: ['MEDECIN', 'PATIENT'],
          },
        },

        {
          path: 'patients/nouveau',
          name: 'patient-create',
          component: PatientCreatePage,
          meta: {
            roles: ['MEDECIN'],
          },
        },

        {
          path: 'patients/:id',
          name: 'patient-detail',
          component: PatientDetailPage,
          meta: {
            roles: ['MEDECIN', 'PATIENT'],
          },
        },

        {
          path: 'patients/:id/modifier',
          name: 'patient-edit',
          component: PatientEditPage,
          meta: {
            roles: ['MEDECIN'],
          },
        },

        {
          path: 'consultations',
          name: 'consultations',
          component: ConsultationsPage,
          meta: {
            roles: ['MEDECIN'],
          },
        },

        {
          path: 'consultations/nouvelle',
          name: 'consultation-create',
          component: ConsultationCreatePage,
          meta: {
            roles: ['MEDECIN'],
          },
        },

        {
          path: 'consultations/:id',
          name: 'consultation-detail',
          component: ConsultationDetailPage,
          meta: {
            roles: ['MEDECIN', 'PATIENT'],
          },
        },
      ],
    },

    {
      path: '/:pathMatch(.*)*',
      redirect: '/',
    },
  ],
})

// Vérification de la session avant chaque navigation.
router.beforeEach(async (to) => {

  // Au premier chargement, interroger le backend.
  const connecte = await initialiserSession()

  const role = getRole()

  const requiresAuth = to.matched.some(
    (record) => record.meta.requiresAuth,
  )

  // Page protégée sans session valide.
  if (requiresAuth && !connecte) {
    return { name: 'login' }
  }

  // Utilisateur connecté qui ouvre la page de connexion.
  if (to.name === 'login' && connecte) {
    return role === 'PATIENT'
      ? { name: 'patients' }
      : { name: 'dashboard' }
  }

  // Vérifier les rôles autorisés.
  if (connecte && role) {
    const rolesAutorises = to.meta.roles as Role[] | undefined

    if (
      rolesAutorises &&
      !rolesAutorises.includes(role)
    ) {
      return role === 'PATIENT'
        ? { name: 'patients' }
        : { name: 'dashboard' }
    }
  }

  return true
})

export default router
