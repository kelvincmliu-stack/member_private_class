<template>
    <div :class="{ 'form-validated': model.valid != 0 }">
        <div v-if="is_array">
            <div class="form-floating pb-3" :class="{ invalid: model.valid == 2, valid: model.valid == 1 }">
                <select class="form-control h-100" id="selectbox" :class="{ 'is-empty': !model.content }" :disabled="disabled" v-model="model.content" @change="changed">
                    <option disabled v-if="blank_option_disabled"></option>
                    <option v-for="select_option in props.select_options" :key="select_option" :value="select_option">{{ select_option }}</option>
                </select>
                <label v-if="model.label" for="selectbox" class="form-label">
                    {{ model.label }}
                    <span v-if="model.required" style="color: red">*</span>
                </label>
                <div class="feedback" v-if="model.valid == 2">{{ model.feedback }}</div>
            </div>
        </div>
        <div v-else>
            <div class="form-floating pb-3" :class="{ invalid: model.valid == 2, valid: model.valid == 1 }">
                <select class="form-control h-100" id="selectbox" :class="{ 'is-empty': !model.content }" :disabled="disabled" v-model="model.content" @change="changed">
                    <option disabled v-if="blank_option_disabled"></option>
                    <option v-for="select_option in props.select_options" :key="select_option.value" :value="select_option.value">{{ select_option.text }}</option>
                </select>
                <label v-if="model.label" for="selectbox" class="form-label"
                    >{{ model.label }}
                    <span v-if="model.required" style="color: red">*</span>
                </label>
                <div class="feedback" v-if="model.valid == 2">{{ model.feedback }}</div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';
// :class="{ 'is-empty': !model.content, invalid: model.valid == 2, valid: model.valid == 1 }"
const model = defineModel();
const props = defineProps({
    select_options: Array,
    blank_option_disabled: {
        type: Boolean,
        default: true,
    },
    disabled: {
        type: Boolean,
        defalut: false,
    },
});
const emit = defineEmits(['select_onclick', 'select_onchange']);
const is_array = typeof props.select_options[0] !== 'object';

const changed = e => {
    model.value.valid = 0;
    model.value.selected_idx = e.target.selectedIndex;
    emit('select_onchange', model.value);
};
</script>

<style scoped lang="scss">
.form-label {
    margin-bottom: 0.5rem;
}
.form-control {
    background-image: url('../../images/down.svg');
    background-repeat: no-repeat;
    background-position: right calc(0.375em + 0.1875rem) center;
    background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem);
}
.form-control.is-empty ~ label {
    transform: none !important;
}
.form-control:not(.is-empty) ~ label {
    /* <select> 不为空时的样式 */
    transform: scale(0.85) translateY(-2rem) translateX(0.15rem) !important;
}
.form-control:focus {
    // color: var(--bs-body-color);
    background-color: var(--bs-body-bg);
    border-color: #86b7fe;
    outline: 0;
    box-shadow: 0 0 0 0.05rem rgba(13, 110, 253, 0.25);
    font-size: 20px;
    border: 1px solid rgb(134, 134, 134);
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
        background-image: url('../../images/down-r.svg');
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
        background-image: url('../../images/down-g.svg');
        padding-right: 4.125rem;
        background-repeat: no-repeat;
        background-position: right 0.75rem center, center right 2.25rem;
        // background-size: 16px 12px, calc(0.75em + 0.375rem) calc(0.75em + 0.375rem);
        background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem);
    }
}
</style>
