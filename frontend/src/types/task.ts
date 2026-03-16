export type TaskStatus =
    | "todo"
    | "in_progress"
    | "done"

export interface Task {
    id: number
    title: string
    description?: string
    status: TaskStatus
    assigned_to: number
    due_date?: string
}