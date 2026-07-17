<template>
    <div>
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold">User Management</h2>
        </div>

        <!-- Table -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div v-if="loading" class="text-center p-8">
                <p class="text-gray-500">Loading users...</p>
            </div>
            <div v-else-if="error" class="text-center p-8 bg-red-50">
                <p class="text-red-600 font-medium">{{ error }}</p>
            </div>
            <table v-else-if="users.length > 0" class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Branch</th>
                        <th scope="col" class="relative px-6 py-3">
                            <span class="sr-only">Actions</span>
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <tr v-for="user in users" :key="user.id" class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ user.name }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ user.email }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 capitalize">{{ user.role }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ user.branch ? user.branch.name : 'N/A' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                            <button @click="openModal(user)" class="p-2 rounded-full text-blue-600 hover:bg-blue-100 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" /></svg>
                            </button>
                            <button @click="deleteUser(user.id)" class="p-2 rounded-full text-red-600 hover:bg-red-100 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.134-2.09-2.134H8.09a2.09 2.09 0 0 0-2.09 2.134v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" /></svg>
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
             <div v-else class="text-center p-8">
                <p class="text-gray-500">No users found. Add one to get started!</p>
            </div>
        </div>

        <!-- Modal -->
        <div v-if="showModal" class="fixed inset-0 bg-gray-800 bg-opacity-75 overflow-y-auto h-full w-full flex items-center justify-center z-20">
            <div class="bg-white p-8 rounded-lg shadow-xl w-full max-w-md mx-4">
                <h3 class="text-lg font-bold mb-6">{{ isEditMode ? 'Edit User' : 'Add New User' }}</h3>
                <form @submit.prevent="handleSubmit">
                     <div class="grid grid-cols-1 gap-6">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
                            <input id="name" v-model="form.name" type="text" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" required>
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                            <input id="email" v-model="form.email" type="email" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" required>
                        </div>
                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                            <input id="password" v-model="form.password" type="password" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" :required="!isEditMode">
                            <small v-if="isEditMode" class="text-gray-500">Leave blank to keep current password.</small>
                        </div>
                        <div>
                            <label for="role" class="block text-sm font-medium text-gray-700">Role</label>
                            <select id="role" v-model="form.role" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" required>
                                <option value="owner">Owner</option>
                                <option value="cashier">Cashier</option>
                            </select>
                        </div>
                        <div v-if="form.role === 'cashier'">
                            <label for="branch" class="block text-sm font-medium text-gray-700">Branch</label>
                            <select id="branch" v-model="form.branch_id" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" required>
                                <option :value="null" disabled>Select a branch</option>
                                <option v-for="branch in branches" :key="branch.id" :value="branch.id">{{ branch.name }}</option>
                            </select>
                        </div>
                    </div>
                    <div class="mt-8 flex justify-end space-x-4">
                        <button type="button" @click="closeModal" class="bg-gray-200 text-gray-800 font-semibold py-2 px-4 rounded-lg hover:bg-gray-300 transition-colors">Cancel</button>
                        <button type="submit" class="bg-indigo-600 text-white font-semibold py-2 px-4 rounded-lg hover:bg-indigo-700 transition-colors">{{ isEditMode ? 'Update' : 'Create' }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import axios from 'axios';

const users = ref([]);
const branches = ref([]);
const loading = ref(true);
const error = ref(null);
const showModal = ref(false);
const isEditMode = ref(false);
const form = ref({
    id: null,
    name: '',
    email: '',
    password: '',
    role: 'cashier',
    branch_id: null
});

const resetForm = () => {
    form.value = { id: null, name: '', email: '', password: '', role: 'cashier', branch_id: null };
};

const fetchUsers = async () => {
    try {
        loading.value = true;
        const response = await axios.get('/api/owner/users');
        users.value = response.data.data;
    } catch (e) {
        error.value = 'Failed to load users.';
    } finally {
        loading.value = false;
    }
};

const fetchBranches = async () => {
    try {
        const response = await axios.get('/api/owner/branches');
        branches.value = response.data.data;
    } catch (e) {
        // Don't set the main error message if just branches fail to load,
        // as the primary data (users) might still be usable.
        console.error('Failed to load branches for modal.', e);
    }
};

onMounted(() => {
    fetchUsers();
    fetchBranches();
});

const openModal = (user = null) => {
    resetForm();
    if (user) {
        isEditMode.value = true;
        form.value = { ...user, password: '' }; // Clear password for editing
    } else {
        isEditMode.value = false;
    }
    showModal.value = true;
};

const closeModal = () => {
    showModal.value = false;
};

const handleSubmit = async () => {
    const payload = { ...form.value };
    if (isEditMode.value && !payload.password) {
        delete payload.password;
    }
    if (payload.role !== 'cashier') {
        payload.branch_id = null;
    }

    try {
        if (isEditMode.value) {
            await axios.put(`/api/owner/users/${payload.id}`, payload);
        } else {
            await axios.post('/api/owner/users', payload);
        }
        await fetchUsers();
        closeModal();
    } catch (e) {
        console.error('Failed to save user:', e);
        const errorMessage = e.response?.data?.message || 'There was an error saving the user.';
        alert(errorMessage);
    }
};

const deleteUser = async (id) => {
    if (confirm('Are you sure you want to delete this user? Their transaction history will be kept but disassociated from them.')) {
        try {
            await axios.delete(`/api/owner/users/${id}`);
            await fetchUsers();
        } catch (e) {
            console.error('Failed to delete user:', e);
            const errorMessage = e.response?.data?.message || 'There was an error deleting the user.';
            alert(errorMessage);
        }
    }
};
</script>