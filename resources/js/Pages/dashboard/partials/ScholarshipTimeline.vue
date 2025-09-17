<template>
    <CustomCard
        title="Scholarship Program Awarded Through the Years"
        caption="Tracking scholarships awarded each year."
        :icon="IconPresentationAnalytics"
        icon-color="!text-blue-600"
        background-color="!bg-blue-100"
    >
        <div class="px-3 py-2 flex justify-center items-center">
            <div class="w-4/6">
                <ApexChart type="line" :options="options" :series="series" />
            </div>
            <div class="w-2/6 flex flex-col gap-5 p-2">
                <div class="flex items-center gap-2">
                    <Avatar
                        style="height: 43px; width: 43px"
                        class="flex justify-center w-fit !bg-blue-100 h-fit items-center !text-blue-500 !rounded-[10px]"
                    >
                        <IconGridDots size="30" />
                    </Avatar>
                    <div class="leading-[1.2rem]">
                        <div class="text-[20px] font-bold antialiased">
                            33,213
                        </div>
                        <div class="text-[12px] antialiased text-gray-400">
                            Total Scholarships
                        </div>
                    </div>
                </div>
                <div class="px-1 flex flex-col justify-center gap-3">
                    <div>
                        <div class="flex items-center gap-2">
                            <IconCaretRightFilled
                                size="15"
                                class="text-blue-500"
                            />
                            <div class="text-[14px] font-semibold">
                                Total of RA-7687
                            </div>
                        </div>
                        <div class="ml-6 text-[16px] text-gray-400">32,131</div>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <IconCaretRightFilled
                                size="15"
                                class="text-green-500"
                            />
                            <div class="text-[14px] font-semibold">
                                Total of RA-10612
                            </div>
                        </div>
                        <div class="ml-6 text-[16px] text-gray-400">41,323</div>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <IconCaretRightFilled
                                size="15"
                                class="text-rose-500"
                            />
                            <div class="text-[14px] font-semibold">
                                Total of MERIT
                            </div>
                        </div>
                        <div class="ml-6 text-[16px] text-gray-400">6,341</div>
                    </div>
                </div>
            </div>
        </div>
    </CustomCard>
</template>
<script setup>
import ApexChart from "vue3-apexcharts";
import CustomCard from "@/Components/Cards/chartCard.vue";
import {
    IconPresentationAnalytics,
    IconCaretRightFilled,
    IconGridDots,
} from "@tabler/icons-vue";
import { ref } from "vue";

const series = ref([
    {
        name: "RA-7687",
        data: [28, 120, 36, 90, 38, 85],
    },
    {
        name: "RA-10612",
        data: [50, 100, 65, 140, 32, 60],
    },
    {
        name: "MERIT",
        data: [100, 50, 130, 70, 135, 80],
    },
]);

const options = ref({
    chart: {
        toolbar: { show: false },
        height: 200,
        type: "line",
        fontFamily: "inherit",
        foreColor: "#adb0bb",
    },
    colors: ["#2563EB", "#22C55E", "#F43F5E"],
    stroke: {
        curve: "smooth",
        width: 3,
    },
    responsive: [
        {
            breakpoint: 2600, // for screens below 1200px
            options: {
                chart: {
                    width: "100%",
                    height: 250,
                },
                legend: {
                    position: "bottom",
                },
            },
        },
        {
            breakpoint: 1200, // for screens below 1200px
            options: {
                chart: {
                    width: "100%",
                },
                legend: {
                    position: "bottom",
                },
            },
        },
        {
            breakpoint: 992, // for screens below 992px (e.g., tablets)
            options: {
                chart: {
                    width: "100%",
                },
                legend: {
                    position: "bottom",
                    fontSize: "12px",
                },
            },
        },
        {
            breakpoint: 768, // for screens below 768px (e.g., small tablets or phones)
            options: {
                chart: {
                    width: "100%",
                },
                legend: {
                    show: false,
                },
            },
        },
        {
            breakpoint: 480, // for mobile phones
            options: {
                chart: {
                    width: "100%",
                    height: 250,
                },
                dataLabels: {
                    enabled: false,
                },
            },
        },
    ],
    dataLabels: { enabled: false },
    legend: { show: false },
    grid: {
        borderColor: "rgba(0,0,0,0.1)",
        strokeDashArray: 3,
        xaxis: {
            lines: {
                show: false,
            },
        },
        padding: {
            top: 0,
            right: 0,
            bottom: 0,
            left: 0,
        },
    },
    xaxis: {
        categories: [
            ["2000"],
            ["2001"],
            ["2002"],
            ["2003"],
            ["2004"],
            ["2005"],
        ],
        axisBorder: { show: false },
        axisTicks: { show: false },
    },
    yaxis: {
        tickAmount: 4,
    },
    tooltip: { theme: "dark" },
});
</script>
