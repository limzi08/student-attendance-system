<script setup lang="ts">
import { computed, ref, onMounted, onActivated, nextTick, watch } from "vue";
import { useRouter } from "vue-router";
import AttendanceCard from "../components/AttendanceCard.vue";
import BottomNavigation from "../components/BottomNavigation.vue";
import { useAuthStore } from "../stores/auth";
import { attendanceService, type Attendance } from "../services";
import { companyService, type Company } from "../services";

const companies = ref<Company[]>([]);
const selectedCompanyId = ref<number | null>(null);
const searchQuery = ref<string>('');
const isDropdownOpen = ref<boolean>(false);

const router = useRouter();
const authStore = useAuthStore();

const todayAttendance = ref<Attendance | null>(null);
const attendanceHistory = ref<Attendance[]>([]);
const loading = ref(true);
const currentTime = ref(new Date());

// Filter + Batasi 3
const filteredCompanies = computed(() => {
  if (!searchQuery.value.trim()) {
    return companies.value.slice(0, 3);
  }
  const query = searchQuery.value.toLowerCase().trim();
  return companies.value
    .filter(c =>
      c.name?.toLowerCase().includes(query) ||
      c.address?.toLowerCase().includes(query)
    )
    .slice(0, 3);
});

// Nama mata kuliah yang dipilih
const selectedCompanyName = computed(() => {
  const company = companies.value.find(c => c.id === selectedCompanyId.value);
  return company ? company.name : '';
});

// Fungsi pilih mata kuliah
const selectCompany = (id: number) => {
  selectedCompanyId.value = id;
  searchQuery.value = '';
  isDropdownOpen.value = false;
};

// Toggle dropdown
const toggleDropdown = () => {
  isDropdownOpen.value = !isDropdownOpen.value;
  if (isDropdownOpen.value) {
    searchQuery.value = '';
    nextTick(() => {
      const input = document.getElementById('search-input') as HTMLInputElement;
      if (input) input.focus();
    });
  }
};

// Tutup dropdown saat klik di luar
const closeDropdown = () => {
  isDropdownOpen.value = false;
};

// Computed untuk history dengan nama mata kuliah
const attendanceHistoryWithCompany = computed(() => {
  return attendanceHistory.value.map(attendance => {
    const company = companies.value.find(c => c.id === attendance.company_id);
    return {
      ...attendance,
      company_name: company ? company.name : 'Mata kuliah tidak diketahui'
    };
  });
});

// Update waktu setiap detik
setInterval(() => {
  currentTime.value = new Date();
}, 1000);

const formatDate = computed(() => {
  return currentTime.value.toLocaleDateString("id-ID", {
    day: "numeric",
    month: "short",
    year: "numeric",
  });
});

const formatTime = (timeString: string | null): string => {
  if (!timeString) return "--:--";
  try {
    const date = new Date(timeString);
    const hours = date.getHours().toString().padStart(2, "0");
    const minutes = date.getMinutes().toString().padStart(2, "0");
    return `${hours}:${minutes}`;
  } catch {
    const timeMatch = timeString.match(/(\d{2}):(\d{2}):\d{2}/);
    if (timeMatch) {
      return `${timeMatch[1]}:${timeMatch[2]}`;
    }
    return "--:--";
  }
};

const checkInTime = computed(() => {
  if (todayAttendance.value?.check_in_time) {
    return formatTime(todayAttendance.value.check_in_time);
  }
  return "--:--";
});

const checkOutTime = computed(() => {
  if (todayAttendance.value?.check_out_time) {
    return formatTime(todayAttendance.value.check_out_time);
  }
  return "--:--";
});

const hasCheckedIn = computed(() => {
  if (todayAttendance.value?.check_out_time) {
    return false;
  }
  return !!todayAttendance.value?.check_in_time;
});

const fetchData = async () => {
  if (!selectedCompanyId.value) {
    todayAttendance.value = null;
    return;
  }

  loading.value = true;
  try {
    const todayRes = await attendanceService.getToday(selectedCompanyId.value);
    const historyRes = await attendanceService.getHistory();

    if (todayRes.data && todayRes.data.check_out_time) {
      todayAttendance.value = null;
    } else {
      todayAttendance.value = todayRes.data;
    }

    attendanceHistory.value = historyRes.data;
  } catch (error) {
    console.log("Error fetching attendance data:", error);
  } finally {
    loading.value = false;
  }
};

