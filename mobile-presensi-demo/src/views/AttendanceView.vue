<script setup lang="ts">
import { ref, computed, watch } from "vue";
import { useRouter, useRoute } from "vue-router";
import { Geolocation } from "@capacitor/geolocation";
import { attendanceService, companyService, userService, type Attendance, type Company } from "../services";
import LivenessDetection from "../components/LivenessDetection.vue";
import MapPreview from "../components/MapPreview.vue";
import { compareFaceImages } from "../utils/faceRecognition";

const router = useRouter();
const route = useRoute();

// Ambil company_id dari query parameter
const companyId = computed(() => route.query.company_id as string | undefined);

// State
const todayAttendance = ref<Attendance | null>(null);
const loading = ref(false);
const loadingCompany = ref(true);
const submitting = ref(false);
const error = ref<string | null>(null);
const success = ref<string | null>(null);
const radiusError = ref<string | null>(null);

const currentTime = ref(new Date());
const photoBase64 = ref<string | null>(null);
const location = ref<{ latitude: number; longitude: number } | null>(null);
const company = ref<Company | null>(null);
const profilePhotoSource = ref<string | null>(null);
const faceVerificationStatus = ref<"idle" | "checking" | "verified" | "failed">("idle");
const faceVerificationError = ref<string | null>(null);
const profilePhotoMissingMessage = "Foto profil Anda belum tersedia. Silakan unggah foto profil terlebih dahulu.";

const showLivenessDetection = ref(false);

// Update time every second
setInterval(() => {
  currentTime.value = new Date();
}, 1000);

// Computed
const formattedTime = computed(() => {
  const hours = currentTime.value.getHours().toString().padStart(2, "0");
  const minutes = currentTime.value.getMinutes().toString().padStart(2, "0");
  const seconds = currentTime.value.getSeconds().toString().padStart(2, "0");
  return `${hours}:${minutes}:${seconds}`;
});

const formattedDate = computed(() => {
  return currentTime.value.toLocaleDateString("id-ID", {
    weekday: "long",
    day: "numeric",
    month: "long",
    year: "numeric",
  });
});

const compValidation = computed(() => {
  const comp = company.value;
  return {
    requireLiveness: comp?.require_liveness ?? true,
    requireGeolocation: comp?.require_geolocation ?? true,
    requireFaceRecognition: comp?.require_face_recognition ?? true,
  };
});

const requiresSelfie = computed(() => {
  return compValidation.value.requireLiveness || compValidation.value.requireFaceRecognition;
});

const hasCheckedIn = computed(() => {
  if (todayAttendance.value?.check_out_time) {
    return false;
  }
  return !!todayAttendance.value?.check_in_time;
});

// Calculate distance
const calculateDistance = (lat1: number, lon1: number, lat2: number, lon2: number): number => {
  const R = 6371000;
  const dLat = ((lat2 - lat1) * Math.PI) / 180;
  const dLon = ((lon2 - lon1) * Math.PI) / 180;
  const a =
    Math.sin(dLat / 2) * Math.sin(dLat / 2) +
    Math.cos((lat1 * Math.PI) / 180) *
    Math.cos((lat2 * Math.PI) / 180) *
    Math.sin(dLon / 2) *
    Math.sin(dLon / 2);
  const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
  return R * c;
};

const iswithinRadius = computed(() => {
  if (!location.value || !company.value) return false;
  const companyLat = parseFloat(company.value.latitude);
  const companyLng = parseFloat(company.value.longitude);
  const radius = company.value.radius;
  const distance = calculateDistance(
    location.value.latitude,
    location.value.longitude,
    companyLat,
    companyLng
  );
  return distance <= radius;
});

const canTakePhoto = computed(() => {
  return requiresSelfie.value;
});

