<template>
    <CustomCard
        title="Scholarship Program Awarded Through the Years"
        caption="Tracking scholarships awarded each year."
        :icon="IconUserShield"
        icon-color="!text-emerald-600"
        background-color="!bg-emerald-100"
    >
        <div class="px-3 py-2 flex">
            <div class="w-4/6">
                <ApexChart
                    type="bar"
                    width="530"
                    height="250"
                    :options="options"
                    :series="series"
                />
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
                            Total qualifiers for 2025
                        </div>
                    </div>
                </div>
                <div class="px-1 flex flex-col justify-center gap-3">
                    <div>
                        <div class="flex items-center gap-2">
                            <IconCaretRightFilled
                                size="15"
                                class="text-emerald-400"
                            />
                            <div class="text-[14px] font-semibold">
                                Verified Entries
                            </div>
                        </div>
                        <div class="ml-6 text-[16px] text-gray-400">32,131</div>
                    </div>

                    <div>
                        <div class="flex items-center gap-2">
                            <IconCaretRightFilled
                                size="15"
                                class="text-rose-300"
                            />
                            <div class="text-[14px] font-semibold">
                                Disqualified Qualifiers
                            </div>
                        </div>
                        <div class="ml-6 text-[16px] text-gray-400">6,341</div>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <IconCaretRightFilled
                                size="15"
                                class="text-gray-300"
                            />
                            <div class="text-[14px] font-semibold">
                                Under Review
                            </div>
                        </div>
                        <div class="ml-6 text-[16px] text-gray-400">41,323</div>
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
    IconUserShield,
    IconCaretRightFilled,
    IconGridDots,
} from "@tabler/icons-vue";
import { ref } from "vue";

const series = ref([
    {
        name: "Earnings this month",
        data: [1.5, 2.7, 2.2, 3.6, 1.5, 1.0],
    },
    {
        name: "Expense this month",
        data: [-1.8, -1.1, -2.5, -1.5, -0.6, -1.8],
    },
]);

// Chart Options
const options = ref({
    chart: {
        type: "bar",
        stacked: true,
        height: 310,
        toolbar: {
            show: false,
        },
        fontFamily: "inherit",
        foreColor: "#adb0bb",
    },
    responsive: [
        {
            breakpoint: 2600, // for screens below 1200px
            options: {
                chart: {
                    width: "100%",
                    height: "250",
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
    colors: ["#4FD9A7", "#FDA4AF"],
    plotOptions: {
        bar: {
            horizontal: false,
            barHeight: "60%",
            columnWidth: "20%",
            borderRadius: [6],
            borderRadiusApplication: "end",
            borderRadiusWhenStacked: "all",
        },
    },
    dataLabels: {
        enabled: false,
    },
    legend: {
        show: false,
    },
    grid: {
        borderColor: "rgba(0,0,0,0.1)",
        strokeDashArray: 3,
        xaxis: {
            lines: {
                show: false,
            },
        },
    },
    xaxis: {
        categories: [
            "16/08",
            "17/08",
            "18/08",
            "19/08",
            "20/08",
            "21/08",
            "22/08",
        ],
        axisBorder: {
            show: false,
        },
    },
    yaxis: {
        min: -5,
        max: 5,
        tickAmount: 4,
    },
    tooltip: {
        theme: "dark",
    },
});
</script>
