<template>
    <CustomCard
        title="Top Courses Among Scholars"
        caption="Courses with the highest number of scholar enrollments."
        :icon="IconSchool"
        icon-color="!text-cyan-600"
        background-color="!bg-cyan-100"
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
import { IconSchool } from "@tabler/icons-vue";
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
                    label: "Courses",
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
<!-- <template #header>
    <div class="px-3 py-2 flex items-center gap-3">
        <Avatar
            style="height: 50px; width: 50px"
            class="flex justify-center w-fit h-fit items-center !bg-indigo-100 !text-indigo-500 !rounded-[12px]"
        >
            <IconFileCertificate size="30" />
        </Avatar>
        <div>
            <div class="text-[16px] font-semibold">Most Courses</div>
            <span class="text-gray-400"
                >"Tracking scholarships awarded each year."</span
            >
        </div>
    </div>
</template>
<template #content>
    <ApexChart
        type="radialBar"
        height="260"
        :options="coursesOption"
        :series="courses"
    />
</template> -->
