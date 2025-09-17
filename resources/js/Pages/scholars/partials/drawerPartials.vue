<template>
    <toastComponent />
    <DefaultDrawers v-model:visible="visible" @closeback="closeDrawer">
        <div class="flex h-full w-full flex-col md:flex-row gap-3 p-3">
            <div class="md:w-2/6 h-fit">
                <div
                    class="flex flex-col gap-3 w-full h-full p-3 border border-gray-200 rounded-[20px]"
                >
                    <div class="flex justify-between h-16">
                        <div
                            class="flex items-center gap-2 border border-blue-500 bg-blue-50 rounded-[15px] py-1 h-fit w-fit px-4"
                        >
                            <div class="text-[15px] flex-1 text-blue-500">
                                # {{ details.spas_id }}
                            </div>
                        </div>
                        <div
                            :class="[
                                'flex items-center gap-2 border rounded-[15px] py-1 h-fit w-fit px-4',
                                details.type === 'Undergraduate'
                                    ? 'bg-slate-50 border-slate-500 text-slate-500'
                                    : 'bg-stone-50 border-stone-500 text-stone-500',
                            ]"
                        >
                            <div
                                class="text-[15px] flex-1 flex items-center gap-1"
                            >
                                <IconPointFilled size="18" />
                                <div>{{ details.type }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="flex flex-col items-center gap-8">
                        <div class="flex flex-col gap-4 items-center">
                            <Avatar
                                :label="
                                    details.lastname.charAt(0).toUpperCase()
                                "
                                style="
                                    background-color: #dee9fc;
                                    color: #1a2551;
                                "
                                class="!h-[8rem] !w-[8rem] !text-[70px] !rounded-[1000px]"
                            />
                            <div class="text-[25px] antialiased">
                                {{ details.fullname }}
                            </div>
                        </div>
                        <div
                            class="grid grid-cols-1 md:grid-cols-2 grid-rows-3 gap-4 w-full"
                        >
                            <div class="flex items-center gap-2 p-2">
                                <Avatar
                                    class="!h-[2.5rem] !w-[2.5rem] !rounded-[15px] border border-blue-700 !bg-blue-50"
                                >
                                    <IconDeviceMobile
                                        size="20"
                                        class="text-blue-700"
                                    />
                                </Avatar>
                                <div class="">
                                    <div class="text-xs text-gray-400">
                                        Contact No.
                                    </div>
                                    <div class="text-[15px]">
                                        {{ details.contact_no }}
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 p-2">
                                <div>
                                    <Avatar
                                        class="!h-[2.5rem] !w-[2.5rem] !rounded-[15px] border border-blue-700 !bg-blue-50"
                                    >
                                        <IconMail
                                            size="20"
                                            class="text-blue-700"
                                        />
                                    </Avatar>
                                </div>
                                <div class="truncate">
                                    <div class="text-xs text-gray-400">
                                        Email
                                    </div>
                                    <div
                                        class="text-[15px] text-nowrap"
                                        v-tooltip.bottom="{
                                            value: details.email,
                                            pt: {
                                                text: '!text-nowrap !w-fit',
                                            },
                                        }"
                                    >
                                        {{ details.email }}
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 p-2">
                                <Avatar
                                    class="!h-[2.5rem] !w-[2.5rem] !rounded-[15px] border border-blue-700 !bg-blue-50"
                                >
                                    <IconRosetteDiscountCheck
                                        size="20"
                                        class="text-blue-700"
                                    />
                                </Avatar>
                                <div class="">
                                    <div class="text-xs text-gray-400">
                                        Status
                                    </div>
                                    <div
                                        class="text-[15px]"
                                        :style="{
                                            color: '#' + details.status_others,
                                        }"
                                    >
                                        {{ details.status_name }}
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 p-2">
                                <Avatar
                                    class="!h-[2.5rem] !w-[2.5rem] !rounded-[15px] border border-blue-700 !bg-blue-50"
                                >
                                    <IconCalendar
                                        size="20"
                                        class="text-blue-700"
                                    />
                                </Avatar>
                                <div class="">
                                    <div class="text-xs text-gray-400">
                                        Year Award
                                    </div>
                                    <div class="text-[15px]">
                                        {{ details.awarded_year }}
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 p-2">
                                <Avatar
                                    class="!h-[2.5rem] !w-[2.5rem] !rounded-[15px] border border-blue-700 !bg-blue-50"
                                >
                                    <IconSchool
                                        size="20"
                                        class="text-blue-700"
                                    />
                                </Avatar>
                                <div class="">
                                    <div class="text-xs text-gray-400">
                                        Program
                                    </div>
                                    <div class="text-[15px]">
                                        {{ details.program_name }}
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 p-2">
                                <Avatar
                                    class="!h-[2.5rem] !w-[2.5rem] !rounded-[15px] border border-blue-700 !bg-blue-50"
                                >
                                    <IconScript
                                        size="20"
                                        class="text-blue-700"
                                    />
                                </Avatar>
                                <div class="">
                                    <div class="text-xs text-gray-400">
                                        Sub Program
                                    </div>
                                    <div class="text-[15px]">
                                        {{ details.dropdown_name }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div
                        class="flex items-center gap-2 bg-gray-50 h-full rounded-[15px]"
                    >
                        <div class="flex flex-col h-full w-full p-4 gap-4">
                            <div class="flex items-center gap-2">
                                <IconFileCode size="20" />
                                <div class="text-sm font-semibold">
                                    Activity Logs
                                </div>
                            </div>
                            <div class="">
                                <div
                                    v-for="item in page.props.activity_logs"
                                    :key="item.id"
                                >
                                    <div
                                        class="m-2 p-2 flex flex-col border-gray-200 border rounded-[15px] gap-3"
                                    >
                                        <div class="flex justify-between">
                                            <div class="text-xs">
                                                Updated by:
                                                {{ item.profile.fname }}
                                                {{ item.profile.lname }}
                                            </div>
                                            <div class="text-xs text-gray-500">
                                                {{ item.created_at }}
                                            </div>
                                        </div>
                                        <div class="flex">
                                            <table class="w-full">
                                                <thead>
                                                    <tr class="bg-gray-100">
                                                        <th
                                                            class="px-2 py-1 text-center border border-gray-300"
                                                        >
                                                            Field
                                                        </th>
                                                        <th
                                                            class="px-2 py-1 text-center border border-gray-300"
                                                        >
                                                            Previous Value
                                                        </th>
                                                        <th
                                                            class="px-2 py-1 border border-gray-300"
                                                        >
                                                            <div
                                                                class="flex justify-center"
                                                            >
                                                                <IconSettings
                                                                    size="20"
                                                                />
                                                            </div>
                                                        </th>
                                                        <th
                                                            class="px-2 py-1 text-center border border-gray-300"
                                                        >
                                                            New Value
                                                        </th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr
                                                        v-for="(
                                                            value, key
                                                        ) in item.changes"
                                                        :key="key"
                                                    >
                                                        <td
                                                            class="px-2 py-1 border border-gray-300 font-medium text-center uppercase"
                                                        >
                                                            {{ key }}
                                                        </td>
                                                        <td
                                                            class="px-2 py-1 border border-gray-300 text-center"
                                                        >
                                                            <span
                                                                v-if="
                                                                    item.previous &&
                                                                    item
                                                                        .previous[
                                                                        key
                                                                    ]
                                                                "
                                                            >
                                                                {{
                                                                    item
                                                                        .previous[
                                                                        key
                                                                    ]
                                                                }}
                                                            </span>
                                                        </td>
                                                        <td
                                                            class="px-2 py-1 border border-gray-300 text-center"
                                                        >
                                                            <div
                                                                class="flex justify-center"
                                                            >
                                                                <IconArrowBadgeRightFilled
                                                                    size="20"
                                                                />
                                                            </div>
                                                        </td>
                                                        <td
                                                            class="px-2 py-1 border border-gray-300 text-center"
                                                        >
                                                            {{ value }}
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>

                                            <!-- <ul>
                                                <li
                                                    v-for="(
                                                        value, key
                                                    ) in item.changes"
                                                    :key="key"
                                                >
                                                    <strong>{{ key }}</strong
                                                    >:
                                                    <div
                                                        v-if="
                                                            item.previous &&
                                                            item.previous[key]
                                                        "
                                                        class="flex items-center gap-2"
                                                    >
                                                        <div>{{ value }}</div>
                                                        <IconArrowNarrowRight />
                                                        <div>
                                                            {{
                                                                item.previous[
                                                                    key
                                                                ]
                                                            }}
                                                        </div>
                                                    </div>
                                                </li>
                                            </ul> -->
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="w-full h-full md:w-4/6 flex flex-col md:overflow-auto">
                <div class="flex flex-col">
                    <div class="flex justify-between items-center mb-4">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <IconSearch size="30" class="text-blue-500" />
                                <div>
                                    <div class="text-xl">Scholar Details</div>
                                    <p class="text-sm text-gray-500">
                                        "View and manage complete information
                                        about the selected scholar".
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="flex gap-3 mb-3">
                        <div class="flex gap-3">
                            <Button
                                @click="value = '0'"
                                class="!px-5 !rounded-[15px] h-full flex"
                                :outlined="value !== '0'"
                            >
                                <IconUserQuestion size="25"></IconUserQuestion>
                                <div class="text-xs">Scholar Info</div>
                            </Button>
                            <Button
                                @click="value = '1'"
                                class="!px-5 !rounded-[15px] h-full flex"
                                :outlined="value !== '1'"
                            >
                                <IconFileCertificate
                                    size="25"
                                ></IconFileCertificate>
                                <div class="text-xs">Enrollments</div>
                            </Button>
                            <Button
                                @click="value = '2'"
                                class="!px-5 !rounded-[15px] h-full flex"
                                :outlined="value !== '2'"
                            >
                                <IconWallet size="25"></IconWallet>
                                <div class="text-xs">Financials</div>
                            </Button>
                        </div>
                        <div class="flex-1"></div>
                    </div>
                </div>
                <div class="flex-1 h-fit md:overflow-auto">
                    <Tabs v-model:value="value">
                        <TabPanels>
                            <TabPanel value="0">
                                <div class="flex flex-col gap-5">
                                    <div
                                        class="w-full p-5 rounded-2xl flex justify-center"
                                    >
                                        <div
                                            class="w-100 md:w-3/5 flex flex-col gap-5"
                                        >
                                            <div
                                                class="w-full flex items-center justify-between"
                                            >
                                                <div
                                                    class="flex items-center gap-3"
                                                >
                                                    <IconUserCircle size="24" />
                                                    <div
                                                        class="text-sm font-semibold"
                                                    >
                                                        Personal Information
                                                    </div>
                                                </div>

                                                <div>
                                                    <Button
                                                        v-if="editScholar"
                                                        class="!p-0 !rounded-[10px]"
                                                        @click="
                                                            editScholar = false
                                                        "
                                                    >
                                                        <div
                                                            class="px-5 p-2 flex items-center gap-2"
                                                        >
                                                            <IconUserEdit
                                                                size="20"
                                                            />
                                                            <div
                                                                class="!text-[12px]"
                                                            >
                                                                Edit Scholar
                                                            </div>
                                                        </div>
                                                    </Button>
                                                    <div
                                                        v-else
                                                        class="flex gap-2"
                                                    >
                                                        <Button
                                                            class="!p-0 !rounded-[10px]"
                                                            severity="danger"
                                                            outlined
                                                            @click="
                                                                editScholar = true
                                                            "
                                                        >
                                                            <div
                                                                class="px-5 p-2 flex items-center gap-2"
                                                            >
                                                                <IconX
                                                                    size="20"
                                                                />
                                                                <div
                                                                    class="!text-[12px]"
                                                                >
                                                                    Close
                                                                </div>
                                                            </div>
                                                        </Button>
                                                        <Button
                                                            class="!p-0 !rounded-[10px]"
                                                            @click="
                                                                updateScholar()
                                                            "
                                                        >
                                                            <div
                                                                class="px-5 p-2 flex items-center gap-2"
                                                            >
                                                                <IconUserEdit
                                                                    size="20"
                                                                />
                                                                <div
                                                                    class="!text-[12px]"
                                                                >
                                                                    Update
                                                                </div>
                                                            </div>
                                                        </Button>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="w-full">
                                                <inputComponent
                                                    label="SPAS ID"
                                                    v-model="updateInfo.spas_id"
                                                    :disable="editScholar"
                                                ></inputComponent>
                                            </div>
                                            <div
                                                class="flex justify-between w-full gap-5"
                                            >
                                                <div class="md:w-4/12">
                                                    <inputComponent
                                                        label="Last Name"
                                                        v-model="
                                                            updateInfo.lname
                                                        "
                                                        :disable="editScholar"
                                                    ></inputComponent>
                                                </div>
                                                <div class="md:w-4/12">
                                                    <inputComponent
                                                        label="First Name"
                                                        v-model="
                                                            updateInfo.fname
                                                        "
                                                        :disable="editScholar"
                                                    ></inputComponent>
                                                </div>
                                                <div class="md:w-3/12">
                                                    <inputComponent
                                                        label="Middle Name"
                                                        v-model="
                                                            updateInfo.mname
                                                        "
                                                        :disable="editScholar"
                                                    ></inputComponent>
                                                </div>
                                                <div class="md:w-1/12">
                                                    <inputComponent
                                                        label="Suffix"
                                                        v-model="
                                                            updateInfo.suffix
                                                        "
                                                        :disable="editScholar"
                                                    ></inputComponent>
                                                </div>
                                            </div>
                                            <div
                                                class="flex justify-between w-full gap-5"
                                            >
                                                <div class="md:w-3/6">
                                                    <inputComponent
                                                        label="Birthday"
                                                        type="date"
                                                        v-model="
                                                            updateInfo.birthdate
                                                        "
                                                        :disable="editScholar"
                                                    ></inputComponent>
                                                </div>
                                                <div class="md:w-3/6">
                                                    <SelectInputComponent
                                                        label="Sex"
                                                        :option="options"
                                                        v-model="updateInfo.sex"
                                                        :disable="editScholar"
                                                    ></SelectInputComponent>
                                                </div>
                                            </div>
                                            <div class="w-full">
                                                <inputComponent
                                                    label="Contact No."
                                                    v-model="updateInfo.contact"
                                                    :disable="editScholar"
                                                ></inputComponent>
                                            </div>
                                            <div class="w-full">
                                                <inputComponent
                                                    label="Email Address"
                                                    v-model="updateInfo.email"
                                                    :disable="editScholar"
                                                ></inputComponent>
                                            </div>
                                            <div
                                                class="w-full flex items-center gap-3"
                                            >
                                                <IconMapPin size="24" />
                                                <div
                                                    class="text-sm font-semibold"
                                                >
                                                    Address Information
                                                </div>
                                            </div>
                                            <div class="w-full">
                                                <inputComponent
                                                    label="Adrress No."
                                                    v-model="updateInfo.address"
                                                    :disable="editScholar"
                                                ></inputComponent>
                                            </div>
                                            <div
                                                class="flex justify-between w-full gap-5"
                                            >
                                                <div class="md:w-3/6">
                                                    <inputComponent
                                                        label="Barangay"
                                                        type="auto"
                                                        v-model="
                                                            updateInfo.barangay
                                                        "
                                                        @complete="
                                                            searchAddress
                                                        "
                                                        :option="
                                                            page.props.search
                                                        "
                                                        type-search="barangay"
                                                        :disable="editScholar"
                                                    >
                                                        <template
                                                            #option="option"
                                                        >
                                                            <div
                                                                class="flex items-center"
                                                            >
                                                                <div>
                                                                    {{
                                                                        option.name
                                                                    }}
                                                                    -
                                                                    {{
                                                                        option.municipal
                                                                    }}
                                                                </div>
                                                            </div>
                                                        </template>
                                                    </inputComponent>
                                                </div>
                                                <div class="md:w-3/6">
                                                    <inputComponent
                                                        label="Municipality"
                                                        type="auto"
                                                        v-model="
                                                            updateInfo.municipality
                                                        "
                                                        :disable="editScholar"
                                                        @complete="
                                                            searchAddress
                                                        "
                                                        :option="
                                                            page.props.search
                                                        "
                                                        type-search="municipal"
                                                    ></inputComponent>
                                                </div>
                                            </div>

                                            <div class="w-full">
                                                <inputComponent
                                                    label="Province"
                                                    type="auto"
                                                    v-model="
                                                        updateInfo.province
                                                    "
                                                    @complete="searchAddress"
                                                    :disable="editScholar"
                                                    :option="page.props.search"
                                                    type-search="province"
                                                ></inputComponent>
                                            </div>
                                            <div class="w-full">
                                                <inputComponent
                                                    label="Region"
                                                    type="auto"
                                                    v-model="updateInfo.region"
                                                    @complete="searchAddress"
                                                    :disable="editScholar"
                                                    :option="page.props.search"
                                                    type-search="region"
                                                ></inputComponent>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </TabPanel>
                            <TabPanel value="1">
                                <div
                                    class="p-4"
                                    v-show="
                                        termRecords && termRecords.length > 0
                                    "
                                >
                                    <div
                                        class="flex justify-between items-center w-full mb-4"
                                    >
                                        <Dropdown
                                            v-model="selectedSY"
                                            :options="schoolYears"
                                            placeholder="Filter by School Year"
                                            showClear
                                            class="w-64"
                                        />
                                        <ButtonComponent
                                            color="primary"
                                            @click="createGrades"
                                            icon="pi pi-plus"
                                            label="Add New Term Record"
                                            class="p-button-rounded"
                                        />
                                    </div>

                                    <div
                                        v-for="termrecord in filteredTermRecords"
                                        :key="termrecord.term_id"
                                        class="mb-4"
                                    >
                                        <Card>
                                            <template #title>
                                                <div
                                                    class="flex justify-between items-center w-full"
                                                >
                                                    <span
                                                        >Student Grade
                                                        Report</span
                                                    >
                                                    <ButtonComponent
                                                        color="primary"
                                                        @click="
                                                            editGrades(
                                                                termrecord
                                                            )
                                                        "
                                                        icon="pi pi-pencil"
                                                        class="p-button-rounded"
                                                    />
                                                </div>
                                            </template>
                                            <template #content>
                                                <div class="mb-4">
                                                    <!-- <p><strong>Name:</strong> {{ termrecord.term_id }}</p> -->
                                                    <p>
                                                        <strong
                                                            >School
                                                            Year:</strong
                                                        >
                                                        {{ termrecord.sy }}
                                                    </p>
                                                    <p>
                                                        <strong>Term:</strong>
                                                        {{ termrecord.term }}
                                                    </p>
                                                    <p>
                                                        <strong
                                                            >Term Type:</strong
                                                        >
                                                        {{
                                                            termrecord.term_type
                                                        }}
                                                    </p>
                                                </div>

                                                <DataTable
                                                    :value="
                                                        grades[
                                                            termrecord.term_id
                                                        ] || []
                                                    "
                                                    stripedRows
                                                    responsiveLayout="scroll"
                                                    class="p-datatable-sm"
                                                >
                                                    <Column
                                                        field="subject_code"
                                                        header="Subject Code"
                                                    />
                                                    <Column
                                                        field="academic_type"
                                                        header="Academic Type"
                                                    >
                                                        <template
                                                            #body="slotProps"
                                                        >
                                                            {{
                                                                slotProps.data
                                                                    .academic_type
                                                                    ? "Yes"
                                                                    : "No"
                                                            }}
                                                        </template>
                                                    </Column>
                                                    <Column
                                                        field="unit"
                                                        header="Units"
                                                    />
                                                    <Column
                                                        field="grade"
                                                        header="Grade"
                                                    />
                                                    <Column
                                                        field="completion"
                                                        header="Completion"
                                                    />
                                                    <Column
                                                        field="remarks"
                                                        header="Remarks"
                                                    />
                                                </DataTable>
                                            </template>
                                            <template #footer>
                                                <div
                                                    class="flex justify-between"
                                                >
                                                    <p>
                                                        <strong
                                                            >Total
                                                            Units:</strong
                                                        >
                                                        {{
                                                            termrecord.total_units
                                                        }}
                                                    </p>
                                                    <p>
                                                        <strong>GWA:</strong>
                                                        {{ termrecord.gwa }}
                                                    </p>
                                                </div>
                                            </template>
                                        </Card>
                                    </div>
                                </div>

                                <div
                                    class="p-4"
                                    v-show="
                                        !termRecords || termRecords.length === 0
                                    "
                                >
                                    <h2
                                        class="text-2xl font-bold mb-6 text-gray-800"
                                    >
                                        Grade Inputs
                                    </h2>

                                    <form @submit.prevent="submitGrades">
                                        <!-- Top Filters -->
                                        <div class="flex flex-wrap gap-4 mb-6">
                                            <selectInputComponent
                                                id="termtype"
                                                :option="termtypeOptions"
                                                v-model="gradesForm.termtype"
                                                :filter="true"
                                                placeholder="Select Term Type"
                                                class="flex-1 min-w-[200px]"
                                            />

                                            <selectInputComponent
                                                id="term"
                                                :option="termOptions"
                                                v-model="gradesForm.term"
                                                :filter="true"
                                                placeholder="Select Term"
                                                class="flex-1 min-w-[200px]"
                                            />

                                            <InputMask
                                                label="School Year"
                                                v-model="gradesForm.sy"
                                                mask="9999-9999"
                                                placeholder="e.g., 2024-2025"
                                                class="flex-1 min-w-[200px]"
                                            />
                                        </div>

                                        <!-- Input Fields -->
                                        <div
                                            class="p-fluid mb-6 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4"
                                        >
                                            <inputComponent
                                                v-model="newSubject.subjectCode"
                                                placeholder="Subject Code"
                                                type="text"
                                            />

                                            <div
                                                class="flex items-center col-span-2 sm:col-span-1"
                                            >
                                                <Checkbox
                                                    v-model="
                                                        newSubject.academic
                                                    "
                                                    :binary="true"
                                                />
                                                <label
                                                    class="ml-2 text-sm sm:text-base text-gray-700"
                                                >
                                                    Academic (Included in GWA)
                                                </label>
                                            </div>

                                            <inputComponent
                                                v-model="newSubject.units"
                                                placeholder="Units"
                                                type="number"
                                            />

                                            <inputComponent
                                                v-model="newSubject.grade"
                                                placeholder="Grade"
                                                type="text"
                                            />

                                            <inputComponent
                                                v-model="newSubject.completion"
                                                placeholder="Completion"
                                                type="text"
                                            />

                                            <inputComponent
                                                v-model="newSubject.remarks"
                                                placeholder="Remarks"
                                                type="text"
                                            />
                                        </div>

                                        <!-- Add Button -->
                                        <div class="flex justify-end mb-6">
                                            <ButtonComponent
                                                label="Add Subject"
                                                icon="pi pi-plus"
                                                class="!bg-blue-600 hover:!bg-blue-700 text-white px-6 py-2 rounded-md"
                                                @click="addSubject"
                                                type="button"
                                            />
                                        </div>

                                        <!-- Subject Table -->
                                        <DataTable
                                            :value="subjects"
                                            class="p-datatable-gridlines shadow-md rounded-md overflow-hidden"
                                            responsiveLayout="scroll"
                                        >
                                            <Column
                                                field="subjectCode"
                                                header="Subject Code"
                                            />
                                            <Column
                                                field="academic"
                                                header="Academic"
                                            >
                                                <template #body="slotProps">
                                                    <span>{{
                                                        slotProps.data.academic
                                                            ? "Yes"
                                                            : "No"
                                                    }}</span>
                                                </template>
                                            </Column>
                                            <Column
                                                field="units"
                                                header="Units"
                                            />
                                            <Column
                                                field="grade"
                                                header="Grade"
                                            />
                                            <Column
                                                field="completion"
                                                header="Completion"
                                            />
                                            <Column
                                                field="remarks"
                                                header="Remarks"
                                            />
                                            <Column header="Action">
                                                <template #body="slotProps">
                                                    <div
                                                        class="flex justify-center"
                                                    >
                                                        <Button
                                                            icon="pi pi-trash"
                                                            class="p-button-danger"
                                                            @click="
                                                                deleteSubject(
                                                                    slotProps.index
                                                                )
                                                            "
                                                        />
                                                    </div>
                                                </template>
                                            </Column>
                                        </DataTable>

                                        <!-- Total Units and GWA -->
                                        <div
                                            class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-6"
                                        >
                                            <div>
                                                <label
                                                    class="block mb-1 font-semibold text-gray-700"
                                                    >Total Units:</label
                                                >
                                                <InputText
                                                    :value="totalUnits"
                                                    disabled
                                                    type="number"
                                                    class="w-full bg-gray-100"
                                                    v-model="
                                                        gradesForm.totalUnits
                                                    "
                                                />
                                            </div>
                                            <div>
                                                <label
                                                    class="block mb-1 font-semibold text-gray-700"
                                                    >GWA:</label
                                                >
                                                <InputText
                                                    :value="gwa"
                                                    disabled
                                                    type="text"
                                                    class="w-full bg-gray-100"
                                                    v-model="gradesForm.gwa"
                                                />
                                            </div>
                                        </div>

                                        <!-- Submit Button -->
                                        <div class="flex justify-center mt-8">
                                            <ButtonComponent
                                                type="submit"
                                                label="Submit"
                                                class="w-full"
                                            />
                                        </div>
                                    </form>
                                </div>
                            </TabPanel>
                            <TabPanel value="2"> </TabPanel>
                        </TabPanels>
                    </Tabs>
                </div>
            </div>
        </div>
    </DefaultDrawers>

    <Dialog v-model:visible="editModal" modal header="Update Grade Inputs">
        <div class="p-4">
            <form @submit.prevent="submitGrades">
                <!-- Top Filters -->
                <div class="flex flex-wrap gap-4 mb-6" v-if="isEditing">
                    <InputText
                        label="Term Type"
                        :value="
                            gradesForm.termtype?.name || gradesForm.termtype
                        "
                        disabled
                    />

                    <InputText
                        label="Term"
                        :value="gradesForm.term?.name || gradesForm.term"
                        disabled
                    />

                    <InputText
                        label="School Year"
                        v-model="gradesForm.sy"
                        disabled
                    />
                </div>

                <div class="flex flex-wrap gap-4 mb-6" v-else>
                    <selectInputComponent
                        id="termtype"
                        :option="termtypeOptions"
                        v-model="gradesForm.termtype"
                        :filter="true"
                        placeholder="Select Term Type"
                        class="flex-1 min-w-[200px]"
                    />
                    <selectInputComponent
                        id="term"
                        :option="termOptions"
                        v-model="gradesForm.term"
                        :filter="true"
                        placeholder="Select Term"
                        class="flex-1 min-w-[200px]"
                    />
                    <InputMask
                        label="School Year"
                        v-model="gradesForm.sy"
                        mask="9999-9999"
                        placeholder="e.g., 2024-2025"
                        class="flex-1 min-w-[200px]"
                    />
                </div>

                <!-- Input Fields -->
                <div
                    class="p-fluid mb-6 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4"
                >
                    <inputComponent
                        v-model="newSubject.subjectCode"
                        placeholder="Subject Code"
                        type="text"
                    />

                    <div class="flex items-center col-span-2 sm:col-span-1">
                        <Checkbox
                            v-model="newSubject.academic"
                            :binary="true"
                        />
                        <label class="ml-2 text-sm sm:text-base text-gray-700">
                            Academic (Included in GWA)
                        </label>
                    </div>

                    <inputComponent
                        v-model="newSubject.units"
                        placeholder="Units"
                        type="number"
                    />

                    <inputComponent
                        v-model="newSubject.grade"
                        placeholder="Grade"
                        type="text"
                    />

                    <inputComponent
                        v-model="newSubject.completion"
                        placeholder="Completion"
                        type="text"
                    />

                    <inputComponent
                        v-model="newSubject.remarks"
                        placeholder="Remarks"
                        type="text"
                    />
                </div>

                <!-- Add Button -->
                <div class="flex justify-end mb-6">
                    <ButtonComponent
                        label="Add Subject"
                        icon="pi pi-plus"
                        class="!bg-blue-600 hover:!bg-blue-700 text-white px-6 py-2 rounded-md"
                        @click="addSubject"
                        type="button"
                    />
                </div>

                <!-- Subject Table -->
                <DataTable
                    :value="subjects"
                    class="p-datatable-gridlines shadow-md rounded-md overflow-hidden"
                    responsiveLayout="scroll"
                >
                    <Column field="subjectCode" header="Subject Code" />
                    <Column field="academic" header="Academic">
                        <template #body="slotProps">
                            <span>{{
                                slotProps.data.academic ? "Yes" : "No"
                            }}</span>
                        </template>
                    </Column>
                    <Column field="units" header="Units" />
                    <Column field="grade" header="Grade" />
                    <Column field="completion" header="Completion" />
                    <Column field="remarks" header="Remarks" />
                    <Column header="Action">
                        <template #body="slotProps">
                            <div class="flex justify-center">
                                <!-- <Button
                                    icon="pi pi-trash"
                                    class="p-button-danger"
                                    @click="deleteSubject(slotProps.index)"
                                /> -->
                                <Button
                                    icon="pi pi-trash"
                                    class="p-button-danger"
                                    @click="removeSubject(slotProps.data.id)"
                                />
                            </div>
                        </template>
                    </Column>
                </DataTable>

                <!-- Total Units and GWA -->
                <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <label class="block mb-1 font-semibold text-gray-700"
                            >Total Units:</label
                        >
                        <InputText
                            :value="totalUnits"
                            disabled
                            type="number"
                            class="w-full bg-gray-100"
                            v-model="gradesForm.totalUnits"
                        />
                    </div>
                    <div>
                        <label class="block mb-1 font-semibold text-gray-700"
                            >GWA:</label
                        >
                        <InputText
                            :value="gwa"
                            disabled
                            type="text"
                            class="w-full bg-gray-100"
                            v-model="gradesForm.gwa"
                        />
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="flex justify-center mt-8">
                    <ButtonComponent
                        type="submit"
                        label="Submit"
                        class="w-full"
                    />
                </div>
            </form>
        </div>
    </Dialog>
