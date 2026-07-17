<template>
    <div>
        <h2 class="text-2xl font-bold mb-6">Riwayat Transaksi</h2>

        <!-- Filters -->
        <div class="flex flex-wrap items-center gap-4 mb-6 p-4 bg-white rounded-lg shadow">
            <!-- Year Selector -->
            <div class="flex-shrink-0">
                <label for="year-select" class="block text-sm font-medium text-gray-700">Tahun:</label>
                <select id="year-select" v-model="selectedYear" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                    <option v-for="year in years" :key="year" :value="year">{{ year }}</option>
                </select>
            </div>
             <!-- Month Selector -->
            <div class="flex-grow">
                 <label class="block text-sm font-medium text-gray-700">Bulan:</label>
                 <div class="mt-1 flex flex-wrap gap-2">
                    <button v-for="month in 12" :key="month" @click="changeMonth(month)"
                        :class="[
                            'px-3 py-1 text-sm font-medium rounded-md transition-colors',
                            selectedMonth === month
                                ? 'bg-indigo-600 text-white shadow'
                                : 'bg-gray-200 text-gray-700 hover:bg-gray-300'
                        ]">
                        {{ getMonthName(month) }}
                    </button>
                 </div>
            </div>
        </div>

        <div v-if="loading" class="text-center p-8 bg-white rounded-lg shadow-md">
            <p class="text-gray-500">Memuat riwayat transaksi...</p>
        </div>
        <div v-else-if="error" class="text-center p-8 bg-red-50 rounded-lg shadow-md">
            <p class="text-red-600 font-medium">{{ error }}</p>
        </div>
        <div v-else-if="transactions.length === 0" class="text-center p-8 bg-white rounded-lg shadow-md">
            <p class="text-gray-500">Tidak ada transaksi ditemukan untuk periode ini.</p>
        </div>
        <div v-else>
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Cabang</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kasir</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Metode Pembayaran</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                            <th class="relative px-6 py-3"><span class="sr-only">Details</span></th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <template v-for="transaction in transactions" :key="transaction.id">
                            <tr @click="toggleDetails(transaction.id)" class="cursor-pointer hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ new Date(transaction.created_at).toLocaleString('id-ID', { day: 'numeric', month: 'long', year: 'numeric', hour: '2-digit', minute: '2-digit' }) }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ transaction.branch ? transaction.branch.name : '[N/A]' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ transaction.user ? transaction.user.name : '[N/A]' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ capitalize(transaction.payment_method) }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">{{ formatCurrency(transaction.total_amount) }}</td>
                                <td class="px-6 py-4 text-right"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 text-gray-400 transition-transform" :class="{'rotate-180': selectedTransaction === transaction.id}"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" /></svg></td>
                            </tr>
                            <tr v-if="selectedTransaction === transaction.id">
                                <td colspan="6" class="p-4 bg-gray-50">
                                    <div class="p-4 bg-white rounded-md">
                                        <h4 class="font-bold mb-2">Rincian Pesanan:</h4>
                                        <ul>
                                            <li v-for="item in transaction.items" :key="item.id" class="flex justify-between py-2 border-b">
                                                <span>{{ item.product ? item.product.name : 'Produk Dihapus' }} x{{ item.quantity }}</span>
                                                <span class="font-medium">{{ formatCurrency(item.price * item.quantity) }}</span>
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
            <div class="mt-4 flex justify-between items-center" v-if="pagination.last_page > 1">
                <button @click="changePage(pagination.current_page - 1)" :disabled="pagination.current_page <= 1" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed">
                    Sebelumnya
                </button>
                <span class="text-sm text-gray-700">
                    Halaman {{ pagination.current_page }} dari {{ pagination.last_page }}
                </span>
                <button @click="changePage(pagination.current_page + 1)" :disabled="pagination.current_page >= pagination.last_page" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed">
                    Berikutnya
                </button>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted, watch } from 'vue';
import axios from 'axios';
import { formatCurrency } from '@/utils/format.js';

const transactions = ref([]);
const years = ref([]);
const selectedYear = ref(new Date().getFullYear());
const selectedMonth = ref(new Date().getMonth() + 1);
const pagination = ref({});
const loading = ref(true);
const error = ref(null);
const selectedTransaction = ref(null);

const capitalize = (s) => {
  if (typeof s !== 'string' || !s) return ''
  return s.charAt(0).toUpperCase() + s.slice(1)
}

const getMonthName = (monthNumber) => {
    const date = new Date();
    date.setMonth(monthNumber - 1);
    return date.toLocaleString('id-ID', { month: 'long' });
};

const fetchYears = async () => {
    try {
        const response = await axios.get('/api/owner/transactions/years');
        years.value = response.data;
        if (years.value.length > 0) {
            selectedYear.value = years.value[0];
        }
    } catch (e) {
        error.value = 'Gagal memuat daftar tahun.';
        console.error('Error fetching years:', e);
    }
};

const fetchTransactions = async (page = 1) => {
    loading.value = true;
    error.value = null;
    try {
        const params = {
            year: selectedYear.value,
            month: selectedMonth.value,
            page: page,
        };
        const response = await axios.get('/api/owner/transactions', { params });
        transactions.value = response.data.data;
        pagination.value = response.data.meta;
    } catch (e) {
        error.value = 'Gagal memuat riwayat transaksi.';
        console.error('Error fetching transactions:', e);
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