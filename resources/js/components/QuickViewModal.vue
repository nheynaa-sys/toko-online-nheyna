<script setup>
import { computed, onMounted, onUnmounted, ref } from 'vue';

const props = defineProps({
    cartUrl: { type: String, required: true },
    loginUrl: { type: String, required: true },
    isAuthenticated: { type: Boolean, default: false },
    csrfToken: { type: String, required: true },
    locale: { type: String, default: 'id' },
});

const labels = computed(() => {
    const isEn = String(props.locale || '').toLowerCase().startsWith('en');
    return isEn
        ? {
              close: 'Close quick view',
              stock: 'Stock',
              selectColor: 'Select Color',
              selectVariant: 'Select Size & Variant',
              reviews: 'reviews',
              addToCart: '+ Add to Cart',
              outOfStock: 'Out of Stock',
              signInToOrder: 'Sign In to Order',
              fullDetails: 'Full Details',
          }
        : {
              close: 'Tutup quick view',
              stock: 'Stok',
              selectColor: 'Pilih Warna',
              selectVariant: 'Pilih Ukuran & Varian',
              reviews: 'ulasan',
              addToCart: '+ Keranjang',
              outOfStock: 'Stok Habis',
              signInToOrder: 'Masuk untuk Memesan',
              fullDetails: 'Detail Lengkap',
          };
});

const uniqueColors = computed(() => {
    const map = new Map();
    for (const variant of variants.value) {
        const key = String(variant.color || '').toLowerCase();
        if (!key || map.has(key)) continue;
        map.set(key, {
            color: variant.color,
            hex: variant.color_hex || '#141416',
            firstVariant: variant,
        });
    }
    return Array.from(map.values());
});

const isOpen = ref(false);
const product = ref(null);
const selectedVariantId = ref(null);
const quantity = ref(1);

const variants = computed(() => (Array.isArray(product.value?.variants) ? product.value.variants : []));

const selectedVariant = computed(() => {
    return variants.value.find((v) => String(v.id) === String(selectedVariantId.value))
        || variants.value.find((v) => v.stock > 0)
        || variants.value[0]
        || null;
});

const displayImage = computed(() => selectedVariant.value?.image || product.value?.image || '');

const formattedPrice = computed(() => {
    const price = Number(selectedVariant.value?.price || 0);
    return 'Rp ' + price.toLocaleString('id-ID');
});

const maxQuantity = computed(() => Math.max(1, Number(selectedVariant.value?.stock || 1)));

const openWithPayload = (payload) => {
    if (!payload || !payload.name) return;
    product.value = payload;
    const list = Array.isArray(payload.variants) ? payload.variants : [];
    const defaultVar = list.find((v) => v.stock > 0) || list[0];
    selectedVariantId.value = defaultVar ? defaultVar.id : null;
    quantity.value = 1;
    isOpen.value = true;
};

const closeModal = () => {
    isOpen.value = false;
};

const selectVariant = (variant) => {
    selectedVariantId.value = variant.id;
    if (quantity.value > variant.stock && variant.stock > 0) {
        quantity.value = variant.stock;
    } else if (quantity.value < 1) {
        quantity.value = 1;
    }
};

const decrementQty = () => {
    if (quantity.value > 1) {
        quantity.value -= 1;
    }
};

const incrementQty = () => {
    if (quantity.value < maxQuantity.value) {
        quantity.value += 1;
    }
};

const handleTriggerClick = (event) => {
    const btn = event.target.closest?.('[data-quick-view-btn]');
    if (!btn) return;
    try {
        const payload = JSON.parse(btn.dataset.product || '{}');
        openWithPayload(payload);
    } catch {
        // Ignore malformed JSON payload
    }
};

const handleKeydown = (event) => {
    if (event.key === 'Escape' && isOpen.value) {
        closeModal();
    }
};

onMounted(() => {
    document.addEventListener('click', handleTriggerClick);
    document.addEventListener('keydown', handleKeydown);
});

onUnmounted(() => {
    document.removeEventListener('click', handleTriggerClick);
    document.removeEventListener('keydown', handleKeydown);
});
</script>

