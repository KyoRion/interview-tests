<script setup lang="ts">
import {computed} from "vue";

const props = defineProps<{
  status: string
}>()

const color = computed(() => {
  switch (props.status) {
    case "todo":
      return "grey"
    case "in_progress":
      return "blue"
    case "done":
      return "green"
  }
})
</script>

<template>
<v-chip :color="color">
  {{ status }}
</v-chip>
</template>

<style scoped>

</style>