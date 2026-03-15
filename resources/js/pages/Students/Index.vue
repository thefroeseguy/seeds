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
        title: 'Students',
        href: '/students',
    },
];
</script>

<template>
    <Head title="Students" />
    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="p-4">
            <Link :href="route('students.create')">
                <Button>Add New Student</Button>
            </Link>
        </div>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 p-4">
            <Card v-for="student in props.students" :key="student.id" class="py-6 rounded-xl border border-white justify-between">
                <div>
                    <CardHeader>
                        <CardTitle class="text-center text-xl">{{ student.name }}</CardTitle>
                    </CardHeader>
                    <CardContent>
                        <p class="mb-2">Bucket: {{ student.bucket }}</p>
                        <p class="mb-2">Bio: {{ student.bio }}</p>
                        <p v-if="student.phone">Phone: {{ student.phone }}</p>
                    </CardContent>
                </div>
                <CardFooter class="flex justify-center">
                    <Button>View Student</Button>
                </CardFooter>
            </Card>
        </div>
    </AppLayout>
</template>


