<script setup lang="ts">
import { ref, onMounted, watch, onBeforeUnmount, nextTick } from 'vue'
import L from 'leaflet'
import 'leaflet/dist/leaflet.css'

interface Props {
  latitude: number | null
  longitude: number | null
  companyLatitude?: number | null
  companyLongitude?: number | null
  companyRadius?: number | null // in meters
  height?: string
  hidePopups?: boolean
}

const props = withDefaults(defineProps<Props>(), {
  height: '300px',
  hidePopups: false
})

const mapContainer = ref<HTMLElement | null>(null)
let map: L.Map | null = null
let marker: L.Marker | null = null
let circle: L.Circle | null = null

// Fix for default marker icon issue in webpack/vite
const fixDefaultIcon = () => {
  delete (L.Icon.Default.prototype as any)._getIconUrl
  L.Icon.Default.mergeOptions({
    iconRetinaUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/images/marker-icon-2x.png',
    iconUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/images/marker-icon.png',
    shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/images/marker-shadow.png',
  })
}

const initMap = () => {
  if (!mapContainer.value) return

  fixDefaultIcon()

  const centerLat = props.companyLatitude ?? props.latitude ?? -6.2088
  const centerLng = props.companyLongitude ?? props.longitude ?? 106.8456
  const zoom = props.companyLatitude && props.companyLongitude && props.companyRadius ? 15 : 13

  map = L.map(mapContainer.value, {
    zoomControl: false // Kita matikan bawaan agar bisa di-skin via CSS atau diposisikan manis
  }).setView([centerLat, centerLng], zoom)

  // Menggunakan OpenStreetMap standar (Bebas API Key & Watermark)
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap contributors',
    maxZoom: 19,
  }).addTo(map)

  // Reposisi tombol zoom kontrol ke kanan bawah agar layout terlihat rapi
  L.control.zoom({ position: 'bottomright' }).addTo(map)

  updateCompanyCircle()
  if (props.latitude != null && props.longitude != null) {
    updateMarker()
  }
}

const updateCompanyCircle = () => {
  if (!map || props.companyLatitude == null || props.companyLongitude == null || props.companyRadius == null) {
    if (circle && map) {
      map.removeLayer(circle)
      circle = null
    }
    return
  }

  const companyLat = props.companyLatitude
  const companyLng = props.companyLongitude
  const radius = props.companyRadius

  if (circle) {
    map.removeLayer(circle)
  }

  // Tampilan ring radius geofensi bergaya radar digital modern
  circle = L.circle([companyLat, companyLng], {
    radius: radius,
    color: '#6366f1',       // Indigo sleek accent
    fillColor: '#818cf8',   // Soft fill
    fillOpacity: 0.15,
    weight: 2,
    dashArray: '5, 5'       // Dash pattern efek radar perimeter
  }).addTo(map)

  const circleBounds = circle.getBounds()
  
  if (props.latitude != null && props.longitude != null) {
    const locationPoint = L.latLng(props.latitude, props.longitude)
    const bounds = circleBounds.extend(locationPoint)
    map.fitBounds(bounds, { padding: [60, 60] })
  } else {
    map.fitBounds(circleBounds, { padding: [60, 60] })
  }
}

const updateMarker = () => {
  if (!map || props.latitude == null || props.longitude == null) return

  const lat = props.latitude
  const lng = props.longitude

  if (marker) {
    map.removeLayer(marker)
  }

  marker = L.marker([lat, lng]).addTo(map)
  marker.bindPopup('Lokasi Anda Saat Ini')
  
  if (props.hidePopups) {
    map.closePopup()
  }

  if (props.companyLatitude != null && props.companyLongitude != null && props.companyRadius != null && circle) {
    const locationPoint = L.latLng(lat, lng)
    const circleBounds = circle.getBounds()
    const bounds = circleBounds.extend(locationPoint)
    map.fitBounds(bounds, { padding: [60, 60] })
  } else {
    map.setView([lat, lng], 15)
  }
}

watch(
  () => [props.latitude, props.longitude],
  () => {
    if (map && props.latitude != null && props.longitude != null) {
      updateMarker()
    }
  }
)

watch(
  () => [props.companyLatitude, props.companyLongitude, props.companyRadius],
  () => {
    if (map) {
      updateCompanyCircle()
    }
  }
)

watch(
  () => props.hidePopups,
  (hide) => {
    if (map && hide) {
      map.closePopup()
    }
  }
)

onMounted(async () => {
  await nextTick()
  setTimeout(() => {
    initMap()
  }, 100)
})

onBeforeUnmount(() => {
  if (map) {
    map.remove()
    map = null
  }
})
</script>

<template>
  <div class="map-preview-wrapper w-full rounded-2xl border border-slate-200 shadow-sm relative overflow-hidden group transition-all duration-300 hover:shadow-md" :style="{ height: height }">
    
    <div class="absolute top-3 left-3 z-[400] bg-white/90 backdrop-blur-md px-3 py-1.5 rounded-xl border border-slate-200 shadow-sm flex items-center gap-2 pointer-events-none select-none">
      <span class="flex h-2 w-2 relative">
        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-indigo-400 opacity-75"></span>
        <span class="relative inline-flex rounded-full h-2 w-2 bg-indigo-500"></span>
      </span>
      <span class="text-[11px] font-bold tracking-wide text-slate-700 uppercase font-sans">Geofence Live Tracking</span>
    </div>

    <div ref="mapContainer" class="w-full h-full bg-slate-50"></div>
  </div>
</template>

<style scoped>
.map-preview-wrapper {
  z-index: 0;
}

:deep(.leaflet-container) {
  height: 100%;
  width: 100%;
  font-family: inherit;
}

/* KUSTOMISASI MODERN POPUP BALON LEAFLET */
:deep(.leaflet-popup) {
  z-index: 1000 !important;
  margin-bottom: 24px;
}

:deep(.leaflet-popup-content-wrapper) {
  background: rgba(15, 23, 42, 0.95) !important; /* Dark Slate premium color */
  backdrop-filter: blur(8px);
  color: #ffffff !important;
  border-radius: 12px !important;
  padding: 4px 8px !important;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15) !important;
  border: 1px solid rgba(255, 255, 255, 0.1);
}

:deep(.leaflet-popup-content) {
  font-size: 11px !important;
  font-weight: 700 !important;
  letter-spacing: 0.025em !important;
  margin: 8px 10px !important;
  text-transform: uppercase;
}

:deep(.leaflet-popup-tip) {
  background: rgba(15, 23, 42, 0.95) !important;
}

:deep(.leaflet-popup-close-button) {
  color: #94a3b8 !important;
  padding: 6px 4px 0 0 !important;
}

/* KUSTOMISASI TOMBOL ZOOM KONTROL */
:deep(.leaflet-bar) {
  border: none !important;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1) !important;
  border-radius: 10px !important;
  overflow: hidden;
}

:deep(.leaflet-bar a) {
  background-color: #ffffff !important;
  color: #334155 !important;
  border-bottom: 1px solid #f1f5f9 !important;
  transition: all 0.2s ease;
}

:deep(.leaflet-bar a:hover) {
  background-color: #f8fafc !important;
  color: #0f172a !important;
}
</style>