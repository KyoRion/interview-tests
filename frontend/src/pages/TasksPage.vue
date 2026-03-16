<script setup lang="ts">
import {ref, computed} from "vue"
import api from "@/api/axios"
import AppLayout from "@/layouts/AppLayout.vue";
import {onMounted} from "vue";
import type { Task } from "@/types/task"
import TaskStatusChip from "@/components/tasks/TaskStatusChip.vue";
import TaskForm from "@/components/tasks/TaskForm.vue";

const tasks = ref<Task[]>([])
const loading = ref(false)

const search = ref("")
const statusFilter = ref("")

//Task Form
const taskForm = ref<InstanceType<typeof TaskForm> | null>(null)

const deleteDialog = ref(false)
const selectedTask = ref<Task | null>(null)

const openCreate = () => {
  taskForm.value?.open()
}

const openEdit = (task: Task) => {
  taskForm.value?.open(task)
}

const confirmDelete = (task: Task) => {
  selectedTask.value = task
  deleteDialog.value = true
}


const headers = [
  { title: "Title", key: "title" },
  { title: "Assign", key: "assignee" },
  { title: "Status", key: "status" },
  { title: "Due date", key: "due_date" },
  { title: "Actions", key: "actions", sortable: false }
]

const loadTasks = async () => {
  loading.value = true

  const res = await api.get("/api/tasks")

  tasks.value = res.data.data

  loading.value = false
}

const deleteTask = async () => {
  if (!selectedTask.value) return

  await api.delete(`/api/tasks/${selectedTask.value.id}`)

  deleteDialog.value = false
  selectedTask.value = null

  await loadTasks()
}

onMounted(loadTasks)

//Filter
const filteredTasks = computed(() => {
  return tasks.value.filter(task => {

    const matchSearch =
        task.title.toLowerCase().includes(search.value.toLowerCase())

    const matchStatus =
        !statusFilter.value || task.status === statusFilter.value

    return matchSearch && matchStatus
  })
})
</script>

<template>
  <AppLayout>

    <v-container>
      <!-- Page header -->
      <v-card elevation="2" rounded="lg">
        <v-toolbar flat density="comfortable">

          <v-toolbar-title class="text-h6 font-weight-medium">
            Tasks
          </v-toolbar-title>

          <v-spacer />

          <v-text-field
              v-model="search"
              placeholder="Search"
              prepend-inner-icon="mdi-magnify"
              variant="outlined"
              density="compact"
              hide-details
              style="max-width: 220px"
              class="mr-2"
          />

          <v-select
              v-model="statusFilter"
              :items="['todo','in_progress','done']"
              placeholder="Status"
              variant="outlined"
              density="compact"
              hide-details
              clearable
              style="max-width: 180px"
              class="mr-2"
          />

          <v-btn
              color="primary"
              prepend-icon="mdi-plus"
              class="mr-2"
              @click="openCreate"
          >
            New Task
          </v-btn>

          <v-btn
              color="primary"
              size="small"
              prepend-icon="mdi-refresh"
              variant="tonal"
              @click="loadTasks"
          >
            Refresh
          </v-btn>
        </v-toolbar>

        <v-divider />

        <!-- Table -->
        <v-data-table
            :headers="headers"
            :items="filteredTasks"
            :loading="loading"
            class="elevation-0"
            height="500"
            fixed-header
        >

          <template #item.status="{ item }">
            <TaskStatusChip :status="item.status" />
          </template>

          <template #item.assignee="{ item }">
            {{ item.assignee?.name ?? "—" }}
          </template>

          <template #item.due_date="{ item }">
          <span v-if="item.due_date">
            {{ new Date(item.due_date).toLocaleDateString() }}
          </span>
            <span v-else class="text-grey">
            —
          </span>
          </template>

          <template #item.actions="{ item }">

            <v-btn
                icon="mdi-pencil"
                size="small"
                variant="text"
                @click="openEdit(item)"
            />

            <v-btn
                icon="mdi-delete"
                size="small"
                variant="text"
                color="error"
                @click="confirmDelete(item)"
            />

          </template>

          <template #no-data>
            <v-alert type="info" variant="tonal">
              No tasks found
            </v-alert>
          </template>

        </v-data-table>

      </v-card>

    </v-container>

    <TaskForm
        ref="taskForm"
        @saved="loadTasks"
    />

    <v-dialog v-model="deleteDialog" width="400">
      <v-card>

        <v-card-title class="text-h6">
          Delete Task
        </v-card-title>

        <v-card-text>
          Are you sure you want to delete
          <strong>{{ selectedTask?.title }}</strong>?
        </v-card-text>

        <v-card-actions>
          <v-spacer />

          <v-btn variant="text" @click="deleteDialog = false">
            Cancel
          </v-btn>

          <v-btn color="error" @click="deleteTask">
            Delete
          </v-btn>

        </v-card-actions>

      </v-card>
    </v-dialog>
  </AppLayout>
</template>

<style scoped>

</style>