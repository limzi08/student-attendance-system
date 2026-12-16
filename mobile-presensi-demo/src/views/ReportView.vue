<script setup lang="ts">
import { ref, computed, onMounted, watch } from 'vue'
import { useRouter } from 'vue-router'
import BottomNavigation from '../components/BottomNavigation.vue'
import AttendanceCard from '../components/AttendanceCard.vue'
import { attendanceService, companyService, type Attendance, type Company } from '../services'

const router = useRouter()

const attendanceHistory = ref<Attendance[]>([])
const companies = ref<Company[]>([]) 
const loading = ref(true)
const currentDate = new Date()
const selectedMonth = ref(currentDate.getMonth() + 1)
const selectedYear = ref(currentDate.getFullYear())

const months = [
  { value: 1, label: 'Januari' },
  { value: 2, label: 'Februari' },
  { value: 3, label: 'Maret' },
  { value: 4, label: 'April' },
  { value: 5, label: 'Mei' },
  { value: 6, label: 'Juni' },
  { value: 7, label: 'Juli' },
  { value: 8, label: 'Agustus' },
  { value: 9, label: 'September' },
  { value: 10, label: 'Oktober' },
  { value: 11, label: 'November' },
  { value: 12, label: 'Desember' },
]

const years = computed(() => {
  const currentYear = new Date().getFullYear()
  return Array.from({ length: 3 }, (_, i) => currentYear - i)
})

const attendanceHistoryWithCompany = computed(() => {
  return attendanceHistory.value.map(attendance => {
    const company = companies.value.find(c => c.id === attendance.company_id)
    return {
      ...attendance,
      company_name: company ? company.name : 'Mata kuliah tidak diketahui'
    }
  })
})

const stats = computed(() => {
  const data = attendanceHistory.value
  const present = data.filter((a) => a.status === 'on_time').length
  const absent = data.filter(a => a.status === 'absent').length
  const late = data.filter(a => a.status === 'late').length
  return { present, late, absent, total: data.length }
})

const fetchAttendanceHistory = async () => {
  loading.value = true
  try {
    const res = await attendanceService.getHistory(1, selectedMonth.value, selectedYear.value)
    attendanceHistory.value = res.data
    
    const { success, data } = await companyService.getUserCompanies()
    if (success) {
      companies.value = data
    }
  } catch(error) {
    console.log('Error fetching data:', error)
  } finally {
    loading.value = false
  }
}

const goBack = () => router.push('/home')

onMounted(() => {
  fetchAttendanceHistory()
})

watch([selectedMonth, selectedYear], () => {
  fetchAttendanceHistory()
})
</script>

