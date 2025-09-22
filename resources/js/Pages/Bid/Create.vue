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
        users: Array,
    },
    data() {
        return {
            item: {
                name: "",
                persons_account: "",
                service: "",
                email: "",
                message: "",
                status: "new",
            },
            errors: [],
            loading: false,
            acceptedFileTypes: [
                "image/png",
                "image/jpeg",
                "image/webp",
                "image/heic",
            ],
            productLoading: false,
            bids: {},
            tag: "",
        };
    },
    mounted() { },

    methods: {
        handleDrop(event) {
            event.preventDefault();

            const files = event.dataTransfer.files;

            for (let i = 0; i < files.length; i++) {
                const file = files[i];

                if (this.acceptedFileTypes.includes(file.type)) {
                    const reader = new FileReader();

                    reader.onload = () => {
                        file.url = reader.result;
                        this.item.image = file;
                    };

                    reader.readAsDataURL(file);
                }
            }
        },

        handleClick() {
            const input = document.createElement("input");
            input.type = "file";
            input.accept = this.acceptedFileTypes.join(",");
            input.multiple = true;

            input.addEventListener("change", (event) => {
                const files = event.target.files;

                if (!files) return;

                for (let i = 0; i < files.length; i++) {
                    const file = files[i];

                    if (this.acceptedFileTypes.includes(file.type)) {
                        const reader = new FileReader();

                        reader.onload = () => {
                            file.url = reader.result;
                            this.item.image = file;
                        };
                        reader.readAsDataURL(file);
                    }
                }
            });

            input.click();
        },
        submit() {
            this.loading = true;
            axios
                .post(route("bids.store"), this.item)
                .then((res) => {
                    toast({
                        message: "Заявка от клиента успешно создана",
                    });

                    router.visit(route("bids.index"), { replace: true });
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
        addTags() {
            if (this.tag) {
                this.item.tags.push(this.tag);
                this.tag = "";
            }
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
                <label class="block font-semibold dark:text-white" for="name">ФИО:<span
                        class="font-bold text-red-600">*</span></label>
                <TextInput id="name" v-model="item.name" :required="true"
                    :errors="errors.hasOwnProperty('name') ? errors.name : ''" />
            </div>

            <div class="">
                <label class="block font-semibold dark:text-white" for="persons_account">Лиц-счет:<span
                        class="font-bold text-red-600">*</span></label>
                <TextInput id="persons_account" v-model="item.persons_account" :required="true" :errors="errors.hasOwnProperty('persons_account')
                        ? errors.persons_account
                        : ''
                    " />
            </div>

            <div class="">
                <label class="block font-semibold dark:text-white" for="phone">Телефон:<span
                        class="font-bold text-red-600">*</span></label>
                <TextInput id="phone" type="phone" v-model="item.phone" :required="true"
                    :errors="errors.hasOwnProperty('phone') ? errors.phone : ''" />
            </div>
            <div class="">
                <label class="block font-semibold dark:text-white" for="status">Статус:<span
                        class="font-bold text-red-600">*</span></label>
                <select id="status" v-model="item.status" :required="true"
                    class="my-3 w-full text-input dark:bg-card-secondary dark:text-white dark:border-gray-700 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 bg-white rounded-md shadow-sm placeholder-gray-600 dark:placeholder-gray-200 dark:disabled:bg-gray-500 font-normal px-3 py-2.5 border">
                    <option value="new">Новая</option>
                    <option value="in_progress">В работе</option>
                    <option value="completed">Завершена</option>
                    <option value="aborted">Отклонен</option>
                </select>
                <template v-if="errors.hasOwnProperty('status')">
                    <span class="text-red-500 text-[14px]" v-for="(error, index) in errors.status" :key="index">{{ error
                        }}
                    </span>
                </template>
            </div>

            <div class="col-span-2">
                <label class="block font-semibold dark:text-white" for="message">Сообщение:</label>
                <textarea v-model="item.message"
                    class="my-3 text-input w-full dark:bg-card-secondary dark:text-white dark:border-gray-700 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 bg-white rounded-md shadow-sm placeholder-gray-600 dark:placeholder-gray-200 dark:disabled:bg-gray-500 font-normal px-3 py-2.5 border"
                    name="message" id="message" rows="5" placeholder="Введите сообщение"></textarea>

                <template v-if="errors.hasOwnProperty('message')">
                    <span class="text-red-500 text-[14px]" v-for="(error, index) in errors.message" :key="index">{{
                        error }}
                    </span>
                </template>
            </div>

            <div class="col-span-2 border-t-2 pt-3">
                <div class="flex items-center justify-end gap-x-3">
                    <Link class="btn secondary" :href="route('bids.index')">Назад</Link>
                    <button class="btn primary" :disabled="loading">
                        Сохранить
                    </button>
                </div>
            </div>
        </form>
    </DashboardLayout>
</template>
