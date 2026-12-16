import { httpClient,API_ORIGIN } from "../http"
import type { UserProfilephotoResponse } from "./type"

class UserService{
    async getProfilePhoto(): Promise<UserProfilephotoResponse> {
        const response = await httpClient.get<UserProfilephotoResponse>("/user/profile-photo");
        const photoUrl = response.data.profile_photo_url
        if (photoUrl && !/^https?:\/\//.test(photoUrl)) {
            response.data.profile_photo_url = new URL(photoUrl, API_ORIGIN).toString()
        }
        return response
    }
}
export const userService = new UserService()
export * from "./type"