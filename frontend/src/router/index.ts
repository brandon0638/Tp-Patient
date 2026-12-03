import { createRouter, createWebHashHistory } from 'vue-router'
import { estConnecte } from '../services/auth'

import LoginPage from '../pages/LoginPage.vue'
import DashboardLayout from '../layouts/DashboardLayout.vue'
import DashboardPage from '../pages/DashboardPage.vue'
import PatientsPage from '../pages/PatientsPage.vue'
import PatientDetailPage from '../pages/PatientDetailPage.vue'
import PatientCreatePage from '../pages/PatientCreatePage.vue'
import PatientEditPage from '../pages/PatientEditPage.vue'

const router = createRouter({
  history: createWebHashHistory(),

  routes: [
    {
      path: '/login',
      name: 'login',
      component: LoginPage,
    },
    {
      path: '/',
      component: DashboardLayout,
      meta: { requiresAuth: true },
      children: [
        {
          path: '',
          name: 'dashboard',
          component: DashboardPage,
        },
        {
          path: 'patients',
          name: 'patients',
          component: PatientsPage,
        },
        {
          path: 'patients/nouveau',
          name: 'patient-create',
          component: PatientCreatePage,
        },
        {
          path: 'patients/:id',
          name: 'patient-detail',
          component: PatientDetailPage,
        },
        {
          path: 'patients/:id/modifier',
          name: 'patient-edit',
          component: PatientEditPage,
        },
      ],
    },
    {
      path: '/:pathMatch(.*)*',
      redirect: '/',
    },
  ],
})

router.beforeEach((to) => {
  if (to.meta.requiresAuth && !estConnecte()) {
    return '/login'
  }

  if (to.path === '/login' && estConnecte()) {
    return '/'
  }
})

export default router