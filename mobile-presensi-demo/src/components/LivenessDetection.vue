<script setup lang="ts">
import { ref, onMounted, onUnmounted, computed } from 'vue'
import { FaceMesh } from '@mediapipe/face_mesh'
import { Camera } from '@mediapipe/camera_utils'

const props = withDefaults(defineProps<{
  requireLiveness?: boolean
}>(), {
  requireLiveness: true,
})

const emit = defineEmits<{
  (e: 'success', photoBase64: string): void
  (e: 'cancel'): void
}>()

const videoRef = ref<HTMLVideoElement | null>(null)
const canvasRef = ref<HTMLCanvasElement | null>(null)

type Step = 'instruction' | 'manual' | 'align' | 'blink' | 'left' | 'right' | 'finalize' | 'success' | 'failed'
const step = ref<Step>('instruction')

const instruction = ref('Siapkan wajah Anda di dalam frame')
const countdown = ref(20)

const blinkCount = ref(0)
const requiredBlinks = 2

const blinkDone = computed(() => blinkCount.value >= requiredBlinks)

const bothEyesClosed = ref(false)
const closedSince = ref<number | null>(null)
const lastBlinkAt = ref(0)

const baselineRatio = ref<number | null>(null)
const baselineSamples = ref<number[]>([])
const baselineReady = computed(() => baselineRatio.value !== null)

const stepEnteredAt = ref<number>(0)
const holdFrames = ref(0)

let faceMesh: FaceMesh | null = null
let camera: Camera | null = null
let countdownTick: number | null = null

type Landmark = { x: number; y: number; z?: number }
type Results = { multiFaceLandmarks?: Landmark[][] }

const dist = (a: Landmark, b: Landmark) => Math.hypot(a.x - b.x, a.y - b.y)

const LEFT_EYE = { p1: 33, p2: 160, p3: 158, p4: 133, p5: 153, p6: 144 }
const RIGHT_EYE = { p1: 362, p2: 385, p3: 387, p4: 263, p5: 373, p6: 380 }

function ear(lm: Landmark[], eye: typeof LEFT_EYE): number {
  const p1 = lm[eye.p1]
  const p2 = lm[eye.p2]
  const p3 = lm[eye.p3]
  const p4 = lm[eye.p4]
  const p5 = lm[eye.p5]
  const p6 = lm[eye.p6]

  if (!p1 || !p2 || !p3 || !p4 || !p5 || !p6) return NaN

  const vertical = dist(p2, p6) + dist(p3, p5)
  const horizontal = dist(p1, p4)
  if (horizontal <= 1e-6) return NaN

  return vertical / (2 * horizontal)
}

function headTurnRatio(lm: Landmark[]): number | null {
  const nose = lm[1]
  const leftCheek = lm[234]
  const rightCheek = lm[454]
  if (!nose || !leftCheek || !rightCheek) return null
  const a = nose.x - leftCheek.x
  const b = rightCheek.x - nose.x
  if (b <= 0.0001) return null
  return a / b
}

function median(nums: number[]) {
  const s = [...nums].sort((a, b) => a - b)
  const mid = Math.floor(s.length / 2)
  return s.length % 2 ? s[mid]! : (s[mid - 1]! + s[mid]!) / 2
}

function stopLoops() {
  if (countdownTick) {
    clearInterval(countdownTick)
    countdownTick = null
  }
}

function startCountdown(seconds: number) {
  countdown.value = seconds
  if (countdownTick) clearInterval(countdownTick)
  countdownTick = window.setInterval(() => {
    countdown.value--
    if (countdown.value <= 0) {
      if (step.value === 'finalize') {
        onSuccess()
      } else {
        onFailed('Waktu habis. Silakan coba lagi.')
      }
    }
  }, 1000)
}

function enterStep(next: Step, text: string, seconds: number) {
  step.value = next
  instruction.value = text
  stepEnteredAt.value = Date.now()
  holdFrames.value = 0
  startCountdown(seconds)
}