</template>

<script setup>
import {
    IconIdBadge2,
    IconDeviceMobile,
    IconPointFilled,
    IconMail,
    IconRosetteDiscountCheck,
    IconCalendar,
    IconArrowBadgeRightFilled,
    IconUserUp,
    IconMapPin,
    IconSignRight,
    IconSettings,
    IconSearch,
    IconUserCircle,
    IconBuildings,
    IconScript,
    IconBuildingArch,
    IconMapPin2,
    IconSchool,
    IconHome,
    IconX,
    IconFileCode,
    IconFileInvoice,
    IconSend,
    IconFileCertificate,
    IconAddressBook,
    IconDeviceDesktopAnalytics,
    IconWallet,
    IconUserQuestion,
    IconUserEdit,
    IconArrowNarrowRight,
} from "@tabler/icons-vue";

import DefaultDrawers from "@/Components/drawers/DefaultDrawers.vue";
import selectInputComponent from "@/Components/selectInputComponent.vue";
import SelectInputComponent from "@/Components/selectInputComponent.vue";
import inputComponent from "@/Components/inputComponent.vue";
import toastComponent from "@/Components/toastComponent.vue";
import { onMounted, ref, watch, computed } from "vue";
import { useForm, router, usePage } from "@inertiajs/vue3";
import { useToast } from "primevue/usetoast";
import DataTable from "primevue/datatable";
import Column from "primevue/column";
import ButtonComponent from "@/Components/ButtonComponent.vue";
import Checkbox from "primevue/checkbox";
import InputText from "primevue/inputtext";
import Card from "primevue/card";
import Dialog from "primevue/dialog";

