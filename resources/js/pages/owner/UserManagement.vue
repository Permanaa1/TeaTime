<template>
    <div>
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
            <h2 class="ui-h2">User Management</h2>
            <button @click="openModal()" class="ui-btn ui-btn-primary">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 20px; height: 20px; margin-right: 8px;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Add New User
            </button>
        </div>

        <!-- Table -->
        <div class="ui-card" style="padding: 0; overflow: hidden;">
            <div v-if="loading" style="text-align: center; padding: 32px;">
                <p style="color: var(--color-steel);">Loading users...</p>
            </div>
            <div v-else-if="error" style="text-align: center; padding: 32px; background-color: var(--color-brand-red);">
                <p style="color: var(--color-danger); font-weight: 500;">{{ error }}</p>
            </div>
            <div v-else-if="users.length > 0" class="ui-table-container" style="border: none; border-radius: 0;">
                <table class="ui-table">
                    <thead style="background-color: var(--color-surface-soft);">
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Branch</th>
                            <th style="position: relative; width: 100px;">
                                <span class="sr-only">Actions</span>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="user in users" :key="user.id" class="ui-table-row">
                            <td style="font-weight: 500;">{{ user.name }}</td>
                            <td>{{ user.email }}</td>
                            <td style="text-transform: capitalize;">{{ user.role }}</td>
                            <td>{{ user.branch ? user.branch.name : 'N/A' }}</td>
                            <td style="text-align: right;">
                                <div style="display: flex; justify-content: flex-end; gap: 8px;">
                                    <button @click="openModal(user)" class="ui-icon-btn" style="color: var(--color-brand-blue);">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 20px; height: 20px;"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" /></svg>
                                    </button>
                                    <button @click="deleteUser(user.id)" class="ui-icon-btn" style="color: var(--color-danger);">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="width: 20px; height: 20px;"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.134-2.09-2.134H8.09a2.09 2.09 0 0 0-2.09 2.134v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" /></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
             <div v-else style="text-align: center; padding: 32px;">
                <p style="color: var(--color-steel);">No users found. Add one to get started!</p>
            </div>
        </div>

        <!-- Modal -->
        <div v-if="showModal" class="ui-modal-backdrop">
            <div class="ui-modal">
                <h3 class="ui-h3" style="margin-bottom: 24px;">{{ isEditMode ? 'Edit User' : 'Add New User' }}</h3>
                <form @submit.prevent="handleSubmit">
                     <div style="display: flex; flex-direction: column; gap: 16px;">
                        <div>
                            <label for="name" class="ui-label">Name</label>
                            <input id="name" v-model="form.name" type="text" class="ui-input" required>
                        </div>
                        <div>
                            <label for="email" class="ui-label">Email</label>
                            <input id="email" v-model="form.email" type="email" class="ui-input" required>
                        </div>
                        <div>
                            <label for="password" class="ui-label">Password</label>
                            <input id="password" v-model="form.password" type="password" class="ui-input" :required="!isEditMode">
                            <small v-if="isEditMode" style="display: block; margin-top: 4px; font-size: 12px; color: var(--color-steel);">Leave blank to keep current password.</small>
                        </div>
                        <div>
                            <label for="role" class="ui-label">Role</label>
                            <select id="role" v-model="form.role" class="ui-input" required>
                                <option value="owner">Owner</option>
                                <option value="cashier">Cashier</option>
                            </select>
                        </div>
                        <div v-if="form.role === 'cashier'">
                            <label for="branch" class="ui-label">Branch</label>
                            <select id="branch" v-model="form.branch_id" class="ui-input" required>
                                <option :value="null" disabled>Select a branch</option>
                                <option v-for="branch in branches" :key="branch.id" :value="branch.id">{{ branch.name }}</option>
                            </select>
                        </div>
                    </div>
                    <div style="display: flex; justify-content: flex-end; gap: 16px; margin-top: 32px;">
                        <button type="button" @click="closeModal" class="ui-btn ui-btn-outline">Cancel</button>
                        <button type="submit" class="ui-btn ui-btn-primary">{{ isEditMode ? 'Update' : 'Create' }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>

<style scoped>
.ui-table-row {
    transition: background-color 0.2s;
}
.ui-table-row:hover {
    background-color: var(--color-surface-soft);
}
.ui-icon-btn {
    display: inline-flex;
    padding: 8px;
    border-radius: var(--rounded-full);
    color: var(--color-steel);
    background: transparent;
    border: none;
    cursor: pointer;
    transition: background-color 0.2s;
}
.ui-icon-btn:hover {
    background-color: var(--color-surface);
}
.ui-modal-backdrop {
    position: fixed;
    top: 0; left: 0; right: 0; bottom: 0;
    background-color: rgba(5, 0, 56, 0.5);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 20;
    overflow-y: auto;
}
.ui-modal {
    background-color: var(--color-canvas);
    padding: var(--spacing-xxl);
    border-radius: var(--rounded-xl);
    width: 100%;
    max-width: 440px;
    margin: 16px;
    box-shadow: rgba(5, 0, 56, 0.12) 0px 16px 48px -8px;
}
.ui-label {
    display: block;
    font-size: 14px;
    font-weight: 500;
    color: var(--color-ink);
    margin-bottom: 4px;
}
.sr-only { position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px; overflow: hidden; clip: rect(0, 0, 0, 0); white-space: nowrap; border-width: 0; }
</style>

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