const canSubmit = computed(() => {
  const locationRequirementMet = !compValidation.value.requireGeolocation || location.value !== null;
  const photoRequirementMet = !requiresSelfie.value || photoBase64.value !== null;
  const faceRecognitionMet = !compValidation.value.requireFaceRecognition || faceVerificationStatus.value === "verified";

  return (
    locationRequirementMet &&
    photoRequirementMet &&
    faceRecognitionMet &&
    !submitting.value
  );
});

const fetchTodayAttendance = async (companyIdParam?: number) => {
  if (!companyIdParam) {
    todayAttendance.value = null;
    return;
  }

  loading.value = true;
  try {
    const res = await attendanceService.getToday(companyIdParam);
    if (res.data && res.data.check_out_time) {
      todayAttendance.value = null;
    } else {
      todayAttendance.value = res.data;
    }
  } catch (error) {
    console.error("Error fetching today's attendance:", error);
    todayAttendance.value = null;
  } finally {
    loading.value = false;
  }
};

const fetchCompany = async () => {
  const id = companyId.value;
  if (!id) {
    error.value = "Mata kuliah tidak dipilih.";
    loadingCompany.value = false;
    return;
  }
  loadingCompany.value = true;
  try {
    const res = await companyService.getCompany(parseInt(id));
    company.value = res.data;
  } catch (err) {
    console.error("Error fetching company:", err);
    error.value = "Gagal mengambil data mata kuliah.";
  } finally {
    loadingCompany.value = false;
  }
};

const fetchProfilePhoto = async () => {
  try {
    const res = await userService.getProfilePhoto();
    profilePhotoSource.value =
      res.data.profile_photo_base64 ||
      res.data.profile_photo_url ||
      null;
    return profilePhotoSource.value;
  } catch (error) {
    console.error("Error fetching profile photo:", error);
  }
};

const getCurrentLocation = async () => {
  // 1. Pengecekan dan permintaan izin akses GPS
  try {
    const checkPerm = await Geolocation.checkPermissions();
    if (checkPerm.location !== 'granted') {
      const reqPerm = await Geolocation.requestPermissions();
      if (reqPerm.location !== 'granted') {
        error.value = "Aplikasi memerlukan izin GPS untuk melakukan presensi kelas.";
        location.value = null;
        return;
      }
    }
  // 2. Mengambil posisi terkini dengan akurasi tinggi
    const position = await Geolocation.getCurrentPosition({
      enableHighAccuracy: true, // Mengaktifkan GPS satelit, bukan hanya jaringan
      timeout: 15000, // Naikkan ke 15 detik
      maximumAge: 0   // Memaksa sistem mengambil koordinat baru, bukan cache lama
    });

    location.value = {
      latitude: position.coords.latitude,
      longitude: position.coords.longitude,
    };
    error.value = null; // Hapus error jika berhasil
  } catch (err: any) {
    console.error("Error mendapatkan lokasi:", err);
    location.value = null;
    
    // MENAMPILKAN ERROR ASLI DARI SISTEM ANDROID
    error.value = `Detail Error: ${err.message || JSON.stringify(err)}`;
  }
};

const resetState = () => {
  photoBase64.value = null;
  location.value = null;
  faceVerificationStatus.value = "idle";
  faceVerificationError.value = null;
  error.value = null;
  success.value = null;
  radiusError.value = null;
  showLivenessDetection.value = false;
};

watch(companyId, (newId) => {
  resetState();
  fetchCompany();
  
  const id = newId ? parseInt(newId) : undefined;
  fetchTodayAttendance(id);
  
  getCurrentLocation();
  fetchProfilePhoto();
}, { immediate: true });

const resetFaceVerification = () => {
  faceVerificationStatus.value = "idle";
  faceVerificationError.value = null;
  error.value = null;
  success.value = null;
};

