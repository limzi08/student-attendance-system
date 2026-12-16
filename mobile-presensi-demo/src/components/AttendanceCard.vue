<script setup lang="ts">
    interface Attendance {
        id: number;
        company_id: number;
        attendance_date: string;
        check_in_time: string | null;
        check_out_time: string | null;
        status: string;
        is_late: boolean;
        company_name?: string;
    }

    defineProps<{
        attendance: Attendance;
    }>();

    const formatDate = (dateString: string): string => {
        if (!dateString) return '--:--'

        try {
            const date = new Date(dateString)
            return date.toLocaleDateString('id-ID', {
                day: 'numeric',
                month: 'short',
                year: 'numeric'
            })
        } catch {
            return dateString
        }
    }

    const formatTime = (timeString: string | null): string => {
        if (!timeString) return '--:--'
        
        try {
            const date = new Date(timeString)
            const hours = date.getHours().toString().padStart(2, '0')
            const minutes = date.getMinutes().toString().padStart(2, '0')
            return `${hours}:${minutes}`
        } catch {
            const timeMatch = timeString.match(/(\d{2}):(\d{2}):\d{2}/)
            if (timeMatch) {
                return `${timeMatch[1]}:${timeMatch[2]}`
            }
            return '--:--'
        }
    }

    // Pembaruan Label Status agar mendukung kondisi Tidak Hadir (Absent)
    const getStatusLabel = (status: string) => {
        if (status === 'late') return 'Terlambat'
        if (status === 'on_time') return 'Tepat Waktu'
        if (status === 'absent') return 'Tidak Hadir'
        return status
    }

    // Mengubah DaisyUI badge ke Custom Tailwind Premium Soft Badge Colors
    const getStatusClass = (status: string) => {
        if (status === 'late') return 'bg-amber-50 text-amber-700 border-amber-200/70'
        if (status === 'on_time') return 'bg-emerald-50 text-emerald-700 border-emerald-200/70'
        if (status === 'absent') return 'bg-rose-50 text-rose-700 border-rose-200/70'
        return 'bg-slate-50 text-slate-600 border-slate-200'
    }
</script>

<template>
    <div class="bg-white rounded-2xl p-4 border border-slate-100 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all duration-300 group">
        
        <div class="flex justify-between items-start gap-3 mb-3">
            <div class="flex items-center gap-2.5 min-w-0">
                <div class="w-8 h-8 rounded-xl bg-indigo-50 flex items-center justify-center text-indigo-600 shrink-0 group-hover:bg-gradient-to-br group-hover:from-indigo-600 group-hover:to-violet-600 group-hover:text-white transition-all duration-300">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                </div>
                <span class="font-bold text-slate-800 text-sm tracking-tight truncate">
                    {{ attendance.company_name || 'Mata Kuliah Tidak Diketahui' }}
                </span>
            </div>
            
            <span 
                class="text-[10px] font-bold px-2.5 py-1 rounded-full border shadow-sm shrink-0 uppercase tracking-wider" 
                :class="getStatusClass(attendance.status)"
            >
                {{ getStatusLabel(attendance.status) }}
            </span>
        </div>

        <div class="grid grid-cols-2 gap-2 pt-3 border-t border-dashed border-slate-100 text-xs font-medium">
            
            <div class="flex items-center gap-1.5 text-slate-500">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <span class="text-slate-700 font-semibold tracking-wide">{{ formatDate(attendance.attendance_date) }}</span>
            </div>
            
            <div class="flex items-center justify-end gap-3 text-[11px] font-mono font-semibold">
                <div class="flex items-center gap-1 bg-slate-50 px-1.5 py-0.5 rounded-md border border-slate-100">
                    <span class="text-emerald-500 font-bold">↓</span>
                    <span class="text-slate-600">{{ formatTime(attendance.check_in_time) }}</span>
                </div>
                <div class="flex items-center gap-1 bg-slate-50 px-1.5 py-0.5 rounded-md border border-slate-100">
                    <span class="text-fuchsia-500 font-bold">↑</span>
                    <span class="text-slate-600">{{ formatTime(attendance.check_out_time) }}</span>
                </div>
            </div>
            
        </div>
    </div>
</template>