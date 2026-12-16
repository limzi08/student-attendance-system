export interface Company {
  id: number
  name: string
  address: string
  latitude: string
  longitude: string
  radius: number // in meters
  work_start_time: string // e.g., "09:00"
  work_end_time: string  // e.g., "17:00"
  require_liveness: boolean
  require_geolocation: boolean
  require_face_recognition: boolean
  created_at: string
  updated_at: string 
}

export interface CompanyResponse {
    success: boolean
    message: string
    data: Company
}
//tambahan
export interface CompaniesResponse {
  success: boolean
  data: Company[]
  message: string
}