const verifyFaceMatch = async (selfieBase64: string) => {
  resetFaceVerification();
  faceVerificationStatus.value = "checking";

  if (!profilePhotoSource.value) {
    faceVerificationStatus.value = "failed";
    faceVerificationError.value = profilePhotoMissingMessage;
    error.value = profilePhotoMissingMessage;
    return;
  }

  try {
    const result = await compareFaceImages(profilePhotoSource.value, selfieBase64);
    if (!result.match) {
      faceVerificationStatus.value = "failed";
      faceVerificationError.value = "Verifikasi wajah gagal. Wajah tidak cocok.";
      error.value = faceVerificationError.value;
      return;
    }
    faceVerificationStatus.value = "verified";
    if (error.value === profilePhotoMissingMessage) {
      error.value = null;
    }
    success.value = "Verifikasi wajah berhasil. Anda dapat melanjutkan presensi.";
  } catch (errorMessage) {
    console.error("Error during face verification:", errorMessage);
    faceVerificationStatus.value = "failed";
    faceVerificationError.value = "Terjadi kesalahan saat memverifikasi wajah. Silakan coba lagi.";
    error.value = faceVerificationError.value;
  }
};

const openLivenessDetection = () => {
  error.value = null;

  if (!requiresSelfie.value) return;
  
  if (compValidation.value.requireGeolocation && !location.value) {
    error.value = "Lokasi Anda belum terdeteksi. Pastikan GPS aktif dan coba beberapa saat lagi.";
    return;
  }

  if (compValidation.value.requireGeolocation && !iswithinRadius.value) {
    error.value = "Anda tidak dapat mengambil foto karena berada di luar radius presensi.";
    return;
  }

  if (compValidation.value.requireFaceRecognition && !profilePhotoSource.value) {
    faceVerificationStatus.value = "failed";
    faceVerificationError.value = profilePhotoMissingMessage;
    error.value = profilePhotoMissingMessage;
    return;
  }
  showLivenessDetection.value = true;
};

const onLivenessSuccess = async (photo: string) => {
  let rawPhoto = photo;
  if (photo.startsWith('data:image')) {
    const parts = photo.split(',');
    rawPhoto = parts[1] || photo;
  }
  photoBase64.value = rawPhoto;
  showLivenessDetection.value = false;
  if (compValidation.value.requireFaceRecognition) {
    await verifyFaceMatch(rawPhoto);
  } else {
    resetFaceVerification();
  }
};

const onLivenessSuccessCancel = () => {
  showLivenessDetection.value = false;
};

const handleCheckIn = async () => {
  if (!canSubmit.value) return;
  if (!company.value?.id) {
    error.value = "Data mata kuliah tidak ditemukan.";
    return;
  }

  submitting.value = true;
  error.value = null;
  success.value = null;

  try {
    const res = await attendanceService.checkIn({
      company_id: company.value.id,
      latitude: compValidation.value.requireGeolocation ? location.value!.latitude : undefined,
      longitude: compValidation.value.requireGeolocation ? location.value!.longitude : undefined,
      photo: requiresSelfie.value ? (photoBase64.value ?? undefined) : undefined,
    });

    await fetchTodayAttendance(company.value.id);
    success.value = res.message || "Masuk berhasil!";
    photoBase64.value = null;

    setTimeout(() => { router.push("/home"); }, 2000);
  } catch (err: any) {
    console.error("Check-in error:", err);
    let errorMsg = "Gagal melakukan check-in. Silakan coba lagi.";
    if (err.response) {
      errorMsg = err.response.data?.message || err.response.data?.error || `Server error (${err.response.status})`;
    } else if (err.request) {
      errorMsg = "Tidak dapat terhubung ke server.";
    } else {
      errorMsg = err.message;
    }
    error.value = errorMsg;
    submitting.value = false;
  }
};

