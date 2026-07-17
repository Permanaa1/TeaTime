<template>
    <div class="min-h-screen bg-gray-100 font-sans">
        <nav class="bg-white border-b border-gray-200 sticky top-0 z-10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <h1 class="text-2xl font-bold text-indigo-600">TeaTime</h1>
                        </div>
                        <div class="hidden sm:ml-10 sm:flex sm:space-x-4">
                            <router-link to="/owner" class="nav-link">Dashboard</router-link>
                            <router-link to="/owner/branches" class="nav-link">Branches</router-link>
                            <router-link to="/owner/users" class="nav-link">Users</router-link>
                            <router-link to="/owner/products" class="nav-link">Products</router-link>
                            <router-link to="/owner/transactions" class="nav-link">Transactions</router-link>
                        </div>
                    </div>
                    <div class="hidden sm:ml-6 sm:flex sm:items-center">
                        <button @click="logout" class="flex items-center bg-red-500 hover:bg-red-600 text-white font-medium py-2 px-4 rounded-lg transition-colors duration-200">
                             <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 mr-2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m-3-6-3 3m0 0 3 3m-3-3H21" />
                            </svg>
                            Logout
                        </button>
                    </div>
                    <!-- Mobile menu button -->
                    <div class="-mr-2 flex items-center sm:hidden">
                        <button @click="isMobileMenuOpen = !isMobileMenuOpen" type="button" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-indigo-500" aria-controls="mobile-menu" aria-expanded="false">
                            <span class="sr-only">Open main menu</span>
                            <svg v-if="!isMobileMenuOpen" class="block h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                            <svg v-else class="block h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
            <!-- Mobile menu, show/hide based on menu state. -->
            <div v-if="isMobileMenuOpen" class="sm:hidden" id="mobile-menu">
                <div class="pt-2 pb-3 space-y-1">
                    <router-link @click="isMobileMenuOpen = false" to="/owner" class="mobile-nav-link">Dashboard</router-link>
                    <router-link @click="isMobileMenuOpen = false" to="/owner/branches" class="mobile-nav-link">Branches</router-link>
                    <router-link @click="isMobileMenuOpen = false" to="/owner/users" class="mobile-nav-link">Users</router-link>
                    <router-link @click="isMobileMenuOpen = false" to="/owner/products" class="mobile-nav-link">Products</router-link>
                    <router-link @click="isMobileMenuOpen = false" to="/owner/transactions" class="mobile-nav-link">Transactions</router-link>
                </div>
                <div class="pt-4 pb-3 border-t border-gray-200">
                    <div class="flex items-center px-4">
                         <button @click="logout" class="w-full flex items-center justify-center bg-red-500 hover:bg-red-600 text-white font-medium py-2 px-4 rounded-lg transition-colors duration-200">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 mr-2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m-3-6-3 3m0 0 3 3m-3-3H21" />
                            </svg>
                            Logout
                        </button>
                    </div>
                </div>
            </div>
        </nav>

        <main>
            <div class="max-w-7xl mx-auto py-8 sm:px-6 lg:px-8">
                <router-view></router-view>
            </div>
        </main>
    </div>
</template>

<style>
.nav-link {
    @apply text-gray-500 hover:bg-gray-100 hover:text-gray-900 rounded-md px-3 py-2 text-sm font-medium transition-colors duration-200;
}
.mobile-nav-link {
    @apply block pl-3 pr-4 py-2 border-l-4 border-transparent text-base font-medium text-gray-600 hover:bg-gray-50 hover:border-gray-300 hover:text-gray-800;
}
.router-link-exact-active {
    @apply bg-indigo-50 text-indigo-700;
}
/* Specificity for mobile active link */
.mobile-nav-link.router-link-exact-active {
    @apply bg-indigo-50 border-indigo-500 text-indigo-700;
}
</style>

<script setup>
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import axios from 'axios';
import { userStore } from '@/services/userStore';

const router = useRouter();
const isMobileMenuOpen = ref(false);

const logout = async () => {
    try {
        await axios.post('/api/logout');
        userStore.clearUser();
        isMobileMenuOpen.value = false;
        router.push('/login');
    } catch (error) {
        console.error('Failed to logout:', error);
    }
};
</script>