<script module lang="ts">
    import { index as medicinesIndex } from '@/routes/medicines';

    export const layout = {
        breadcrumbs: [
            {
                title: 'Data Obat',
                href: medicinesIndex(),
            },
            {
                title: 'Detail Obat',
                href: '#',
            },
        ],
    };
</script>

<script lang="ts">
    import { Link } from '@inertiajs/svelte';
    import ArrowLeft from '@lucide/svelte/icons/arrow-left';
    import Calendar from '@lucide/svelte/icons/calendar';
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
    import { show as categoriesShow } from '@/routes/categories';
    import type { Medicine } from '@/types';

    let {
        medicine,
    }: {
        medicine: Medicine;
    } = $props();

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

<AppHead title={`Detail Obat - ${medicine.name}`} />

<div class="flex flex-col gap-6 p-4 sm:p-6">
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <Heading
            title={medicine.name}
            description="Informasi lengkap obat dan relasi kategori"
        />
        <Link href={toUrl(medicinesIndex())} class="self-start sm:self-auto">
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
                    <div class="flex size-10 shrink-0 items-center justify-center rounded-lg bg-emerald-500/10 text-emerald-600 dark:text-emerald-400">
                        <Pill class="size-5" />
                    </div>
                    <div>
                        <CardTitle>{medicine.name}</CardTitle>
                        <CardDescription class="font-mono text-xs">
                            UUID: {medicine.uuid}
                        </CardDescription>
                    </div>
                </div>
                {#if medicine.category}
                    <Link href={toUrl(categoriesShow(medicine.category.uuid))}>
                        <Badge variant="secondary" class="flex items-center gap-1.5 hover:bg-secondary/80">
                            <Folders class="size-3" />
                            <span>{medicine.category.name}</span>
                        </Badge>
                    </Link>
                {/if}
            </div>
        </CardHeader>
        <CardContent class="space-y-4">
            <div>
                <p class="text-xs font-medium text-muted-foreground uppercase">Kategori Obat</p>
                {#if medicine.category}
                    <Link
                        href={toUrl(categoriesShow(medicine.category.uuid))}
                        class="mt-1 inline-block text-sm font-medium text-primary hover:underline"
                    >
                        {medicine.category.name}
                    </Link>
                {:else}
                    <p class="mt-1 text-sm text-muted-foreground">-</p>
                {/if}
            </div>
            <div>
                <p class="text-xs font-medium text-muted-foreground uppercase">Deskripsi / Indikasi</p>
                <p class="mt-1 text-sm text-foreground">
                    {medicine.description || 'Tidak ada deskripsi untuk obat ini.'}
                </p>
            </div>
            <div class="grid gap-4 border-t border-border pt-4 sm:grid-cols-2">
                <div class="flex items-center gap-2 text-xs text-muted-foreground">
                    <Calendar class="size-4 shrink-0" />
                    <span>Dibuat: <strong class="text-foreground">{formatDate(medicine.created_at)}</strong></span>
                </div>
                <div class="flex items-center gap-2 text-xs text-muted-foreground">
                    <Calendar class="size-4 shrink-0" />
                    <span>Diperbarui: <strong class="text-foreground">{formatDate(medicine.updated_at)}</strong></span>
                </div>
            </div>
        </CardContent>
    </Card>
</div>
