<script module lang="ts">
    import { index as medicinesIndex } from '@/routes/medicines';

    export const layout = {
        breadcrumbs: [
            {
                title: 'Data Obat',
                href: medicinesIndex(),
            },
        ],
    };
</script>

<script lang="ts">
    import { Form, Link } from '@inertiajs/svelte';
    import Eye from '@lucide/svelte/icons/eye';
    import Pencil from '@lucide/svelte/icons/pencil';
    import Pill from '@lucide/svelte/icons/pill';
    import Plus from '@lucide/svelte/icons/plus';
    import Search from '@lucide/svelte/icons/search';
    import Trash2 from '@lucide/svelte/icons/trash-2';
    import MedicineController from '@/actions/App/Http/Controllers/MedicineController';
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
    import { show as medicinesShow } from '@/routes/medicines';
    import type { Category, Medicine } from '@/types';

    let {
        medicines = [],
        categories = [],
    }: {
        medicines: Medicine[];
        categories: Category[];
    } = $props();

    let searchQuery = $state('');
    let selectedCategoryFilter = $state('');
    let isCreateOpen = $state(false);
    let editingMedicine = $state<Medicine | null>(null);
    let deletingMedicine = $state<Medicine | null>(null);

    const filteredMedicines = $derived(
        medicines.filter((med) => {
            const matchesCategory =
                !selectedCategoryFilter ||
                med.category_uuid === selectedCategoryFilter;

            const query = searchQuery.toLowerCase().trim();
            const matchesQuery =
                !query ||
                med.name.toLowerCase().includes(query) ||
                (med.description &&
                    med.description.toLowerCase().includes(query)) ||
                (med.category &&
                    med.category.name.toLowerCase().includes(query));

            return matchesCategory && matchesQuery;
        }),
    );
</script>

<AppHead title="Data Obat" />

