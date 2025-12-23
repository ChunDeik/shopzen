<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import Modal from '@/Components/Modal.vue';
import DangerButton from '@/Components/DangerButton.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';

const props = defineProps({
    cart: Object
});

const total = computed(() => {
    return Object.values(props.cart).reduce((acc, item) => {
        return acc + (item.price * item.quantity);
    }, 0).toFixed(2);
});

const placeOrder = () => {
    router.post(route('cart.checkout'));
};

const updateQuantity = (id, quantity) => {
    if (quantity > 0) {
        router.patch(route('cart.update'), { id, quantity });
    }
};

// --- Delete Modal Logic ---
const confirmingItemDeletion = ref(false);
const itemToDelete = ref(null);

const confirmItemDeletion = (id) => {
    itemToDelete.value = id;
    confirmingItemDeletion.value = true;
};

const closeModal = () => {
    confirmingItemDeletion.value = false;
};

const removeItem = () => {
    router.delete(route('cart.remove'), {
        data: { id: itemToDelete.value },
        onSuccess: () => closeModal(),
    });
};
</script>

<template>
    <Head title="Cart" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800">Shopping Cart</h2>
        </template>

        <div class="py-12 max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded-lg shadow">
                <div v-if="Object.keys(cart).length > 0">
                    <table class="w-full mb-6">
                        <thead>
                            <tr class="border-b text-left">
                                <th class="pb-2">Product</th>
                                <th class="pb-2">Price</th>
                                <th class="pb-2">Qty</th>
                                <th class="pb-2">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(item, id) in cart" :key="id" class="border-b">
                                <td class="py-3">{{ item.name }}</td>
                                <td>${{ item.price }}</td>
                                <td>{{ item.quantity }}</td>
                                <td>${{ (item.price * item.quantity).toFixed(2) }}</td>
                                <td class="py-4 flex items-center space-x-2">
                                    <button @click="updateQuantity(id, item.quantity - 1)" class="px-2 border rounded">-</button>
                                    <span>{{ item.quantity }}</span>
                                    <button @click="updateQuantity(id, item.quantity + 1)" class="px-2 border rounded">+</button>
                                </td>
                                <td class="py-4">
                                    <button @click="confirmItemDeletion(id)" class="text-red-500 hover:text-red-700">
                                        Remove
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <div class="flex flex-col items-end mb-6">
                        <div class="text-lg text-gray-600">Total Amount:</div>
                        <div class="text-3xl font-bold text-gray-900">${{ total }}</div>
                    </div>

                    <div>
                        <button @click="placeOrder" class="bg-green-600 text-white px-6 py-2 rounded font-bold">
                            Place Order
                        </button>
                    </div>
                </div>
                <div v-else class="text-center py-10">
                    Your cart is empty.
                </div>
            </div>
        </div>

        <Modal :show="confirmingItemDeletion" @close="closeModal">
            <div class="p-6">
                <h2 class="text-lg font-medium text-gray-900">
                    Are you sure you want to remove this item?
                </h2>

                <p class="mt-1 text-sm text-gray-600">
                    This item will be removed from your shopping cart.
                </p>

                <div class="mt-6 flex justify-end gap-2">
                    <SecondaryButton @click="closeModal"> Cancel </SecondaryButton>

                    <DangerButton
                        class="ml-3"
                        @click="removeItem"
                    >
                        Remove Item
                    </DangerButton>
                </div>
            </div>
        </Modal>
    </AuthenticatedLayout>
</template>