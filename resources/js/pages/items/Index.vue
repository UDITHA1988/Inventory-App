<script setup lang="ts">
import Button from '@/components/ui/button/Button.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';

interface Item {
    id: number;
    name: string;
    'Number of items': number;
    unit: string;
    created_at: string;
}

interface HistoryItem {
    id: number;
    item_id?: number;
    action: string;
    name?: string;
    quantity?: number;
    created_at: string;
}

interface Props {
    items: Item[];
    histories: HistoryItem[];
    search?: string;
}

const props = defineProps<Props>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Items',
        href: '/items',
    },
];

const searchForm = useForm({ search: props.search || '' });

const handleSearch = () => {
    searchForm.get('/items', { preserveState: true });
};

const deleteForm = useForm();

const handleDelete = (id: number) => {
    if (!confirm('Are you sure you want to delete this item?')) return;

    deleteForm.delete(`/items/${id}`, {
        preserveState: true,
    });
};
</script>

<template>
    <Head title="Items" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="p-4">
            <div class="flex gap-4 items-center">
                <Link href="/items/add"><Button>Add Items</Button></Link>

                <form @submit.prevent="handleSearch" class="flex items-center gap-2">
                    <input v-model="searchForm.search" placeholder="Search items..." class="border rounded px-2 py-1" />
                    <Button type="submit">Search</Button>
                </form>
            </div>

            <div class="mt-8">
                <table class="min-w-full border-collapse border border-gray-300">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="border border-gray-300 px-4 py-2 text-left">Name</th>
                            <th class="border border-gray-300 px-4 py-2 text-left">Quantity</th>
                            <th class="border border-gray-300 px-4 py-2 text-left">Unit</th>
                            <th class="border border-gray-300 px-4 py-2 text-left">Created At</th>
                            <th class="border border-gray-300 px-4 py-2 text-left">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-if="props.items.length === 0">
                            <td colspan="5" class="border border-gray-300 px-4 py-2 text-center">No items found</td>
                        </tr>
                        <tr v-for="item in props.items" :key="item.id" class="hover:bg-gray-50">
                            <td class="border border-gray-300 px-4 py-2">{{ item.name }}</td>
                            <td class="border border-gray-300 px-4 py-2">{{ item['Number of items'] }}</td>
                            <td class="border border-gray-300 px-4 py-2">{{ item.unit }}</td>
                            <td class="border border-gray-300 px-4 py-2">{{ new Date(item.created_at).toLocaleString() }}</td>
                            <td class="border border-gray-300 px-4 py-2">
                                <button @click="handleDelete(item.id)" class="text-red-600">Remove</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="mt-8">
                <h3 class="font-semibold mb-2">History (recent)</h3>
                <div class="bg-white border rounded">
                    <ul>
                        <li v-for="h in props.histories" :key="h.id" class="border-b px-4 py-2">
                            <span class="font-medium">{{ h.action }}</span>
                            <span class="ml-2">{{ h.name ?? '—' }}</span>
                            <span class="text-sm text-gray-500 ml-2">({{ h.quantity ?? '—' }})</span>
                            <span class="text-sm text-gray-400 float-right">{{ new Date(h.created_at).toLocaleString() }}</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
