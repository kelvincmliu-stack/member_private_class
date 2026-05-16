<template>
    <div :class="{ 'form-validated': model.valid != 0 }">
        <div class="form-floating pb-3" :class="{ invalid: model.valid == 2, valid: model.valid == 1 }">
            <div class="form-control">
                <input
                    type="date"
                    class="w-75 h-100"
                    v-model="model.content"
                    placeholder="{{ model.label }}"
                    onkeydown="return false"
                    :disabled="disabled"
                    @change="changed"
                    @blur="kill_focus"
                    :min="min"
                    :max="max"
                />
                <button v-if="model.content" class="btn btn-clear pt-3 mr-5" @click="clear"></button>
            </div>

            <label v-if="model.label != ''" class="form-label">{{ model.label }}
                <span v-if="model.required" style="color: red">*</span>
            <div v-if="model.valid == 2" class="feedback">{{ model.feedback }}</div>
        </div>
    </div>
</template>

<script setup>
const model = defineModel();
const emit = defineEmits(['kill_focus']);
const props = defineProps({
    disabled: {
        type: Boolean,
        defalut: false,
    },
    min: {
        type: String,
        default: '',
    },
    max: {
        type: String,
        defalut: '',
    },
});

const kill_focus = e => {
    emit('kill_focus', e.target.value);
};
const clear = () => {
    model.value.content = '';
};
</script>

<style scoped lang="scss">
input[type='date'] {
    border: none;
    margin-left: 2rem;
}
input[type='date']::-webkit-calendar-picker-indicator {
    background: transparent;
    bottom: 0;
    color: transparent;
    cursor: pointer;
    height: auto;
    left: 0;
    position: absolute;
    right: 0;
    top: 0;
    width: auto;
}
.form-label {
    margin-bottom: 0.5rem;
}
.form-control {
    display: flex;
    flex-direction: row;
    justify-content: space-between;
    background-repeat: no-repeat;
    background-position: left 20px center;
    background-size: 16px 16px;
    background-image: url('../../images/calendar1.svg');
    .btn-clear {
        background-repeat: no-repeat;
        background-image: url(/src/images/clear_btn.svg);
        background-position: center;
    }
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
        // background-image: url('../../images/cross.svg');
        // background-repeat: no-repeat;
        // background-position: right calc(0.375em + 0.1875rem) center;
        // background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem);
    }

    .valid .feedback,
    .valid .form-label {
        color: green;
    }
    .valid .form-control {
        border: 1px solid green;
        // background-image: url('../../images/tick.svg');
        // padding-right: 4.125rem;
        // background-repeat: no-repeat;
        // background-position: right 0.75rem center, center right 2.25rem;
        // background-size: 16px 12px, calc(0.75em + 0.375rem) calc(0.75em + 0.375rem);
    }
}
</style>
