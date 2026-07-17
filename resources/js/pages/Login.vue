<template>
    <div class="min-h-screen bg-gray-100 text-gray-800 flex justify-center">
        <div class="max-w-screen-xl m-0 sm:m-10 bg-white shadow sm:rounded-lg flex justify-center flex-1">
            <div class="lg:w-1/2 xl:w-5/12 p-6 sm:p-12">
                <div>
                    <h1 class="text-3xl font-extrabold text-blue-600">TeaTime</h1>
                </div>
                <div class="mt-12 flex flex-col items-center">
                    <h1 class="text-2xl xl:text-3xl font-extrabold">
                        Sign in
                    </h1>
                    <div class="w-full flex-1 mt-8">
                        <form @submit.prevent="handleLogin" class="mx-auto max-w-xs">
                            <input
                                v-model="form.email"
                                class="w-full px-8 py-4 rounded-lg font-medium bg-gray-100 border border-gray-200 placeholder-gray-500 text-sm focus:outline-none focus:border-gray-400 focus:bg-white"
                                type="email" placeholder="Email" required />
                            <input
                                v-model="form.password"
                                class="w-full px-8 py-4 rounded-lg font-medium bg-gray-100 border border-gray-200 placeholder-gray-500 text-sm focus:outline-none focus:border-gray-400 focus:bg-white mt-5"
                                type="password" placeholder="Password" required />
                            
                            <div v-if="error" class="mt-4 text-red-500 text-sm text-center">
                                {{ error }}
                            </div>

                            <button type="submit"
                                class="mt-5 tracking-wide font-semibold bg-blue-600 text-gray-100 w-full py-4 rounded-lg hover:bg-blue-700 transition-all duration-300 ease-in-out flex items-center justify-center focus:shadow-outline focus:outline-none">
                                <svg class="w-6 h-6 -ml-2" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M16 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2" />
                                    <circle cx="8.5" cy="7" r="4" />
                                    <path d="M20 8v6M23 11h-6" />
                                </svg>
                                <span class="ml-3">
                                    Sign In
                                </span>
                            </button>
                            <p class="mt-6 text-xs text-gray-600 text-center">
                                A project by Razzaq Permana
                            </p>
                        </form>
                    </div>
                </div>
            </div>
            <div class="flex-1 bg-blue-100 text-center hidden lg:flex">
                <div class="m-12 xl:m-16 w-full bg-contain bg-center bg-no-repeat"
                    style="background-image: url('https://storage.googleapis.com/devitary-image-host.appspot.com/15848031292911696601-undraw_designer_life_w96d.svg');">
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { userStore } from '@/services/userStore';
import { useRouter } from 'vue-router';
import axios from 'axios';

const router = useRouter();
const form = ref({
    email: '',
    password: '',
});
const error = ref(null);

const handleLogin = async () => {
    error.value = null;
    try {
        await axios.get('/sanctum/csrf-cookie');
        const loginResponse = await axios.post('/api/login', form.value);

        const token = loginResponse.data.token;
        localStorage.setItem('token', token);
        axios.defaults.headers.common['Authorization'] = `Bearer ${token}`;

        const userResponse = await axios.get('/api/user');
        userStore.setUser(userResponse.data);

        // Redirect based on role
        if (userStore.user.role === 'owner') {
            router.push('/owner');
        } else if (userStore.user.role === 'cashier') {
            router.push('/cashier');
        }

    } catch (e) {
        error.value = 'Failed to login. Please check your credentials.';
        localStorage.removeItem('token');
        delete axios.defaults.headers.common['Authorization'];
        console.error(e);
    }
};
</script>
