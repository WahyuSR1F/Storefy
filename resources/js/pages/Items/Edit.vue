<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem, type Category, type Item } from '@/types';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import InputError from '@/components/InputError.vue';
import { ref } from 'vue';

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Inventaris', href: '/items' },
    { title: 'Edit Barang', href: '#' },
];

const props = defineProps<{
    item: Item;
    categories: Category[];
}>();

const form = useForm({
    _method: 'put',
    name: props.item.name,
    category_id: props.item.category_id,
    quantity: props.item.quantity,
    condition: props.item.condition ?? '',
    location: props.item.location ?? '',
    description: props.item.description ?? '',
    photo: null as File | null,
});

const photoPreview = ref<string | null>(props.item.photo_path ? `/storage/${props.item.photo_path}` : null);
const photoInput = ref<HTMLInputElement | null>(null);

const handlePhotoChange = (e: Event) => {
    const file = (e.target as HTMLInputElement).files?.[0];
    if (file) {
        form.photo = file;
        photoPreview.value = URL.createObjectURL(file);
    }
};

const removePhoto = () => {
    form.photo = null;
    photoPreview.value = null;
    if (photoInput.value) {
        photoInput.value.value = '';
    }
};

const submit = () => {
    form.post(route('items.update', props.item.id), {
        forceFormData: true,
    });
};
</script>

<template>
    <Head :title="`Edit: ${item.name}`" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 p-4">
            <div class="max-w-2xl">
                <div class="mb-6">
                    <h1 class="text-2xl font-bold">Edit Barang</h1>
                    <p class="text-muted-foreground">Perbarui detail barang</p>
                </div>

                <Card>
                    <CardHeader>
                        <CardTitle>Form Edit Barang</CardTitle>
                        <CardDescription>Edit informasi barang "{{ item.name }}"</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <form @submit.prevent="submit" class="space-y-4">
                            <!-- Name -->
                            <div class="space-y-2">
                                <Label for="name">Nama Barang *</Label>
                                <Input
                                    id="name"
                                    v-model="form.name"
                                    type="text"
                                    required
                                />
                                <InputError :message="form.errors.name" />
                            </div>

                            <!-- Category -->
                            <div class="space-y-2">
                                <Label for="category">Kategori *</Label>
                                <select
                                    id="category"
                                    v-model="form.category_id"
                                    class="flex h-9 w-full rounded-md border border-input bg-transparent px-3 py-1 text-sm shadow-sm"
                                    required
                                >
                                    <option v-for="cat in categories" :key="cat.id" :value="cat.id">
                                        {{ cat.name }}
                                    </option>
                                </select>
                                <InputError :message="form.errors.category_id" />
                            </div>

                            <!-- Quantity -->
                            <div class="space-y-2">
                                <Label for="quantity">Jumlah *</Label>
                                <Input
                                    id="quantity"
                                    v-model.number="form.quantity"
                                    type="number"
                                    min="1"
                                    required
                                />
                                <InputError :message="form.errors.quantity" />
                            </div>

                            <!-- Condition -->
                            <div class="space-y-2">
                                <Label for="condition">Kondisi</Label>
                                <Input
                                    id="condition"
                                    v-model="form.condition"
                                    type="text"
                                    placeholder="Baik, Rusak Ringan, Rusak Berat"
                                />
                                <InputError :message="form.errors.condition" />
                            </div>

                            <!-- Location -->
                            <div class="space-y-2">
                                <Label for="location">Lokasi</Label>
                                <Input
                                    id="location"
                                    v-model="form.location"
                                    type="text"
                                    placeholder="Gudang, Ruang Tamu, dll."
                                />
                                <InputError :message="form.errors.location" />
                            </div>

                            <!-- Description -->
                            <div class="space-y-2">
                                <Label for="description">Deskripsi</Label>
                                <textarea
                                    id="description"
                                    v-model="form.description"
                                    class="flex min-h-[80px] w-full rounded-md border border-input bg-transparent px-3 py-2 text-sm shadow-sm"
                                ></textarea>
                                <InputError :message="form.errors.description" />
                            </div>

                            <!-- Photo -->
                            <div class="space-y-2">
                                <Label for="photo">Foto</Label>
                                <input
                                    ref="photoInput"
                                    id="photo"
                                    type="file"
                                    accept="image/jpeg,image/png,image/webp"
                                    class="flex w-full rounded-md border border-input bg-transparent px-3 py-2 text-sm shadow-sm"
                                    @change="handlePhotoChange"
                                />
                                <p class="text-xs text-muted-foreground">Kosongkan jika tidak ingin mengubah foto</p>
                                <InputError :message="form.errors.photo" />

                                <!-- Preview -->
                                <div v-if="photoPreview" class="relative inline-block">
                                    <img :src="photoPreview" alt="Preview" class="h-32 w-32 rounded-md object-cover" />
                                    <button
                                        type="button"
                                        class="absolute -right-2 -top-2 rounded-full bg-destructive p-1 text-destructive-foreground"
                                        @click="removePhoto"
                                    >
                                        ×
                                    </button>
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="flex gap-4 pt-4">
                                <Button type="submit" :disabled="form.processing">
                                    {{ form.processing ? 'Menyimpan...' : 'Simpan Perubahan' }}
                                </Button>
                                <Button type="button" variant="outline" as-child>
                                    <Link :href="route('items.index')">Batal</Link>
                                </Button>
                            </div>
                        </form>
                    </CardContent>
                </Card>
            </div>
        </div>
    </AppLayout>
</template>
