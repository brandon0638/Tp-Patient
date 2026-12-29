<script setup lang="ts">
import { computed, ref, watch } from 'vue'
import QRCode from 'qrcode'

const props = defineProps<{
  consultationId: number
}>()

const qrCode = ref('')
const chargement = ref(false)
const erreur = ref('')

const urlConsultation = computed(() => {
  return `${window.location.protocol}//${window.location.hostname}:8000/index.php?id=${props.consultationId}`
})

async function genererQRCode() {
  chargement.value = true
  erreur.value = ''

  try {
    qrCode.value = await QRCode.toDataURL(urlConsultation.value, {
      width: 220,
      margin: 2,
      errorCorrectionLevel: 'H',
      color: {
        dark: '#163f3a',
        light: '#ffffff'
      }
    })
  } catch (e) {
    erreur.value = 'Impossible de générer le QR Code.'
    console.error(e)
  } finally {
    chargement.value = false
  }
}

watch(
  () => props.consultationId,
  () => genererQRCode(),
  { immediate: true }
)
</script>

<template>
  <section class="qr-card">
    <div class="qr-header">
      <h3>QR Code de la consultation</h3>
      <p>Scannez ce code pour consulter la fiche médicale.</p>
    </div>

    <div v-if="chargement" class="qr-loading">
      Génération du QR Code...
    </div>

    <div v-else-if="erreur" class="qr-error">
      {{ erreur }}
    </div>

    <div v-else-if="qrCode" class="qr-content">
      <img
        :src="qrCode"
        alt="QR Code de la consultation"
        class="qr-image"
      >

      <p class="qr-reference">
        Consultation N° {{ consultationId }}
      </p>

      <a
        :href="urlConsultation"
        target="_blank"
        rel="noopener noreferrer"
        class="qr-link"
      >
        Ouvrir la fiche PHP
      </a>
    </div>
  </section>
</template>

<style scoped>
.qr-card {
  margin-top: 24px;
  padding: 24px;
  background: var(--surface, #ffffff);
  border: 1px solid var(--border, #e8edf1);
  border-radius: 12px;
  text-align: center;
}

.qr-header h3 {
  margin: 0 0 8px;
  color: var(--text, #253247);
}

.qr-header p {
  margin: 0;
  color: var(--muted, #8290a2);
  font-size: 14px;
}

.qr-content {
  display: flex;
  flex-direction: column;
  align-items: center;
  margin-top: 20px;
}

.qr-image {
  width: 220px;
  height: 220px;
  padding: 10px;
  background: white;
  border: 1px solid var(--border, #e8edf1);
  border-radius: 10px;
}

.qr-reference {
  margin: 12px 0;
  font-weight: 600;
  color: var(--text, #253247);
}

.qr-link {
  color: var(--primary, #236b62);
  text-decoration: none;
  font-weight: 600;
}

.qr-link:hover {
  text-decoration: underline;
}

.qr-loading {
  margin-top: 20px;
  color: var(--muted, #8290a2);
}

.qr-error {
  margin-top: 20px;
  color: #b42318;
}
</style>
