<script setup lang="ts">
import { ref, onMounted } from "vue"
import api from "@/api/axios"

const props = defineProps({
  task: Object
})

const emit = defineEmits(["saved"])

const dialog = ref(false)

const form = ref({
  title: "",
  description: "",
  status: "todo",
  assigned_to: null,
  due_date: null
})

const users = ref([])

const loading = ref(false)

const open = (task = null) => {
  dialog.value = true

  if (task) {
    form.value = { ...task }
  } else {
    form.value = {
      id: null,
      title: "",
      description: "",
      status: "todo",
      assigned_to: null,
      due_date: null
    }
  }
}

defineExpose({ open })

const loadUsers = async () => {
  const res = await api.get("/api/users")
  users.value = res.data.users
}

onMounted(loadUsers)

const save = async () => {
  loading.value = true

  if (form.value.id) {
    await api.put(`/api/tasks/${form.value.id}`, form.value)
  } else {
    await api.post("/api/tasks", form.value)
  }

  loading.value = false
  dialog.value = false

  emit("saved")
}
</script>

<template>
  <v-dialog v-model="dialog" width="500">
    <v-card>

      <v-card-title class="text-h6">
        {{ form.id ? "Edit Task" : "Create Task" }}
      </v-card-title>

      <v-card-text>

        <v-text-field
            v-model="form.title"
            label="Title"
            required
        />

        <v-textarea
            v-model="form.description"
            label="Description"
        />

        <v-select
            v-model="form.status"
            :items="['todo','in_progress','done']"
            label="Status"
        />

        <v-select
            v-model="form.assigned_to"
            :items="users"
            item-title="name"
            item-value="id"
            label="Assignee"
        />

        <v-text-field
            v-model="form.due_date"
            label="Due Date"
            type="date"
        />

      </v-card-text>

      <v-card-actions>
        <v-spacer />

        <v-btn
            variant="text"
            @click="dialog = false"
        >
          Cancel
        </v-btn>

        <v-btn
            color="primary"
            :loading="loading"
            @click="save"
        >
          Save
        </v-btn>

      </v-card-actions>

    </v-card>
  </v-dialog>
</template>