const goToAttendance = () => {
  if (!selectedCompanyId.value) {
    alert('Pilih mata kuliah dulu');
    return;
  }
  router.push({ path: '/attendance', query: { company_id: selectedCompanyId.value } });
};

onMounted(async () => {
  try {
    const { success, data } = await companyService.getUserCompanies();
    if (success) {
      companies.value = data;
      selectedCompanyId.value = data[0]?.id ?? null;
    }
  } catch (error) {
    console.error('Gagal mengambil mata kuliah:', error);
  }
  await fetchData();
});

onActivated(() => {
  fetchData();
});

watch(selectedCompanyId, () => {
  fetchData();
});
</script>

<template>
  <div class="min-h-screen bg-slate-50 pb-safe-bottom font-sans selection:bg-indigo-500 selection:text-white overflow-x-hidden flex flex-col" @click.self="closeDropdown">
    
    <!-- 🌟 PERBAIKAN 1: Hapus z-50 di sini agar background ungu tidak menimbun komponen di bawahnya -->
    <div class="w-full bg-indigo-600 bg-gradient-to-br from-indigo-600 via-violet-600 to-fuchsia-600 rounded-b-[2.5rem] lg:rounded-b-[3.5rem] shadow-xl pt-12 px-4 sm:px-6 pb-24 relative overflow-visible">
      <div class="absolute top-0 left-0 w-48 h-48 bg-white/10 rounded-full blur-3xl pointer-events-none"></div>
      <div class="absolute bottom-0 right-0 w-48 h-48 bg-fuchsia-400/20 rounded-full blur-3xl pointer-events-none"></div>

      <!-- 🌟 PERBAIKAN 2: Hapus z-10 di sini agar tidak mengunci susunan z-index kaku ke elemen anak -->
      <div class="max-w-6xl mx-auto w-full relative">
        <div class="flex items-center justify-between mb-8 text-white">
          <div class="flex items-center gap-3">
            <div class="w-12 h-12 rounded-full bg-white/20 backdrop-blur-md flex items-center justify-center font-bold text-xl border border-white/30 shadow-inner">
              {{ (authStore.user?.name || "U").charAt(0).toUpperCase() }}
            </div>
            <div>
              <p class="text-[11px] text-indigo-100 font-bold tracking-wider uppercase opacity-80">Selamat Datang 👋</p>
              <p class="font-extrabold text-xl tracking-tight sm:text-2xl">
                {{ authStore.user?.name || "User" }}
              </p>
            </div>
          </div>
          <div class="bg-white/15 backdrop-blur-md px-3.5 py-2 rounded-full border border-white/20 text-xs font-bold tracking-wide shadow-sm">
            ✨ {{ formatDate }}
          </div>
        </div>

        <!-- Dropdown Penyeleksian Mata Kuliah -->
        <div class="max-w-xl">
          <p class="text-[11px] font-bold tracking-wider uppercase text-indigo-100/90 mb-2 px-1">Kelas & Mata Kuliah</p>
          
          <!-- 🌟 PERBAIKAN 3: Gunakan z-30 khusus untuk area dropdown ini agar melayang bebas melewati batas luar header -->
          <div class="relative z-30">
            <div
              @click="toggleDropdown"
              class="flex items-center justify-between bg-white/10 backdrop-blur-xl rounded-2xl px-4 py-4 cursor-pointer border border-white/20 shadow-lg hover:bg-white/15 transition-all duration-300 active:scale-[0.99] text-white"
              :class="isDropdownOpen ? 'ring-2 ring-white/50 bg-white/20' : ''"
            >
              <div class="flex items-center gap-3 flex-1 min-w-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-indigo-200 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
                <span v-if="selectedCompanyId && selectedCompanyName" class="font-bold tracking-wide truncate text-sm">
                  {{ selectedCompanyName }}
                </span>
                <span v-else class="text-indigo-200 font-medium text-sm">Pilih Mata Kuliah Kamu...</span>
              </div>
              <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-white/70 transition-transform duration-300" :class="isDropdownOpen ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
              </svg>
            </div>

            <transition enter-active-class="transition ease-out duration-200" enter-from-class="transform opacity-0 scale-95" enter-to-class="transform opacity-100 scale-100" leave-active-class="transition ease-in duration-150" leave-from-class="transform opacity-100 scale-100" leave-to-class="transform opacity-0 scale-95">
              <div
                v-if="isDropdownOpen"
                class="absolute left-0 right-0 mt-2 bg-white rounded-2xl shadow-2xl border border-slate-100 z-[99] overflow-hidden text-slate-800"
              >
                <div class="p-3 bg-slate-50 border-b border-slate-100 flex items-center gap-2">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-slate-400 shrink-0 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                  </svg>
                  <input
                    id="search-input"
                    type="text"
                    v-model="searchQuery"
                    placeholder="Cari matkul di sini..."
                    class="w-full bg-transparent py-1 text-sm font-medium text-slate-800 placeholder-slate-400 focus:outline-none"
                    @click.stop
                  />
                </div>

                <div class="max-h-56 overflow-y-auto p-2 space-y-1 bg-white">
                  <div
                    v-for="c in filteredCompanies"
                    :key="c.id"
                    @click="selectCompany(c.id)"
                    class="flex flex-col p-3 rounded-xl cursor-pointer transition-all duration-200 hover:bg-slate-50"
                    :class="selectedCompanyId === c.id ? 'bg-indigo-50 border border-indigo-100' : ''"
                  >
                    <div class="flex items-center justify-between">
                      <div class="flex items-center gap-2 min-w-0">
                        <span class="text-sm shrink-0">📘</span>
                        <span class="font-bold text-xs text-slate-800 truncate">{{ c.name }}</span>
                      </div>
                      <span
                        class="text-[9px] font-bold px-2 py-0.5 rounded-full uppercase tracking-wider shrink-0"
                        :class="c.require_geolocation ? 'bg-blue-50 text-blue-600 border border-blue-100' : 'bg-emerald-50 text-emerald-600 border border-emerald-100'"
                      >
                        {{ c.require_geolocation ? 'Offline' : 'Online' }}
                      </span>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-2 mt-2 pt-2 border-t border-dashed border-slate-100 text-[10px] text-slate-400">
                      <span class="truncate">📍 {{ c.address || 'No Location' }}</span>
                      <span class="text-right font-mono">🕒 {{ c.work_start_time?.slice(0,5) }}–{{ c.work_end_time?.slice(0,5) }}</span>
                    </div>
                  </div>

                  <div v-if="filteredCompanies.length === 0" class="text-center py-6 text-slate-400 text-xs font-medium">
                    😅 Matkulnya gak ketemu nih...
                  </div>
                </div>
              </div>
            </transition>
          </div>
        </div>
      </div>
    </div>

    <!-- 🌟 PERBAIKAN 4: Atur z-10 pada kontainer utama agar dia naik di atas background ungu, namun tetap berada di bawah daftar pilihan dropdown (z-30) -->
    <div class="max-w-6xl mx-auto px-4 sm:px-6 w-full -mt-12 relative z-10 flex-1 mb-8">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        
        <!-- SEKTOR KIRI: Panel Utama Log Masuk & Keluar Kelas -->
        <div class="lg:col-span-7 w-full">
          <div class="bg-white rounded-[2rem] shadow-xl border border-slate-100 p-5 sm:p-6 backdrop-blur-sm transition-all duration-300">
            <div class="grid grid-cols-2 gap-3.5 mb-6">
              
              <!-- Card Masuk -->
              <div class="bg-gradient-to-br from-slate-50 to-indigo-50/30 p-5 rounded-2xl border border-slate-100 text-center flex flex-col justify-center items-center shadow-sm">
                <div class="w-9 h-9 rounded-xl bg-indigo-50 flex items-center justify-center text-indigo-600 mb-2 shadow-inner">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 01-3-3h7a3 3 0 013 3v1" />
                  </svg>
                </div>
                <p class="text-[10px] font-bold tracking-wider text-slate-400 uppercase">Masuk Kelas</p>
                <p class="text-2xl sm:text-3xl font-black text-slate-800 tracking-tight mt-1 font-mono">{{ checkInTime }}</p>
              </div>

              <!-- Card Keluar -->
              <div class="bg-gradient-to-br from-slate-50 to-fuchsia-50/30 p-5 rounded-2xl border border-slate-100 text-center flex flex-col justify-center items-center shadow-sm">
                <div class="w-9 h-9 rounded-xl bg-fuchsia-50 flex items-center justify-center text-fuchsia-600 mb-2 shadow-inner">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                  </svg>
                </div>
                <p class="text-[10px] font-bold tracking-wider text-slate-400 uppercase">Keluar Kelas</p>
                <p class="text-2xl sm:text-3xl font-black text-slate-800 tracking-tight mt-1 font-mono">{{ checkOutTime }}</p>
              </div>
            </div>

            <!-- Tombol Aksi Utama -->
            <button
              v-if="!hasCheckedIn"
              class="group w-full h-14 bg-gradient-to-r from-indigo-600 to-violet-600 hover:from-indigo-500 hover:to-violet-500 text-white font-bold tracking-wide text-sm sm:text-base rounded-2xl shadow-lg shadow-indigo-600/20 active:scale-[0.98] transition-all duration-300 flex items-center justify-center gap-2 select-none cursor-pointer"
              @click="goToAttendance"
            >
              <span>Tap Masuk Kelas</span>
              <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
              </svg>
            </button>
            
            <button
              v-else
              class="group w-full h-14 bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-400 hover:to-orange-400 text-white font-bold tracking-wide text-sm sm:text-base rounded-2xl shadow-lg shadow-orange-500/20 active:scale-[0.98] transition-all duration-300 flex items-center justify-center gap-2 select-none cursor-pointer"
              @click="goToAttendance"
            >
              <span>Tap Keluar Kelas</span>
              <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7" />
              </svg>
            </button>
          </div>
        </div>

        <!-- SEKTOR KANAN: Riwayat Log Kehadiran -->
        <div class="lg:col-span-5 w-full mt-4 lg:mt-0">
          <div class="flex items-center justify-between mb-4 px-1">
            <h2 class="font-bold text-slate-800 text-base tracking-tight flex items-center gap-2">
              <span class="w-1.5 h-4 bg-gradient-to-b from-indigo-600 to-violet-600 rounded-full inline-block"></span>
              Kehadiran Terkini
            </h2>
            <span class="text-[10px] font-bold text-indigo-600 bg-indigo-50 px-2.5 py-1 rounded-full shadow-sm border border-indigo-100/50">Kehadiran 5 Hari</span>
          </div>

          <div v-if="loading" class="flex flex-col items-center justify-center py-12 bg-white rounded-3xl border border-slate-100 shadow-sm gap-2">
            <span class="loading loading-spinner loading-md text-indigo-600"></span>
            <p class="text-[11px] font-medium text-slate-400">Sinkronisasi log kehadiran...</p>
          </div>

          <div v-else class="space-y-3">
            <AttendanceCard
              v-for="attendance in attendanceHistoryWithCompany.slice(0, 5)"
              :key="attendance.id"
              :attendance="attendance"
              class="bg-white border border-slate-100 hover:border-indigo-100 rounded-2xl transition-all duration-200 shadow-sm"
            />
          </div>
        </div>

      </div>
    </div>

    <BottomNavigation />
  </div>
</template>
<style scoped>
/* Area aman untuk sistem navigasi handphone modern / iPhone notch */
.pb-safe-bottom {
  padding-bottom: calc(6rem + env(safe-area-inset-bottom, 16px));
}

.max-h-56::-webkit-scrollbar {
  width: 4px;
}
.max-h-56::-webkit-scrollbar-track {
  background: transparent;
}
.max-h-56::-webkit-scrollbar-thumb {
  background: #cbd5e1;
  border-radius: 10px;
}
</style>