<template>
    <div>
        <!-- Global Summary -->
        <div class="mb-12">
            <h2 class="text-3xl font-bold mb-6">Ringkasan Global</h2>
            <div v-if="globalLoading" class="grid grid-cols-1 md:grid-cols-3 gap-6 animate-pulse">
                <div v-for="i in 3" :key="i" class="bg-gray-200 h-32 rounded-lg"></div>
            </div>
            <div v-else-if="globalStats" class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="global-stat-card bg-blue-600 text-white">
                    <h3 class="text-lg font-medium text-blue-200">Total Semua Pemasukan</h3>
                    <p class="text-4xl font-semibold mt-2">{{ formatCurrency(globalStats.total_revenue) }}</p>
                </div>
                <div class="global-stat-card bg-gray-700 text-white">
                    <h3 class="text-lg font-medium text-gray-300">Total Semua Pesanan</h3>
                    <p class="text-4xl font-semibold mt-2">{{ (globalStats.total_orders || 0).toLocaleString('id-ID') }}</p>
                </div>
                <div class="global-stat-card bg-gray-700 text-white">
                    <h3 class="text-lg font-medium text-gray-300">Total Produk Terjual</h3>
                    <p class="text-4xl font-semibold mt-2">{{ (globalStats.total_products_sold || 0).toLocaleString('id-ID') }}</p>
                </div>
            </div>
        </div>

        <!-- Detailed Analysis -->
        <div>
            <h2 class="text-3xl font-bold mb-6">Analisis Rinci</h2>
            <div class="mb-6 p-4 bg-white rounded-lg shadow">
                <label for="branchFilter" class="block text-sm font-medium text-gray-700">Filter berdasarkan Cabang</label>
                <select id="branchFilter" v-model="selectedBranch" class="mt-1 block w-full md:w-1/3 pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-md">
                    <option value="all">Semua Cabang</option>
                    <option v-for="branch in branches" :key="branch.id" :value="branch.id">{{ branch.name }}</option>
                </select>
            </div>

            <div v-if="detailedLoading" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-6 animate-pulse">
                <div v-for="i in 5" :key="i" class="bg-gray-200 h-28 rounded-lg"></div>
            </div>
            <div v-else-if="detailedError" class="text-red-500 text-center bg-red-100 p-4 rounded-lg">
                <p><strong>Error:</strong> {{ detailedError }}</p>
            </div>
            <div v-else-if="detailedStats" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                <div class="stat-card">
                    <h3 class="stat-title">Pemasukan Hari Ini</h3>
                    <p class="stat-value">{{ formatCurrency(detailedStats.daily_sales) }}</p>
                </div>
                <div class="stat-card">
                    <h3 class="stat-title">Pemasukan Minggu Ini</h3>
                    <p class="stat-value">{{ formatCurrency(detailedStats.weekly_sales) }}</p>
                </div>
                <div class="stat-card">
                    <h3 class="stat-title">Pemasukan Bulan Ini</h3>
                    <p class="stat-value">{{ formatCurrency(detailedStats.monthly_sales) }}</p>
                </div>
                 <div class="stat-card">
                    <h3 class="stat-title">Total Pesanan (Filter)</h3>
                    <p class="stat-value">{{ (detailedStats.total_orders || 0).toLocaleString('id-ID') }}</p>
                </div>
                <div class="stat-card">
                    <h3 class="stat-title">Produk Terjual (Filter)</h3>
                    <p class="stat-value">{{ (detailedStats.total_products_sold || 0).toLocaleString('id-ID') }}</p>
                </div>
                <div class="stat-card">
                    <h3 class="stat-title">Pemasukan via Cash</h3>
                    <p class="stat-value">{{ formatCurrency(detailedStats.cash_revenue) }}</p>
                </div>
                <div class="stat-card">
                    <h3 class="stat-title">Pemasukan via QRIS</h3>
                    <p class="stat-value">{{ formatCurrency(detailedStats.qris_revenue) }}</p>
                </div>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-md">
                <h3 class="font-semibold mb-4">Grafik Penjualan 7 Hari Terakhir (Filter)</h3>
                <vue-apex-charts v-if="!detailedLoading" type="bar" height="350" :options="chartOptions" :series="chartSeries"></vue-apex-charts>
            </div>
        </div>
    </div>
</template>

<style>
.global-stat-card {
    @apply p-6 rounded-xl shadow-lg transform transition hover:scale-105;
}
.stat-card {
    @apply bg-white p-5 rounded-lg shadow;
}
.stat-title {
    @apply text-gray-500 text-sm font-medium;
}
.stat-value {
    @apply text-2xl font-semibold text-gray-800 mt-1;
}
</style>

<script setup>
import { ref, onMounted, watch } from 'vue';
import axios from 'axios';
import VueApexCharts from 'vue3-apexcharts';
import { formatCurrency } from '@/utils/format.js';

// State for Global Summary
const globalStats = ref(null);
const globalLoading = ref(true);

// State for Detailed Analysis
const detailedStats = ref(null);
const detailedLoading = ref(true);
const detailedError = ref(null);
const branches = ref([]);
const selectedBranch = ref('all');

// Chart State (belongs to detailed analysis)
const chartSeries = ref([{ name: 'Pemasukan', data: [] }]);
const chartOptions = ref({
    chart: { type: 'bar', height: 350, toolbar: { show: false }, fontFamily: 'inherit' },
    plotOptions: { bar: { horizontal: false, columnWidth: '55%', borderRadius: 4 } },
    dataLabels: { enabled: false },
    stroke: { show: true, width: 2, colors: ['transparent'] },
    xaxis: { categories: [] },
    yaxis: { title: { text: 'Pemasukan' }, labels: { formatter: (val) => formatCurrency(val) } },
    fill: { opacity: 1 },
    tooltip: { y: { formatter: (val) => formatCurrency(val) } },
    colors: ['#4f46e5']
});

// --- Fetching Logic ---
const fetchGlobalStats = async () => {
    globalLoading.value = true;
    try {
        const response = await axios.get('/api/owner/dashboard/summary');
        globalStats.value = response.data;
    } catch (e) {
        console.error('Failed to load global stats:', e);
    } finally {
        globalLoading.value = false;
    }
};

const fetchBranches = async () => {
    try {
        const response = await axios.get('/api/owner/branches');
        branches.value = response.data.data;
    } catch (e) {
        console.error('Failed to load branches for filter.', e);
    }
};

const fetchDetailedStats = async () => {
    detailedLoading.value = true;
    detailedError.value = null;
    try {
        const params = { branch_id: selectedBranch.value };
        const response = await axios.get('/api/owner/dashboard/summary', { params });
        detailedStats.value = response.data;
    } catch (e) {
        detailedError.value = 'Failed to load detailed analysis. ' + (e.response?.data?.message || e.message);
    } finally {
        detailedLoading.value = false;
    }
};

// --- Watchers ---
watch(detailedStats, (newStats) => {
    if (newStats && newStats.chart_data) {
        chartSeries.value = [{
            name: 'Pemasukan',
            data: newStats.chart_data.map(item => item.y)
        }];
        chartOptions.value = {
            ...chartOptions.value,
            xaxis: {
                categories: newStats.chart_data.map(item => new Date(item.x).toLocaleDateString('id-ID', { weekday: 'short', day: 'numeric', month: 'short' }))
            }
        };
    }
});

watch(selectedBranch, fetchDetailedStats);

// --- Lifecycle ---
onMounted(() => {
    fetchGlobalStats();
    fetchBranches();
    fetchDetailedStats();
});
</script>