function resetAll(keepCamera = true) {
  stopLoops()
  step.value = 'instruction'
  instruction.value = 'Siapkan wajah Anda di dalam frame'
  countdown.value = 20

  blinkCount.value = 0
  bothEyesClosed.value = false
  closedSince.value = null
  lastBlinkAt.value = 0

  baselineRatio.value = null
  baselineSamples.value = []

  stepEnteredAt.value = Date.now()
  holdFrames.value = 0

  if (!keepCamera) stopCamera()
}

async function initFaceMesh() {
  faceMesh = new FaceMesh({
    locateFile: (file) => `https://cdn.jsdelivr.net/npm/@mediapipe/face_mesh/${file}`,
  })
  faceMesh.setOptions({
    maxNumFaces: 1,
    refineLandmarks: true,
    minDetectionConfidence: 0.7,
    minTrackingConfidence: 0.7,
  })
  faceMesh.onResults(onResults as any)
}

async function startCamera() {
  if (!videoRef.value) return
  camera = new Camera(videoRef.value, {
    onFrame: async () => {
      if (!faceMesh || !videoRef.value) return
      await faceMesh.send({ image: videoRef.value })
    },
    width: 640,
    height: 480,
  })
  await camera.start()
}

function stopCamera() {
  try { camera?.stop() } catch {}
  camera = null
}

function startVerification() {
  enterStep('align', 'Posisikan wajah lurus (netral) di dalam frame', 20)
}

function retry() {
  resetAll(true)
}

function cancel() {
  resetAll(false)
  emit('cancel')
}

function capturePhoto(): string {
  if (!videoRef.value || !canvasRef.value) return ''
  const video = videoRef.value
  const canvas = canvasRef.value
  const ctx = canvas.getContext('2d')
  if (!ctx) return ''

  const w = video.videoWidth || 640
  const h = video.videoHeight || 480
  const frameRatio = 0.8
  const cropH = Math.min(h, w / frameRatio)
  const cropW = cropH * frameRatio
  const srcX = (w - cropW) / 2
  const srcY = (h - cropH) / 2

  canvas.width = Math.round(cropW)
  canvas.height = Math.round(cropH)

  ctx.save()
  ctx.translate(canvas.width, 0)
  ctx.scale(-1, 1)

  const centerX = canvas.width / 2
  const centerY = canvas.height / 2
  const radiusX = canvas.width / 2
  const radiusY = canvas.height / 2
  ctx.beginPath()
  ctx.ellipse(centerX, centerY, radiusX, radiusY, 0, 0, Math.PI * 2)
  ctx.clip()

  ctx.drawImage(
    video,
    srcX,
    srcY,
    cropW,
    cropH,
    0,
    0,
    canvas.width,
    canvas.height
  )
  ctx.restore()

  const dataUrl = canvas.toDataURL('image/png')
  return dataUrl.split(',')[1] || ''
}

function onSuccess() {
  stopLoops()
  step.value = 'success'
  instruction.value = 'Verifikasi berhasil!'
  const photoBase64 = capturePhoto()
  setTimeout(() => {
    stopCamera()
    emit('success', photoBase64)
  }, 800)
}

function onFailed(msg: string) {
  stopLoops()
  step.value = 'failed'
  instruction.value = msg
}

