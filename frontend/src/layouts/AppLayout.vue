<script setup lang="ts">
import {useAuthStore} from "@/stores/auth.store.ts";

const auth = useAuthStore()
const logout = () => {
  auth.logout()
  location.href = "/login"
}
</script>

<template>
  <v-app>

    <v-app-bar elevation="2" color="primary" dark>
      <v-app-bar-title class="font-weight-bold">
        Team Task Manager
      </v-app-bar-title>

      <div v-if="auth.user" class="d-flex align-center ga-3">

        <v-avatar size="32" color="white">
          <span class="text-primary font-weight-bold">
            {{ auth.user.name.charAt(0) }}
          </span>
        </v-avatar>

        <div class="text-body-2">
          <div class="font-weight-medium">
            {{ auth.user.name }}
          </div>
          <div class="text-caption opacity-70">
            {{ auth.user.role }}
          </div>
        </div>

        <v-btn
            variant="text"
            icon="mdi-logout"
            @click="logout"
        />
      </div>

    </v-app-bar>

    <v-main class="bg-grey-lighten-4">
      <v-container fluid class="py-6">
        <v-row justify="center">
          <v-col cols="12" lg="10">
            <slot />
          </v-col>
        </v-row>
      </v-container>
    </v-main>

  </v-app>
</template>

<style scoped>

</style>