const toast = useToast();
const page = usePage();

const value = ref("0");
const visible = defineModel("visible");
const editScholar = ref(true);
const termRecords = computed(() => page.props.termRecords);
const selectedSY = ref(null);
const editModal = ref(false);
const isEditing = ref(false);
const currentTermId = ref(null);
const isExisting = ref(false);

// sy cOmputed property with null check:
const schoolYears = computed(() => {
    if (!termRecords.value || !Array.isArray(termRecords.value)) {
        return [];
    }
    const years = termRecords.value.map((record) => record.sy);
    return [...new Set(years)]; // remove duplicates
});

// FILTER Term Records:
const filteredTermRecords = computed(() => {
    if (!termRecords.value || !Array.isArray(termRecords.value)) {
        return [];
    }
    if (!selectedSY.value) return termRecords.value; // if no filter, show all
    return termRecords.value.filter((record) => record.sy === selectedSY.value);
});

//  Add a null check to avoid errors if grades is undefined
const grades = computed(() => {
    return page.props.grades || {};
});

const props = defineProps({
    details: {
        type: Object,
        required: true,
    },
});

const options = ref([
    { name: "Female", value: "F" },
    { name: "Male", value: "M" },
]);

const termOptions = [
    { name: "1st Term", value: "1" },
    { name: "2nd Term", value: "2" },
    { name: "3rd Term", value: "3" },
    { name: "4th Term", value: "4" },
    { name: "5th Term", value: "5" },
];
const termtypeOptions = [
    { name: "Semestral", value: "2" },
    { name: "Trimestral", value: "3" },
    { name: "Quarterly", value: "4" },
    { name: "Summer", value: "5" },
];

