<script module lang="ts">
    import { index as categoriesIndex } from '@/routes/categories';

    export const layout = {
        breadcrumbs: [
            {
                title: 'Kategori Obat',
                href: categoriesIndex(),
            },
        ],
    };
</script>

<script lang="ts">
    import { Form, Link } from '@inertiajs/svelte';
    import Eye from '@lucide/svelte/icons/eye';
    import Folders from '@lucide/svelte/icons/folders';
    import Pencil from '@lucide/svelte/icons/pencil';
    import Plus from '@lucide/svelte/icons/plus';
    import Search from '@lucide/svelte/icons/search';
    import Trash2 from '@lucide/svelte/icons/trash-2';
    import CategoryController from '@/actions/App/Http/Controllers/CategoryController';
    import AppHead from '@/components/AppHead.svelte';
    import Heading from '@/components/Heading.svelte';
    import InputError from '@/components/InputError.svelte';
    import { Badge } from '@/components/ui/badge';
    import { Button } from '@/components/ui/button';
    import {
        Dialog,
        DialogContent,
        DialogDescription,
        DialogFooter,
        DialogTitle,
    } from '@/components/ui/dialog';
    import { Input } from '@/components/ui/input';
    import { Label } from '@/components/ui/label';
    import { toUrl } from '@/lib/utils';
    import { show as categoriesShow } from '@/routes/categories';
    import type { Category } from '@/types';

    let {
        categories = [],
    }: {
        categories: Category[];
    } = $props();

    let searchQuery = $state('');
    let isCreateOpen = $state(false);
    let editingCategory = $state<Category | null>(null);
    let deletingCategory = $state<Category | null>(null);

    const filteredCategories = $derived(
        categories.filter((cat) => {
            const query = searchQuery.toLowerCase().trim();
            if (!query) {
                return true;
            }

            return (
                cat.name.toLowerCase().includes(query) ||
                (cat.description &&
                    cat.description.toLowerCase().includes(query))
            );
        }),
    );
</script>

<AppHead title="Kategori Obat" />

