<script setup>
import { ref, watch } from 'vue'; 
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Modal from '@/Components/Modal.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import { Head, router, Link } from '@inertiajs/vue3';

const props = defineProps({
    products: Array,
    filters: Object
});

const search = ref(props.filters.search || '');

// Watch the search ref and send request when user types
watch(search, (value) => {
    router.get(route('catalog.index'), { search: value }, {
        preserveState: true,
        replace: true
    });
});

// Modal State Logic
const showSuccessModal = ref(false);
const lastAddedProduct = ref('');

const addToCart = (product) => {
    router.post('/cart/add', {
        id: product.id,
        quantity: 1
    }, {
        preserveScroll: true,
        onSuccess: () => {
            lastAddedProduct.value = product.name;
            showSuccessModal.value = true;
        },
    });
};

const closeModal = () => {
    showSuccessModal.value = false;
};
</script>

<template>
    <Head title="Product Catalog" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Product Catalog</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="mb-6 w-full">
                    <input 
                        v-model="search" 
                        type="text" 
                        placeholder="Search products..." 
                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                    />
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div v-for="product in products" :key="product.id" class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 flex flex-col justify-between">
                        <div>
                            <div class="aspect-h-1 aspect-w-1 w-full overflow-hidden rounded-md bg-gray-200 group-hover:opacity-75 lg:h-80">
                                <img 
                                    :src="product.image_path ? '/images/products/' + product.image_path : '/images/placeholder.png'" 
                                    :alt="product.name" 
                                    class="h-64 w-64 object-cover object-center lg:h-full lg:w-full" 
                                />
                            </div>
                            <h3 class="text-lg font-bold">{{ product.name }}</h3>
                            <p class="text-gray-600 text-sm mt-2">{{ product.description }}</p>
                        </div>
                        
                        <div class="mt-6 flex items-center justify-between">
                            <span class="text-xl font-bold text-blue-600">${{ product.price }}</span>
                            <button 
                                @click="addToCart(product)"
                                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded transition"
                            >
                                Add to Cart
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <Modal :show="showSuccessModal" @close="closeModal">
            <div class="p-6">
                <div class="flex items-center justify-center mb-4">
                    <div class="bg-green-100 p-3 rounded-full">
                        <svg class="h-8 w-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                </div>

                <h3 class="text-lg font-medium text-gray-900 text-center">
                    Added to Cart!
                </h3>

                <p class="mt-2 text-sm text-gray-600 text-center">
                    "{{ lastAddedProduct }}" has been added to your shopping cart.
                </p>

                <div class="mt-6 flex justify-center space-x-3">
                    <SecondaryButton @click="closeModal">
                        Continue Shopping
                    </SecondaryButton>

                    <Link 
                        :href="route('cart.index')" 
                        class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 active:bg-blue-900 focus:outline-none focus:border-blue-900 focus:ring ring-blue-300 disabled:opacity-25 transition ease-in-out duration-150"
                    >
                        View Cart
                    </Link>
                </div>
            </div>
        </Modal>
    </AuthenticatedLayout>
</template>