import axios from "axios"
import Cookies from "js-cookie"
import { useAuthStore } from "@/stores/auth.store"

const api = axios.create({
    baseURL: import.meta.env.VITE_API_BASE_URL || "http://localhost:8000",
    headers: {
        "Content-Type": "application/json",
        Accept: "application/json",
    },
    withCredentials: true,
})

api.interceptors.request.use((config) => {

    const authStore = useAuthStore()
    const token = authStore.token || localStorage.getItem("token")
    const xsrf = Cookies.get("XSRF-TOKEN")

    if (config.headers) {
        if (token) {
            config.headers.Authorization = `Bearer ${token}`
        }

        if (xsrf) {
            config.headers["X-XSRF-TOKEN"] = xsrf
        }
    }

    return config
})

export default api