<template>
    <div
        v-if="isOpen && product"
        class="fixed inset-0 z-50 flex items-center justify-center bg-stadium/60 p-4 backdrop-blur-xs"
        role="dialog"
        aria-modal="true"
        :aria-label="`Quick view ${product.name}`"
        @click.self="closeModal"
    >
        <div class="w-full max-w-2xl overflow-hidden rounded-2xl border border-sand bg-white shadow-2xl podium-fade-up">
            <div class="grid md:grid-cols-12">
                <div class="md:col-span-5 flex items-center justify-center bg-studio p-6">
                    <img
                        :src="displayImage"
                        :alt="product.name"
                        class="max-h-64 w-full object-contain transition-opacity duration-200"
                    >
                </div>

                <div class="md:col-span-7 p-6 flex flex-col justify-between space-y-4">
                    <div class="space-y-3">
                        <div class="flex items-start justify-between gap-2">
                            <div class="flex items-center gap-2 font-mono text-[10px] font-bold uppercase tracking-wider">
                                <span class="rounded bg-stadium px-2.5 py-0.5 text-white">{{ product.brand }}</span>
                                <span class="text-slate-ink">{{ product.category }} · {{ product.gender }}</span>
                            </div>
                            <button
                                type="button"
                                :aria-label="labels.close"
                                class="rounded-lg border border-sand p-1 text-slate-ink hover:text-stadium cursor-pointer"
                                @click="closeModal"
                            >
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>

                        <h3 class="text-xl font-black tracking-tight text-stadium">{{ product.name }}</h3>
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <p class="font-mono text-lg font-extrabold text-track tabular-nums">{{ formattedPrice }}</p>
                            <div v-if="product.reviews_count > 0" class="inline-flex items-center gap-1 rounded-full border border-sand bg-canvas px-2.5 py-0.5 font-mono text-xs font-bold text-stadium">
                                <span class="text-amber-500">&#9733;</span>
                                <span>{{ Number(product.rating || 0).toFixed(1) }}</span>
                                <span class="font-normal text-slate-ink">({{ product.reviews_count }} {{ labels.reviews }})</span>
                            </div>
                        </div>
                        <p v-if="selectedVariant" class="font-mono text-xs font-semibold text-slate-ink">
                            {{ selectedVariant.size }} &middot; {{ selectedVariant.color }} &middot; {{ labels.stock }}: {{ selectedVariant.stock }}
                        </p>
                        <p class="text-xs leading-relaxed text-slate-ink">{{ product.description }}</p>

                        <div v-if="uniqueColors.length > 0" class="pt-1">
                            <p class="mb-2 font-mono text-[10px] font-bold uppercase tracking-wider text-slate-ink">{{ labels.selectColor }}</p>
                            <div class="flex flex-wrap gap-2">
                                <button
                                    v-for="item in uniqueColors"
                                    :key="item.color"
                                    type="button"
                                    :class="[
                                        'inline-flex items-center gap-2 rounded-full border px-3 py-1 font-mono text-xs font-bold transition-colors cursor-pointer',
                                        selectedVariant && selectedVariant.color === item.color
                                            ? 'border-stadium bg-stadium text-white'
                                            : 'border-sand bg-canvas text-stadium hover:border-stadium',
                                    ]"
                                    @click="selectVariant(item.firstVariant)"
                                >
                                    <span class="h-3.5 w-3.5 rounded-full border border-black/15 shrink-0" :style="{ backgroundColor: item.hex }"></span>
                                    <span>{{ item.color }}</span>
                                </button>
                            </div>
                        </div>

                        <div v-if="variants.length > 0" class="pt-1">
                            <p class="mb-2 font-mono text-[10px] font-bold uppercase tracking-wider text-slate-ink">{{ labels.selectVariant }}</p>
                            <div class="flex flex-wrap gap-1.5">
                                <button
                                    v-for="variant in variants"
                                    :key="variant.id"
                                    type="button"
                                    :class="[
                                        'rounded-xl border px-3 py-1.5 font-mono text-xs font-bold transition-colors cursor-pointer',
                                        selectedVariant && selectedVariant.id === variant.id
                                            ? 'border-stadium bg-stadium text-white'
                                            : 'border-sand bg-canvas text-stadium hover:border-stadium',
                                    ]"
                                    @click="selectVariant(variant)"
                                >
                                    {{ variant.size }} · {{ variant.color }}
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-2 border-t border-sand pt-4">
                        <form v-if="isAuthenticated && selectedVariant" :action="cartUrl" method="POST" class="flex flex-1 items-center gap-2">
                            <input type="hidden" name="_token" :value="csrfToken">
                            <input type="hidden" name="product_variant_id" :value="selectedVariant.id">
                            <input type="hidden" name="quantity" :value="quantity">

                            <div class="inline-flex items-center rounded-lg border border-sand bg-canvas p-0.5">
                                <button type="button" class="h-7 w-7 font-bold text-stadium hover:bg-white rounded cursor-pointer" @click="decrementQty">-</button>
                                <span class="w-7 text-center font-mono text-xs font-bold tabular-nums">{{ quantity }}</span>
                                <button type="button" class="h-7 w-7 font-bold text-stadium hover:bg-white rounded cursor-pointer" @click="incrementQty">+</button>
                            </div>

                            <button
                                type="submit"
                                :disabled="selectedVariant.stock <= 0"
                                class="flex-1 rounded-lg bg-track px-4 py-2.5 text-xs font-black uppercase tracking-wider text-white hover:bg-track-hover disabled:bg-sand disabled:text-slate-ink transition-colors cursor-pointer"
                            >
                                {{ selectedVariant.stock > 0 ? labels.addToCart : labels.outOfStock }}
                            </button>
                        </form>

                        <a
                            v-else-if="!isAuthenticated"
                            :href="loginUrl"
                            class="flex-1 rounded-lg bg-stadium px-4 py-2.5 text-center text-xs font-black uppercase tracking-wider text-white hover:bg-track transition-colors"
                        >
                            {{ labels.signInToOrder }}
                        </a>

                        <a
                            :href="product.url"
                            class="rounded-lg border border-sand bg-canvas px-4 py-2.5 text-xs font-bold uppercase tracking-wider text-stadium hover:border-stadium transition-colors"
                        >
                            {{ labels.fullDetails }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