const gradesForm = useForm({
    term: null,
    termtype: null,
    sy: null,
    totalUnits: null,
    gwa: null,
});

const updateInfo = useForm({
    spas_id: null,
    fname: null,
    mname: null,
    lname: null,
    suffix: null,
    contact: null,
    email: null,
    birthdate: null,
    sex: null,
    address: null,
    barangay: [],
    municipality: [],
    province: [],
    region: [],
});

// State
const subjects = ref([]);
const newSubject = ref({
    subjectCode: "",
    academic: false,
    units: null,
    grade: null,
    completion: "",
    remarks: "",
});

const updateScholar = () => {
    updateInfo.put(
        route("scholars.update", {
            scholar: props.details.spas_id,
        }),
        {
            onSuccess: () => {
                editScholar.value = true;
                toast.add({
                    severity: page.props.flash.status,
                    summary: "Success",
                    detail: page.props.flash.message,
                    group: "bc",
                    life: 3000,
                });
            },
        }
    );
};

const searchAddress = (event, type) => {
    router.visit(
        route("scholars.show", {
            scholar: props.details.spas_id,
            search: event,
            type: type,
        }),
        {
            preserveState: true,
            preserveScroll: true,
            replace: false,
            only: ["search"],
        }
    );
};

watch(
    () => page.props.selectedScholar,
    (newVal) => {
        if (!newVal) return;
        if (updateInfo.spas_id) return;
        updateInfo.spas_id = newVal.spas_id;
        updateInfo.fname = newVal.firstname;
        updateInfo.mname = newVal.middlename;
        updateInfo.lname = newVal.lastname;
        updateInfo.suffix = newVal.suffix;
        updateInfo.contact = newVal.contact_no;
        updateInfo.email = newVal.email;
        updateInfo.birthdate = newVal.raw_birthday;
        updateInfo.sex = newVal.sex;
        updateInfo.address = newVal.address;
        updateInfo.barangay = newVal.barangay;
        updateInfo.municipality = newVal.municipality;
        updateInfo.province = newVal.province;
        updateInfo.region = newVal.region;
    },
    { deep: true }
);

