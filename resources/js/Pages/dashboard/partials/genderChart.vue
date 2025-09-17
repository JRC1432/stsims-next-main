<template>
    <CustomCard
        title="Scholar Gender Chart"
        caption="Breakdown of scholars by gender across the program."
        :icon="IconUsersGroup"
        icon-color="!text-purple-600"
        background-color="!bg-purple-100"
    >
        <div class="flex flex-col gap-3 p-1 items-center">
            <ApexChart
                height="180"
                type="donut"
                :options="options"
                :series="series"
            />
            <div class="flex justify-evenly w-full">
                <div class="flex flex-col justify-center items-end">
                    <div class="flex items-center gap-1">
                        <IconGenderMale class="text-blue-400" />
                        <div class="text-gray-400">Male</div>
                    </div>
                    <div class="font-semibold text-[16px]">54,713</div>
                </div>
                <div class="flex flex-col justify-center items-end">
                    <div class="flex items-center gap-1">
                        <IconGenderFemale class="text-pink-400" />
                        <div class="text-gray-400">Female</div>
                    </div>
                    <div class="font-semibold text-[16px]">32,131</div>
                </div>
            </div>
        </div>
    </CustomCard>
</template>
<script setup>
import ApexChart from "vue3-apexcharts";
import CustomCard from "@/Components/Cards/chartCard.vue";
import {
    IconGenderMale,
    IconGenderFemale,
    IconUsersGroup,
} from "@tabler/icons-vue";
import { ref } from "vue";

const series = ref([55, 55]);

const options = ref({
    chart: {
        type: "donut",
        fontFamily: "inherit",
        foreColor: "#adb0bb",
    },
    colors: ["#F6339A", "#2B7FFF"],
    labels: ["Female", "Male"],
    plotOptions: {
        pie: {
            donut: {
                size: "70%",
                background: "transparent",
                labels: {
                    show: true,
                    name: {
                        show: true,
                        offsetY: 7,
                    },
                    value: {
                        show: false,
                    },
                },
            },
        },
    },
    stroke: {
        show: false,
    },
    dataLabels: {
        enabled: false,
    },
    legend: {
        show: false,
    },
    tooltip: {
        theme: "dark",
        fillSeriesColor: false,
    },
});
</script>
