<script setup>
import { Head, Link } from '@inertiajs/vue3';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';

defineProps({
    canLogin: Boolean,
    canRegister: Boolean,
});
</script>

<template>
    <Head title="Welcome to ShopZen" />

    <div class="relative sm:flex sm:justify-center sm:items-center min-h-screen bg-gray-100 selection:bg-blue-500 selection:text-white">
        <div class="max-w-7xl mx-auto p-6 lg:p-8 text-center">
            <div class="flex justify-center mb-8">
                <ApplicationLogo class="w-32 h-32" />
            </div>

            <h1 class="text-4xl font-extrabold text-gray-900 mb-4">
                Welcome to ShopZen
            </h1>
            <p class="text-lg text-gray-600 mb-8 max-w-2xl mx-auto">
                Discover our curated collection of high-quality electronics and peripherals. 
                Join our community to start shopping today.
            </p>

            <div v-if="canLogin" class="flex justify-center space-x-4">
                <Link
                    v-if="$page.props.auth.user"
                    :href="route('catalog.index')"
                    class="px-6 py-3 bg-blue-600 text-white font-bold rounded-lg hover:bg-blue-700 transition"
                >
                    Go to Catalog
                </Link>

                <template v-else>
                    <Link
                        :href="route('login')"
                        class="px-6 py-3 bg-white text-gray-700 font-bold border border-gray-300 rounded-lg hover:bg-gray-50 transition"
                    >
                        Log in
                    </Link>

                    <Link
                        v-if="canRegister"
                        :href="route('register')"
                        class="px-6 py-3 bg-blue-600 text-white font-bold rounded-lg hover:bg-blue-700 transition"
                    >
                        Register
                    </Link>
                </template>
            </div>
        </div>
    </div>
</template>