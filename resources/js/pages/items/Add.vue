<script setup lang="ts">
import Button from '@/components/ui/button/Button.vue';
import { Head, useForm } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import Label from '@/components/ui/label/Label.vue';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Add Items',
        href: '/items/add',
    },
];

const form = useForm({
    name: '',
    'Number of items': '',
    unit: 'Number',
});

const handleSubmit = () => {
    form.post('/items');
};

</script>

<template>
    <Head title="Add Items" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="p-4">
            <form @submit.prevent="handleSubmit">
                <div class="mb-4">
                    <Label>Item Name</Label>
                    <input type="text" v-model="form.name" class="w-48 border rounded px-2 py-1" />
                </div>
                <div class="mb-4">
                    <Label>Quantity</Label>
                    <input type="number" v-model="form['Number of items']" class="w-32 border rounded px-2 py-1" />
                </div>
                <div class="mb-4">
                    <Label>Unit</Label>
                    <select v-model="form.unit" class="w-32 border rounded px-2 py-1">
                        <option value="Number">Number</option>
                        <option value="Kg">Kg</option>
                        <option value="m">m</option>
                        <option value="cm">cm</option>
                    </select>
                </div>
                <Button type="submit" :disabled="form.processing">Add Item</Button>
            </form>
        </div>
    </AppLayout>
</template>
