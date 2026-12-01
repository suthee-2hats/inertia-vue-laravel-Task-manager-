
<script setup lang="ts">
import { useForm } from '@inertiajs/vue3'

interface Task {
    id: number
    title: string
    description: string | null
    status: 'todo' | 'in_progress' | 'on_hold' | 'completed'
    priority: 'low' | 'medium' | 'high'
    start_date: string | null
    due_date: string | null
}

const props = defineProps<{
    task?: Task
}>()

const emit = defineEmits<{
    cancel: []
}>()

const formId = props.task ? `task-${props.task.id}` : 'new-task'

const form = useForm({
    title: props.task?.title ?? '',
    description: props.task?.description ?? '',
    status: props.task?.status ?? 'todo',
    priority: props.task?.priority ?? 'medium',
    start_date: props.task?.start_date ?? '',
    due_date: props.task?.due_date ?? '',
})

function submit() {
    if (props.task) {
        form.put(`/tasks/${props.task.id}`, {
            onSuccess: () => emit('cancel'),
        })
    } else {
        form.post('/tasks', {
            onSuccess: () => form.reset(),
        })
    }
}
</script>

<template>
    <form class="flex flex-col gap-5" @submit.prevent="submit">

        <!-- Task title -->
        <div class="flex flex-col gap-2">
            <label :for="`${formId}-title`" class="text-sm font-medium">
                Task title
            </label>

            <input
                :id="`${formId}-title`"
                v-model="form.title"
                type="text"
                maxlength="255"
                required
                :aria-invalid="!!form.errors.title"
                :aria-describedby="form.errors.title ? `${formId}-title-error` : undefined"
                class="w-full rounded-lg border border-input bg-background px-4 py-3 text-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
            />

            <p
                v-if="form.errors.title"
                :id="`${formId}-title-error`"
                class="text-sm text-destructive"
            >
                {{ form.errors.title }}
            </p>
        </div>

        <!-- Description -->
        <div class="flex flex-col gap-2">
            <label :for="`${formId}-description`" class="text-sm font-medium">
                Description (Optional)
            </label>

            <textarea
                :id="`${formId}-description`"
                v-model="form.description"
                rows="3"
                :aria-invalid="!!form.errors.description"
                :aria-describedby="form.errors.description ? `${formId}-description-error` : undefined"
                class="w-full resize-y rounded-lg border border-input bg-background px-4 py-3 text-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
            ></textarea>

            <p
                v-if="form.errors.description"
                :id="`${formId}-description-error`"
                class="text-sm text-destructive"
            >
                {{ form.errors.description }}
            </p>
        </div>

        <!-- Status and Priority -->
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

            <div class="flex flex-col gap-2">
                <label :for="`${formId}-status`" class="text-sm font-medium">
                    Status
                </label>

                <select
                    :id="`${formId}-status`"
                    v-model="form.status"
                    required
                    :aria-invalid="!!form.errors.status"
                    :aria-describedby="form.errors.status ? `${formId}-status-error` : undefined"
                    class="w-full rounded-lg border border-input bg-background px-4 py-3 text-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                >
                    <option value="todo">To Do</option>
                    <option value="in_progress">In Progress</option>
                    <option value="on_hold">On Hold</option>
                    <option value="completed">Completed</option>
                </select>

                <p
                    v-if="form.errors.status"
                    :id="`${formId}-status-error`"
                    class="text-sm text-destructive"
                >
                    {{ form.errors.status }}
                </p>
            </div>

            <div class="flex flex-col gap-2">
                <label :for="`${formId}-priority`" class="text-sm font-medium">
                    Priority
                </label>

                <select
                    :id="`${formId}-priority`"
                    v-model="form.priority"
                    required
                    :aria-invalid="!!form.errors.priority"
                    :aria-describedby="form.errors.priority ? `${formId}-priority-error` : undefined"
                    class="w-full rounded-lg border border-input bg-background px-4 py-3 text-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                >
                    <option value="low">Low</option>
                    <option value="medium">Medium</option>
                    <option value="high">High</option>
                </select>

                <p
                    v-if="form.errors.priority"
                    :id="`${formId}-priority-error`"
                    class="text-sm text-destructive"
                >
                    {{ form.errors.priority }}
                </p>
            </div>
        </div>

        <!-- Dates -->
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

            <div class="flex flex-col gap-2">
                <label :for="`${formId}-start-date`" class="text-sm font-medium">
                    Start date (Optional)
                </label>

                <input
                    :id="`${formId}-start-date`"
                    v-model="form.start_date"
                    type="date"
                    :aria-invalid="!!form.errors.start_date"
                    :aria-describedby="form.errors.start_date ? `${formId}-start-date-error` : undefined"
                    class="w-full rounded-lg border border-input bg-background px-4 py-3 text-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                />

                <p
                    v-if="form.errors.start_date"
                    :id="`${formId}-start-date-error`"
                    class="text-sm text-destructive"
                >
                    {{ form.errors.start_date }}
                </p>
            </div>

            <div class="flex flex-col gap-2">
                <label :for="`${formId}-due-date`" class="text-sm font-medium">
                    Due date (Optional)
                </label>

                <input
                    :id="`${formId}-due-date`"
                    v-model="form.due_date"
                    type="date"
                    :min="form.start_date || undefined"
                    :aria-invalid="!!form.errors.due_date"
                    :aria-describedby="form.errors.due_date ? `${formId}-due-date-error` : undefined"
                    class="w-full rounded-lg border border-input bg-background px-4 py-3 text-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                />

                <p
                    v-if="form.errors.due_date"
                    :id="`${formId}-due-date-error`"
                    class="text-sm text-destructive"
                >
                    {{ form.errors.due_date }}
                </p>
            </div>
        </div>

        <!-- Actions -->
        <div class="flex justify-end gap-3">
            <button
                type="button"
                class="rounded-lg border border-border px-5 py-3 text-sm font-medium focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                @click="emit('cancel')"
            >
                Cancel
            </button>

            <button
                type="submit"
                :disabled="form.processing"
                class="rounded-lg bg-primary px-6 py-3 text-sm font-semibold text-primary-foreground disabled:opacity-60"
            >
                {{ form.processing ? 'Saving...' : props.task ? 'Update Task' : 'Add Task' }}
            </button>
        </div>
    </form>
</template>
