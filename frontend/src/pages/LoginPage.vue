<script setup lang="ts">
import { ref } from "vue";
import { useAuthStore } from "@/stores/auth.store.ts";
import { useRouter } from "vue-router";

const email = ref("")
const password = ref("")
const showPassword = ref(false)
const error = ref("")
const loading = ref(false)

const auth = useAuthStore()
const router = useRouter()

const login = async () => {
  error.value = ""
  loading.value = true

  try {
    await auth.login(email.value, password.value)
    await router.push("/tasks")
  } catch (e:any) {
    error.value = e.response?.data?.message ?? "Login failed"
  }

  loading.value = false
}
</script>

<template>
  <v-container class="fill-height d-flex justify-center align-center">

    <v-card width="420" elevation="8" rounded="lg">

      <v-card-title class="text-h5 text-center pt-6">
        Team Task Manager
      </v-card-title>

      <v-card-subtitle class="text-center mb-2">
        Login to your account
      </v-card-subtitle>

      <v-card-text class="pt-2">

        <v-alert
            v-if="error"
            type="error"
            variant="tonal"
            density="compact"
            class="mb-3"
        >
          {{ error }}
        </v-alert>

        <v-text-field
            v-model="email"
            label="Email"
            prepend-inner-icon="mdi-email"
            variant="outlined"
            type="email"
            density="comfortable"
        />

        <v-text-field
            v-model="password"
            label="Password"
            :type="showPassword ? 'text' : 'password'"
            prepend-inner-icon="mdi-lock"
            :append-inner-icon="showPassword ? 'mdi-eye-off' : 'mdi-eye'"
            @click:append-inner="showPassword = !showPassword"
            variant="outlined"
            density="comfortable"
        />

      </v-card-text>

      <v-card-actions class="pa-4">
        <v-btn
            block
            color="primary"
            :loading="loading"
            @click="login"
        >
          Login
        </v-btn>
      </v-card-actions>

    </v-card>

  </v-container>
</template>

<style scoped>
</style>