function closeDrawer() {
    const prev = localStorage.getItem("previousUrl");
    if (prev != page.props.previousUrl) {
        router.visit(prev);
    } else {
        window.history.back();
    }
    editScholar.value = true;
}

// Add Subject
function addSubject() {
    if (
        newSubject.value.subjectCode &&
        newSubject.value.units &&
        newSubject.value.grade
    ) {
        subjects.value.push({
            ...newSubject.value,
            units: Number(newSubject.value.units), // Convert only units
            grade: newSubject.value.grade, // Keep grade as string (no Number())
        });
        newSubject.value = {
            subjectCode: "",
            academic: false,
            units: null,
            grade: null,
            remarks: "",
        };
    }
}

// Delete Subject
function deleteSubject(index) {
    subjects.value.splice(index, 1);
}

// Computed: Total Units (only academic)
const totalUnits = computed(() =>
    subjects.value.reduce((sum, subj) => {
        if (subj.academic) {
            return sum + Number(subj.units || 0);
        }
        return sum;
    }, 0)
);

// Computed: GWA (only academic)
const gwa = computed(() => {
    let totalWeighted = 0;
    let total = 0;
    subjects.value.forEach((subj) => {
        if (
            subj.academic &&
            subj.units &&
            !isNaN(Number(subj.grade)) // Only include numeric grades
        ) {
            totalWeighted += Number(subj.grade) * subj.units;
            total += subj.units;
        }
    });
    return total > 0 ? (totalWeighted / total).toFixed(2) : "";
});

