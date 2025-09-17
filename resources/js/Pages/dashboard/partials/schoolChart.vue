<template>
    <CustomCard
        title="Top Schools Among Scholars"
        caption="Schools with the highest number of scholar."
        :icon="IconBuildings"
        icon-color="!text-rose-600"
        background-color="!bg-rose-100"
    >
        <ApexChart
            type="radialBar"
            height="250"
            :options="options"
            :series="series"
        />
    </CustomCard>
</template>
<script setup>
import ApexChart from "vue3-apexcharts";
import CustomCard from "@/Components/Cards/chartCard.vue";
import { IconBuildings } from "@tabler/icons-vue";
import { ref } from "vue";

const series = ref([45, 50, 60, 70]);

const options = ref({
    chart: {
        type: "radialBar",
        height: 305,
        fontFamily: "inherit",
        foreColor: "#adb0bb",
    },
    colors: ["#5D87FF", "#FA896B", "#13DEB9", "#49BEFF"],
    plotOptions: {
        radialBar: {
            hollow: {
                margin: 15,
                size: "40%",
            },
            dataLabels: {
                total: {
                    show: true,
                    label: "Schools",
                },
            },
        },
    },
    fill: {
        type: "gradient",
        gradient: {
            shade: "dark",
            type: "vertical",
            gradientToColors: ["#615dff"],
            stops: [0, 100],
        },
    },
    stroke: {
        lineCap: "round",
    },
    labels: ["Team A", "Team B", "Team C", "Team D"],
    tooltip: {
        enabled: true,
        theme: "dark",
        fillSeriesColor: false,
    },
});
</script>
