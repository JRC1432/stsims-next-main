<template>
    <Head title="Dashboard"> </Head>
    <AppLayout>
        <div class="flex flex-col w-full h-full gap-2">
            <div class="lg:h-full w-full flex items-center justify-center">
                <div
                    class="grid grid-cols-1 w-full h-full gap-4 p-2 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 xl:auto-rows-fr"
                >
                    <InfoCard
                        v-for="(item, index) in info"
                        :key="index"
                        :title="item.title"
                        :span="item.span"
                        :background-color="item.backgroundColor"
                        :text-color="item.textColor"
                        :caption="item.caption"
                        :number="item.number"
                        class="md:col-span-2 !w-full lg:col-span-1"
                    >
                        <template #icon>
                            <component :is="item.icon"></component>
                        </template>
                    </InfoCard>

                    <Card
                        class="row-span-3 lg:col-span-1 md:col-span-2 rounded-[15px] lg:row-span-2 xl:row-span-3"
                    >
                        <template #header>
                            <VCalendar
                                transparent
                                borderless
                                class="py-1"
                                expanded
                                view="weekly"
                                :attributes="attrs"
                                title-position="left"
                            />
                            <hr class="border-slate-200 my-1" />
                        </template>
                        <template #content>
                            <div class="w-full flex flex-col p-3 gap-4">
                                <!-- Header: Title + Bell Icon -->
                                <div class="flex items-center justify-between">
                                    <div class="text-[16px] font-semibold">
                                        Reminders
                                    </div>
                                    <Avatar size="normal">
                                        <IconBellFilled size="16" />
                                    </Avatar>
                                </div>

                                <!-- Scrollable Reminders Panel -->
                                <div v-if="reminders" class="w-full">
                                    <ScrollPanel
                                        class="w-full h-[270px] min-[2080px]:h-[450px]"
                                    >
                                        <div
                                            v-for="(
                                                reminder, index
                                            ) in reminders"
                                            :key="index"
                                            class="bg-blue-100 w-full rounded-[10px] py-3 px-2 my-1"
                                        >
                                            {{ reminder }}
                                        </div>
                                    </ScrollPanel>
                                </div>

                                <!-- No Reminders -->
                                <div
                                    v-else
                                    class="w-full h-[270px] min-[2080px]:h-[450px] flex justify-center items-center text-gray-500"
                                >
                                    <div class="text-gray-400 font-semibold">
                                        No Reminders
                                    </div>
                                </div>
                            </div>
                        </template>
                    </Card>

                    <div class="md:col-span-2 md:row-span-2">
                        <ScholarshipTimeline />
                    </div>

                    <div class="md:row-span-2 md:col-span-2 lg:col-span-1">
                        <GenderChart />
                    </div>

                    <div class="md:row-span-2">
                        <CourseChart />
                    </div>
                    <div class="md:row-span-2">
                        <SchoolChart />
                    </div>

                    <div
                        class="md:col-span-2 md:row-span-2 lg:col-span-3 xl:col-span-2"
                    >
                        <QualifierTimeline />
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script setup>
import AppLayout from "@/Layouts/AuthenticatedLayout.vue";
import ScholarshipTimeline from "./partials/ScholarshipTimeline.vue";
import GenderChart from "./partials/genderChart.vue";
import SchoolChart from "./partials/schoolChart.vue";
import CourseChart from "./partials/courseChart.vue";
import QualifierTimeline from "./partials/QualifierTimeline.vue";
import { Head } from "@inertiajs/vue3";
import { reactive, ref, h } from "vue";
import { IconBellFilled } from "@tabler/icons-vue";

import InfoCard from "@/Components/Cards/InfoCard.vue";

const reminders = ref(false);

