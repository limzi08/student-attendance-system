<script setup lang="ts">
import { onMounted, ref } from "vue";
import { useRouter } from "vue-router";
import { useAuthStore } from "../stores/auth";

const router = useRouter();
const isVisible = ref(true);
const authStore = useAuthStore();

onMounted(async () => {
  if (authStore.token) {
    await authStore.initAuth();
  }
  setTimeout(() => {
    isVisible.value = false;
    setTimeout(() => {
      if (authStore.isAuthenticated) {
        router.push("/home");
      } else {
        router.push("/login");
      }
    }, 300);
  }, 2000);
});
</script>

<template>
  <div
    class="min-h-screen bg-slate-950 flex flex-col items-center justify-between p-6 transition-all duration-500 ease-in-out relative overflow-hidden select-none"
    :class="{ 'opacity-0 scale-105 filter blur-sm': !isVisible }"
  >
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-sm sm:max-w-lg aspect-square bg-indigo-500/10 rounded-full blur-[80px] sm:blur-[120px] pointer-events-none z-0"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-2/3 max-w-xs aspect-square bg-violet-500/5 rounded-full blur-[60px] sm:blur-[80px] pointer-events-none z-0"></div>

    <div></div>

    <div class="flex flex-col items-center relative z-10 text-center w-full max-w-xs sm:max-w-md px-2 animate-fade-in-up">
      
      <div class="w-20 h-20 rounded-3xl flex items-center justify-center shadow-xl shadow-indigo-600/30 mb-6 border border-white/10 relative overflow-hidden">
  <img 
    src="https://upload.wikimedia.org/wikipedia/id/b/bb/Universitas_Perwira_Purbalingga_logo.png" 
    alt="Logo Universitas Perwira Purbalingga"
    class="w-full h-full object-cover"
  />
</div>

      <h1 class="text-3xl sm:text-4xl font-black tracking-tight text-white bg-clip-text bg-gradient-to-r from-white via-slate-100 to-slate-400">
        FacePresence
      </h1>
      
      <div class="flex items-center justify-center gap-2 mt-3 w-full">
        <span class="h-px flex-1 max-w-[16px] bg-slate-800"></span>
        <p class="text-[10px] sm:text-xs uppercase tracking-widest font-bold text-slate-400 whitespace-nowrap">
          Universitas Perwira Purbalingga
        </p>
        <span class="h-px flex-1 max-w-[16px] bg-slate-800"></span>
      </div>
    </div>

    <div class="w-full flex justify-center pb-8 relative z-10">
      <div class="flex items-center gap-2.5 bg-slate-900/60 backdrop-blur-md px-4 py-2 rounded-full border border-white/5 shadow-lg">
        <span class="loading loading-ring loading-xs text-indigo-400"></span>
        <span class="text-[9px] sm:text-[10px] font-mono tracking-widest text-slate-400 uppercase">Mengamankan koneksi...</span>
      </div>
    </div>

  </div>
</template>

<style scoped>
.animate-fade-in-up {
  animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}

@keyframes fadeInUp {
  0% {
    opacity: 0;
    transform: translateY(20px);
  }
  100% {
    opacity: 1;
    transform: translateY(0);
  }
}
</style>