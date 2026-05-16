<template>
    <div :class="{ 'form-validated': model.valid > 0 }">
        <div class="form-floating pb-3" :class="{ invalid: model.valid == 2, valid: model.valid == 1 }">
            <input type="file" id="fileUpload" @change="changed" accept="image/png, image/jpeg, application/pdf" style="display: none" />
            <div class="form-control pt-1">
                <div class="form-label w-100 h-100 pt-3" :class="{ invalid: model.valid == 2, valid: model.valid == 1 }" @click="select_changed">
                    {{ filename == '' ? model.label : filename }}
                </div>
                <div class="btn btn-clear pt-3 mr-5" v-if="filename != ''" @click="clear"></div>
            </div>
            <label class="form-label" v-if="filename != ''"
                >{{ model.label }}
                <span v-if="model.required" style="color: red">*</span>
            </label>
            <div v-if="model.valid == 2" class="feedback">{{ model.feedback }}</div>
        </div>
    </div>
</template>

<script setup>
import { computed, ref } from 'vue';

const model = defineModel();
const emit = defineEmits(['file_changed']);
const file_selected = ref(null);
const filename = computed(() => {
    return file_selected.value ? file_selected.value.name : '';
});
const select_changed = () => {
    document.getElementById('fileUpload').click();
};
const changed = e => {
    const files = e.target.files;
    if (files.length > 0) {
        file_selected.value = files[0];
        model.value.valid = model.value.valid != -1 ? 0 : model.value.valid;
    } else {
        file_selected.value = null;
        model.value.valid = model.value.valid != -1 ? 2 : model.value.valid;
    }
    emit('file_changed', file_selected.value);
};
const clear = () => {
    file_selected.value = null;
    if (model.value.valid != -1) {
        model.value.valid = 0;
    }
};
</script>

<style scoped lang="scss">
.form-label {
    margin-left: 30px;
    color: #aaa;
}
.form-control {
    display: flex;
    flex-direction: row;
    justify-content: space-between;
    background-repeat: no-repeat;
    background-position: left 20px center;
    background-size: 16px 16px;
    background-image: url('../../images/upload-f1.svg');
    .btn-clear {
        background-repeat: no-repeat;
        background-image: url(/src/images/clear_btn.svg);
        background-position: center;
    }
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
.form-floating > .form-control:focus ~ label,
.form-floating > .form-control:not(:placeholder-shown) ~ label,
.form-floating > .form-control-plaintext ~ label {
    // color: rgba(var(--bs-body-color-rgb), 1);
    transform: scale(0.85) translateY(-2rem) translateX(0.15rem);
}
.form-validated {
    .invalid .feedback,
    .invalid .form-label,
    .invalid .form-control {
        color: red; /* 改变文本颜色为红色 */
    }
    .invalid .form-control {
        border: 1px solid red; /* 改变边框为1px红色实线 */
    }

    .valid .feedback,
    .valid .form-label {
        color: green;
    }
    .valid .form-control {
        border: 1px solid green;
    }
}
</style>