const info = reactive([
    {
        title: "Qualified Scholars",
        number: 4428,
        caption: "Users qualified recently",
        backgroundColor: "bg-blue-100",
        textColor: "!text-blue-600",
        icon: h(
            "svg",
            {
                xmlns: "http://www.w3.org/2000/svg",
                width: "35",
                height: "35",
                viewBox: "0 0 20 20",
            },
            [
                h("path", {
                    fill: "currentColor",
                    d: "M10 2a4 4 0 1 0 0 8a4 4 0 0 0 0-8m4.865 14.797c-1.071.683-2.454 1.064-3.962 1.171a1.5 1.5 0 0 0-.342-.529l-2-1.999A4.5 4.5 0 0 0 9 13.5a4.5 4.5 0 0 0-.758-2.5H15a2 2 0 0 1 2 2c0 1.691-.833 2.966-2.135 3.797M4.5 17c.786 0 1.512-.26 2.096-.697l2.55 2.55a.5.5 0 1 0 .708-.707l-2.55-2.55A3.5 3.5 0 1 0 4.5 17m0-1a2.5 2.5 0 1 1 0-5a2.5 2.5 0 0 1 0 5",
                }),
            ]
        ),
        span: "2025",
    },
    {
        title: "Registered Scholars",
        number: 14428,
        caption: "Students with active scholarships",
        backgroundColor: "bg-blue-100",
        textColor: "!text-blue-600",
        icon: h(
            "svg",
            {
                xmlns: "http://www.w3.org/2000/svg",
                width: "35",
                height: "35",
                viewBox: "0 0 28 28",
            },
            [
                h("path", {
                    fill: "currentColor",
                    d: "M9.5 14a4.5 4.5 0 1 0 0-9a4.5 4.5 0 0 0 0 9m7.6 7.619c.763.235 1.714.381 2.9.381c6 0 6-3.75 6-3.75A2.25 2.25 0 0 0 23.75 16h-6.656a3.24 3.24 0 0 1 .904 2.25v.555l-.003.083a5.5 5.5 0 0 1-.154.99a6.1 6.1 0 0 1-.74 1.74M23.5 10.5a3.5 3.5 0 1 1-7 0a3.5 3.5 0 0 1 7 0M2 18.25A2.25 2.25 0 0 1 4.25 16h10.5A2.25 2.25 0 0 1 17 18.25v.5S17 24 9.5 24S2 18.75 2 18.75z",
                }),
            ]
        ),
        span: "TOTAL",
    },
    {
        title: "Educational Institutions",
        number: 486,
        caption: "Users qualified recently",
        backgroundColor: "bg-green-100",
        textColor: "!text-green-600",
        icon: h(
            "svg",
            {
                xmlns: "http://www.w3.org/2000/svg",
                width: "35",
                height: "35",
                viewBox: "0 0 20 20",
            },
            [
                h("path", {
                    fill: "currentColor",
                    d: "M4 3.5A1.5 1.5 0 0 1 5.5 2h6A1.5 1.5 0 0 1 13 3.5V8h1.5A1.5 1.5 0 0 1 16 9.5v8a.5.5 0 0 1-.5.5H13v-3.5a.5.5 0 0 0-.5-.5h-5a.5.5 0 0 0-.5.5V18H4.5a.5.5 0 0 1-.5-.5zm2.75 3a.75.75 0 1 0 0-1.5a.75.75 0 0 0 0 1.5m.75 2.25a.75.75 0 1 0-1.5 0a.75.75 0 0 0 1.5 0m-.75 3.75a.75.75 0 1 0 0-1.5a.75.75 0 0 0 0 1.5m3.75-6.75a.75.75 0 1 0-1.5 0a.75.75 0 0 0 1.5 0M9.75 9.5a.75.75 0 1 0 0-1.5a.75.75 0 0 0 0 1.5m.75 2.25a.75.75 0 1 0-1.5 0a.75.75 0 0 0 1.5 0m2.25.75a.75.75 0 1 0 0-1.5a.75.75 0 0 0 0 1.5M12 15v3h-1.5v-3zm-2.5 0H8v3h1.5z",
                }),
            ]
        ),
        span: "ACTIVE",
    },
]);

const attrs = ref([
    {
        key: "today",
        highlight: true,
        dates: new Date(),
    },
]);
</script>

<style scoped>
.vc-container .vc-weekday-1,
.vc-container .vc-weekday-7 {
    color: #6366f1;
    margin-bottom: 0.3rem;
}
.vc-day {
    color: #3a3a3d;
}
::v-deep(.p-card-body) {
    padding: 0px !important;
}
</style>
