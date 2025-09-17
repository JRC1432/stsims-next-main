<template>
    <div class="flex flex-col lg:flex-row min-h-screen min-w-screen">
        <!-- Left Panel -->
        <div class="basis-full md:basis-9/12 min-h-screen flex flex-col">
            <!-- Logo Header -->
            <div class="p-4">
                <div class="flex flex-row items-center">
                    <img
                        src="/images/seilogo.png"
                        class="size-12"
                        alt="Logo SEI"
                    />
                    <div class="ml-4 w-full">
                        <div
                            class="text-[12px] sm:text-[12px] md:text-[13px] lg:text-[16px] font-semibold text-gray-800"
                        >
                            Department of Science and Technology
                        </div>
                        <div
                            class="text-xs sm:text-[12px] md:text-[12px] lg:text-[15px] text-gray-400 uppercase"
                        >
                            Science and Technology Scholarship Division
                        </div>
                    </div>
                </div>
            </div>

            <!-- Slot Content -->
            <div class="flex-grow p-4 h-full">
                <slot />
            </div>
        </div>

        <!-- Right Panel -->
        <div
            class="basis-full max-h-screen hidden md:block bg-cover bg-center"
            style="background-image: url('/images/backgroundLogin.png')"
        >
            <div class="flex w-full h-full items-center justify-center">
                <img
                    src="/images/login_img.png"
                    alt="Background"
                    class="w-[80%] object-cover"
                />
            </div>
        </div>
    </div>
</template>
