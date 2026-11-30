<script module lang="ts">
    import { index as categoriesIndex } from '@/routes/categories';

    export const layout = {
        breadcrumbs: [
            {
                title: 'Kategori Obat',
                href: categoriesIndex(),
            },
            {
                title: 'Detail Kategori',
                href: '#',
            },
        ],
    };
</script>

<script lang="ts">
    import { Link } from '@inertiajs/svelte';
    import ArrowLeft from '@lucide/svelte/icons/arrow-left';
    import Calendar from '@lucide/svelte/icons/calendar';
    import Eye from '@lucide/svelte/icons/eye';
    import Folders from '@lucide/svelte/icons/folders';
    import Pill from '@lucide/svelte/icons/pill';
    import AppHead from '@/components/AppHead.svelte';
    import Heading from '@/components/Heading.svelte';
    import { Badge } from '@/components/ui/badge';
    import { Button } from '@/components/ui/button';
    import {
        Card,
        CardContent,
        CardDescription,
        CardHeader,
        CardTitle,
    } from '@/components/ui/card';
    import { toUrl } from '@/lib/utils';
    import { show as medicinesShow } from '@/routes/medicines';
    import type { Category } from '@/types';

    let {
        category,
    }: {
        category: Category;
    } = $props();

    const medicines = $derived(category.medicines ?? []);

    function formatDate(dateString: string): string {
        return new Date(dateString).toLocaleDateString('id-ID', {
            day: 'numeric',
            month: 'long',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
        });
    }
</script>

<AppHead title={`Detail Kategori - ${category.name}`} />

<div class="flex flex-col gap-6 p-4 sm:p-6">
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <Heading
            title={category.name}
            description="Informasi detail kategori obat dan daftar obat terkait"
        />
        <Link href={toUrl(categoriesIndex())} class="self-start sm:self-auto">
            <Button variant="outline" class="flex items-center gap-2">
                <ArrowLeft class="size-4" />
                <span>Kembali ke Daftar</span>
            </Button>
        </Link>
    </div>

    <Card>
        <CardHeader>
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <div class="flex size-10 shrink-0 items-center justify-center rounded-lg bg-primary/10 text-primary">
                        <Folders class="size-5" />
                    </div>
                    <div>
                        <CardTitle>{category.name}</CardTitle>
                        <CardDescription class="font-mono text-xs">
                            UUID: {category.uuid}
                        </CardDescription>
                    </div>
                </div>
                <Badge variant="secondary">
                    {category.medicines_count ?? medicines.length} Obat Terdaftar
                </Badge>
            </div>
        </CardHeader>
        <CardContent class="space-y-4">
            <div>
                <p class="text-xs font-medium text-muted-foreground uppercase">Deskripsi</p>
                <p class="mt-1 text-sm text-foreground">
                    {category.description || 'Tidak ada deskripsi untuk kategori ini.'}
                </p>
            </div>
            <div class="grid gap-4 border-t border-border pt-4 sm:grid-cols-2">
                <div class="flex items-center gap-2 text-xs text-muted-foreground">
                    <Calendar class="size-4 shrink-0" />
                    <span>Dibuat: <strong class="text-foreground">{formatDate(category.created_at)}</strong></span>
                </div>
                <div class="flex items-center gap-2 text-xs text-muted-foreground">
                    <Calendar class="size-4 shrink-0" />
                    <span>Diperbarui: <strong class="text-foreground">{formatDate(category.updated_at)}</strong></span>
                </div>
            </div>
        </CardContent>
    </Card>

    <div class="space-y-3">
        <h3 class="text-base font-semibold tracking-tight">
            Daftar Obat dalam Kategori Ini
        </h3>

        <div class="overflow-hidden rounded-xl border border-border bg-card shadow-xs">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-border bg-muted/40 text-xs font-medium text-muted-foreground uppercase">
                        <tr>
                            <th class="px-4 py-3.5 sm:px-6">Nama Obat</th>
                            <th class="px-4 py-3.5 sm:px-6">Deskripsi / Indikasi</th>
                            <th class="px-4 py-3.5 sm:px-6">UUID</th>
                            <th class="px-4 py-3.5 text-right sm:px-6">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        {#if medicines.length === 0}
                            <tr>
                                <td colspan="4" class="px-4 py-8 text-center text-muted-foreground">
                                    <Pill class="mx-auto mb-2 size-8 opacity-40" />
                                    <p class="font-medium">Belum ada obat dalam kategori ini</p>
                                </td>
                            </tr>
                        {:else}
                            {#each medicines as medicine (medicine.uuid)}
                                <tr class="transition-colors hover:bg-muted/30">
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
                                    <td class="max-w-xs truncate px-4 py-3.5 text-muted-foreground sm:px-6">
                                        {medicine.description || '-'}
                                    </td>
                                    <td class="px-4 py-3.5 font-mono text-xs text-muted-foreground sm:px-6">
                                        <span class="block max-w-[120px] truncate" title={medicine.uuid}>
                                            {medicine.uuid}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3.5 text-right sm:px-6">
                                        <Link href={toUrl(medicinesShow(medicine.uuid))}>
                                            <Button variant="ghost" size="sm" class="size-8 p-0" title="Detail Obat">
                                                <Eye class="size-4" />
                                                <span class="sr-only">Detail</span>
                                            </Button>
                                        </Link>
                                    </td>
                                </tr>
                            {/each}
                        {/if}
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
