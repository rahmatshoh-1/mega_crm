<script setup>
import { onMounted, ref, defineProps, onUnmounted } from "vue";

const showSidebar = ref(true);
const isDark = ref(true);
const showMessages = ref(false);
const showSettings = ref(false);
const sidebarClass = ref("w-[320px]");
const clientWidth = ref(0);

const props = defineProps({
    items: { type: Array, required: true },
    messages: { type: Array, default: [] },
    showMessageInNavbar: { type: Boolean, default: false },
});

const toggleSidebar = () => {
    if (showSidebar.value) {
        sidebarClass.value = "sidebar-animation-close";
    } else {
        sidebarClass.value = "sidebar-animation-show";
    }

    showSidebar.value = !showSidebar.value;

    setTimeout(() => {
        if (showSidebar.value) {
            sidebarClass.value = "w-[320px]";
        } else {
            sidebarClass.value = "w-0 hidden";
        }
    }, 450);
};

const toggleTheme = () => {
    const dark = localStorage.getItem("theme");
    if (dark === "dark") {
        isDark.value = false;
        document.documentElement.classList.remove("dark");
        document.documentElement.classList.add("light");
        localStorage.setItem("theme", "light");
    } else {
        isDark.value = true;
        document.documentElement.classList.remove("light");
        document.documentElement.classList.add("dark");
        localStorage.setItem("theme", "dark");
    }
};

const hideSettingsMenu = () => {
    setTimeout(() => {
        showSettings.value = false;
    }, 350);
};

const onResize = () => {
    clientWidth.value = document.body.clientWidth;
};

onMounted(() => {
    const dark = localStorage.getItem("theme");
    if (dark === "dark") {
        isDark.value = true;
        document.documentElement.classList.add("dark");
    } else if (dark === "light") {
        isDark.value = false;
        document.documentElement.classList.remove("dark");
        document.documentElement.classList.add("light");
    } else {
        isDark.value = true;
        localStorage.setItem("theme", "dark");
        document.documentElement.classList.add("dark");
    }

    window.addEventListener("resize", onResize);
    clientWidth.value = document.body.clientWidth;
    if (clientWidth.value <= 1024) {
        showSidebar.value = false;
        sidebarClass.value = "w-0";
    }
});

const toggleMessages = () => {
    if (showMessages.value) {
        setTimeout(() => {
            showMessages.value = false;
        }, 350);
    } else {
        showMessages.value = true;
    }
};

const showSubMenu = (item) => {
    if (item?.childs?.length > 0) {
        item.show = !item.show;
    }
};

onUnmounted(() => {
    window.removeEventListener("resize", onResize);
});
</script>

