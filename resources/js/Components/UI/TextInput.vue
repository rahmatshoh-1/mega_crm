<script setup>
import { vMaska } from 'maska/vue'
import { onMounted } from 'vue'

const props = defineProps({
  maska: {
    type: String,
    default: '',
  },
  placeholder: {
    type: String,
    default: 'Введите данные',
  },
  type: {
    type: String,
    default: 'text',
  },
  id: {
    type: String,
    default: null,
  },
  name: {
    type: String,
    default: null,
  },
  className: {
    type: String,
    default: null,
  },
  required: {
    type: Boolean,
    default: false,
  },
  disabled: {
    type: Boolean,
    default: false,
  },
  errors: {
    type: [String, Array],
    default: '',
  },
  step: {
    type: [String, Number],
    default: 1,
  },
  minlength: {
    type: [String, Number],
    default: '',
  },
  maxlength: {
    type: [String, Number],
    default: '',
  },

  min: {
    type: [String, Number],
    default: '',
  },
  max: {
    type: [String, Number],
    default: '',
  },

  modelValue: [String, Number],
})

defineEmits(['update:modelValue'])

onMounted(() => {
  console.log(props.maska)
})
</script>

<template>
  <div class="grid relative">
    <input
      :id="props.id"
      :name="props.name"
      :type="props.type"
      :class="[
        'my-3 text-input dark:bg-card-secondary dark:text-white dark:border-gray-700 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500  bg-white rounded-md shadow-sm placeholder-gray-600 dark:placeholder-gray-200 dark:disabled:bg-gray-500 font-normal px-3 py-2.5 border',
        props.className,
        { 'border-red-600': errors.length > 0 },
      ]"
      v-maska="props.maska"
      :minlength="minlength"
      :maxlength="maxlength"
      :min="min"
      :max="max"
      :required="props.required"
      :disabled="props.disabled"
      :placeholder="placeholder"
      :step="step"
      autocomplete="off"
      :value="modelValue"
      @input="$emit('update:modelValue', $event.target.value)"
    />

    <template v-if="errors.length > 0">
      <template v-if="Array.isArray(errors)">
        <div>
          <span
            v-for="(error, index) in errors"
            :key="index"
            class="text-red-600 text-[14px]"
            >{{ error }}.&nbsp;
          </span>
        </div>
      </template>
      <span v-else class="text-red-600 text-[14px]">{{ errors }}</span>
    </template>
  </div>
</template>