function onResults(results: Results) {
  if (!['align', 'blink', 'left', 'right', 'finalize'].includes(step.value)) return

  const faces = results.multiFaceLandmarks
  if (!faces || faces.length === 0) {
    holdFrames.value = 0
    bothEyesClosed.value = false
    closedSince.value = null
    return
  }

  const lm = faces[0]
  if (!lm || lm.length < 455) return

  if (step.value === 'align') {
    const ratio = headTurnRatio(lm)
    if (ratio === null) return

    baselineSamples.value.push(ratio)
    if (baselineSamples.value.length > 24) baselineSamples.value.shift()

    if (baselineSamples.value.length >= 18) {
      baselineRatio.value = median(baselineSamples.value)

      blinkCount.value = 0
      bothEyesClosed.value = false
      closedSince.value = null
      lastBlinkAt.value = 0

      enterStep('blink', `Kedipkan mata ${requiredBlinks} kali`, 20)
    }
    return
  }

  if (step.value === 'blink') {
    const leftEAR = ear(lm, LEFT_EYE)
    const rightEAR = ear(lm, RIGHT_EYE)

    const CLOSED_T = 0.19
    const OPEN_T = 0.24

    const now = Date.now()
    const isClosedNow = leftEAR < CLOSED_T && rightEAR < CLOSED_T
    const isOpenNow = leftEAR > OPEN_T && rightEAR > OPEN_T

    if (isClosedNow && !bothEyesClosed.value) {
      bothEyesClosed.value = true
      closedSince.value = now
      return
    }

    if (bothEyesClosed.value) {
      if (isOpenNow && closedSince.value !== null) {
        const closedDuration = now - closedSince.value
        bothEyesClosed.value = false
        closedSince.value = null

        if (closedDuration < 120) return
        if (now - lastBlinkAt.value < 500) return

        lastBlinkAt.value = now
        blinkCount.value++

        instruction.value = blinkCount.value >= requiredBlinks
          ? 'Bagus! Lanjut putar kepala...'
          : `Bagus! Kedipkan lagi (${blinkCount.value}/${requiredBlinks})`

        if (blinkDone.value) {
          setTimeout(() => enterStep('left', 'Sekarang PUTAR kepala ke KANAN', 15), 700)
        }
      }
    }

    return
  }

  if (!blinkDone.value) return
  if (!baselineReady.value) return

  const ratio = headTurnRatio(lm)
  if (ratio === null) return

  const base = baselineRatio.value ?? ratio
  const delta = ratio - base

  if (Date.now() - stepEnteredAt.value < 900) return

  const TURN_DELTA = 0.27
  const LEFT_OK = delta <= -TURN_DELTA
  const RIGHT_OK = delta >= TURN_DELTA

  if (step.value === 'left') {
    if (LEFT_OK) {
      holdFrames.value++
      if (holdFrames.value >= 3) {
        setTimeout(() => enterStep('right', 'Mantap! Sekarang PUTAR kepala ke KIRI', 15), 600)
      }
    } else {
      holdFrames.value = 0
    }
    return
  }

  if (step.value === 'right') {
    if (RIGHT_OK) {
      holdFrames.value++
      if (holdFrames.value >= 3) {
        enterStep('finalize', 'Luruskan kepala Anda kembali ke posisi netral', 5)
      }
    } else {
      holdFrames.value = 0
    }
    return
  }

  if (step.value === 'finalize') {
    if (!baselineReady.value) {
      setTimeout(() => onSuccess(), 2000)
      return
    }

    const ratio = headTurnRatio(lm)
    if (ratio === null) return

    const base = baselineRatio.value ?? ratio
    const delta = Math.abs(ratio - base)

    const NEUTRAL_THRESHOLD = 0.15
    if (delta < NEUTRAL_THRESHOLD) {
      holdFrames.value++
      if (holdFrames.value >= 5) {
        setTimeout(() => onSuccess(), 500)
      }
    } else {
      holdFrames.value = 0
    }
    return
  }
}

onMounted(async () => {
  resetAll(true)
  await startCamera()

  if (!props.requireLiveness) {
    step.value = 'manual'
    instruction.value = 'Posisikan wajah di dalam frame lalu ambil foto.'
    return
  }

  await initFaceMesh()
})

onUnmounted(() => {
  stopLoops()
  stopCamera()
  faceMesh = null
})
</script>

