<template>
    <div class="ui-layout">
        <nav class="ui-navbar">
            <div class="ui-nav-container">
                <div class="ui-nav-links">
                    <router-link to="/owner" class="ui-logo">TeaTime</router-link>
                    <div class="hidden sm-flex sm-space-x-4 ml-8">
                        <router-link to="/owner" class="ui-nav-link">Dashboard</router-link>
                        <router-link to="/owner/branches" class="ui-nav-link">Branches</router-link>
                        <router-link to="/owner/users" class="ui-nav-link">Users</router-link>
                        <router-link to="/owner/products" class="ui-nav-link">Products</router-link>
                        <router-link to="/owner/transactions" class="ui-nav-link">Transactions</router-link>
                    </div>
                </div>
                <div class="hidden sm-flex sm-items-center">
                    <button @click="logout" class="ui-btn ui-btn-primary" style="background-color: var(--color-ink); color: var(--color-on-primary);">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 mr-2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m-3-6-3 3m0 0 3 3m-3-3H21" />
                        </svg>
                        Logout
                    </button>
                </div>
                <!-- Mobile menu button -->
                <div class="-mr-2 flex items-center sm-hidden">
                    <button @click="isMobileMenuOpen = !isMobileMenuOpen" type="button" class="ui-btn ui-btn-outline" aria-controls="mobile-menu" aria-expanded="false" style="padding: 8px;">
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
            <!-- Mobile menu, show/hide based on menu state. -->
            <div v-if="isMobileMenuOpen" class="sm-hidden border-t" style="border-color: var(--color-hairline);" id="mobile-menu">
                <div class="pt-2 pb-3 space-y-1 px-4 flex-col">
                    <router-link @click="isMobileMenuOpen = false" to="/owner" class="ui-nav-link block mb-2">Dashboard</router-link>
                    <router-link @click="isMobileMenuOpen = false" to="/owner/branches" class="ui-nav-link block mb-2">Branches</router-link>
                    <router-link @click="isMobileMenuOpen = false" to="/owner/users" class="ui-nav-link block mb-2">Users</router-link>
                    <router-link @click="isMobileMenuOpen = false" to="/owner/products" class="ui-nav-link block mb-2">Products</router-link>
                    <router-link @click="isMobileMenuOpen = false" to="/owner/transactions" class="ui-nav-link block mb-2">Transactions</router-link>
                </div>
                <div class="pt-4 pb-3 border-t" style="border-color: var(--color-hairline);">
                    <div class="flex items-center px-4">
                         <button @click="logout" class="ui-btn ui-btn-primary w-full" style="background-color: var(--color-ink); color: var(--color-on-primary);">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 mr-2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m-3-6-3 3m0 0 3 3m-3-3H21" />
                            </svg>
                            Logout
                        </button>
                    </div>
                </div>
            </div>
        </nav>

        <main class="ui-main-content">
            <router-view></router-view>
        </main>
    </div>
</template>

<style scoped>
/* Specific mobile fixes using vanilla css */
.block { display: block; }
.mb-2 { margin-bottom: 8px; }
.ml-8 { margin-left: 32px; }
.px-4 { padding-left: 16px; padding-right: 16px; }
.w-full { width: 100%; }
.h-6 { height: 24px; }
.w-6 { width: 24px; }
.w-5 { width: 20px; }
.h-5 { height: 20px; }
.mr-2 { margin-right: 8px; }
.flex { display: flex; }
.flex-col { display: flex; flex-direction: column; }
.items-center { align-items: center; }
.sr-only { position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px; overflow: hidden; clip: rect(0, 0, 0, 0); white-space: nowrap; border-width: 0; }
@media (min-width: 640px) {
    .sm-hidden { display: none !important; }
    .sm-flex { display: flex !important; }
    .sm-items-center { align-items: center; }
    .sm-space-x-4 > :not([hidden]) ~ :not([hidden]) { margin-left: 16px; }
}
@media (max-width: 639px) {
    .hidden { display: none !important; }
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