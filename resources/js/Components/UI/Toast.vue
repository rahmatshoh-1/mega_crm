<script setup>
import { onMounted, ref } from "vue";

const toastPosition = ref("top-right");
const toastType = ref("success");
const progress = ref(0);
const inertival = ref(null);

const props = defineProps({
    id: { type: String, default: null },
    position: { type: String, default: "top-right" },
    message: { type: String, default: "" },
    info: { type: String, default: "" },
    type: { type: String, default: "success" },
    time: { type: Number, default: 3000 },
});

onMounted(() => {
    if (
        [
            "top-left",
            "top-center",
            "top-right",
            "bottom-left",
            "bottom-center",
            "bottom-right",
        ].includes(props.position)
    ) {
        toastPosition.value = props.position;
    }

    if (["success", "warning", "error", "help"].includes(props.type)) {
        toastType.value = props.type;
    }

    calcProgress();
});

const getPositionClassName = () => {
    if (toastPosition.value === "top-left") {
        return "top-5 left-5";
    } else if (toastPosition.value === "top-center") {
        return "top-5 left-0 right-0 mx-auto";
    } else if (toastPosition.value === "bottom-left") {
        return "bottom-5 left-5";
    } else if (toastPosition.value === "bottom-center") {
        return "bottom-5 left-0 right-0 mx-auto";
    } else if (toastPosition.value === "bottom-right") {
        return "bottom-5 right-5";
    }
    return "top-5 right-5";
};

const getIconClassName = () => {
    if (toastType.value === "error") {
        return "bg-[#EB5757]";
    } else if (toastType.value === "warning") {
        return "bg-[#F2C94C]";
    } else if (toastType.value === "help") {
        return "bg-[#5458F7]";
    }
    return "bg-[#00CC99]";
};

const getBorderClassName = () => {
    if (toastType.value === "error") {
        return "border-l-[#EB5757]";
    } else if (toastType.value === "warning") {
        return "border-l-[#F2C94C]";
    } else if (toastType.value === "help") {
        return "border-l-[#5458F7]";
    }
    return "border-l-[#00CC99]";
};

const close = () => {
    const toastElement = document.getElementById(props.id);
    if (toastElement) {
        toastElement.remove();
    }
    clearInterval(inertival);
};

const calcProgress = () => {
    inertival.value = setInterval(() => {
        if (progress.value < 100) {
            progress.value += 0.5;
        } else {
            close();
        }
    }, props.time / 200);
};
</script>

