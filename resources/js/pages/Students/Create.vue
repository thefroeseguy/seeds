<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head, Link } from '@inertiajs/vue3';
import { Student } from '@/types/students';
import {
    Card,
    CardContent,
    CardFooter,
    CardHeader,
    CardTitle,
} from '@/components/ui/card'
import { Button } from '@/components/ui/button';
import { route } from 'ziggy-js';


const props = defineProps<{
    students: Array<Student>,
}>()

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Create New Student',
        href: '/students/create',
    },
];
</script>

<template>
    <Head title="Create New Student" />
    <AppLayout :breadcrumbs="breadcrumbs">

    </AppLayout>
</template>


