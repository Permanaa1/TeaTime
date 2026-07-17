import './bootstrap';

import { createApp } from 'vue';
import router from './router';
import App from './App.vue';

// ApexCharts
import VueApexCharts from 'vue3-apexcharts';

const app = createApp(App);

app.use(router);
app.use(VueApexCharts);

app.mount('#app');
