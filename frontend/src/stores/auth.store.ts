import {defineStore} from "pinia";
import api from "@/api/axios"

export const useAuthStore = defineStore("auth", {
    state: () => ({
        user: JSON.parse(localStorage.getItem("user") || "null"),
        token: localStorage.getItem("token")
    }),

    actions: {
        async login(email: string, password: string) {
            await api.get("/sanctum/csrf-cookie")

            const res = await api.post('/api/login', {
                email,
                password
            })

            this.token = res.data.token
            this.user = res.data.user

            localStorage.setItem("token", res.data.token)
            localStorage.setItem("user", JSON.stringify(res.data.user))
        },

        logout() {
            this.token = null
            this.user = null

            localStorage.removeItem("token")
        }
    }
})