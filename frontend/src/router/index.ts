import { createRouter, createWebHistory } from 'vue-router'
import LoginPage from "@/pages/LoginPage.vue";
import TasksPage from "@/pages/TasksPage.vue";
import {useAuthStore} from "@/stores/auth.store.ts";

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    {
      path: "/",
      redirect: "/login"
    },
    {
      path: "/login",
      component: LoginPage
    },
    {
      path: "/tasks",
      component: TasksPage,
      meta: { requiresAuth: true }
    }
  ],
})

router.beforeEach((to) => {
  const auth = useAuthStore()

  if (to.meta.requiresAuth && !auth.token) {
    return "/login"
  }
})

export default router
