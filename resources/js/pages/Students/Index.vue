<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/vue3';
import { Student } from '@/types/students';

const props = defineProps<{
    students: Array<Student>,
}>()

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Students',
        href: '/students',
    },
];
</script>

<template>
    <Head title="Students" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <p v-for="student in props.students" :key="student.id">{{ student.name }}</p>

    </AppLayout>
</template>


