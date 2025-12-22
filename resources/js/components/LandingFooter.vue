<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
</script>
<template>
    <footer class="border-t border-border bg-white py-12">
        <div class="mx-auto max-w-[1200px] px-6">
            <div
                class="mb-2 flex flex-wrap items-center justify-center text-center"
            >
                <div class="footer-brand">
                    <div class="flex items-center">
                        <img
                            src="https://gaeni.org/assets/img/logo/gema.png"
                            alt="Gema Foundation"
                            width="200"
                            class="rounded-lg"
                        />
                        <img
                            src="/omzetku-icon.webp"
                            alt="Omzetku"
                            width="200"
                            class="rounded-lg"
                        />
                    </div>
                </div>
            </div>
            <div
                class="border-t border-background pt-2 text-center text-sm text-muted-foreground"
            >
                <p>
                    &copy; 2025 Omzetku. Mendukung generasi juragan muda
                    Indonesia. | Supported by
                    <Link
                        href="https://gaeni.org"
                        target="_blank"
                        class="text-secondary hover:underline"
                        >Gema Foundation</Link
                    >
                </p>
            </div>
        </div>
    </footer>
</template>
