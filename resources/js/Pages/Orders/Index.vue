<script setup>
import { ref } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Modal from '@/Components/Modal.vue';
import Dropdown from '@/Components/Dropdown.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import { Head, router } from '@inertiajs/vue3';

const props = defineProps({ orders: Array });

// --- Confirmation Modal State ---
const confirmingStatusChange = ref(false);
const selectedOrder = ref(null);
const nextStatus = ref('');

const confirmStatusChange = (order, status) => {
    selectedOrder.value = order;
    nextStatus.value = status;
    confirmingStatusChange.value = true;
};

const closeModal = () => {
    confirmingStatusChange.value = false;
};

const processStatusUpdate = () => {
    router.patch(route('orders.updateStatus', selectedOrder.value.id), {
        status: nextStatus.value
    }, {
        onSuccess: () => closeModal(),
    });
};

const showingContactModal = ref(false);
const message = ref('');

const openContactModal = (order) => {
    selectedOrder.value = order;
    showingContactModal.value = true;
};

const closeContactModal = () => {
    showingContactModal.value = false;
    message.value = ''; 
};

const sendMessage = () => {
    if (!message.value.trim()) return alert("Please enter a message.");

    alert(`Message sent to seller for Order #${selectedOrder.value.id}: ${message.value}`);
    closeContactModal();
};
</script>

<template>
    <Head title="My Orders" />
    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">My Purchased</h2>
        </template>

        <div class="py-12 max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div v-if="orders.length > 0" class="bg-white shadow sm:rounded-lg p-6">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b bg-gray-50">
                            <th class="p-3">Order ID</th>
                            <th class="p-3">Total</th>
                            <th class="p-3">Status</th>
                            <th class="p-3 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="order in orders" :key="order.id" class="border-b">
                            <td class="p-3">
                                <div class="font-mono font-bold text-blue-600">#{{ order.id }}</div>
                                <ul class="text-xs text-gray-500 mt-1">
                                    <li v-for="item in order.items" :key="item.id">
                                        {{ item.product_name }} (x{{ item.quantity }})
                                    </li>
                                </ul>
                            </td>
                            <td class="p-3 font-bold">${{ order.total_price }}</td>
                            <td class="p-3">
                                <span :class="{
                                    'px-2 py-1 rounded text-xs font-bold uppercase': true,
                                    'bg-yellow-100 text-yellow-800': order.status === 'Pending',
                                    'bg-green-100 text-green-800': order.status === 'Completed',
                                    'bg-red-100 text-red-800': order.status === 'Cancelled',
                                    'bg-orange-100 text-orange-800': order.status === 'Refund Requested',
                                }">{{ order.status }}</span>
                            </td>
                            <td class="p-3 text-center">
                                <div v-if="order.status === 'Pending' || order.status === 'Completed'" class="flex justify-center">
                                    <Dropdown align="right" width="48">
                                        <template #trigger>
                                            <button type="button" class="inline-flex items-center px-3 py-2 border border-gray-300 text-xs font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none transition ease-in-out duration-150">
                                                Actions
                                                <svg class="ms-2 -me-0.5 h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                                </svg>
                                            </button>
                                        </template>

                                        <template #content>
                                            <template v-if="order.status === 'Pending'">
                                                <button @click="confirmStatusChange(order, 'Completed')" class="block w-full px-4 py-2 text-start text-sm leading-5 text-green-700 hover:bg-gray-100 transition duration-150 ease-in-out">
                                                    Mark Completed
                                                </button>
                                                <button @click="confirmStatusChange(order, 'Cancelled')" class="block w-full px-4 py-2 text-start text-sm leading-5 text-red-600 hover:bg-gray-100 transition duration-150 ease-in-out">
                                                    Cancel Order
                                                </button>
                                            </template>

                                            <template v-if="order.status === 'Completed'">
                                                <button @click="confirmStatusChange(order, 'Refund Requested')" class="block w-full px-4 py-2 text-start text-sm leading-5 text-orange-600 hover:bg-gray-100 transition duration-150 ease-in-out">
                                                    Request Refund
                                                </button>
                                            </template>

                                            <div class="border-t border-gray-200"></div>

                                            <button @click="openContactModal(order)" class="block w-full px-4 py-2 text-start text-sm leading-5 text-gray-700 hover:bg-gray-100 transition duration-150 ease-in-out">
                                                Contact Seller
                                            </button>
                                        </template>
                                    </Dropdown>
                                </div>
                                <span v-else class="text-gray-400 text-xs italic">Finalized</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div v-else class="bg-white shadow sm:rounded-lg p-12 text-center">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor" class="w-20 h-20 text-gray-300 mx-auto mb-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" />
                </svg>
                <h3 class="text-lg font-medium text-gray-900">No orders found</h3>
                <p class="mt-2 text-sm text-gray-500">You haven't purchased anything yet.</p>
                <div class="mt-6">
                    <button 
                        @click="router.get(route('catalog.index'))" 
                        class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-md font-semibold text-xs uppercase tracking-widest hover:bg-blue-700"
                    >
                        Start Shopping
                    </button>
                </div>
            </div>
        </div>

        <Modal :show="confirmingStatusChange" @close="closeModal">
            <div class="p-6">
                <h2 class="text-lg font-medium text-gray-900">
                    Confirm {{ nextStatus }}?
                </h2>
                <p class="mt-1 text-sm text-gray-600">
                    Are you sure you want to change Order #{{ selectedOrder?.id }} to <strong>{{ nextStatus }}</strong>? 
                    This action <span class="text-red-600 font-bold">cannot be undone</span>.
                </p>
                <div class="mt-6 flex justify-end space-x-3">
                    <SecondaryButton @click="closeModal"> Back </SecondaryButton>
                    <button 
                        @click="processStatusUpdate"
                        :class="nextStatus === 'Completed' ? 'bg-green-600 hover:bg-green-700' : 'bg-red-600 hover:bg-red-700'"
                        class="px-4 py-2 rounded-md text-white font-semibold text-xs uppercase"
                    >
                        Confirm {{ nextStatus }}
                    </button>
                </div>
            </div>
        </Modal>

        <Modal :show="showingContactModal" @close="closeContactModal">
            <div class="p-6">
                <h2 class="text-lg font-medium text-gray-900">
                    Contact Seller for Order #{{ selectedOrder?.id }}
                </h2>
                <textarea 
                    v-model="message" 
                    class="w-full mt-4 border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500" 
                    rows="4" 
                    placeholder="How can we help you?"
                ></textarea>
                <div class="mt-6 flex justify-end space-x-3">
                    <SecondaryButton @click="closeContactModal">Cancel</SecondaryButton>
                    <button @click="sendMessage" class="px-4 py-2 bg-blue-600 text-white rounded-md text-xs uppercase font-bold">
                        Send Message
                    </button>
                </div>
            </div>
        </Modal>
    </AuthenticatedLayout>
</template>