const handleCheckOut = async () => {
  if (!canSubmit.value) return;
  if (!company.value?.id) {
    error.value = "Data mata kuliah tidak ditemukan.";
    return;
  }

  submitting.value = true;
  error.value = null;
  success.value = null;

  try {
    const res = await attendanceService.checkOut({
      company_id: company.value.id,
      latitude: compValidation.value.requireGeolocation ? location.value!.latitude : undefined,
      longitude: compValidation.value.requireGeolocation ? location.value!.longitude : undefined,
      photo: requiresSelfie.value ? (photoBase64.value ?? undefined) : undefined,
    });

    await fetchTodayAttendance(company.value.id);
    success.value = res.message || "Keluar berhasil!";
    photoBase64.value = null;

    setTimeout(() => { router.push("/home"); }, 2000);
  } catch (err: any) {
    console.error("Check-out error:", err);
    let errorMsg = "Gagal melakukan check-out. Silakan coba lagi.";
    if (err.response) {
      errorMsg = err.response.data?.message || err.response.data?.error || `Server error (${err.response.status})`;
    } else if (err.request) {
      errorMsg = "Tidak dapat terhubung ke server.";
    } else {
      errorMsg = err.message;
    }
    error.value = errorMsg;
    submitting.value = false;
  }
};

const goBack = () => router.push("/home");

watch(location, () => {
  if (location.value && company.value) {
    const companyLat = parseFloat(company.value.latitude);
    const companyLng = parseFloat(company.value.longitude);
    const radiusMeters = company.value.radius;
    const distance = calculateDistance(
      location.value.latitude,
      location.value.longitude,
      companyLat,
      companyLng
    );
    if (distance > radiusMeters) {
      radiusError.value = `Anda berada di luar radius presensi. Jarak ${distance.toFixed(0)} meter.`;
    } else {
      radiusError.value = null;
    }
  }
});
</script>

