<script setup>
import Card from "primevue/card";
import DataTable from "primevue/datatable";
import Column from "primevue/column";
import Dropdown from "primevue/dropdown";
import { computed, ref } from "vue";
import { usePage } from "@inertiajs/vue3";

const page = usePage();
const termRecords = computed(() => page.props.termRecords);
const grades = computed(() => page.props.grades);

const selectedSY = ref(null);

const schoolYears = computed(() => {
    const years = termRecords.value.map((record) => record.sy);
    return [...new Set(years)]; // remove duplicates
});

const filteredTermRecords = computed(() => {
    if (!selectedSY.value) return termRecords.value; // if no filter, show all
    return termRecords.value.filter((record) => record.sy === selectedSY.value);
});
</script>

<template>
    <div class="p-4">
        <div class="mb-4">
            <Dropdown
                v-model="selectedSY"
                :options="schoolYears"
                placeholder="Filter by School Year"
                showClear
                class="w-64"
            />
        </div>

        <div
            v-for="termrecord in filteredTermRecords"
            :key="termrecord.term_id"
            class="mb-4"
        >
            <Card>
                <template #title> Student Grade Report</template>
                <template #content>
                    <div class="mb-4">
                        <!-- <p><strong>Name:</strong> {{ termrecord.term_id }}</p> -->
                        <p><strong>School Year:</strong> {{ termrecord.sy }}</p>
                        <p><strong>Term:</strong> {{ termrecord.term }}</p>
                        <p>
                            <strong>Term Type:</strong>
                            {{ termrecord.term_type }}
                        </p>
                    </div>

                    <DataTable
                        :value="grades[termrecord.term_id] || []"
                        stripedRows
                        responsiveLayout="scroll"
                        class="p-datatable-sm"
                    >
                        <Column field="subject_code" header="Subject Code" />
                        <Column field="academic_type" header="Academic Type">
                            <template #body="slotProps">
                                {{
                                    slotProps.data.academic_type ? "Yes" : "No"
                                }}
                            </template>
                        </Column>
                        <Column field="unit" header="Units" />
                        <Column field="grade" header="Grade" />
                        <Column field="completion" header="Completion" />
                        <Column field="remarks" header="Remarks" />
                    </DataTable>
                </template>
                <template #footer>
                    <div class="flex justify-between">
                        <p>
                            <strong>Total Units:</strong>
                            {{ termrecord.total_units }}
                        </p>
                        <p><strong>GWA:</strong> {{ termrecord.gwa }}</p>
                    </div>
                </template>
            </Card>
        </div>
    </div>
</template>

<style scoped>
.p-card {
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}
</style>
