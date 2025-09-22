import { createApp } from "vue";
import Toast from "./Toast.vue";

function toast(params) {
    const containerId = `toast-app-${(Math.random() + 1)
        .toString(36)
        .substring(7)}`;
    params.id = containerId;

    const app = createApp(Toast, params);
    const container = document.createElement("div");
    container.id = containerId;
    document.body.append(container);

    app.mount(container);
}

export default toast;