<template>
  <div class="min-h-screen bg-slate-950 text-slate-100 pb-safe-bottom relative overflow-hidden antialiased font-sans">
    
    <!-- CYBERPUNK AMBIENT LIGHTING -->
    <div class="absolute top-0 right-1/4 w-96 h-96 bg-indigo-500/10 rounded-full blur-[120px] pointer-events-none"></div>
    <div class="absolute bottom-20 -left-20 w-80 h-80 bg-emerald-500/5 rounded-full blur-[100px] pointer-events-none"></div>

    <!-- STICKY HEADER & SELECTION FILTER CONSOLE -->
    <div class="sticky top-0 z-40 bg-slate-950/80 backdrop-blur-md border-b border-white/5 pt-12 px-4 pb-4 space-y-4">
      <div class="flex items-center gap-4">
        <button class="w-10 h-10 rounded-xl bg-slate-900/80 border border-white/10 flex items-center justify-center text-slate-400 hover:text-white hover:border-white/20 active:scale-95 transition-all" @click="goBack">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" />
          </svg>
        </button>
        <h1 class="text-sm font-bold tracking-widest text-slate-300 uppercase">Laporan Kehadiran</h1>
      </div>

      <!-- PREMIUM GLASS FILTER CONTROLS -->
      <div class="flex gap-2">
        <div class="relative flex-1 group">
          <select 
            v-model="selectedMonth" 
            class="w-full h-10 px-4 bg-slate-900/60 border border-white/10 rounded-xl text-xs font-semibold tracking-wide text-slate-200 focus:outline-none focus:border-indigo-500 appearance-none transition-colors cursor-pointer"
          >
            <option v-for="month in months" :key="month.value" :value="month.value" class="bg-slate-900 text-slate-200">
              {{ month.label }}
            </option>
          </select>
          <div class="absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none text-slate-500 group-hover:text-slate-300 transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
            </svg>
          </div>
        </div>

        <div class="relative w-28 group">
          <select 
            v-model="selectedYear" 
            class="w-full h-10 px-4 bg-slate-900/60 border border-white/10 rounded-xl text-xs font-mono font-bold text-slate-200 focus:outline-none focus:border-indigo-500 appearance-none transition-colors cursor-pointer"
          >
            <option v-for="year in years" :key="year" :value="year" class="bg-slate-900 text-slate-200">
              {{ year }}
            </option>
          </select>
          <div class="absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none text-slate-500 group-hover:text-slate-300 transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
            </svg>
          </div>
        </div>
      </div>
    </div>

    <!-- MAIN CORE WRAPPER -->
    <div class="max-w-md mx-auto p-4 space-y-6">
      
      <!-- GLOWING METRIC DASHBOARD STATS -->
      <div class="grid grid-cols-2 gap-3">
        <!-- Present Indicator Card -->
        <div class="bg-slate-900/40 backdrop-blur-md border border-white/10 rounded-2xl p-4 relative overflow-hidden group">
          <div class="absolute -right-2 -bottom-2 w-12 h-12 bg-emerald-500/10 rounded-full blur-md group-hover:bg-emerald-500/20 transition-all"></div>
          <div class="flex flex-col">
            <span class="text-3xl font-black text-emerald-400 font-mono tracking-tight">{{ stats.present }}</span>
            <span class="text-[10px] font-bold uppercase tracking-widest text-slate-500 mt-1">Total Hadir</span>
          </div>
        </div>

        <!-- Late Indicator Card -->
        <div class="bg-slate-900/40 backdrop-blur-md border border-white/10 rounded-2xl p-4 relative overflow-hidden group">
          <div class="absolute -right-2 -bottom-2 w-12 h-12 bg-amber-500/10 rounded-full blur-md group-hover:bg-amber-500/20 transition-all"></div>
          <div class="flex flex-col">
            <span class="text-3xl font-black text-amber-400 font-mono tracking-tight">{{ stats.late }}</span>
            <span class="text-[10px] font-bold uppercase tracking-widest text-slate-500 mt-1">Total Telat</span>
          </div>
        </div>
      </div>

      <!-- ATTENDANCE STREAMING MATRIX LIST -->
      <div class="space-y-4">
        <div class="flex items-center justify-between">
          <h2 class="text-xs font-bold uppercase tracking-widest text-slate-400">
            Daftar Riwayat Sesi
          </h2>
          <span class="text-[10px] font-mono bg-slate-900 border border-white/5 px-2 py-0.5 rounded-md text-slate-500">
            {{ attendanceHistoryWithCompany.length }} Catatan Log
          </span>
        </div>

        <!-- CONDITIONAL BLOCK STATE: LOADING RUNTIME -->
        <div v-if="loading" class="flex flex-col items-center justify-center py-16 space-y-3">
          <span class="loading loading-ring loading-lg text-indigo-500"></span>
          <p class="text-[10px] font-mono tracking-widest text-slate-500 uppercase animate-pulse">Menyinkronkan basis data log...</p>
        </div>

        <!-- CONDITIONAL BLOCK STATE: EMPTY QUERY STATE -->
        <div v-else-if="attendanceHistoryWithCompany.length === 0" class="bg-slate-900/30 border border-dashed border-white/5 rounded-2xl p-8 text-center">
          <div class="w-12 h-12 bg-slate-900 border border-white/10 rounded-xl flex items-center justify-center mx-auto mb-3 text-slate-600">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
            </svg>
          </div>
          <p class="text-xs font-semibold text-slate-400 leading-relaxed">
            Tidak ditemukan catatan kehadiran pada periode ini.
          </p>
        </div>

        <!-- CONDITIONAL BLOCK STATE: RENDER ENGINE STREAM -->
        <div v-else class="space-y-3">
          <AttendanceCard
            v-for="attendance in attendanceHistoryWithCompany"
            :key="attendance.id"
            :attendance="attendance"
            class="transition-all duration-200 hover:translate-x-1"
          />
        </div>
      </div>

    </div>

    <!-- CONSOLE CONTROL NAVIGATOR -->
    <BottomNavigation />
  </div>
</template>

<style scoped>
.pb-safe-bottom {
  padding-bottom: calc(4.5rem + env(safe-area-inset-bottom, 16px));
}

/* Menyembunyikan dropdown arrow bawaan Windows/Linux untuk keindahan antarmuka */
select::-ms-expand {
  display: none;
}
</style>