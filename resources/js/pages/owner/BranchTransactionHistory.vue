<template>
    <div>
        <h2 class="ui-h2" style="margin-bottom: 24px;">Riwayat Transaksi untuk: <span style="color: var(--color-brand-blue);">{{ branchName }}</span></h2>

        <!-- Filters -->
        <div class="ui-card" style="display: flex; flex-wrap: wrap; align-items: center; gap: 16px; margin-bottom: 24px; padding: 16px;">
            <!-- Year Selector -->
            <div style="flex-shrink: 0; min-width: 120px;">
                <label for="year-select" class="ui-label">Tahun:</label>
                <select id="year-select" v-model="selectedYear" class="ui-input">
                    <option v-for="year in years" :key="year" :value="year">{{ year }}</option>
                </select>
            </div>
             <!-- Month Selector -->
            <div style="flex-grow: 1;">
                 <label class="ui-label">Bulan:</label>
                 <div style="display: flex; flex-wrap: wrap; gap: 8px; margin-top: 4px;">
                    <button v-for="month in 12" :key="month" @click="changeMonth(month)"
                        :style="selectedMonth === month ? 'background-color: var(--color-primary); color: var(--color-on-primary); border: none; padding: 6px 12px; border-radius: var(--rounded-md); font-weight: 500; cursor: pointer;' : 'background-color: var(--color-surface); color: var(--color-ink); border: 1px solid var(--color-hairline-strong); padding: 6px 12px; border-radius: var(--rounded-md); font-weight: 500; cursor: pointer;'">
                        {{ getMonthName(month) }}
                    </button>
                 </div>
            </div>
        </div>

        <div v-if="loading" class="ui-card" style="text-align: center;">
            <p style="color: var(--color-steel);">Memuat riwayat transaksi...</p>
        </div>
        <div v-else-if="error" class="ui-card" style="text-align: center; background-color: var(--color-brand-red);">
            <p style="color: var(--color-danger); font-weight: 500;">{{ error }}</p>
        </div>
        <div v-else-if="transactions.length === 0" class="ui-card" style="text-align: center;">
            <p style="color: var(--color-steel);">Tidak ada transaksi ditemukan untuk periode ini.</p>
        </div>
        <div v-else>
            <div class="ui-card" style="padding: 0; overflow: hidden;">
                <table class="ui-table">
                    <thead style="background-color: var(--color-surface-soft);">
                        <tr>
                            <th>Tanggal</th>
                            <th>Kasir</th>
                            <th>Total</th>
                            <th style="position: relative;"><span class="sr-only">Details</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        <template v-for="transaction in transactions" :key="transaction.id">
                            <tr @click="toggleDetails(transaction.id)" class="ui-table-row" style="cursor: pointer;">
                                <td>{{ new Date(transaction.created_at).toLocaleString('id-ID', { day: 'numeric', month: 'long', year: 'numeric', hour: '2-digit', minute: '2-digit' }) }}</td>
                                <td>{{ transaction.user ? transaction.user.name : '[N/A]' }}</td>
                                <td style="font-weight: 600;">{{ formatCurrency(transaction.total_amount) }}</td>
                                <td style="text-align: right;">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" :style="{ width: '20px', height: '20px', color: 'var(--color-steel)', transition: 'transform 0.2s', transform: selectedTransaction === transaction.id ? 'rotate(180deg)' : 'none' }"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" /></svg>
                                </td>
                            </tr>
                            <tr v-if="selectedTransaction === transaction.id">
                                <td colspan="4" style="padding: 16px; background-color: var(--color-surface-soft);">
                                     <div style="background-color: var(--color-canvas); padding: 16px; border-radius: var(--rounded-md); border: 1px solid var(--color-hairline);">
                                        <h4 style="font-weight: 600; margin-bottom: 8px;">Rincian Pesanan:</h4>
                                        <ul style="list-style: none; padding: 0; margin: 0;">
                                            <li v-for="item in transaction.items" :key="item.id" style="display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid var(--color-hairline);">
                                                <span>{{ item.product ? item.product.name : 'Produk Dihapus' }} x{{ item.quantity }}</span>
                                                <span style="font-weight: 500;">{{ formatCurrency(item.price * item.quantity) }}</span>
                                            </li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
            <!-- Pagination -->
            <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 16px;" v-if="pagination.last_page > 1">
                <button @click="changePage(pagination.current_page - 1)" :disabled="pagination.current_page <= 1" class="ui-btn ui-btn-outline" :style="{ opacity: pagination.current_page <= 1 ? '0.5' : '1', cursor: pagination.current_page <= 1 ? 'not-allowed' : 'pointer' }">
                    Sebelumnya
                </button>
                <span style="font-size: 14px; color: var(--color-steel);">
                    Halaman {{ pagination.current_page }} dari {{ pagination.last_page }}
                </span>
                <button @click="changePage(pagination.current_page + 1)" :disabled="pagination.current_page >= pagination.last_page" class="ui-btn ui-btn-outline" :style="{ opacity: pagination.current_page >= pagination.last_page ? '0.5' : '1', cursor: pagination.current_page >= pagination.last_page ? 'not-allowed' : 'pointer' }">
                    Berikutnya
                </button>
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
import { ref, onMounted, watch } from 'vue';
import { useRoute } from 'vue-router';
import axios from 'axios';
import { formatCurrency } from '@/utils/format.js';

const route = useRoute();
const branchId = route.params.id;

const transactions = ref([]);
const years = ref([]);
const branchName = ref('');
const selectedYear = ref(new Date().getFullYear());
const selectedMonth = ref(new Date().getMonth() + 1);
const pagination = ref({});
const loading = ref(true);
const error = ref(null);
const selectedTransaction = ref(null);

const getMonthName = (monthNumber) => {
    const date = new Date();
    date.setMonth(monthNumber - 1);
    return date.toLocaleString('id-ID', { month: 'long' });
};

const fetchBranchDetails = async () => {
    try {
        const response = await axios.get(`/api/owner/branches/${branchId}`);
        branchName.value = response.data.data.name;
    } catch (e) {
        console.error('Failed to load branch details:', e);
        branchName.value = `Branch ${branchId}`;
    }
}

const fetchYears = async () => {
    try {
        const response = await axios.get('/api/owner/transactions/years', { params: { branch_id: branchId } });
        years.value = response.data;
        if (years.value.length > 0) {
            selectedYear.value = years.value[0];
        }
    } catch (e) {
        error.value = 'Gagal memuat daftar tahun.';
    }
};

const fetchTransactions = async (page = 1) => {
    loading.value = true;
    error.value = null;
    try {
        const params = {
            branch_id: branchId,
            year: selectedYear.value,
            month: selectedMonth.value,
            page: page,
        };
        const response = await axios.get('/api/owner/transactions', { params });
        transactions.value = response.data.data;
        pagination.value = response.data.meta;
    } catch (e) {
        error.value = 'Gagal memuat riwayat transaksi.';
    } finally {
        loading.value = false;
    }
};

const changeMonth = (month) => {
    selectedMonth.value = month;
};

const changePage = (page) => {
    if (page > 0 && page <= pagination.value.last_page) {
        fetchTransactions(page);
    }
};

onMounted(async () => {
    await fetchBranchDetails();
    await fetchYears();
    if (selectedYear.value) {
        await fetchTransactions();
    } else {
        loading.value = false; // No years found, stop loading
    }
});

watch([selectedYear, selectedMonth], () => {
    fetchTransactions(1);
});

const toggleDetails = (id) => {
    selectedTransaction.value = selectedTransaction.value === id ? null : id;
};
</script>
