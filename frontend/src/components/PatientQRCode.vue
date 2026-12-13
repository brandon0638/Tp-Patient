
<script setup lang="ts">
import { computed, ref, watch } from 'vue'
import QRCode from 'qrcode'

const props = defineProps<{
  patientId: number
}>()

const qrCode = ref('')
const chargement = ref(false)
const erreur = ref('')

// Adresse du serveur PHP
const urlPatient = computed(() => {
  // return `http://localhost:8000/index.php?id=${props.patientId}`
  return `${window.location.protocol}//${window.location.hostname}:8000/index.php?id=${props.patientId}`
})

async function genererQRCode() {
  chargement.value = true
  erreur.value = ''

  try {
    qrCode.value = await QRCode.toDataURL(urlPatient.value, {
      width: 220,
      margin: 2,
      errorCorrectionLevel: 'H',
      color: {
        dark: '#163f3a',
        light: '#ffffff',
      },
    })
  } catch (e) {
    erreur.value = 'Impossible de générer le QR code.'
    console.error(e)
  } finally {
    chargement.value = false
  }
}

watch(
  () => props.patientId,
  () => genererQRCode(),
  { immediate: true }
)
</script>

<template>
  <div class="qr-card">
    <h3>QR Code du patient</h3>

    <p class="description">
      Scannez ce code pour consulter la fiche du patient.
    </p>

    <div v-if="chargement" class="message">
      Génération du QR code...
    </div>

    <div v-else-if="erreur" class="message erreur">
      {{ erreur }}
    </div>

    <div v-else class="qr-content">
      <img
        :src="qrCode"
        alt="QR Code du patient"
        class="qr-image"
      />

      <p class="patient-id">
        Patient N° {{ patientId }}
      </p>

      <a
        :href="urlPatient"
        target="_blank"
        rel="noopener noreferrer"
        class="qr-link"
      >
        Ouvrir la fiche PHP
      </a>
    </div>
  </div>
</template>

<style scoped>
.qr-card {
  padding: 24px;
  background: white;
  border: 1px solid #e2e8f0;
  border-radius: 14px;
  text-align: center;
}

h3 {
  margin: 0 0 8px;
  color: #236b62;
}

.description {
  color: #64748b;
  font-size: 14px;
}

.qr-content {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 12px;
  margin-top: 20px;
}

.qr-image {
  width: 220px;
  height: 220px;
  object-fit: contain;
}

.patient-id {
  font-weight: 600;
}

.qr-link {
  color: #236b62;
  text-decoration: none;
  font-weight: 600;
}

.message {
  padding: 20px;
  color: #64748b;
}

.erreur {
  color: #dc2626;
}
</style>
