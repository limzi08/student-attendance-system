/**
 * Attendance Service
 * Handles attendance-related API calls
 */

import { httpClient } from '../http'
import type {
  TodayAttendanceResponse,
  AttendanceHistoryResponse,
  CheckInOutRequest,
  CheckInOutResponse,
} from './types'

class AttendanceService {
  /**
   * Get today's attendance for current user
   * @param companyId - Optional company ID to filter by
   */
  async getToday(companyId?: number): Promise<TodayAttendanceResponse> {
    const params = companyId ? `?company_id=${companyId}` : ''
    return httpClient.get<TodayAttendanceResponse>(`/attendance/today${params}`)
  }
  
  /**
   * Get attendance history with pagination
   * @param page - Page number
   * @param month - Month to filter
   * @param year - Year to filter
   * @param companyId - Optional company ID to filter by
   */
  async getHistory(page: number = 1, month?: number, year?: number, companyId?: number): Promise<AttendanceHistoryResponse> {
    const params = new URLSearchParams()
    if(page) params.append('page', page.toString())
    if(month) params.append('month', month.toString())
    if(year) params.append('year', year.toString())
    if(companyId) params.append('company_id', companyId.toString())

      return httpClient.get<AttendanceHistoryResponse>(`/attendance/history?${params.toString()}`)
   // const queryString = params.toString() 
   // return httpClient.get<AttendanceHistoryResponse>(`/attendance/history${queryString ? `?${queryString}` : ''}`)
  }

  /**
   * Check in attendance
   * @param data - Check in data with optional company_id
   */
  async checkIn(data: CheckInOutRequest & { company_id?: number }): Promise<CheckInOutResponse> {
    const formData = new FormData()
    if (data.company_id) {
      formData.append('company_id', data.company_id.toString())
    }
    if (typeof data.latitude === 'number') {
      formData.append('latitude', data.latitude.toString())
    }
    if (typeof data.longitude === 'number') {
      formData.append('longitude', data.longitude.toString())
    }
    if (data.photo) {
      const photoBlob = httpClient.base64ToBlob(data.photo)
      formData.append('photo', photoBlob, 'selfie.jpg')
    } 
    return httpClient.postFormData<CheckInOutResponse>('/attendance/check-in', formData)
  }
  
  /**
   * Check out attendance
   * @param data - Check out data with optional company_id
   */
  async checkOut(data: CheckInOutRequest & { company_id?: number }): Promise<CheckInOutResponse> {
    const formData = new FormData()
    if (data.company_id) {
      formData.append('company_id', data.company_id.toString())
    }
    if (typeof data.latitude === 'number') {
      formData.append('latitude', data.latitude.toString())
    }
    if (typeof data.longitude === 'number') {
      formData.append('longitude', data.longitude.toString())
    }
    if (data.photo) {
      const photoBlob = httpClient.base64ToBlob(data.photo)
      formData.append('photo', photoBlob, 'selfie.jpg')
    }
    return httpClient.postFormData<CheckInOutResponse>('/attendance/check-out', formData)
  }
}

export const attendanceService = new AttendanceService()

// Re-export types for convenience
export * from './types'