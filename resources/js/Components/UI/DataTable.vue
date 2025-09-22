<script setup>
import { onMounted, ref } from "vue";
import VPagination from "@hennge/vue3-pagination";

const props = defineProps({
    columns: { type: Array, default: [] },
    items: { type: Array, default: [] },
    currentPage: { type: Number, default: 1 },
    lastPage: { type: Number, default: 0 },
    showPagination: { type: Boolean, default: true },
    showNumCol: { type: Boolean, default: true },
});

defineEmits(["onChangePage"]);

const page = ref(1);

onMounted(() => {
    page.value = props.currentPage;
});
</script>

<template>
    <div
        class="shadow-md sm:rounded-lg border dark:border-gray-600 bg-gray-100 dark:bg-card-secondary"
    >
        <slot name="filter"> </slot>
        <div :class="['relative overflow-x-auto ', { 'py-3': showPagination }]">
            <table
                class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400"
            >
                <thead
                    class="text-xs text-gray-700 uppercase bg-white dark:bg-sidebar-dark dark:text-gray-400 border-b dark:border-b-gray-500"
                >
                    <tr>
                        <th v-if="showNumCol" scope="col" class="px-6 py-3">
                            #
                        </th>
                        <th
                            v-for="column in columns"
                            :key="column.value"
                            scope="col"
                            class="px-6 py-3"
                        >
                            {{ column.label }}
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <template v-if="items.length > 0">
                        <tr
                            v-for="(row, rowIndex) in items"
                            :key="rowIndex"
                            class="odd:bg-white odd:dark:bg-card-secondary even:bg-gray-50 even:dark:bg-sidebar-dark border-b dark:border-gray-700 align-middle"
                        >
                            <td
                                v-if="showNumCol"
                                class="px-6 py-4 font-semibold"
                            >
                                {{ rowIndex + 1 }}
                            </td>
                            <td
                                v-for="(column, colIndex) in columns"
                                :key="colIndex"
                                class="px-6 py-4 font-medium"
                            >
                                <slot name="dt-row" :row="row" :column="column">
                                    {{ row[column.value] }}
                                </slot>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
            <div v-if="items.length == 0">
                <slot name="empty" colspan="10">
                    <span class="block text-center px-3 py-2 dark:text-white">
                        Пусто</span
                    >
                </slot>
            </div>
            <nav
                v-if="showPagination"
                class="flex justify-end pt-3 border-t dark:border-t-gray-500"
            >
                <v-pagination
                    v-model="page"
                    :pages="lastPage"
                    @update:modelValue="$emit('onChangePage', page)"
                />
            </nav>
        </div>
    </div>
</template>
