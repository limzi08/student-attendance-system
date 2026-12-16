<script setup lang="ts">
    import { useRouter, useRoute } from 'vue-router'

    const router = useRouter()
    const route = useRoute()

    const navItems = [
         {
            name: 'home',
            path: '/home',
            label: 'Beranda',
            icon: 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'
        },
        {
            name: 'report',
            path: '/report',
            label: 'Laporan',
            icon: 'M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'
        },
        {
            name: 'profile',
            path: '/profile',
            label: 'Profil',
            icon: 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z'
        }
    ]

    const isActive = (path: string) => route.path == path

    const navigateTo = (path: string) => {
        router.push(path)
    }
</script>

<template>
    <!-- FIX: Mengubah rounded-t-[2rem] menjadi rounded-t-4xl sesuai rekomendasi linter -->
    <div class="fixed bottom-0 left-0 right-0 bg-white/80 backdrop-blur-xl border-t border-slate-100 shadow-[0_-10px_40px_rgba(0,0,0,0.04)] rounded-t-4xl z-50">
        
        <!-- Navigation Bar Menu Wrapper -->
        <div class="flex justify-around items-center h-20 max-w-lg mx-auto px-4">
            <button 
                v-for="item in navItems"
                :key="item.name"
                class="flex flex-col items-center justify-center flex-1 py-1.5 relative group transition-all duration-300 ease-out active:scale-95 select-none"
                :class="isActive(item.path) ? 'text-indigo-600 scale-105 font-bold' : 'text-slate-400 font-medium hover:text-slate-600'"
                @click="navigateTo(item.path)"
            >
                <!-- Wrapper Icon dengan Efek Background Tint Dinamis -->
                <div 
                    class="p-2 rounded-2xl transition-all duration-300 mb-0.5"
                    :class="isActive(item.path) ? 'bg-indigo-50 text-indigo-600 shadow-inner' : 'text-slate-400 group-hover:bg-slate-50'"
                >
                    <!-- FIX: Mengganti class h-5.5 w-5.5 menjadi inline Tailwind arbitrary h-[22px] w-[22px] -->
                    <svg 
                        xmlns="http://www.w3.org/2000/svg" 
                        class="h-[22px] w-[22px] transition-transform duration-300" 
                        :class="isActive(item.path) ? 'scale-110' : ''"
                        :fill="isActive(item.path) ? 'currentColor' : 'none'" 
                        viewBox="0 0 24 24" 
                        stroke="currentColor" 
                        stroke-width="2.25"
                    >
                        <path stroke-linecap="round" stroke-linejoin="round" :d="item.icon" />
                    </svg>
                </div>
                
                <!-- Label Text -->
                <span class="text-[11px] tracking-wide transition-colors duration-300">{{ item.label }}</span>
                
                <!-- FIX: Mengubah bottom-[-2px] menjadi -bottom-0.5 sesuai rekomendasi linter -->
                <div 
                    v-if="isActive(item.path)" 
                    class="absolute -bottom-0.5 w-1.5 h-1.5 bg-indigo-600 rounded-full shadow-lg shadow-indigo-600/50 animate-dot-pop"
                ></div>
            </button>
        </div>
        
        <!-- Safe Area Spacer untuk iOS & Android Modern -->
        <div class="safe-area-spacer bg-transparent"></div>
    </div>
</template>

<style scoped>
    .safe-area-spacer {
        height: env(safe-area-inset-bottom, 16px);
    }

    /* Animasi Pop-up Lembut untuk Dot Indikator */
    @keyframes dotPop {
        0% {
            transform: scale(0);
            opacity: 0;
        }
        100% {
            transform: scale(1);
            opacity: 1;
        }
    }

    .animate-dot-pop {
        animation: dotPop 0.3s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
    }
</style>