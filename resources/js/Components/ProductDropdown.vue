<script setup>
import VPagination from "@hennge/vue3-pagination";
import "@hennge/vue3-pagination/dist/vue3-pagination.css";
import { onMounted, ref } from "vue";

const props = defineProps({
    placeholder: { type: String, default: "Поиск ..." },
    items: {
        type: Object,
        default: { data: [], current_page: 1, last_page: 0 },
    },
    label: { type: String, default: "name" },
    value: { type: String, default: "id" },
    modelValue: {
        default: "",
        type: [Number, String, Array],
    },
    asyncSearch: { type: Boolean, default: false },
    loading: { type: Boolean, default: true },
    required: { type: Boolean, default: true },
});

const emit = defineEmits(["end", "update:modelValue"]);

const isShow = ref(false);
const selected = ref("");
const search = ref("");
const searchEl = ref(null);
const elIsActive = ref(false);
const page = ref(1);

const hide = () => {
    setTimeout(() => {
        if (elIsActive.value) {
            elIsActive.value = false;
        } else {
            isShow.value = false;
            search.value = "";
        }
    }, 250);
};

const setValue = (item) => {
    console.log("item", item);

    search.value = "";
    selected.value = item[props.label];
    emit("update:modelValue", item[props.value]);
};

const focusInput = () => {
    elIsActive.value = true;
    searchEl.value?.focus();
};

const clearSelected = () => {
    search.value = "";
    selected.value = "";
    emit("update:modelValue", "");
    focusInput();
};

const asyncSearchAction = () => {
    emit("search", search.value, 1);
};

function loadInfo(p = 1) {
    page.value = p;
    emit("search", search.value, p);
    focusInput();
}

function toggleMenu() {
    if (isShow.value) {
        isShow.value = false;
    } else {
        isShow.value = true;
        focusInput();
    }
}

function setModalValue() {
    if (props.modelValue) {
        const item = props.items.data.filter(
            (op) => op[props.value] == props.modelValue
        );

        if (item.length > 0) {
            selected.value = item[0][props.label];
            emit("update:modelValue", item[0][props.value]);
        }
    }
}

onMounted(() => {
    setModalValue();
});
</script>

<template>
    <div class="relative">
        <div class="relative flex items-center">
            <span
                v-if="!search"
                @click="focusInput"
                class="absolute top-3 left-3"
                >{{ selected }}</span
            >
            <input
                ref="searchEl"
                type="text"
                v-model="search"
                @input="asyncSearchAction"
                class="text-input border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 bg-white rounded-md shadow-sm placeholder-gray-400 dark:placeholder-gray-200 dark:disabled:bg-gray-500 disabled:bg-gray-100 font-normal px-3 py-2.5 border w-full"
                :placeholder="selected ? '' : placeholder"
                @focus="isShow = true"
                @blur="hide"
                :required="required && !selected"
            />
            <div class="absolute right-3 top-3">
                <svg
                    v-if="selected || search"
                    @click="clearSelected"
                    xmlns="http://www.w3.org/2000/svg"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke-width="1.5"
                    stroke="currentColor"
                    class="w-5 h-5 cursor-pointer"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M6 18 18 6M6 6l12 12"
                    />
                </svg>
                <svg
                    v-else
                    @click="toggleMenu"
                    xmlns="http://www.w3.org/2000/svg"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke-width="1.5"
                    stroke="currentColor"
                    :class="[
                        'w-5 h-5 transition-all duration-300',
                        { 'rotate-180': isShow },
                    ]"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="m19.5 8.25-7.5 7.5-7.5-7.5"
                    />
                </svg>
            </div>
        </div>
        <ul
            :class="[
                'absolute top-12 bg-white w-full rounded-b-md shadow-md z-10',
                { hidden: !isShow },
            ]"
        >
            <li v-if="loading" class="flex items-center gap-1 p-2">
                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 200 200"
                    class="w-8 h-8"
                >
                    <circle
                        fill="none"
                        stroke-opacity="1"
                        stroke="#FF156D"
                        stroke-width=".5"
                        cx="100"
                        cy="100"
                        r="0"
                    >
                        <animate
                            attributeName="r"
                            calcMode="spline"
                            dur="2"
                            values="1;80"
                            keyTimes="0;1"
                            keySplines="0 .2 .5 1"
                            repeatCount="indefinite"
                        ></animate>
                        <animate
                            attributeName="stroke-width"
                            calcMode="spline"
                            dur="2"
                            values="0;25"
                            keyTimes="0;1"
                            keySplines="0 .2 .5 1"
                            repeatCount="indefinite"
                        ></animate>
                        <animate
                            attributeName="stroke-opacity"
                            calcMode="spline"
                            dur="2"
                            values="1;0"
                            keyTimes="0;1"
                            keySplines="0 .2 .5 1"
                            repeatCount="indefinite"
                        ></animate>
                    </circle>
                </svg>
                <span>загрузка...</span>
            </li>
            <li
                v-else-if="items.data?.length == 0"
                class="flex items-center gap-1 p-2"
            >
                <span>пусто</span>
            </li>
            <template v-else>
                <li
                    v-for="item in asyncSearch
                        ? items.data
                        : items.data.filter(
                              (op) =>
                                  op[label]
                                      .toString()
                                      .toLowerCase()
                                      .indexOf(search) >= 0
                          )"
                    :key="item[value]"
                    @click="setValue(item)"
                    :class="[
                        'px-3 py-2 cursor-pointer hover:bg-gray-100',
                        { 'bg-gray-100': modelValue == item[value] },
                    ]"
                >
                    {{ item[label] }}
                </li>
                <li
                    class="px-3 py-2 cursor-pointer bg-gray-100 rounded-b-md text-center"
                >
                    <nav
                        class="flex justify-end pt-3 border-t dark:border-t-gray-500"
                    >
                        <v-pagination
                            v-model="page"
                            :pages="items.last_page"
                            @update:modelValue="loadInfo"
                        />
                    </nav>
                </li>
            </template>
        </ul>
    </div>
</template>