<div class="flex flex-col gap-6 p-4 sm:p-6">
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <Heading
            title="Data Obat"
            description="Kelola daftar obat, spesifikasi, dan relasi kategori obat apotek"
        />
        <Button
            onclick={() => {
                isCreateOpen = true;
            }}
            class="flex items-center gap-2 self-start sm:self-auto"
        >
            <Plus class="size-4" />
            <span>Tambah Obat</span>
        </Button>
    </div>

    <!-- Filters & Search -->
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex flex-1 flex-col gap-3 sm:flex-row sm:items-center sm:max-w-xl">
            <div class="relative flex-1">
                <Search class="absolute top-1/2 left-3 size-4 -translate-y-1/2 text-muted-foreground" />
                <Input
                    bind:value={searchQuery}
                    type="search"
                    placeholder="Cari obat atau kategori..."
                    class="pl-9"
                />
            </div>
            <select
                bind:value={selectedCategoryFilter}
                class="flex h-9 w-full sm:w-56 rounded-md border border-input bg-background px-3 py-1 text-sm shadow-xs transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2"
            >
                <option value="">Semua Kategori</option>
                {#each categories as category (category.uuid)}
                    <option value={category.uuid}>{category.name}</option>
                {/each}
            </select>
        </div>
        <div class="text-sm text-muted-foreground">
            Total Obat: <span class="font-medium text-foreground">{filteredMedicines.length}</span>
        </div>
    </div>

    <!-- Table Card -->
    <div class="overflow-hidden rounded-xl border border-border bg-card shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-border bg-muted/40 text-xs font-medium text-muted-foreground uppercase">
                    <tr>
                        <th class="px-4 py-3.5 sm:px-6">Nama Obat</th>
                        <th class="px-4 py-3.5 sm:px-6">Kategori</th>
                        <th class="px-4 py-3.5 sm:px-6">Deskripsi / Indikasi</th>
                        <th class="px-4 py-3.5 sm:px-6">UUID</th>
                        <th class="px-4 py-3.5 text-right sm:px-6">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    {#if filteredMedicines.length === 0}
                        <tr>
                            <td colspan="5" class="px-4 py-10 text-center text-muted-foreground">
                                <Pill class="mx-auto mb-2 size-8 opacity-40" />
                                <p class="font-medium">Tidak ada data obat ditemukan</p>
                                <p class="text-xs">
                                    {searchQuery || selectedCategoryFilter ? 'Coba sesuaikan filter atau kata kunci Anda.' : 'Klik "Tambah Obat" untuk menambahkan data obat baru.'}
                                </p>
                            </td>
                        </tr>
                    {:else}
                        {#each filteredMedicines as medicine (medicine.uuid)}
                            <tr class="hover:bg-muted/30 transition-colors">
                                <td class="px-4 py-3.5 font-medium text-foreground sm:px-6">
                                    <Link
                                        href={toUrl(medicinesShow(medicine.uuid))}
                                        class="flex items-center gap-2.5 hover:underline"
                                    >
                                        <div class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-emerald-500/10 text-emerald-600 dark:text-emerald-400">
                                            <Pill class="size-4" />
                                        </div>
                                        <span>{medicine.name}</span>
                                    </Link>
                                </td>
                                <td class="px-4 py-3.5 sm:px-6">
                                    <Badge variant="outline" class="font-normal">
                                        {medicine.category?.name ?? '-'}
                                    </Badge>
                                </td>
                                <td class="max-w-xs truncate px-4 py-3.5 text-muted-foreground sm:px-6">
                                    {medicine.description || '-'}
                                </td>
                                <td class="px-4 py-3.5 font-mono text-xs text-muted-foreground sm:px-6">
                                    <span class="truncate block max-w-[120px]" title={medicine.uuid}>
                                        {medicine.uuid}
                                    </span>
                                </td>
                                <td class="px-4 py-3.5 text-right sm:px-6">
                                    <div class="flex items-center justify-end gap-2">
                                        <Link href={toUrl(medicinesShow(medicine.uuid))}>
                                            <Button
                                                variant="ghost"
                                                size="sm"
                                                class="size-8 p-0"
                                                title="Detail Obat"
                                            >
                                                <Eye class="size-4" />
                                                <span class="sr-only">Detail</span>
                                            </Button>
                                        </Link>
                                        <Button
                                            variant="ghost"
                                            size="sm"
                                            onclick={() => {
                                                editingMedicine = medicine;
                                            }}
                                            class="size-8 p-0"
                                            title="Edit Obat"
                                        >
                                            <Pencil class="size-4" />
                                            <span class="sr-only">Edit</span>
                                        </Button>
                                        <Button
                                            variant="ghost"
                                            size="sm"
                                            onclick={() => {
                                                deletingMedicine = medicine;
                                            }}
                                            class="size-8 p-0 text-destructive hover:bg-destructive/10 hover:text-destructive"
                                            title="Hapus Obat"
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

<!-- Modal Tambah Obat -->
<Dialog bind:open={isCreateOpen}>
    <DialogContent class="sm:max-w-md">
        <DialogTitle>Tambah Obat Baru</DialogTitle>
        <DialogDescription>
            Masukkan informasi obat baru beserta kategori terkait.
        </DialogDescription>
        <Form
            {...MedicineController.store.form()}
            options={{ preserveScroll: true }}
            onSuccess={() => {
                isCreateOpen = false;
            }}
            resetOnSuccess
            class="space-y-4"
        >
            {#snippet children({ errors, processing })}
                <div class="grid gap-2">
                    <Label for="create-category">Kategori Obat</Label>
                    <select
                        id="create-category"
                        name="category_uuid"
                        required
                        class="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-xs transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2"
                    >
                        <option value="" disabled selected>Pilih Kategori...</option>
                        {#each categories as category (category.uuid)}
                            <option value={category.uuid}>{category.name}</option>
                        {/each}
                    </select>
                    <InputError message={errors.category_uuid} />
                </div>

                <div class="grid gap-2">
                    <Label for="create-medicine-name">Nama Obat</Label>
                    <Input
                        id="create-medicine-name"
                        name="name"
                        placeholder="Misal: Paracetamol 500mg"
                        required
                    />
                    <InputError message={errors.name} />
                </div>

                <div class="grid gap-2">
                    <Label for="create-medicine-description">Deskripsi / Indikasi (Opsional)</Label>
                    <textarea
                        id="create-medicine-description"
                        name="description"
                        rows="3"
                        class="flex min-h-[80px] w-full rounded-md border border-input bg-background px-3 py-2 text-sm shadow-xs transition-colors placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50"
                        placeholder="Kegunaan, aturan pakai singkat, atau catatan..."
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
                        {processing ? 'Menyimpan...' : 'Simpan Obat'}
                    </Button>
                </DialogFooter>
            {/snippet}
        </Form>
    </DialogContent>
</Dialog>

<!-- Modal Edit Obat -->
<Dialog
    open={editingMedicine !== null}
    onOpenChange={(open) => {
        if (!open) editingMedicine = null;
    }}
>
    <DialogContent class="sm:max-w-md">
        <DialogTitle>Edit Data Obat</DialogTitle>
        <DialogDescription>
            Perbarui data obat atau ubah kategori obat.
        </DialogDescription>
        {#if editingMedicine}
            <Form
                {...MedicineController.update.form(editingMedicine.uuid)}
                options={{ preserveScroll: true }}
                onSuccess={() => {
                    editingMedicine = null;
                }}
                class="space-y-4"
            >
                {#snippet children({ errors, processing })}
                    <div class="grid gap-2">
                        <Label for="edit-category">Kategori Obat</Label>
                        <select
                            id="edit-category"
                            name="category_uuid"
                            value={editingMedicine?.category_uuid}
                            required
                            class="flex h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm shadow-xs transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2"
                        >
                            {#each categories as category (category.uuid)}
                                <option value={category.uuid}>{category.name}</option>
                            {/each}
                        </select>
                        <InputError message={errors.category_uuid} />
                    </div>

                    <div class="grid gap-2">
                        <Label for="edit-medicine-name">Nama Obat</Label>
                        <Input
                            id="edit-medicine-name"
                            name="name"
                            value={editingMedicine?.name}
                            required
                        />
                        <InputError message={errors.name} />
                    </div>

                    <div class="grid gap-2">
                        <Label for="edit-medicine-description">Deskripsi / Indikasi</Label>
                        <textarea
                            id="edit-medicine-description"
                            name="description"
                            rows="3"
                            class="flex min-h-[80px] w-full rounded-md border border-input bg-background px-3 py-2 text-sm shadow-xs transition-colors placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50"
                        >{editingMedicine?.description ?? ''}</textarea>
                        <InputError message={errors.description} />
                    </div>

                    <DialogFooter class="gap-2 sm:gap-0">
                        <Button
                            type="button"
                            variant="outline"
                            onclick={() => {
                                editingMedicine = null;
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

<!-- Modal Konfirmasi Hapus Obat -->
<Dialog
    open={deletingMedicine !== null}
    onOpenChange={(open) => {
        if (!open) deletingMedicine = null;
    }}
>
    <DialogContent class="sm:max-w-md">
        {#if deletingMedicine}
            <Form
                {...MedicineController.destroy.form(deletingMedicine.uuid)}
                options={{ preserveScroll: true }}
                onSuccess={() => {
                    deletingMedicine = null;
                }}
                class="space-y-4"
            >
                {#snippet children({ processing })}
                    <DialogTitle>Hapus Obat</DialogTitle>
                    <DialogDescription>
                        Apakah Anda yakin ingin menghapus data obat
                        <strong class="text-foreground">{deletingMedicine?.name}</strong>?
                        Tindakan ini tidak dapat dibatalkan.
                    </DialogDescription>
                    <DialogFooter class="gap-2 sm:gap-0">
                        <Button
                            type="button"
                            variant="outline"
                            onclick={() => {
                                deletingMedicine = null;
                            }}
                        >
                            Batal
                        </Button>
                        <Button
                            type="submit"
                            variant="destructive"
                            disabled={processing}
                        >
                            {processing ? 'Menghapus...' : 'Hapus Obat'}
                        </Button>
                    </DialogFooter>
                {/snippet}
            </Form>
        {/if}
    </DialogContent>
</Dialog>
