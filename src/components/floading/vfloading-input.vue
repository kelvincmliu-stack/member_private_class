<template>
    <div :class="{ 'form-validated': model.valid != 0 }">
        <div class="form-floating pb-3" :class="{ invalid: model.valid == 2, valid: model.valid == 1 }">
            <input type="text" v-model="model.content" class="form-control" placeholder="{{ model.label }}" :disabled="disabled" @input="changed" />
            <label v-if="model.label != ''" class="form-label">
                {{ model.label }}
                <span v-if="model.required" style="color: red">*</span>
            </label>
            <!-- <div v-if="didValidate" class="feedback">Please enter a message in the textarea.</div> -->
            <div v-if="model.valid == 2" class="feedback">{{ model.feedback }}</div>
        </div>
    </div>
</template>

<script setup>
import { computed, ref } from 'vue';

const model = defineModel();
const emit = defineEmits(['input_changed']);
const props = defineProps({
    disabled: {
        type: Boolean,
        defalut: false,
    },
});

const changed = () => {
    model.value.valid = 0;
    emit('input_changed', model.value);
};
</script>

<style scoped lang="scss">
.form-label {
    margin-bottom: 0.5rem;
}
.form-control:focus {
    // color: var(--bs-body-color);
    background-color: var(--bs-body-bg);
    outline: 0;
    box-shadow: 0 0 0 0.05rem rgba(13, 110, 253, 0.25);
    font-size: 20px;
    border: 1px solid rgb(134, 134, 134);
}
.form-floating > .form-control:focus ~ label,
.form-floating > .form-control:not(:placeholder-shown) ~ label,
.form-floating > .form-control-plaintext ~ label {
    // color: rgba(var(--bs-body-color-rgb), 1);
    transform: scale(0.85) translateY(-2rem) translateX(0.15rem);
}

.form-floating > .form-control:focus,
.form-floating > .form-control:not(:placeholder-shown),
.form-floating > .form-control-plaintext:focus,
.form-floating > .form-control-plaintext:not(:placeholder-shown) {
    padding-top: 10px;
    padding-bottom: 0.625rem;
}
.form-validated {
    .invalid .feedback,
    .invalid .form-label {
        color: red; /* 改变文本颜色为红色 */
    }
    .invalid .form-control {
        border: 1px solid red; /* 改变边框为1px红色实线 */
        background-image: url('../../images/cross.svg');
        background-repeat: no-repeat;
        background-position: right calc(0.375em + 0.1875rem) center;
        background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem);
    }

    .valid .feedback,
    .valid .form-label {
        color: green;
    }
    .valid .form-control {
        border: 1px solid green;
        background-image: url('../../images/tick.svg');
        padding-right: 4.125rem;
        background-repeat: no-repeat;
        background-position: right 0.75rem center, center right 2.25rem;
        background-size: 16px 12px, calc(0.75em + 0.375rem) calc(0.75em + 0.375rem);
    }
}
</style>
