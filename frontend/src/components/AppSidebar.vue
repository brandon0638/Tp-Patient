<script setup lang="ts">
import { computed } from 'vue'
import { useRoute } from 'vue-router'
import { getRole } from '../services/auth'

const route = useRoute()

const role = getRole()

const estMedecin = role === 'MEDECIN'

const liens = computed(() => {
  if (estMedecin) {
    return [
      {
        nom: 'Tableau de bord',
        chemin: '/',
        icone: 'grid',
      },
      {
        nom: 'Patients',
        chemin: '/patients',
        icone: 'users',
      },
    ]
  }

  return [
    {
      nom: 'Tableau de bord',
      chemin: '/',
      icone: 'grid',
    },
    {
      nom: 'Mon dossier',
      chemin: '/patients',
      icone: 'users',
    },
  ]
})
</script>

<template>
  <aside class="sidebar">
    <div class="brand">
      <div class="brand-icon">M</div>

      <div>
        <strong>MedCare</strong>

        <span>
          {{ estMedecin ? 'Administration médicale' : 'Espace personnel' }}
        </span>
      </div>
    </div>

    <div class="sidebar-section">
      MENU PRINCIPAL
    </div>

    <nav class="sidebar-nav">
      <RouterLink
        v-for="lien in liens"
        :key="lien.chemin"
        :to="lien.chemin"
        class="nav-link"
        :class="{
          active:
            lien.chemin === '/'
              ? route.path === '/'
              : route.path.startsWith(lien.chemin),
        }"
      >
        <span class="nav-symbol">
          {{ lien.icone === 'grid' ? '▦' : '♧' }}
        </span>

        {{ lien.nom }}
      </RouterLink>
    </nav>

    <div class="sidebar-bottom">
      <div class="sidebar-help">
        <span class="help-icon">i</span>

        <div>
          <strong>MedCare</strong>

          <p>
            Gestion médicale simplifiée.
          </p>
        </div>
      </div>

      <div class="sidebar-version">
        Version 1.0
      </div>
    </div>
  </aside>
</template>
