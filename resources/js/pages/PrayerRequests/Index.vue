<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import { Card, CardHeader, CardTitle, CardDescription, CardContent, CardFooter } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Textarea } from '@/components/ui/textarea';
import { Checkbox } from '@/components/ui/checkbox';
import { Badge } from '@/components/ui/badge';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';

// The data passed from our PrayerRequestController
defineProps({
    prayerRequests: Array,
});

// Inertia's form helper handles the state and submission
const form = useForm({
    content: '',
    visibility: 'small_group',
    is_anonymous: false,
});

const submitPrayer = () => {
    form.post(route('prayers.store'), {
        preserveScroll: true,
        onSuccess: () => form.reset('content'), // Only clear the text, keep their privacy settings
    });
};

// Helper to format the date nicely
const formatDate = (dateString: string) => {
    return new Date(dateString).toLocaleDateString('en-US', {
        month: 'short', day: 'numeric', year: 'numeric'
    });
};
</script>

<template>
    <Head title="Prayer Requests" />

    <AppLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Prayer Wall
            </h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

                    <div class="md:col-span-1">
                        <Card class="sticky top-6">
                            <CardHeader>
                                <CardTitle>Share a Request</CardTitle>
                                <CardDescription>How can we pray for you this week?</CardDescription>
                            </CardHeader>

                            <form @submit.prevent="submitPrayer">
                                <CardContent class="space-y-4">

                                    <div>
                                        <Textarea
                                            v-model="form.content"
                                            placeholder="I'm praying for..."
                                            rows="4"
                                            class="resize-none"
                                        />
                                        <div v-if="form.errors.content" class="text-sm text-red-500 mt-1">
                                            {{ form.errors.content }}
                                        </div>
                                    </div>

                                    <div>
                                        <label class="text-sm font-medium mb-1 block">Who can see this?</label>
                                        <Select v-model="form.visibility">
                                            <SelectTrigger>
                                                <SelectValue placeholder="Select visibility" />
                                            </SelectTrigger>
                                            <SelectContent>
                                                <SelectItem value="small_group">My Small Group</SelectItem>
                                                <SelectItem value="leaders">Leaders Only</SelectItem>
                                                <SelectItem value="youth_group">Entire Youth Group</SelectItem>
                                            </SelectContent>
                                        </Select>
                                        <div v-if="form.errors.visibility" class="text-sm text-red-500 mt-1">
                                            {{ form.errors.visibility }}
                                        </div>
                                    </div>

                                    <div class="flex items-center space-x-2 pt-2">
                                        <Checkbox
                                            id="anonymous"
                                            :checked="form.is_anonymous"
                                            @update:checked="(val) => form.is_anonymous = val"
                                        />
                                        <label for="anonymous" class="text-sm font-medium leading-none cursor-pointer">
                                            Post anonymously
                                        </label>
                                    </div>

                                </CardContent>

                                <CardFooter>
                                    <Button type="submit" class="w-full" :disabled="form.processing">
                                        {{ form.processing ? 'Posting...' : 'Post Prayer Request' }}
                                    </Button>
                                </CardFooter>
                            </form>
                        </Card>
                    </div>

                    <div class="md:col-span-2 space-y-6">

                        <div v-if="prayerRequests.length === 0" class="text-center py-12 text-gray-500">
                            No prayer requests yet. Be the first to share!
                        </div>

                        <Card v-for="request in prayerRequests" :key="request.id">
                            <CardHeader class="pb-2">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <CardTitle class="text-md font-bold">
                                            {{ request.is_anonymous ? 'Anonymous' : request.user?.first_name + ' ' + request.user?.last_name }}
                                        </CardTitle>
                                        <CardDescription class="text-xs mt-1">
                                            {{ formatDate(request.created_at) }}
                                            <span v-if="request.small_group" class="ml-2 px-2 py-0.5 bg-gray-100 rounded-full">
                                                {{ request.small_group.name }}
                                            </span>
                                        </CardDescription>
                                    </div>

                                    <Badge variant="outline" class="text-xs uppercase">
                                        {{ request.visibility.replace('_', ' ') }}
                                    </Badge>
                                </div>
                            </CardHeader>

                            <CardContent>
                                <p class="text-gray-800 whitespace-pre-wrap">{{ request.content }}</p>
                            </CardContent>
                        </Card>

                    </div>

                </div>
            </div>
        </div>
    </AppLayout>
</template>
