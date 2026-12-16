<script setup lang="ts">
import { useRouter } from 'vue-router'
import BottomNavigation from '../components/BottomNavigation.vue'
import { useAuthStore } from '../stores/auth'
import { authService } from '../services'
import { ref, onMounted } from 'vue'

const router = useRouter()
const authStore = useAuthStore()
const loading = ref(false)

const fetchUserData = async () => {
  loading.value = true
  try {
    const response = await authService.getMe()
    authStore.user = response.data
  } catch (error) {
    console.log('Error fetching user data:', error)
    if (error instanceof Error && error.message.includes('401')) {
      await authStore.logout()
      router.push('/login')
    }
  } finally {
    loading.value = false
  }
}

const handleLogout = async() => {
  await authStore.logout()
  router.push('/login')
}

const goBack = () => {
  router.push('/home')
}

onMounted(() => {
  fetchUserData()
})
</script>

<template>
  <div class="min-h-screen bg-slate-950 text-slate-100 pb-safe-bottom relative overflow-hidden antialiased font-sans">
    
    <div class="absolute -top-32 left-1/2 -translate-x-1/2 w-96 h-96 bg-indigo-500/10 rounded-full blur-[100px] pointer-events-none"></div>

    <div class="sticky top-0 z-40 bg-slate-950/80 backdrop-blur-md border-b border-white/5 px-4 h-16 flex items-center gap-4">
      <button class="w-10 h-10 rounded-xl bg-slate-900/80 border border-white/10 flex items-center justify-center text-slate-400 hover:text-white hover:border-white/20 active:scale-95 transition-all" @click="goBack">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" />
        </svg>
      </button>
      <h1 class="text-sm font-bold tracking-widest text-slate-300 uppercase">Profil Mahasiswa</h1>
    </div>

    <div class="p-4 max-w-md mx-auto space-y-6 relative z-10">
      
      <div class="flex flex-col items-center pt-4 pb-2">
        <div class="relative group">
          <div class="absolute inset-0 bg-gradient-to-tr from-indigo-500 to-violet-500 rounded-full blur-md opacity-40 group-hover:opacity-60 transition-opacity"></div>
          
          <div class="avatar placeholder mb-4 relative z-10">
            <div class="bg-gradient-to-tr from-indigo-600 via-indigo-500 to-violet-500 text-white rounded-full w-24 h-24 flex items-center justify-center p-1 shadow-xl">
              <div class="bg-slate-900 w-full h-full rounded-full flex items-center justify-center border border-white/10">
                <span v-if="!loading" class="text-3xl font-black tracking-tight bg-clip-text text-transparent bg-gradient-to-r from-white to-slate-300">
                  {{ authStore.user?.name ? authStore.user.name.charAt(0).toUpperCase() : '?' }}
                </span>
                <span v-else class="loading loading-ring loading-md text-indigo-400"></span>
              </div>
            </div>
          </div>
        </div>

        <div v-if="loading" class="w-full flex flex-col items-center space-y-2 animate-pulse mt-2">
          <div class="h-5 bg-slate-800 rounded-md w-40"></div>
          <div class="h-4 bg-slate-800/60 rounded-md w-52"></div>
        </div>
        <div v-else class="text-center mt-2">
          <h2 class="text-xl font-extrabold tracking-tight text-white">{{ authStore.user?.name || 'Authorized User' }}</h2>
          <p class="text-xs text-indigo-400/80 tracking-wider font-semibold uppercase mt-1">{{ authStore.user?.email || '-' }}</p>
        </div>
      </div>

      <div class="bg-slate-900/60 backdrop-blur-xl border border-white/10 rounded-2xl shadow-xl overflow-hidden">
        
        <div v-if="loading" class="p-5 space-y-5 animate-pulse">
          <div v-for="i in 2" :key="i" class="flex items-center gap-4">
            <div class="w-10 h-10 bg-slate-800 rounded-xl"></div>
            <div class="flex-1 space-y-2">
              <div class="h-3 bg-slate-800 rounded w-16"></div>
              <div class="h-4 bg-slate-800 rounded w-36"></div>
            </div>
          </div>
        </div>

        <div v-else class="divide-y divide-white/5">
          <div class="flex items-center gap-4 p-4 hover:bg-white/[0.02] transition-colors group">
            <div class="w-10 h-10 bg-indigo-500/10 border border-indigo-500/20 rounded-xl flex items-center justify-center text-indigo-400 group-hover:scale-105 transition-transform">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
              </svg>
            </div>
            <div class="flex-1 min-w-0">
              <p class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Registered Email</p>
              <p class="text-sm font-semibold text-slate-200 truncate mt-0.5">{{ authStore.user?.email || '-' }}</p>
            </div>
          </div>

          <div class="flex items-center gap-4 p-4 hover:bg-white/[0.02] transition-colors group">
            <div class="w-10 h-10 bg-violet-500/10 border border-violet-500/20 rounded-xl flex items-center justify-center text-violet-400 group-hover:scale-105 transition-transform">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2" />
              </svg>
            </div>
            <div class="flex-1 min-w-0">
              <p class="text-[10px] font-bold uppercase tracking-widest text-slate-500">Nomor Induk Mahasiswa / NIM</p>
              <p class="text-sm font-mono font-bold text-slate-200 mt-0.5">{{ authStore.user?.employee_id || '-' }}</p>
            </div>
          </div>
        </div>
      </div>

      <button 
        class="w-full h-12 bg-rose-500/10 hover:bg-rose-500/20 border border-rose-500/20 hover:border-rose-500/30 text-rose-400 text-xs font-bold tracking-widest uppercase rounded-2xl shadow-sm active:scale-[0.99] transition-all flex items-center justify-center gap-2" 
        @click="handleLogout"
      >
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
        </svg>
        <span>Keluar</span>
      </button>

      <div class="pt-4 text-center">
        <p class="text-[10px] font-mono tracking-widest text-slate-600 uppercase">Universitas Perwira Purbalingga • v1.0.0</p>
      </div>
    </div>

    <BottomNavigation />
  </div>
</template>

<style scoped>
.pb-safe-bottom {
  padding-bottom: calc(4.5rem + env(safe-area-inset-bottom, 16px));
}
</style>