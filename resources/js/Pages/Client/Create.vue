<script type="text/javascript">
import axios from "axios";
import { router } from "@inertiajs/vue3";
import { Head } from "@inertiajs/vue3";
import TextInput from "@/Components/UI/TextInput.vue";
import ProductDropdown from "@/Components/ProductDropdown.vue";
import toast from "@/Components/UI/toast";

import DashboardLayout from "@/Layouts/DashboardLayout.vue";

export default {
    components: {
        DashboardLayout,
        Head,
        TextInput,
        ProductDropdown,
    },
    props: {
        items: Object,
    },
    data() {
        return {
            item: {
                name: "",
                company: "",
                status: "active",
            },
            errors: [],
            loading: false,
        };
    },
    mounted() {
        this.clients = this.items;
    },

    methods: {
        submit() {
            this.loading = true;
            axios
                .post(route("clients.store"), this.item)
                .then((res) => {
                    toast({
                        message: "Добавление успешно",
                    });

                    router.visit(route("clients.index"), { replace: true });
                    this.loading = false;
                })
                .catch((err) => {
                    if (err.response.data.errors) {
                        this.errors = err.response.data.errors;
                        console.log(this.errors);
                    } else {
                        toast({
                            message: "Ошибка",
                            type: "error",
                        });
                    }
                    this.loading = false;
                });
        },
    },
};
</script>

<template>
    <Head title="Добавить" />
    <DashboardLayout>
        <div class="mb-6">
            <h2 class="font-bold text-xl dark:text-white">Добавить</h2>
        </div>
        <form class="sm:grid sm:grid-cols-2 gap-6" @submit.prevent="submit()">
            <div class="">
                <label
                    class="block mb-1.5 font-semibold dark:text-white"
                    for="name"
                    >Имя:<span class="font-bold text-red-600">*</span></label
                >
                <TextInput
                    id="name"
                    v-model="item.name"
                    :required="true"
                    :errors="errors.hasOwnProperty('name') ? errors.name : ''"
                />
            </div>
            <div class="">
                <label
                    class="block mb-1.5 font-semibold dark:text-white"
                    for="company"
                    >Компания:<span class="font-bold text-red-600"
                        >*</span
                    ></label
                >
                <TextInput
                    id="company"
                    v-model="item.company"
                    :required="true"
                    :errors="
                        errors.hasOwnProperty('company') ? errors.company : ''
                    "
                />
            </div>

            <div class="">
                <label class="block font-semibold dark:text-white" for="status"
                    >Статус:<span class="font-bold text-red-600">*</span></label
                >
                <select
                    id="status"
                    v-model="item.status"
                    :required="true"
                    class="my-3 w-full text-input dark:bg-card-secondary dark:text-white dark:border-gray-700 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 bg-white rounded-md shadow-sm placeholder-gray-600 dark:placeholder-gray-200 dark:disabled:bg-gray-500 font-normal px-3 py-2.5 border"
                >
                    <option value="active">active</option>
                    <option value="deactive">deactive</option>
                </select>
                <template v-if="errors.hasOwnProperty('status')">
                    <span
                        class="text-red-500 text-[14px]"
                        v-for="(error, index) in errors.status"
                        :key="index"
                        >{{ error }}
                    </span>
                </template>
            </div>

            <div class="col-span-2 border-t-2 pt-3">
                <div class="flex items-center justify-end gap-x-3">
                    <Link class="btn secondary" :href="route('clients.index')"
                        >Назад</Link
                    >
                    <button class="btn primary" :disabled="loading">
                        Сохранить
                    </button>
                </div>
            </div>
        </form>
    </DashboardLayout>
</template>
