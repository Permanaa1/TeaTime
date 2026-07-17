<template>
    <div>
        <apex-chart
            type="line"
            height="300"
            :options="chartOptions"
            :series="series">
        </apex-chart>
    </div>
</template>

<script>
export default {
    data() {
        return {
            series: [
                {
                    name: "Penjualan",
                    data: [10, 41, 35, 51, 49, 62, 69],
                }
            ],
            chartOptions: {
                chart: { id: "sales-chart" },
                xaxis: { categories: ["Sen", "Sel", "Rab", "Kam", "Jum", "Sab", "Min"] }
            }
        }
    }
}
</script>