const submitGrades = () => {
    const spas_id = props.details.spas_id;
    const term_id = ref(null);

    // Get the actual values from the objects
    const term = gradesForm.term?.value || gradesForm.term;
    const termtype = gradesForm.termtype?.value || gradesForm.termtype;
    const sy = gradesForm.sy || "";

    term_id.value = spas_id + sy + term + termtype;

    const payload = {
        spas_id: spas_id,
        term: term,
        term_type: termtype,
        sy: sy,
        total_units: totalUnits.value,
        gwa: gwa.value,
        subjects: subjects.value,
        term_id: term_id.value,
    };

    if (isEditing.value && currentTermId.value) {
        router.put(
            route("scholars.updateGrades", { id: term_id.value }),
            payload,
            {
                onSuccess: () => {
                    const result = page.props.flash;
                    handleSuccess(result);
                    // Reset form
                    gradesForm.term = null;
                    gradesForm.termtype = null;
                    gradesForm.sy = null;
                    subjects.value = [];
                },
                onError: (errors) => {
                    toast.add({
                        severity: "error",
                        summary: "Error",
                        detail: "Failed to update grades. Please check the form for errors.",
                        group: "bc",
                        life: 3000,
                    });
                },
            }
        );
    } else {
        router.post(route("scholars.store"), payload, {
            onSuccess: () => {
                const result = page.props.flash;
                handleSuccess(result);
                // Reset form
                gradesForm.term = null;
                gradesForm.termtype = null;
                gradesForm.sy = null;
                subjects.value = [];
            },
            onError: (errors) => {
                toast.add({
                    severity: "error",
                    summary: "Error",
                    detail: "Failed to submit grades. Please check the form for errors.",
                    group: "bc",
                    life: 3000,
                });
            },
        });
    }
};

