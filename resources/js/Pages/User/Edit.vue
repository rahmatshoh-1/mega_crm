<script type="text/javascript">
import axios from "axios";
import { router } from "@inertiajs/vue3";
import { Head } from "@inertiajs/vue3";
import TextInput from "@/Components/UI/TextInput.vue";
import toast from "@/Components/UI/toast";
import DashboardLayout from "@/Layouts/DashboardLayout.vue";

export default {
    components: {
        DashboardLayout,
        Head,
        TextInput,
    },
    props: {
        user: { type: Object, default: {} },
        roles: Array,
    },
    data() {
        return {
            item: {
                item: {
                    name: "",
                    email: "",
                    password: "",
                    status: "active",
                    roles: [],
                    role: "operator",
                    profile_photo_path: "",
                },
            },
            errors: [],
            loading: false,
            acceptedFileTypes: [
                "image/png",
                "image/jpeg",
                "image/webp",
                "image/heic",
            ],
        };
    },
    mounted() {
        this.item = this.user;
    },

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
                        this.item.profile_photo_path = file;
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
                            this.item.profile_photo_path = file;
                        };
                        reader.readAsDataURL(file);
                    }
                }
            });

            input.click();
        },

        changeImage($event, type) {
            if ($event.target.files.length > 0) {
                var input = $event.target;
                if (input.files && input.files[0]) {
                    var reader = new FileReader();
                    reader.onload = (e) => {
                        this.item.image = e.target.result;
                    };
                    reader.readAsDataURL(input.files[0]);
                }
            }
        },

        submit() {
            this.loading = true;
            this.errors = {};
            axios
                .put(route("users.update", this.user.id), this.item)
                .then((res) => {
                    toast({
                        message: "Пользователь успешно обновлен",
                    });
                    router.visit(route("users.index"), { replace: true });
                    this.loading = false;
                })
                .catch((err) => {
                    if (err.response?.data?.errors) {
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
        loadPage(page) {
            router.visit(route("users.edit", this.item.id), {
                replace: true,
                data: {
                    page: page,
                },
            });
        },
    },
};
</script>

<template>
    <Head title="Редактировать" />
    <DashboardLayout>
        <div class="mb-6">
            <h2 class="font-bold text-xl dark:text-white">Редактировать</h2>
        </div>
        <form class="sm:grid sm:grid-cols-2 gap-6" @submit.prevent="submit()">
            <div class="">
                <label class="block font-semibold dark:text-white" for="name"
                    >Имя:<span class="font-bold text-red-600">*</span></label
                >
                <TextInput
                    id="name"
                    v-model="item.name"
                    :errors="errors.hasOwnProperty('name') ? errors.name : ''"
                    :required="true"
                />
            </div>

            <div class="">
                <label class="block font-semibold dark:text-white" for="email"
                    >E-mail:<span class="font-bold text-red-600">*</span></label
                >
                <TextInput
                    id="email"
                    type="email"
                    v-model="item.email"
                    :errors="errors.hasOwnProperty('email') ? errors.email : ''"
                    :required="true"
                />
            </div>

            <div class="">
                <label
                    class="block font-semibold dark:text-white"
                    for="password"
                    >Пароль:</label
                >
                <TextInput
                    id="password"
                    v-model="item.password"
                    :errors="
                        errors.hasOwnProperty('password') ? errors.password : ''
                    "
                    :minlength="8"
                />
            </div>

            <div class="col-span-2">
                <div class="mb-4">
                    <div
                        class="text-base block font-semibold mb-1.5 text-[15px] dark:text-gray-300"
                    >
                        Аватар:<span class="font-bold text-red-600">*</span>
                    </div>
                    <div
                        class="bg-gray-50 dark:bg-gray-900 dark:border-gray-700 border-2 border-dashed border-gray-300 rounded-xl flex justify-center items-center h-52 cursor-pointer"
                        @click="handleClick"
                        @dragover.prevent
                        @drop="handleDrop"
                    >
                        <div>
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke-width="1.5"
                                stroke="currentColor"
                                class="size-8 mx-auto text-gray-400"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z"
                                />
                            </svg>

                            <p
                                class="text-c-blue-1 text-gray-500 dark:text-gray-300 font-semibold text-[16px]"
                            >
                                Выберите или перетащите фото
                            </p>
                        </div>
                    </div>

                    <div class="mt-5">
                        <img
                            :src="
                                item.profile_photo_path?.url
                                    ? item.profile_photo_path?.url
                                    : item.profile_photo_path
                            "
                            class="object-cover rounded-lg h-36 w-36"
                            alt="image"
                        />
                    </div>
                </div>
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
                    <option value="active">активен</option>
                    <option value="deactive">не активен</option>
                </select>
            </div>

            <div class="">
                <label class="block font-semibold dark:text-white" for="role"
                    >Рол:<span class="font-bold text-red-600">*</span></label
                >
                <select
                    id="role"
                    v-model="item.role"
                    :required="true"
                    class="my-3 w-full text-input dark:bg-card-secondary dark:text-white dark:border-gray-700 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 bg-white rounded-md shadow-sm placeholder-gray-600 dark:placeholder-gray-200 dark:disabled:bg-gray-500 font-normal px-3 py-2.5 border"
                >
                    <option value="operator">оператор</option>
                    <option value="admin">админ</option>
                </select>
            </div>

            <div class="col-span-2 border-t-2 pt-3">
                <div class="flex items-center justify-end gap-x-3">
                    <Link class="btn secondary" :href="route('users.index')"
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
