<template>
    <div :class="{ 'form-validated': model.valid != 0 }">
        <input
            class="form-check-input"
            type="checkbox"
            v-model="model.ischecked"
            :id="model.id"
            :class="{ 'is-invalid': model.valid == 2, invalid: model.valid == 1 }"
            @click="click"
            @change="change"
        />
        <label class="form-check-label" :for="model.id" :class="{ 'is-invalid': model.valid == 2, invalid: model.valid == 1 }" v-html="model.label"></label>
    </div>
</template>

<script setup>
const model = defineModel();
const emit = defineEmits(['checkbox_change']);
const click = () => {
    model.value.valid = 0;
};
const change = () => {
    emit('checkbox_change');
};
</script>

<style scoped lang="scss">
.form-check-input:focus {
    box-shadow: 0 0 0 0.05rem rgba(13, 110, 253, 0.25);
    border: 1px solid rgb(134, 134, 134);
}
.form-validated {
    .invalid .form-label {
        color: red; /* 改变文本颜色为红色 */
    }
    .invalid .form-check-input {
        border: 1px solid red; /* 改变边框为1px红色实线 */
    }

    .valid .form-label {
        color: green;
    }
    .valid .form-control {
        border: 1px solid green;
    }
}
</style>