const editGrades = (termrecord) => {
    editModal.value = true;
    isEditing.value = true;
    currentTermId.value = termrecord.term_id;

    const selectedTerm = termOptions.find(
        (option) => option.value === termrecord.term.toString()
    );
    const selectedTermType = termtypeOptions.find(
        (option) => option.value === termrecord.term_type.toString()
    );

    gradesForm.term = selectedTerm || termrecord.term;
    gradesForm.termtype = selectedTermType || termrecord.term_type;
    gradesForm.sy = termrecord.sy;
    gradesForm.totalUnits = termrecord.total_units;
    gradesForm.gwa = termrecord.gwa;

    const termGrades = grades.value[termrecord.term_id] || [];

    subjects.value = termGrades.map((grade) => ({
        id: grade.id,
        subjectCode: grade.subject_code,
        academic: Boolean(grade.academic_type),
        units: Number(grade.unit),
        grade: grade.grade,
        completion: grade.completion || "",
        remarks: grade.remarks || "",
        isExisting: true,
    }));
};

const createGrades = () => {
    editModal.value = true;
    isEditing.value = false;
    currentTermId.value = null;

    resetForm();
};

const removeSubject = (id) => {
    router.delete(route("scholars.destroy", { id: id }), {
        onSuccess: () => {
            subjects.value = subjects.value.filter((subj) => subj.id !== id);
            // const result = page.props.flash;
            // handleRemove(result);
        },
        onError: () => {
            toast.add({
                severity: "error",
                summary: "Error",
                detail: "Failed to remove subject.",
                group: "bc",
                life: 3000,
            });
        },
    });
};

const resetForm = () => {
    gradesForm.term = null;
    gradesForm.termtype = null;
    gradesForm.sy = null;
    gradesForm.totalUnits = null;
    gradesForm.gwa = null;
    subjects.value = [];
    isEditing.value = false;
    currentTermId.value = null;
};

function handleSuccess(action) {
    toast.add({
        severity: action.status,
        summary: "Success",
        detail: action.message,
        group: "bc",
        life: 3000,
    });

    editModal.value = false;
    resetForm();
}

// function handleRemove(action) {
//     toast.add({
//         severity: action.status,
//         summary: "Removed",
//         detail: action.message,
//         group: "bc",
//         life: 3000,
//     });
// }
</script>

<style scoped>
.p-fluid > * {
    width: 100%;
}
</style>