<template>
    <div
        :id="id"
        :class="[
            'fixed z-[100] bg-white dark:bg-dark dark:text-white min-w-[320px] max-w-[320px] px-3 py-2.5 rounded-md toast-shadow border-l-4',
            getPositionClassName(),
            getBorderClassName(),
            { 'items-center': info.length == 0 },
        ]"
    >
        <div class="flex gap-x-3">
            <div>
                <div
                    :class="[
                        'w-[44px] h-[44px] rounded-full flex items-center justify-center',
                        getIconClassName(),
                    ]"
                >
                    <svg
                        v-if="toastType === 'error'"
                        width="75"
                        height="75"
                        viewBox="0 0 75 75"
                        fill="none"
                        xmlns="http://www.w3.org/2000/svg"
                        class="size-8 text-white toast-icon-animation"
                    >
                        <path
                            d="M37.5001 74.5833C17.019 74.5833 0.416748 57.9811 0.416748 37.5C0.416748 17.0189 17.019 0.416672 37.5001 0.416672C57.9812 0.416672 74.5834 17.0189 74.5834 37.5C74.5834 57.9811 57.9812 74.5833 37.5001 74.5833ZM37.5001 67.1667C45.3682 67.1667 52.914 64.0411 58.4776 58.4775C64.0412 52.9139 67.1667 45.3681 67.1667 37.5C67.1667 29.6319 64.0412 22.0861 58.4776 16.5225C52.914 10.9589 45.3682 7.83334 37.5001 7.83334C29.632 7.83334 22.0862 10.9589 16.5226 16.5225C10.959 22.0861 7.83342 29.6319 7.83342 37.5C7.83342 45.3681 10.959 52.9139 16.5226 58.4775C22.0862 64.0411 29.632 67.1667 37.5001 67.1667ZM37.5001 32.2564L47.9873 21.7655L53.2345 27.0128L42.7437 37.5L53.2345 47.9872L47.9873 53.2345L37.5001 42.7436L27.0129 53.2345L21.7656 47.9872L32.2565 37.5L21.7656 27.0128L27.0129 21.7655L37.5001 32.2564Z"
                            fill="currentColor"
                        />
                    </svg>
                    <svg
                        v-else-if="toastType === 'warning'"
                        width="75"
                        height="75"
                        viewBox="0 0 75 75"
                        fill="none"
                        xmlns="http://www.w3.org/2000/svg"
                        class="size-8 text-white toast-icon-animation"
                    >
                        <path
                            d="M37.5001 74.5833C17.019 74.5833 0.416748 57.9811 0.416748 37.4999C0.416748 17.0188 17.019 0.416611 37.5001 0.416611C57.9812 0.416611 74.5834 17.0188 74.5834 37.4999C74.5834 57.9811 57.9812 74.5833 37.5001 74.5833ZM37.5001 67.1666C45.3682 67.1666 52.914 64.041 58.4776 58.4774C64.0412 52.9139 67.1667 45.368 67.1667 37.4999C67.1667 29.6319 64.0412 22.086 58.4776 16.5224C52.914 10.9589 45.3682 7.83328 37.5001 7.83328C29.632 7.83328 22.0862 10.9589 16.5226 16.5224C10.959 22.086 7.83342 29.6319 7.83342 37.4999C7.83342 45.368 10.959 52.9139 16.5226 58.4774C22.0862 64.041 29.632 67.1666 37.5001 67.1666V67.1666ZM33.7917 48.6249H41.2084V56.0416H33.7917V48.6249ZM33.7917 18.9583H41.2084V41.2083H33.7917V18.9583Z"
                            fill="currentColor"
                        />
                    </svg>
                    <svg
                        v-else-if="toastType === 'help'"
                        width="75"
                        height="75"
                        viewBox="0 0 75 75"
                        fill="none"
                        xmlns="http://www.w3.org/2000/svg"
                        class="size-8 text-white toast-icon-animation"
                    >
                        <path
                            d="M37.5001 0.416702C17.019 0.416702 0.416748 17.0189 0.416748 37.5C0.416748 57.9812 17.019 74.5834 37.5001 74.5834C57.9812 74.5834 74.5834 57.9812 74.5834 37.5C74.5834 17.0189 57.9812 0.416702 37.5001 0.416702ZM37.5001 7.83337C45.3682 7.83337 52.914 10.959 58.4776 16.5225C64.0412 22.0861 67.1667 29.632 67.1667 37.5C67.1667 45.3681 64.0412 52.914 58.4776 58.4775C52.914 64.0411 45.3682 67.1667 37.5001 67.1667C29.632 67.1667 22.0862 64.0411 16.5226 58.4775C10.959 52.914 7.83342 45.3681 7.83342 37.5C7.83342 29.632 10.959 22.0861 16.5226 16.5225C22.0862 10.959 29.632 7.83337 37.5001 7.83337ZM33.7917 26.375H41.2084V18.9584H33.7917V26.375ZM33.7917 56.0417H41.2084V33.7917H33.7917V56.0417Z"
                            fill="currentColor"
                        />
                    </svg>
                    <svg
                        v-else
                        width="75"
                        height="75"
                        viewBox="0 0 75 75"
                        fill="none"
                        xmlns="http://www.w3.org/2000/svg"
                        class="size-8 text-white toast-icon-animation"
                    >
                        <path
                            d="M37.5001 74.5833C17.019 74.5833 0.416748 57.9811 0.416748 37.5C0.416748 17.0189 17.019 0.416656 37.5001 0.416656C57.9812 0.416656 74.5834 17.0189 74.5834 37.5C74.5834 57.9811 57.9812 74.5833 37.5001 74.5833ZM37.5001 67.1667C45.3682 67.1667 52.914 64.0411 58.4776 58.4775C64.0412 52.9139 67.1667 45.3681 67.1667 37.5C67.1667 29.6319 64.0412 22.0861 58.4776 16.5225C52.914 10.9589 45.3682 7.83332 37.5001 7.83332C29.632 7.83332 22.0862 10.9589 16.5226 16.5225C10.959 22.0861 7.83342 29.6319 7.83342 37.5C7.83342 45.3681 10.959 52.9139 16.5226 58.4775C22.0862 64.0411 29.632 67.1667 37.5001 67.1667ZM33.8029 52.3333L18.0684 36.5989L23.312 31.3553L33.8029 41.8462L54.7772 20.8681L60.0245 26.1117L33.8029 52.3333Z"
                            fill="currentColor"
                        />
                    </svg>
                </div>
            </div>

            <div class="grid">
                <span class="text-[18px] font-semibold" v-html="message"></span>
                <span
                    class="text-[14px]"
                    v-if="info.length > 0"
                    v-html="info"
                ></span>
            </div>
        </div>

        <button
            @click="close"
            type="button"
            class="absolute top-2 right-2 group"
        >
            <svg
                xmlns="http://www.w3.org/2000/svg"
                fill="none"
                viewBox="0 0 24 24"
                stroke-width="1.5"
                stroke="currentColor"
                class="size-5 group-hover:text-gray-600 dark:group-hover:text-gray-200 group-hover:scale-125 transition-all"
            >
                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M6 18 18 6M6 6l12 12"
                />
            </svg>
        </button>
        <span
            class="bg-gray-400 h-1 absolute bottom-0 left-0"
            :style="{ right: `${progress}%` }"
        >
        </span>
    </div>
</template>