<template>
  <div class="fixed inset-0 bg-slate-950 z-[9999] flex flex-col select-none antialiased font-sans">
    
    <div class="bg-slate-900/60 backdrop-blur-xl text-white px-5 py-4 flex items-center justify-between border-b border-white/10 relative z-30">
      <button 
        class="w-10 h-10 rounded-full bg-white/5 hover:bg-white/10 active:scale-95 flex items-center justify-center border border-white/10 transition-all text-slate-300 hover:text-white" 
        @click="cancel"
      >
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
          <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
        </svg>
      </button>
      <div class="text-center">
        <h2 class="text-sm font-bold tracking-wider uppercase text-white">Biometric Scanner</h2>
        <div class="text-[10px] text-indigo-400 font-mono tracking-widest uppercase mt-0.5">Liveness Core v2.1</div>
      </div>
      <div class="w-10"></div>
    </div>

    <div class="flex-1 relative overflow-hidden bg-slate-950 flex items-center justify-center">
      
      <video 
        ref="videoRef" 
        class="absolute inset-0 w-full h-full object-cover scale-x-[-1]" 
        autoplay 
        playsinline 
        muted
      ></video>
      <canvas ref="canvasRef" class="hidden"></canvas>

      <div 
        class="absolute inset-0 pointer-events-none z-10 transition-all duration-300"
        style="background: radial-gradient(ellipse 128px 160px at 50% 50%, transparent 0%, transparent 98%, rgba(9, 15, 30, 0.93) 99%, rgba(9, 15, 30, 0.96) 100%);"
      ></div>

      <div class="absolute inset-0 flex items-center justify-center pointer-events-none z-20">
        <div
          class="w-64 h-80 border-[3px] rounded-[5rem] pointer-events-none relative transition-all duration-500 shadow-[0_0_40px_rgba(0,0,0,0.6)]"
          :class="{
            'border-white/40 shadow-white/5': step === 'instruction' || step === 'manual' || step === 'align',
            'border-amber-400 shadow-amber-400/20 animate-pulse-slow': step === 'blink' || step === 'left' || step === 'right',
            'border-indigo-400 shadow-indigo-400/20': step === 'finalize',
            'border-emerald-500 shadow-emerald-500/30': step === 'success',
            'border-rose-500 shadow-rose-500/30': step === 'failed'
          }"
        >
          <div class="absolute -top-1.5 -left-1.5 w-5 h-5 border-t-4 border-l-4 rounded-tl-md" :class="step === 'blink' || step === 'left' || step === 'right' ? 'border-amber-400' : step === 'success' ? 'border-emerald-400' : step === 'failed' ? 'border-rose-400' : 'border-white/60'"></div>
          <div class="absolute -top-1.5 -right-1.5 w-5 h-5 border-t-4 border-r-4 rounded-tr-md" :class="step === 'blink' || step === 'left' || step === 'right' ? 'border-amber-400' : step === 'success' ? 'border-emerald-400' : step === 'failed' ? 'border-rose-400' : 'border-white/60'"></div>
          <div class="absolute -bottom-1.5 -left-1.5 w-5 h-5 border-b-4 border-l-4 rounded-bl-md" :class="step === 'blink' || step === 'left' || step === 'right' ? 'border-amber-400' : step === 'success' ? 'border-emerald-400' : step === 'failed' ? 'border-rose-400' : 'border-white/60'"></div>
          <div class="absolute -bottom-1.5 -right-1.5 w-5 h-5 border-b-4 border-r-4 rounded-br-md" :class="step === 'blink' || step === 'left' || step === 'right' ? 'border-amber-400' : step === 'success' ? 'border-emerald-400' : step === 'failed' ? 'border-rose-400' : 'border-white/60'"></div>
        </div>
      </div>

      <div v-if="['align', 'blink', 'left', 'right', 'finalize'].includes(step)"
        class="absolute inset-x-0 top-[15%] flex justify-center pointer-events-none z-20 px-4">
        <div class="bg-slate-900/85 backdrop-blur-md px-5 py-2.5 rounded-full border border-white/10 text-white text-xs font-bold uppercase tracking-widest text-center shadow-xl">
          <span v-if="step === 'align'" class="text-white">Luruskan Wajah (Posisi Netral)</span>
          <span v-else-if="step === 'blink'" class="text-amber-400">Kedipkan Mata Anda</span>
          <span v-else-if="step === 'left'" class="text-amber-400">Putar Kepala Ke Kanan</span>
          <span v-else-if="step === 'right'" class="text-amber-400">Putar Kepala Ke Kiri</span>
          <span v-else-if="step === 'finalize'" class="text-indigo-400">Kembalikan Kepala Lurus</span>
        </div>
      </div>

      <div v-if="step !== 'instruction' && step !== 'success' && step !== 'failed'"
        class="absolute top-4 right-4 bg-slate-900/80 backdrop-blur-md text-white px-4 py-2 rounded-2xl border border-white/10 z-20 font-mono shadow-md flex items-center gap-2">
        <span class="w-2 h-2 rounded-full bg-rose-500 animate-ping"></span>
        <span class="text-base font-black text-rose-400 tabular-nums">{{ countdown }}s</span>
      </div>

      <div v-if="step === 'blink'" class="absolute top-4 left-4 bg-slate-900/80 backdrop-blur-md text-white px-4 py-2 rounded-2xl border border-white/10 z-20 shadow-md flex items-center gap-2">
        <span class="text-sm font-bold text-amber-400">👁️ BLINK:</span>
        <span class="text-base font-black font-mono text-white tracking-wide">{{ blinkCount }} / {{ requiredBlinks }}</span>
      </div>
    </div>

    <div class="bg-gradient-to-b from-slate-900 to-slate-950 text-white p-6 border-t border-white/5 relative z-30 shadow-2xl">
      <div class="max-w-md mx-auto flex flex-col items-center">
        
        <p class="text-center text-sm md:text-base font-medium text-slate-200 tracking-wide mb-6 min-h-[24px]">
          {{ instruction }}
        </p>

        <div class="w-full flex justify-center min-h-[56px]">
          
          <button 
            v-if="step === 'instruction'" 
            class="w-full max-w-xs h-14 bg-gradient-to-r from-indigo-600 to-violet-600 text-white font-bold text-sm tracking-wide rounded-2xl shadow-lg shadow-indigo-600/20 hover:opacity-95 active:scale-95 transition-all flex items-center justify-center"
            @click="startVerification"
          >
            Mulai Analisis Biometrik
          </button>
          
          <button 
            v-else-if="step === 'manual'" 
            class="w-full max-w-xs h-14 bg-gradient-to-r from-emerald-600 to-teal-600 text-white font-bold text-sm tracking-wide rounded-2xl shadow-lg shadow-emerald-600/20 hover:opacity-95 active:scale-95 transition-all flex items-center justify-center"
            @click="onSuccess"
          >
            Ambil Foto Sekarang
          </button>

          <div 
            v-else-if="['align', 'blink', 'left', 'right', 'finalize'].includes(step)"
            class="flex items-center gap-3 bg-white/5 border border-white/10 px-5 py-3 rounded-2xl text-xs font-semibold uppercase tracking-wider text-slate-300"
          >
            <span class="loading loading-ring loading-md text-indigo-500"></span>
            <span>
              {{
                step === 'align' ? 'Mendeteksi koordinat wajah...' :
                step === 'blink' ? 'Menganalisis refleks kedipan...' :
                step === 'left' ? 'Memindai putaran kiri...' :
                step === 'right' ? 'Memindai putaran kanan...' :
                'Menunggu kalibrasi tengah...'
              }}
            </span>
          </div>

          <div v-else-if="step === 'success'" class="flex items-center gap-2 text-emerald-400 bg-emerald-500/10 border border-emerald-500/20 px-6 py-3 rounded-2xl">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 animate-bounce" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span class="text-sm font-bold uppercase tracking-wider">Liveness Lolos</span>
          </div>

          <div v-else-if="step === 'failed'" class="flex gap-3 w-full max-w-xs">
            <button class="flex-1 h-12 bg-amber-500 hover:bg-amber-600 text-slate-950 font-bold text-xs uppercase tracking-wide rounded-xl transition-all active:scale-95 shadow-lg shadow-amber-500/10" @click="retry">
              Ulangi Proses
            </button>
            <button class="px-4 h-12 bg-white/5 hover:bg-white/10 border border-white/10 text-white font-bold text-xs uppercase tracking-wide rounded-xl transition-all active:scale-95" @click="cancel">
              Tutup
            </button>
          </div>
        </div>

        <p class="text-center text-slate-500 text-[11px] mt-6 leading-relaxed max-w-xs border-t border-white/5 pt-4">
          Tips: Jaga stabilitas perangkat, pastikan pencahayaan ruangan memadai, dan ikuti instruksi tanpa gerakan mendadak.
        </p>
      </div>
    </div>
  </div>
</template>

<style scoped>
/* Custom Smooth Micro Animation for Blinking Pulse */
.animate-pulse-slow {
  animation: pulse 2.5s cubic-bezier(0.4, 0, 0.6, 1) infinite;
}

@keyframes pulse {
  0%, 100% { opacity: 1; transform: scale(1); }
  50% { opacity: 0.85; transform: scale(0.99); }
}
</style>