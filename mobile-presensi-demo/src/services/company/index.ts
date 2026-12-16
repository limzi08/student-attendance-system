import {httpClient} from '../http'
import type { CompanyResponse,  CompaniesResponse } from './type'


class CompanyService {
    // async getCompany(): Promise<CompanyResponse> {
    //     return httpClient.get<CompanyResponse>('/company')
    // }
    async getCompany(id: number): Promise<CompanyResponse> {
    return httpClient.get<CompanyResponse>(`/company/${id}`);
      }
    //tambahan
    async getUserCompanies(): Promise<CompaniesResponse> {
    return httpClient.get<CompaniesResponse>('/user/companies')
    }
  
}

export const companyService = new CompanyService()
export * from './type'