<template>
    <div class="flex">
        <aside
            :class="[
                'max-h-screen overflow-y-scroll bg-sidebar-light dark:bg-sidebar-dark text-white lg:relative',
                sidebarClass,
                { 'fixed z-50 top-0 bottom-0 shadow-2xl': clientWidth <= 1024 },
            ]"
        >
            <div class="sticky">
                <div class="px-1.5 pt-4 pb-5 w-full">
                    <slot name="sidebar-logo"></slot>
                </div>

                <ul class="mx-1.5 grid gap-1">
                    <template v-for="(item, index) in items" :key="index">
                        <li v-if="item.hasPermission">
                            <span
                                v-if="item.type == 'divider'"
                                class="block h-[1px] bg-gray-300 rounded-full mx-3 my-1.5"
                            ></span>
                            <Component
                                v-else
                                :is="
                                    item?.childs?.length > 0 ? 'button' : 'Link'
                                "
                                :href="
                                    item?.childs?.length > 0 ? '#' : item.href
                                "
                                @click="showSubMenu(item)"
                                :class="[
                                    'flex items-center justify-between hover:bg-[#333333] dark:hover:bg-card-secondary px-3 py-4 rounded-md w-full',
                                    {
                                        'bg-[#333333] dark:bg-card-secondary':
                                            item.hasOwnProperty('active') &&
                                            item.active,
                                    },
                                ]"
                            >
                                <span class="flex items-center gap-x-2">
                                    <span v-html="item.icon"></span>
                                    <span> {{ item.label }} </span>
                                </span>
                                <span
                                    v-if="item?.childs?.length > 0"
                                    class="w-7 h-7 rounded-full flex items-center justify-center"
                                >
                                    <svg
                                        width="24"
                                        height="24"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        xmlns="http://www.w3.org/2000/svg"
                                        :class="[
                                            'size-5 transition-all',
                                            { 'rotate-180': item.show },
                                        ]"
                                    >
                                        <path
                                            d="M4.46967 7.96967C4.73594 7.7034 5.1526 7.6792 5.44621 7.89705L5.53033 7.96967L12 14.439L18.4697 7.96967C18.7359 7.7034 19.1526 7.6792 19.4462 7.89705L19.5303 7.96967C19.7966 8.23594 19.8208 8.6526 19.6029 8.94621L19.5303 9.03033L12.5303 16.0303C12.2641 16.2966 11.8474 16.3208 11.5538 16.1029L11.4697 16.0303L4.46967 9.03033C4.17678 8.73744 4.17678 8.26256 4.46967 7.96967Z"
                                            fill="currentColor"
                                        />
                                    </svg>
                                </span>
                            </Component>
                            <ul
                                v-if="
                                    (item?.childs?.length > 0 && item.show) ||
                                    (item.hasOwnProperty('active') &&
                                        item.active) ||
                                    (item.hasOwnProperty('childs') &&
                                        item.childs.some((pr) => pr.active))
                                "
                                class="ml-8"
                            >
                                <template
                                    v-for="(subItem, subIndex) in item.childs"
                                    :key="subIndex"
                                >
                                    <li v-if="subItem.hasPermission">
                                        <a
                                            :href="subItem.href"
                                            :class="[
                                                'flex items-center gap-x-1 hover:bg-[#333333] dark:hover:bg-card-secondary px-3 py-4 rounded-md',
                                                {
                                                    'bg-[#333333] dark:bg-card-secondary':
                                                        subItem.hasOwnProperty(
                                                            'active'
                                                        ) && subItem.active,
                                                },
                                            ]"
                                        >
                                            <span>
                                                <svg
                                                    xmlns="http://www.w3.org/2000/svg"
                                                    fill="none"
                                                    viewBox="0 0 24 24"
                                                    stroke-width="1.5"
                                                    stroke="currentColor"
                                                    class="size-6"
                                                >
                                                    <path
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        d="M5 12h14"
                                                    />
                                                </svg>
                                            </span>
                                            <span> {{ subItem.label }} </span>
                                        </a>
                                    </li>
                                </template>
                            </ul>
                        </li>
                    </template>
                </ul>
            </div>

            <button
                v-if="showSidebar"
                type="button"
                @click="toggleSidebar"
                class="fixed top-2 right-5 w-12 h-12 rounded-full bg-white dark:bg-gray-700 flex items-center justify-center text-black dark:text-white shadow-2xl"
            >
                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke-width="1.5"
                    stroke="currentColor"
                    :class="[
                        'size-8 transition-all duration-200',
                        { 'rotate-180': !showSidebar },
                    ]"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M6 18 18 6M6 6l12 12"
                    />
                </svg>
            </button>
        </aside>

        <div
            v-if="showSidebar && clientWidth <= 1024"
            @click="toggleSidebar"
            class="fixed inset-0 bg-gray-900/50 z-20"
        ></div>
        <main
            class="w-full bg-main dark:bg-main-dark min-h-screen max-h-screen overflow-y-scroll relative"
        >
            <nav
                class="sticky top-0 z-10 flex items-center justify-between bg-white dark:bg-sidebar-dark text-dark dark:text-white px-3 py-4 border-l dark:border-l-gray-800"
            >
                <div>
                    <button
                        type="button"
                        @click="toggleSidebar"
                        class="w-10 h-10 rounded-full hover:bg-gray-200 dark:hover:bg-gray-700 flex items-center justify-center"
                    >
                        <svg
                            width="6"
                            height="10"
                            viewBox="0 0 6 10"
                            fill="none"
                            xmlns="http://www.w3.org/2000/svg"
                            :class="[
                                'size-4 transition-all duration-200',
                                { 'rotate-180': !showSidebar },
                            ]"
                        >
                            <path
                                d="M5.47139 1.47141C5.73174 1.21106 5.73174 0.788948 5.47139 0.528598C5.21104 0.268248 4.78893 0.268248 4.52859 0.528598L0.528585 4.5286C0.268236 4.78895 0.268236 5.21106 0.528585 5.47141L4.52859 9.47141C4.78893 9.73176 5.21104 9.73176 5.47139 9.47141C5.73174 9.21106 5.73174 8.78895 5.47139 8.5286L1.9428 5L5.47139 1.47141Z"
                                fill="currentColor"
                            />
                        </svg>
                    </button>
                </div>
                <ul class="flex gap-x-2 items-center">
                    <slot name="nav-items" />
                    <li>
                        <button
                            type="button"
                            @click="toggleTheme"
                            class="w-10 h-10 rounded-full hover:bg-gray-200 dark:hover:bg-gray-700 flex items-center justify-center"
                        >
                            <svg
                                v-if="isDark"
                                width="24"
                                height="24"
                                viewBox="0 0 24 24"
                                fill="none"
                                xmlns="http://www.w3.org/2000/svg"
                                class="size-5"
                            >
                                <g clip-path="url(#clip0_9_1005)">
                                    <path
                                        d="M12 17C14.7614 17 17 14.7614 17 12C17 9.23858 14.7614 7 12 7C9.23858 7 7 9.23858 7 12C7 14.7614 9.23858 17 12 17Z"
                                        stroke="currentColor"
                                        stroke-width="1.5"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    />
                                    <path
                                        d="M12 1V3"
                                        stroke="currentColor"
                                        stroke-width="1.5"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    />
                                    <path
                                        d="M12 21V23"
                                        stroke="currentColor"
                                        stroke-width="1.5"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    />
                                    <path
                                        d="M4.22021 4.21997L5.64021 5.63997"
                                        stroke="currentColor"
                                        stroke-width="1.5"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    />
                                    <path
                                        d="M18.3599 18.36L19.7799 19.78"
                                        stroke="currentColor"
                                        stroke-width="1.5"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    />
                                    <path
                                        d="M1 12H3"
                                        stroke="currentColor"
                                        stroke-width="1.5"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    />
                                    <path
                                        d="M21 12H23"
                                        stroke="currentColor"
                                        stroke-width="1.5"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    />
                                    <path
                                        d="M4.22021 19.78L5.64021 18.36"
                                        stroke="currentColor"
                                        stroke-width="1.5"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    />
                                    <path
                                        d="M18.3599 5.63997L19.7799 4.21997"
                                        stroke="currentColor"
                                        stroke-width="1.5"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    />
                                </g>
                                <defs>
                                    <clipPath id="clip0_9_1005">
                                        <rect
                                            width="24"
                                            height="24"
                                            fill="white"
                                        />
                                    </clipPath>
                                </defs>
                            </svg>
                            <svg
                                v-else
                                width="24"
                                height="24"
                                viewBox="0 0 24 24"
                                fill="none"
                                xmlns="http://www.w3.org/2000/svg"
                                class="size-5"
                            >
                                <path
                                    d="M20.9999 12.79C20.8426 14.4922 20.2038 16.1144 19.1581 17.4668C18.1125 18.8192 16.7034 19.8458 15.0956 20.4265C13.4878 21.0073 11.7479 21.1181 10.0794 20.7461C8.41092 20.3741 6.8829 19.5345 5.67413 18.3258C4.46536 17.117 3.62584 15.589 3.25381 13.9205C2.88178 12.252 2.99262 10.5121 3.57336 8.9043C4.15411 7.29651 5.18073 5.88737 6.53311 4.84175C7.8855 3.79614 9.5077 3.15731 11.2099 3C10.2133 4.34827 9.73375 6.00945 9.85843 7.68141C9.98312 9.35338 10.7038 10.9251 11.8893 12.1106C13.0748 13.2961 14.6465 14.0168 16.3185 14.1415C17.9905 14.2662 19.6516 13.7866 20.9999 12.79Z"
                                    stroke="currentColor"
                                    stroke-width="1.5"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                />
                            </svg>
                        </button>
                    </li>

                    <li v-if="showMessageInNavbar">
                        <button
                            type="button"
                            @focus="toggleMessages"
                            @blur="toggleMessages"
                            class="w-10 h-10 rounded-full hover:bg-gray-200 dark:hover:bg-gray-700 flex items-center justify-center relative"
                        >
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke-width="1.5"
                                stroke="currentColor"
                                class="size-5"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 0 1 .865-.501 48.172 48.172 0 0 0 3.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0 0 12 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018Z"
                                />
                            </svg>
                            <span
                                class="absolute top-0 right-0 bg-red-600 w-4 h-4 rounded-full text-[10px] flex items-center justify-center text-white"
                            >
                                <slot name="messages-count" />
                            </span>
                        </button>

                        <ul
                            :class="[
                                'absolute top-10 right-0 z-10 transition-all px-3 py-4 bg-white dark:bg-dark rounded-md shadow-2xl sm:min-w-[256px] min-w-full grid gap-1',
                                { 'scale-0': !showMessages },
                            ]"
                        >
                            <slot name="messages" />
                        </ul>
                    </li>

                    <li class="relative">
                        <button
                            type="button"
                            @focus="showSettings = !showSettings"
                            @blur="hideSettingsMenu"
                            class="w-10 h-10 rounded-full hover:bg-gray-200 dark:hover:bg-gray-700 flex items-center justify-center"
                        >
                            <svg
                                width="20"
                                height="22"
                                viewBox="0 0 20 22"
                                fill="none"
                                xmlns="http://www.w3.org/2000/svg"
                                class="size-5"
                            >
                                <path
                                    fill-rule="evenodd"
                                    clip-rule="evenodd"
                                    d="M18.8064 6.62361L18.184 5.54352C17.6574 4.6296 16.4905 4.31432 15.5753 4.83872C15.1397 5.09534 14.6198 5.16815 14.1305 5.04109C13.6411 4.91402 13.2224 4.59752 12.9666 4.16137C12.8021 3.88415 12.7137 3.56839 12.7103 3.24604C12.7251 2.72922 12.5302 2.2284 12.1698 1.85767C11.8094 1.48694 11.3143 1.27786 10.7973 1.27808H9.54325C9.03672 1.27808 8.55107 1.47991 8.19376 1.83895C7.83644 2.19798 7.63693 2.68459 7.63937 3.19112C7.62435 4.23693 6.77224 5.07681 5.72632 5.0767C5.40397 5.07336 5.08821 4.98494 4.81099 4.82041C3.89582 4.29601 2.72887 4.61129 2.20229 5.52522L1.5341 6.62361C1.00817 7.53639 1.31916 8.70261 2.22975 9.23231C2.82166 9.57404 3.18629 10.2056 3.18629 10.8891C3.18629 11.5725 2.82166 12.2041 2.22975 12.5458C1.32031 13.0719 1.00898 14.2353 1.5341 15.1454L2.16568 16.2346C2.4124 16.6798 2.82636 17.0083 3.31595 17.1474C3.80554 17.2866 4.3304 17.2249 4.77438 16.976C5.21084 16.7213 5.73094 16.6516 6.2191 16.7822C6.70725 16.9128 7.12299 17.233 7.37392 17.6717C7.53845 17.9489 7.62686 18.2646 7.63021 18.587C7.63021 19.6435 8.48671 20.5 9.54325 20.5H10.7973C11.8502 20.5 12.7053 19.6491 12.7103 18.5962C12.7079 18.088 12.9086 17.6 13.2679 17.2407C13.6272 16.8814 14.1152 16.6807 14.6233 16.6831C14.9449 16.6917 15.2594 16.7798 15.5387 16.9394C16.4515 17.4653 17.6177 17.1544 18.1474 16.2438L18.8064 15.1454C19.0615 14.7075 19.1315 14.186 19.001 13.6964C18.8704 13.2067 18.55 12.7894 18.1108 12.5367C17.6715 12.284 17.3511 11.8666 17.2206 11.3769C17.09 10.8873 17.16 10.3658 17.4151 9.92796C17.581 9.63834 17.8211 9.3982 18.1108 9.23231C19.0159 8.70289 19.3262 7.54349 18.8064 6.63277V6.62361Z"
                                    stroke="currentColor"
                                    stroke-width="1.5"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                />
                                <path
                                    d="M10.1747 13.5252C11.6306 13.5252 12.8109 12.345 12.8109 10.8891C12.8109 9.43318 11.6306 8.25293 10.1747 8.25293C8.71882 8.25293 7.53857 9.43318 7.53857 10.8891C7.53857 12.345 8.71882 13.5252 10.1747 13.5252Z"
                                    stroke="currentColor"
                                    stroke-width="1.5"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                />
                            </svg>
                        </button>

                        <ul
                            :class="[
                                'absolute  top-10 right-0 z-10 transition-all px-3 py-4 bg-white dark:bg-dark rounded-md shadow-2xl min-w-[128px] grid gap-1',
                                { 'scale-0': !showSettings },
                            ]"
                        >
                            <slot name="menu-items" />
                        </ul>
                    </li>
                </ul>
            </nav>
            <div class="p-3">
                <slot />
            </div>
        </main>
    </div>
</template>