<div class="flex flex-col gap-6 p-4 sm:p-6">
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <Heading
            title="Kategori Obat"
            description="Kelola kategori untuk klasifikasi obat-obatan di apotek"
        />
        <Button
            onclick={() => {
                isCreateOpen = true;
            }}
            class="flex items-center gap-2 self-start sm:self-auto"
        >
            <Plus class="size-4" />
            <span>Tambah Kategori</span>
        </Button>
    </div>

    <!-- Search & Summary Stats -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div class="relative max-w-sm flex-1">
            <Search class="absolute top-1/2 left-3 size-4 -translate-y-1/2 text-muted-foreground" />
            <Input
                bind:value={searchQuery}
                type="search"
                placeholder="Cari kategori atau deskripsi..."
                class="pl-9"
            />
        </div>
        <div class="text-sm text-muted-foreground">
            Total Kategori: <span class="font-medium text-foreground">{filteredCategories.length}</span>
        </div>
    </div>

    <!-- Table Card -->
    <div class="overflow-hidden rounded-xl border border-border bg-card shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-border bg-muted/40 text-xs font-medium text-muted-foreground uppercase">
                    <tr>
                        <th class="px-4 py-3.5 sm:px-6">Nama Kategori</th>
                        <th class="px-4 py-3.5 sm:px-6">Deskripsi</th>
                        <th class="px-4 py-3.5 sm:px-6">Jumlah Obat</th>
                        <th class="px-4 py-3.5 sm:px-6">UUID</th>
                        <th class="px-4 py-3.5 text-right sm:px-6">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    {#if filteredCategories.length === 0}
                        <tr>
                            <td colspan="5" class="px-4 py-10 text-center text-muted-foreground">
                                <Folders class="mx-auto mb-2 size-8 opacity-40" />
                                <p class="font-medium">Tidak ada kategori ditemukan</p>
                                <p class="text-xs">
                                    {searchQuery ? 'Coba ubah kata kunci pencarian Anda.' : 'Klik "Tambah Kategori" untuk menambahkan kategori pertama.'}
                                </p>
                            </td>
                        </tr>
                    {:else}
                        {#each filteredCategories as category (category.uuid)}
                            <tr class="hover:bg-muted/30 transition-colors">
                                <td class="px-4 py-3.5 font-medium text-foreground sm:px-6">
                                    <Link
                                        href={toUrl(categoriesShow(category.uuid))}
                                        class="flex items-center gap-2.5 hover:underline"
                                    >
                                        <div class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-primary/10 text-primary">
                                            <Folders class="size-4" />
                                        </div>
                                        <span>{category.name}</span>
                                    </Link>
                                </td>
                                <td class="max-w-xs truncate px-4 py-3.5 text-muted-foreground sm:px-6">
                                    {category.description || '-'}
                                </td>
                                <td class="px-4 py-3.5 sm:px-6">
                                    <Badge variant="secondary">
                                        {category.medicines_count ?? 0} Obat
                                    </Badge>
                                </td>
                                <td class="px-4 py-3.5 font-mono text-xs text-muted-foreground sm:px-6">
                                    <span class="truncate block max-w-[120px]" title={category.uuid}>
                                        {category.uuid}
                                    </span>
                                </td>
                                <td class="px-4 py-3.5 text-right sm:px-6">
                                    <div class="flex items-center justify-end gap-2">
                                        <Link href={toUrl(categoriesShow(category.uuid))}>
                                            <Button
                                                variant="ghost"
                                                size="sm"
                                                class="size-8 p-0"
                                                title="Detail Kategori"
                                            >
                                                <Eye class="size-4" />
                                                <span class="sr-only">Detail</span>
                                            </Button>
                                        </Link>
                                        <Button
                                            variant="ghost"
                                            size="sm"
                                            onclick={() => {
                                                editingCategory = category;
                                            }}
                                            class="size-8 p-0"
                                            title="Edit Kategori"
                                        >
                                            <Pencil class="size-4" />
                                            <span class="sr-only">Edit</span>
                                        </Button>
                                        <Button
                                            variant="ghost"
                                            size="sm"
                                            onclick={() => {
                                                deletingCategory = category;
                                            }}
                                            class="size-8 p-0 text-destructive hover:bg-destructive/10 hover:text-destructive"
                                            title="Hapus Kategori"
                                        >
                                            <Trash2 class="size-4" />
                                            <span class="sr-only">Hapus</span>
                                        </Button>
                                    </div>
                                </td>
                            </tr>
                        {/each}
                    {/if}
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Kategori -->
<Dialog bind:open={isCreateOpen}>
    <DialogContent class="sm:max-w-md">
        <DialogTitle>Tambah Kategori Baru</DialogTitle>
        <DialogDescription>
            Masukkan nama dan deskripsi kategori obat yang ingin ditambahkan.
        </DialogDescription>
        <Form
            {...CategoryController.store.form()}
            options={{ preserveScroll: true }}
            onSuccess={() => {
                isCreateOpen = false;
            }}
            resetOnSuccess
            class="space-y-4"
        >
            {#snippet children({ errors, processing })}
                <div class="grid gap-2">
                    <Label for="create-name">Nama Kategori</Label>
                    <Input
                        id="create-name"
                        name="name"
                        placeholder="Misal: Antibiotik, Analgesik"
                        required
                    />
                    <InputError message={errors.name} />
                </div>

                <div class="grid gap-2">
                    <Label for="create-description">Deskripsi (Opsional)</Label>
                    <textarea
                        id="create-description"
                        name="description"
                        rows="3"
                        class="flex min-h-[80px] w-full rounded-md border border-input bg-background px-3 py-2 text-sm shadow-xs transition-colors placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50"
                        placeholder="Penjelasan fungsi atau indikasi umum kategori..."
                    ></textarea>
                    <InputError message={errors.description} />
                </div>

                <DialogFooter class="gap-2 sm:gap-0">
                    <Button
                        type="button"
                        variant="outline"
                        onclick={() => {
                            isCreateOpen = false;
                        }}
                    >
                        Batal
                    </Button>
                    <Button type="submit" disabled={processing}>
                        {processing ? 'Menyimpan...' : 'Simpan Kategori'}
                    </Button>
                </DialogFooter>
            {/snippet}
        </Form>
    </DialogContent>
</Dialog>

<!-- Modal Edit Kategori -->
<Dialog
    open={editingCategory !== null}
    onOpenChange={(open) => {
        if (!open) editingCategory = null;
    }}
>
    <DialogContent class="sm:max-w-md">
        <DialogTitle>Edit Kategori</DialogTitle>
        <DialogDescription>
            Perbarui nama atau deskripsi kategori obat.
        </DialogDescription>
        {#if editingCategory}
            <Form
                {...CategoryController.update.form(editingCategory.uuid)}
                options={{ preserveScroll: true }}
                onSuccess={() => {
                    editingCategory = null;
                }}
                class="space-y-4"
            >
                {#snippet children({ errors, processing })}
                    <div class="grid gap-2">
                        <Label for="edit-name">Nama Kategori</Label>
                        <Input
                            id="edit-name"
                            name="name"
                            value={editingCategory?.name}
                            required
                        />
                        <InputError message={errors.name} />
                    </div>

                    <div class="grid gap-2">
                        <Label for="edit-description">Deskripsi</Label>
                        <textarea
                            id="edit-description"
                            name="description"
                            rows="3"
                            class="flex min-h-[80px] w-full rounded-md border border-input bg-background px-3 py-2 text-sm shadow-xs transition-colors placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50"
                        >{editingCategory?.description ?? ''}</textarea>
                        <InputError message={errors.description} />
                    </div>

                    <DialogFooter class="gap-2 sm:gap-0">
                        <Button
                            type="button"
                            variant="outline"
                            onclick={() => {
                                editingCategory = null;
                            }}
                        >
                            Batal
                        </Button>
                        <Button type="submit" disabled={processing}>
                            {processing ? 'Menyimpan...' : 'Simpan Perubahan'}
                        </Button>
                    </DialogFooter>
                {/snippet}
            </Form>
        {/if}
    </DialogContent>
</Dialog>

<!-- Modal Konfirmasi Hapus Kategori -->
<Dialog
    open={deletingCategory !== null}
    onOpenChange={(open) => {
        if (!open) deletingCategory = null;
    }}
>
    <DialogContent class="sm:max-w-md">
        {#if deletingCategory}
            <Form
                {...CategoryController.destroy.form(deletingCategory.uuid)}
                options={{ preserveScroll: true }}
                onSuccess={() => {
                    deletingCategory = null;
                }}
                class="space-y-4"
            >
                {#snippet children({ processing })}
                    <DialogTitle>Hapus Kategori</DialogTitle>
                    <DialogDescription>
                        Apakah Anda yakin ingin menghapus kategori
                        <strong class="text-foreground">{deletingCategory?.name}</strong>?
                        Semua data obat di bawah kategori ini juga akan terhapus. Tindakan ini tidak dapat dibatalkan.
                    </DialogDescription>
                    <DialogFooter class="gap-2 sm:gap-0">
                        <Button
                            type="button"
                            variant="outline"
                            onclick={() => {
                                deletingCategory = null;
                            }}
                        >
                            Batal
                        </Button>
                        <Button
                            type="submit"
                            variant="destructive"
                            disabled={processing}
                        >
                            {processing ? 'Menghapus...' : 'Hapus Kategori'}
                        </Button>
                    </DialogFooter>
                {/snippet}
            </Form>
        {/if}
    </DialogContent>
</Dialog>
