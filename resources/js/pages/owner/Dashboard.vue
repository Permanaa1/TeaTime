<template>
    <div>
        <!-- Global Summary -->
        <div class="mb-12">
            <h2 class="ui-h2">Ringkasan Global</h2>
            <div v-if="globalLoading" class="grid grid-cols-1 md-grid-cols-3 gap-6 animate-pulse" style="display: grid; gap: 24px;">
                <div v-for="i in 3" :key="i" class="bg-gray-200 rounded-xl" style="height: 128px; background-color: var(--color-hairline);"></div>
            </div>
            <div v-else-if="globalStats" class="grid grid-cols-1 md-grid-cols-3 gap-6" style="display: grid; gap: 24px;">
                <div class="ui-card-feature" style="background-color: var(--color-brand-blue); color: var(--color-on-primary);">
                    <h3 class="ui-subtitle" style="color: var(--color-on-primary); opacity: 0.8;">Total Semua Pemasukan</h3>
                    <p class="ui-h1" style="margin-top: 8px;">{{ formatCurrency(globalStats.total_revenue) }}</p>
                </div>
                <div class="ui-card-feature" style="background-color: var(--color-primary); color: var(--color-on-primary);">
                    <h3 class="ui-subtitle" style="color: var(--color-on-primary); opacity: 0.8;">Total Semua Pesanan</h3>
                    <p class="ui-h1" style="margin-top: 8px;">{{ (globalStats.total_orders || 0).toLocaleString('id-ID') }}</p>
                </div>
                <div class="ui-card-feature" style="background-color: var(--color-brand-yellow); color: var(--color-primary);">
                    <h3 class="ui-subtitle" style="color: var(--color-primary); opacity: 0.8;">Total Produk Terjual</h3>
                    <p class="ui-h1" style="margin-top: 8px;">{{ (globalStats.total_products_sold || 0).toLocaleString('id-ID') }}</p>
                </div>
            </div>
        </div>

        <!-- Detailed Analysis -->
        <div>
            <h2 class="ui-h2">Analisis Rinci</h2>
            <div class="ui-card" style="margin-bottom: 24px;">
                <label for="branchFilter" style="display: block; font-weight: 500; margin-bottom: 8px;">Filter berdasarkan Cabang</label>
                <select id="branchFilter" v-model="selectedBranch" class="ui-input" style="max-width: 300px;">
                    <option value="all">Semua Cabang</option>
                    <option v-for="branch in branches" :key="branch.id" :value="branch.id">{{ branch.name }}</option>
                </select>
            </div>

            <div v-if="detailedLoading" class="grid grid-cols-1 sm-grid-cols-2 lg-grid-cols-4 gap-6 animate-pulse" style="display: grid; gap: 24px; margin-bottom: 24px;">
                <div v-for="i in 5" :key="i" class="bg-gray-200 rounded-xl" style="height: 112px; background-color: var(--color-hairline);"></div>
            </div>
            <div v-else-if="detailedError" style="color: var(--color-danger); background-color: var(--color-brand-red); padding: 16px; border-radius: var(--rounded-md); text-align: center; margin-bottom: 24px;">
                <p><strong>Error:</strong> {{ detailedError }}</p>
            </div>
            <div v-else-if="detailedStats" class="grid grid-cols-1 sm-grid-cols-2 lg-grid-cols-4 gap-6" style="display: grid; gap: 24px; margin-bottom: 24px;">
                <div class="ui-card">
                    <h3 class="ui-subtitle">Pemasukan Hari Ini</h3>
                    <p class="ui-h3" style="margin-top: 8px;">{{ formatCurrency(detailedStats.daily_sales) }}</p>
                </div>
                <div class="ui-card">
                    <h3 class="ui-subtitle">Pemasukan Minggu Ini</h3>
                    <p class="ui-h3" style="margin-top: 8px;">{{ formatCurrency(detailedStats.weekly_sales) }}</p>
                </div>
                <div class="ui-card">
                    <h3 class="ui-subtitle">Pemasukan Bulan Ini</h3>
                    <p class="ui-h3" style="margin-top: 8px;">{{ formatCurrency(detailedStats.monthly_sales) }}</p>
                </div>
                 <div class="ui-card">
                    <h3 class="ui-subtitle">Total Pesanan (Filter)</h3>
                    <p class="ui-h3" style="margin-top: 8px;">{{ (detailedStats.total_orders || 0).toLocaleString('id-ID') }}</p>
                </div>
                <div class="ui-card">
                    <h3 class="ui-subtitle">Produk Terjual (Filter)</h3>
                    <p class="ui-h3" style="margin-top: 8px;">{{ (detailedStats.total_products_sold || 0).toLocaleString('id-ID') }}</p>
                </div>
                <div class="ui-card">
                    <h3 class="ui-subtitle">Pemasukan via Cash</h3>
                    <p class="ui-h3" style="margin-top: 8px;">{{ formatCurrency(detailedStats.cash_revenue) }}</p>
                </div>
                <div class="ui-card">
                    <h3 class="ui-subtitle">Pemasukan via QRIS</h3>
                    <p class="ui-h3" style="margin-top: 8px;">{{ formatCurrency(detailedStats.qris_revenue) }}</p>
                </div>
            </div>

            <div class="ui-card">
                <h3 style="font-weight: 600; margin-bottom: 16px;">Grafik Penjualan 7 Hari Terakhir (Filter)</h3>
                <vue-apex-charts v-if="!detailedLoading" type="bar" height="350" :options="chartOptions" :series="chartSeries"></vue-apex-charts>
            </div>
        </div>
    </div>
</template>

<style scoped>
@media (min-width: 768px) {
    .md-grid-cols-3 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
}
@media (min-width: 640px) {
    .sm-grid-cols-2 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
}
@media (min-width: 1024px) {
    .lg-grid-cols-4 { grid-template-columns: repeat(4, minmax(0, 1fr)); }
}
.animate-pulse { animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite; }
@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: .5; }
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
    colors: ['#4262ff'] // Updated to brand-blue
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
