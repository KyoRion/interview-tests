# Assignment Answers: Team Task Manager

## 4.1 Performance & Security

### 1. Performance: Handling 1,000,000+ Tasks
To ensure the `GET /api/tasks` endpoint remains performant as the data grows, I would implement the following strategies:

*   **Database Indexing:** Ensure columns used in filtering (`status`, `assigned_to`, `due_date`) and sorting (`created_at`) have proper B-Tree indexes.
*   **Server-Side Pagination:** Never return all records. Use `paginate()` or `simplePaginate()` in Laravel to limit the working set (e.g., 15-50 records per page).
*   **Eager Loading:** Use Eloquent's `with('assignee')` to prevent the N+1 query problem when displaying task owners.
*   **Column Selection:** Only select needed columns (`id`, `title`, `status`, etc.) instead of `SELECT *` to reduce memory and I/O.
*   **Caching:** Implement a caching layer (Redis) for frequently accessed data or list results that don't change often.
*   **Database Search Optimization:** For the title search, use Full-Text search indexes (MySQL FT or Meilisearch/Algolia/ElasticSearch) instead of `LIKE '%search%'` which cannot use standard indexes efficiently.
*   **Computed/Aggregated Tables:** If the app needs many statistics (e.g., "count of done tasks per user"), maintain those counts in a separate table/cache updated on change.
*   **Vertical/Horizontal Scaling:** Move to a RDS/Cloud SQL for optimized hardware or implement read replicas once read load becomes the bottleneck.

### 2. Security: Securing Laravel API + Vue SPA
*   **Authentication (Sanctum):** Use Laravel Sanctum for secure, light-weight token-based authentication.
*   **SQL Injection:** Use Eloquent ORM or Query Builder with parameter binding (automatic in Laravel) to prevent raw SQL vulnerabilities.
*   **XSS (Cross-Site Scripting):** Vue 3 automatically escapes data in templates. On the backend, validate and sanitize user input. Use Content Security Policy (CSP) headers.
*   **CSRF (Cross-Site Request Forgery):** Enabled by default in Laravel Sanctum/Web. For pure API tokens, CSRF is less of a threat, but when using stateful cookies, Sanctum handles the CRSF handshake.
*   **Rate Limiting:** Implement Laravel's `RateLimiter` middleware on API routes to prevent Brute Force and DoS attacks.
*   **Role-Based Access Control (RBAC):** Use Laravel Policies and Gates to strictly authorize every action based on the user's role.
*   **HTTPS:** Ensure the production environment strictly uses SSL/TLS to encrypt data in transit.

## 4.2 TypeScript / Vue

### 1. Benefits of using TypeScript in a Vue 3 SPA
*   **Type Safety:** Catches bugs at compile-time (e.g., passing a string to a function expecting a number).
*   **Autocompletion & DX:** Better IDE support with IntelliSense for props, state, and API responses.
*   **Self-Documenting Code:** Interfaces and Types act as documentation for the data structures being passed around.
*   **Refactoring Confidence:** Easier to rename variables or change object shapes across the whole project without breaking things silently.

### 2. Vue 3 Template with Strongly Typed Props

* Regarding the question I used in this exercise, I would like to offer a different approach. This will give us more examples.
```vue
<script setup lang="ts">
interface TaskProps {
  id: number;
  title: string;
  status: 'todo' | 'in_progress' | 'done';
  dueDate?: string;
}

// Define props with types
const props = defineProps<TaskProps>();

// Define emits
const emit = defineEmits<{
  (e: 'updateStatus', id: number, newStatus: string): void
}>();
</script>

<template>
  <div class="task-card">
    <h3>{{ props.title }}</h3>
    <p>Status: {{ props.status }}</p>
    <button @click="emit('updateStatus', props.id, 'done')">
      Mark Done
    </button>
  </div>
</template>
```
