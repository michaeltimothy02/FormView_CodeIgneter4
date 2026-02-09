<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>

<!-- HERO SECTION -->
<section class="relative overflow-hidden bg-white dark:bg-background-dark px-6 py-20 md:px-10 lg:py-32">
    <div class="mx-auto max-w-[1280px] text-center">
        <h1 class="text-5xl font-extrabold md:text-7xl">
            Medicine Marketplace
            <span class="text-accent-blue">for Everyone</span>
        </h1>
        <p class="mt-6 text-lg text-neutral-600 dark:text-neutral-400">
            Platform jual beli obat terpercaya, aman, dan cepat.
        </p>
    </div>
</section>

<!-- FEATURES -->
<section class="px-6 py-24 md:px-10">
    <div class="mx-auto max-w-[1280px] grid gap-8 md:grid-cols-3">
        <div class="rounded-xl border p-8">
            <h3 class="font-bold text-xl">Obat Terverifikasi</h3>
            <p class="mt-2 text-sm text-neutral-600">
                Semua produk dari apotek resmi.
            </p>
        </div>
        <div class="rounded-xl border p-8">
            <h3 class="font-bold text-xl">Pengiriman Cepat</h3>
            <p class="mt-2 text-sm text-neutral-600">
                Sampai di hari yang sama.
            </p>
        </div>
        <div class="rounded-xl border p-8">
            <h3 class="font-bold text-xl">Aman & Legal</h3>
            <p class="mt-2 text-sm text-neutral-600">
                Sesuai standar BPOM.
            </p>
        </div>
    </div>
</section>

<?= $this->endSection(); ?>