<template>
  <div class="min-h-screen bg-slate-50/70 pb-12">
    
    <div class="bg-gradient-to-b from-slate-900 via-slate-900 to-slate-800 text-white pt-12 px-5 pb-8 rounded-b-[2.5rem] shadow-xl shadow-slate-900/10 relative overflow-hidden">
      <div class="absolute -top-10 -right-10 w-40 h-40 bg-indigo-500/15 rounded-full blur-3xl"></div>
      <div class="absolute -bottom-12 -left-12 w-36 h-36 bg-violet-500/15 rounded-full blur-3xl"></div>
      
      <div class="flex items-center gap-4 mb-6 relative z-10">
        <button 
          class="w-10 h-10 rounded-full bg-white/10 hover:bg-white/20 active:scale-95 flex items-center justify-center border border-white/10 transition-all" 
          @click="goBack"
        >
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
          </svg>
        </button>
        <div>
          <h1 class="text-xs uppercase tracking-widest font-bold text-slate-400">Presensi Kelas</h1>
          <p class="text-lg font-bold text-white truncate max-w-[250px]">
            {{ company?.name || 'Memuat Detail...' }}
          </p>
        </div>
      </div>

      <div class="text-center py-2 relative z-10">
        <p class="text-5xl font-black tracking-tight text-transparent bg-clip-text bg-gradient-to-r from-white via-slate-100 to-indigo-200 font-mono tabular-nums">
          {{ formattedTime }}
        </p>
        <div class="inline-flex items-center gap-1.5 mt-2 bg-white/5 border border-white/10 px-3 py-1 rounded-full text-xs font-medium text-slate-300 backdrop-blur-md shadow-sm">
          <span class="w-1.5 h-1.5 bg-emerald-400 rounded-full animate-pulse"></span>
          {{ formattedDate }}
        </div>
      </div>
    </div>

    <div class="p-4 max-w-lg mx-auto space-y-4 -mt-4 relative z-20">
      
      <div v-if="loading || loadingCompany" class="bg-white rounded-3xl p-12 text-center shadow-sm border border-slate-100 flex flex-col items-center justify-center gap-3">
        <span class="loading loading-spinner loading-lg text-indigo-600"></span>
        <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Menyelaraskan Sistem...</p>
      </div>

      <div v-else class="space-y-4">
        
        <div v-if="compValidation.requireGeolocation" class="bg-white rounded-3xl p-4 border border-slate-100 shadow-sm transition-all duration-300">
          <div class="flex items-center justify-between mb-3">
            <div class="flex items-center gap-3">
              <div 
                class="w-10 h-10 rounded-2xl flex items-center justify-center transition-colors shadow-sm"
                :class="location ? 'bg-emerald-50 text-emerald-600 border border-emerald-100' : 'bg-amber-50 text-amber-600 border border-amber-100'"
              >
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.25">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                  <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
              </div>
              <div>
                <h3 class="font-bold text-slate-800 text-sm">Validasi Titik GPS</h3>
                <p v-if="location" class="text-xs font-mono text-slate-400 mt-0.5">
                  {{ location.latitude.toFixed(6) }}, {{ location.longitude.toFixed(6) }}
                </p>
                <p v-else class="text-xs text-indigo-600 font-medium animate-pulse mt-0.5">
                  Mengunci koordinat satelit...
                </p>
              </div>
            </div>
            
            <span 
              v-if="location" 
              class="text-[10px] font-bold px-2.5 py-1 rounded-md border tracking-wide"
              :class="iswithinRadius ? 'bg-emerald-50 text-emerald-700 border-emerald-100' : 'bg-rose-50 text-rose-700 border-rose-100'"
            >
              {{ iswithinRadius ? 'DALAM RADIUS' : 'LUAR RADIUS' }}
            </span>
          </div>

          <div class="rounded-2xl overflow-hidden border border-slate-100 shadow-inner bg-slate-50">
            <MapPreview
              v-if="location"
              :company-latitude="company ? parseFloat(company.latitude) : null"
              :company-longitude="company ? parseFloat(company.longitude) : null"
              :company-radius="company ? company.radius : 200"
              :latitude="location.latitude"
              :longitude="location.longitude"
              :height="'180px'"
            />
          </div>

          <div v-if="radiusError" class="mt-3 bg-amber-50/80 border border-amber-200/60 rounded-xl p-3 text-xs text-amber-800 flex items-start gap-2">
            <span class="text-base leading-none">⚠️</span>
            <p class="font-medium leading-relaxed">{{ radiusError }}</p>
          </div>
        </div>

        <div v-if="requiresSelfie" class="bg-white rounded-3xl p-4 border border-slate-100 shadow-sm transition-all duration-300">
          <div class="flex items-center gap-3 mb-3">
            <div class="w-10 h-10 rounded-2xl bg-indigo-50 border border-indigo-100 text-indigo-600 flex items-center justify-center shadow-sm">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.25">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
            <div>
              <h3 class="font-bold text-slate-800 text-sm">Otentikasi Wajah</h3>
              <p class="text-xs text-slate-400 mt-0.5">Sistem Liveness & Pencocokan AI Profil</p>
            </div>
          </div>

          <button
            v-if="!photoBase64"
            class="w-full border-2 border-dashed border-slate-200 bg-slate-50/50 hover:bg-indigo-50/30 hover:border-indigo-300 active:scale-[0.99] rounded-2xl p-6 transition-all duration-300 flex flex-col items-center justify-center gap-2 group select-none"
            @click="openLivenessDetection"
            :disabled="!canTakePhoto"
            :class="{'opacity-50 cursor-not-allowed': !canTakePhoto}"
          >
            <div class="w-12 h-12 rounded-full bg-white shadow-sm border border-slate-100 text-slate-400 group-hover:text-indigo-600 group-hover:scale-110 transition-all flex items-center justify-center">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
              </svg>
            </div>
            <span class="text-xs font-bold text-slate-700 tracking-wide">Ambil Foto Selfie Liveness</span>
            <p class="text-[11px] text-slate-400 max-w-[200px] text-center">Pastikan pencahayaan cukup dan wajah terlihat jelas</p>
          </button>

          <div v-else class="relative aspect-[4/3] rounded-2xl overflow-hidden bg-slate-900 shadow-inner group border border-slate-100">
            <img
              :src="`data:image/jpeg;base64,${photoBase64}`"
              alt="Selfie Preview"
              class="w-full h-full object-cover"
            />
            <div class="absolute bottom-3 left-3 bg-slate-900/80 backdrop-blur-md px-2.5 py-1 rounded-lg border border-white/10 text-[10px] font-bold text-white flex items-center gap-1.5">
              <span class="w-2 h-2 rounded-full" :class="faceVerificationStatus === 'verified' ? 'bg-emerald-400 shadow-glow' : 'bg-amber-400 animate-ping'"></span>
              {{ faceVerificationStatus === 'verified' ? 'WAJAH VERIFIED' : 'MEMVALIDASI...' }}
            </div>
            <button
              class="w-8 h-8 rounded-full bg-rose-600/90 text-white flex items-center justify-center shadow-lg absolute top-3 right-3 hover:bg-rose-600 active:scale-90 transition-all backdrop-blur-sm"
              @click="photoBase64 = null"
            >
              <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>
        </div>

        <Transition name="fade">
          <div v-if="error" class="bg-rose-50 border border-rose-200/70 rounded-2xl p-4 text-xs text-rose-800 flex items-start gap-3 shadow-sm">
            <div class="w-5 h-5 rounded-md bg-rose-600 text-white font-bold flex items-center justify-center shrink-0">!</div>
            <p class="font-medium leading-relaxed">{{ error }}</p>
          </div>
        </Transition>

        <Transition name="fade">
          <div v-if="success" class="bg-emerald-50 border border-emerald-200/70 rounded-2xl p-4 text-xs text-emerald-800 flex items-start gap-3 shadow-sm">
            <div class="w-5 h-5 rounded-md bg-emerald-600 text-white font-bold flex items-center justify-center shrink-0">✓</div>
            <p class="font-medium leading-relaxed">{{ success }}</p>
          </div>
        </Transition>

        <div class="pt-2">
          <button
            v-if="!hasCheckedIn"
            class="w-full h-14 bg-gradient-to-r from-indigo-600 to-violet-600 text-white font-bold text-sm tracking-wide rounded-2xl shadow-lg shadow-indigo-600/20 hover:opacity-95 active:scale-[0.99] transition-all flex items-center justify-center gap-2 disabled:from-slate-200 disabled:to-slate-200 disabled:text-slate-400 disabled:shadow-none select-none"
            :disabled="!canSubmit"
            @click="handleCheckIn"
          >
            <span v-if="submitting" class="loading loading-spinner loading-sm"></span>
            <svg v-else xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 01-3-3h7a3 3 0 013 3v1" />
            </svg>
            {{ submitting ? "Memproses Absensi..." : "Kirim Presensi Masuk" }}
          </button>

          <button
            v-else
            class="w-full h-14 bg-gradient-to-r from-rose-600 to-orange-600 text-white font-bold text-sm tracking-wide rounded-2xl shadow-lg shadow-rose-600/20 hover:opacity-95 active:scale-[0.99] transition-all flex items-center justify-center gap-2 disabled:from-slate-200 disabled:to-slate-200 disabled:text-slate-400 disabled:shadow-none select-none"
            :disabled="!canSubmit"
            @click="handleCheckOut"
          >
            <span v-if="submitting" class="loading loading-spinner loading-sm"></span>
            <svg v-else xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
            </svg>
            {{ submitting ? "Memproses Absensi..." : "Kirim Presensi Keluar" }}
          </button>
        </div>

      </div>
    </div>

    <LivenessDetection
      v-if="showLivenessDetection"
      :require-liveness="compValidation.requireLiveness"
      @success="onLivenessSuccess"
      @cancel="onLivenessSuccessCancel"
    />
  </div>
</template>

<style scoped>
/* Transisi Animasi Halus saat banner muncul/hilang */
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.3s ease, transform 0.3s ease;
}
.fade-enter-from,
.fade-leave-to {
  opacity: 0;
  transform: translateY(-8px);
}
</style>
