<script setup lang="ts">
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'

const router = useRouter()
const authStore = useAuthStore()

const email = ref('')
const password = ref('')
const showPassword = ref(false)
const localError = ref<string | null>(null)
const loading = ref(false)

const handleLogin = async () => {
  localError.value = null

  if (!email.value || !password.value) {
    localError.value = 'Email dan password harus diisi.'
    return
  }

  loading.value = true
  const result = await authStore.login(email.value, password.value)
  if (result.success) {
    loading.value = false
    router.push('/home')
  } else {
    loading.value = false
    localError.value = result.message || 'Gagal login. Silakan coba lagi.'
  }
}
</script>

<template>
  <div class="min-h-screen bg-slate-950 flex items-center justify-center p-4 relative overflow-hidden select-none antialiased font-sans">
    
    <div class="absolute -top-40 -left-40 w-96 h-96 bg-indigo-500/10 rounded-full blur-[120px] pointer-events-none"></div>
    <div class="absolute -bottom-40 -right-40 w-96 h-96 bg-violet-500/10 rounded-full blur-[120px] pointer-events-none"></div>

    <div class="w-full max-w-md bg-slate-900/60 backdrop-blur-xl border border-white/10 rounded-3xl shadow-2xl overflow-hidden transition-all duration-300 relative z-10">
      <div class="p-8 sm:p-10">
        
        <div class="flex flex-col items-center mb-8">
          <div class="w-20 h-20 rounded-3xl flex items-center justify-center shadow-xl shadow-indigo-600/30 mb-6 border border-white/10 relative overflow-hidden">
            <img 
              src="https://upload.wikimedia.org/wikipedia/id/b/bb/Universitas_Perwira_Purbalingga_logo.png" 
              alt="Logo Universitas Perwira Purbalingga"
              class="w-full h-full object-cover"
            />
          </div>
          <h2 class="text-2xl font-black tracking-tight text-white uppercase">FacePresence</h2>
          <p class="text-xs text-slate-400 tracking-wider font-medium uppercase mt-1">Universitas Perwira Purbalingga</p>
        </div>

        <form @submit.prevent="handleLogin" class="space-y-5">
          
          <div class="flex flex-col gap-2">
            <label class="text-xs font-bold uppercase tracking-widest text-slate-400">Email</label>
            <div class="relative flex items-center">
              <span class="absolute left-4 text-slate-500">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.206" />
                </svg>
              </span>
              <input
                v-model="email"
                type="email"
                placeholder="nama@mahasiswa.com"
                class="w-full h-12 pl-12 pr-4 bg-slate-950/50 border border-white/10 rounded-2xl text-sm font-medium text-white placeholder-slate-600 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all"
                required
              />
            </div>
          </div>

          <div class="flex flex-col gap-2">
            <label class="text-xs font-bold uppercase tracking-widest text-slate-400">Kata Sandi</label>
            <div class="relative flex items-center">
              <span class="absolute left-4 text-slate-500">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
              </span>
              <input
                v-model="password"
                :type="showPassword ? 'text' : 'password'"
                placeholder="Masukkan kata sandi"
                class="w-full h-12 pl-12 pr-12 bg-slate-950/50 border border-white/10 rounded-2xl text-sm font-medium text-white placeholder-slate-600 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all"
                required
              />
              <button 
                type="button" 
                class="absolute right-4 text-slate-500 hover:text-slate-300 transition-colors focus:outline-none" 
                @click="showPassword = !showPassword"
              >
                <svg v-if="showPassword" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                  <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg>
                <svg v-else xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                </svg>
              </button>
            </div>
          </div>

          <Transition name="fade-bounce">
            <div v-if="localError" class="bg-rose-500/10 border border-rose-500/20 text-rose-400 p-4 rounded-2xl flex items-start gap-3">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
              </svg>
              <span class="text-xs font-semibold leading-relaxed">{{ localError }}</span>
            </div>
          </Transition>
          
          <div class="pt-2">
            <button 
              type="submit" 
              class="w-full h-13 bg-gradient-to-r from-indigo-600 to-violet-600 text-white font-bold text-sm tracking-wide rounded-2xl shadow-lg shadow-indigo-600/20 hover:opacity-95 active:scale-[0.98] disabled:opacity-50 disabled:pointer-events-none transition-all flex items-center justify-center gap-2" 
              :disabled="loading"
            >
              <span v-if="loading" class="loading loading-ring loading-md text-white"></span>
              <span>{{ loading ? 'Mengautentikasi Akun...' : 'Masuk' }}</span>
            </button>
          </div>
        </form>

      </div>
    </div>

    <div class="absolute bottom-6 left-0 right-0 text-center z-10 pointer-events-none">
      <p class="text-[10px] font-mono tracking-widest text-slate-600 uppercase">UNPERBA</p>
    </div>
  </div>
</template>

<style scoped>
/* Micro Interaction Animation for Error Box Feedback */
.fade-bounce-enter-active {
  animation: bounceIn 0.35s cubic-bezier(0.175, 0.885, 0.32, 1.275);
}
.fade-bounce-leave-active {
  transition: all 0.2s ease-in;
}
.fade-bounce-leave-to {
  opacity: 0;
  transform: scale(0.95);
}

@keyframes bounceIn {
  0% { opacity: 0; transform: translateY(10px) scale(0.98); }
  70% { transform: translateY(-2px) scale(1.01); }
  100% { opacity: 1; transform: translateY(0) scale(1); }
}
</style>