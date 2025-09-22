<script setup>
import DataTable from "@/Components/UI/DataTable.vue";
import TextInput from "@/Components/UI/TextInput.vue";
import toast from "@/Components/UI/toast";
import { Head, Link, router } from "@inertiajs/vue3";
import DashboardLayout from "@/Layouts/DashboardLayout.vue";
import { onMounted } from "vue";
import { ref } from "vue";

const props = defineProps({ users: Object });

const filters = ref({ name: "", email: "", page: 1 });

const deleteModal = ref(false);
const selectedItem = ref(null);

const loadPage = (page) => {
    filters.value.page = page;

    router.visit(route("users.index", filters.value), { replace: true });
};

const removeItem = () => {
    axios
        .delete(route("users.destroy", selectedItem.value.id))
        .then((res) => {
            toast({
                message: "Данные успешно удалени",
            });
            router.visit(route("users.index"), {
                replace: true,
            });
        })
        .catch((err) => {
            console.log(err);

            toast({
                message: "Неизвестная ошибка",
                type: "error",
            });
        })
        .finally(() => {
            deleteModal.value = false;
            selectedItem.value = null;
        });
};

const clearForm = () => {
    router.visit(route("users.index"), { replace: true });
};

onMounted(() => {
    const queryString = window.location.search;

    const urlParams = new URLSearchParams(queryString);

    for (const entry of urlParams.entries()) {
        filters.value[entry[0]] = entry[1];
    }
});
</script>

<template>
    <Head title="Пользователи" />
    <DashboardLayout>
        <div class="flex items-center justify-between mb-3">
            <span
                class="text-xl font-semibold my-3 text-gray-900 dark:text-white"
            >
                Пользователи
            </span>
            <div class="flex gap-3">
                <Link :href="route('users.create')" class="btn primary"
                    >Добавить</Link
                >
            </div>
        </div>

        <DataTable
            :columns="[
                { label: 'Аватар', value: 'profile_photo_path' },
                { label: 'Имя', value: 'name' },
                { label: 'E-mail', value: 'email' },
                { label: 'Рол', value: 'role' },
                { label: 'Статус', value: 'status' },
                { label: 'Действия', value: 'actions' },
            ]"
            :items="users.data"
            :current-page="users.current_page"
            :last-page="users.last_page"
            @on-change-page="loadPage"
        >
            <template #filter>
                <form
                    class="px-4 py-2 grid lg:grid-cols-12 gap-3 items-end"
                    action=""
                >
                    <div class="col-span-4">
                        <label for="name" class="font-semibold dark:text-white"
                            >ФИО</label
                        >
                        <TextInput name="name" v-model="filters.name" />
                    </div>
                    <div class="col-span-4">
                        <label for="email" class="font-semibold dark:text-white"
                            >E-mail</label
                        >
                        <TextInput name="email" v-model="filters.email" />
                    </div>
                    <div class="col-span-4 flex gap-x-3 items-end">
                        <button class="col-span-2 btn primary">Поиск</button>
                        <button
                            @click="clearForm"
                            type="button"
                            class="col-span-2 btn danger"
                        >
                            Сброс
                        </button>
                    </div>
                </form>
            </template>
            <template v-slot:dt-row="props">
                <span v-if="props.column.value == 'profile_photo_path'">
                    <img
                        :src="props.row.profile_photo_path"
                        class="w-12 h-12 rounded-md object-contain"
                        alt=""
                    />
                </span>
                <span v-if="props.column.value == 'status'">
                    <span
                        :class="[
                            'px-3 py-[2px] text-sm font-medium shadow-md rounded-full',
                            props.row.status === 'active'
                                ? 'text-green-900 bg-green-100'
                                : 'text-red-800 bg-red-100',
                        ]"
                        >{{
                            props.row.status === "active"
                                ? "активен"
                                : "не активен"
                        }}</span
                    >
                </span>
                <a
                    v-if="props.column.value == 'email'"
                    :href="`mailto:${props.row.email}`"
                    class="flex flex-wrap gap-1 hover:underline"
                >
                    {{ props.row.email }}</a
                >
                <span v-if="props.column.value == 'actions'" class="actions">
                    <Link
                        :href="route('users.edit', props.row.id)"
                        class="text-indigo-500 hover:text-indigo-600 text-xs flex items-center gap-1 font-semibold"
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
                                d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10"
                            />
                        </svg>
                        <span>редакт.</span>
                    </Link>

                    <button
                        v-if="$page.props.auth.user.role === 'admin'"
                        @click="
                            deleteModal = true;
                            selectedItem = props.row;
                        "
                        class="text-red-500 hover:text-red-600 text-xs flex items-center gap-1 font-semibold"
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
                                d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"
                            />
                        </svg>

                        <span>удалить</span>
                    </button>
                </span>
            </template>
        </DataTable>
        <div
            class="fixed inset-0 z-50 overflow-y-auto bg-gray-900/50"
            v-if="deleteModal"
        >
            <div
                class="flex min-h-full justify-center p-4 text-center items-center sm:p-0"
            >
                <div
                    class="relative transform overflow-hidden rounded-lg bg-white px-4 pb-4 pt-5 text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg sm:p-6 dark:bg-gray-900"
                >
                    <div>
                        <div
                            class="mx-auto flex h-12 w-12 items-center justify-center rounded-full"
                        >
                            <div
                                class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10"
                            >
                                <svg
                                    class="h-6 w-6 text-red-600"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke-width="1.5"
                                    stroke="currentColor"
                                    aria-hidden="true"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"
                                    ></path>
                                </svg>
                            </div>
                        </div>
                        <div class="mt-3 text-center sm:mt-5">
                            <h3
                                class="text-base font-semibold leading-6 text-gray-900 dark:text-white"
                                id="modal-title"
                            >
                                Вы уверены?
                            </h3>
                            <div class="mt-2">
                                <p
                                    class="text-sm text-gray-500 dark:text-gray-100"
                                >
                                    Вы уверены, что хотите удалить
                                    {{ props.meta }}? Все следующие объекты и
                                    связанные с ними элементы будут удалены.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div
                        class="mt-5 sm:mt-6 sm:grid sm:grid-flow-row-dense sm:grid-cols-2 sm:gap-3"
                    >
                        <button
                            type="button"
                            class="inline-flex w-full justify-center rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 sm:col-start-2"
                            @click="removeItem"
                        >
                            Удалить
                        </button>
                        <button
                            type="button"
                            class="mt-3 inline-flex w-full justify-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 sm:col-start-1 sm:mt-0"
                            @click="deleteModal = false"
                        >
                            Отмена
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </DashboardLayout>
</template>
