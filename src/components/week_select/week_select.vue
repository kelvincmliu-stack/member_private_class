<template>
    <div class="row mt-4">
        <label :class="{ invalid: model.valid == 2 }">請選擇你的偏好的體驗日子 (可選多項)</label>
    </div>
    <div class="row mt-2">
        <div class="col-6 col-md-4">
            <div class="form-check">
                <mycheckbox v-model="mon" @checkbox_change="checkbox_change"></mycheckbox>
            </div>
        </div>
        <div class="col-6 col-md-4">
            <div class="form-check">
                <mycheckbox v-model="tue" @checkbox_change="checkbox_change"></mycheckbox>
            </div>
        </div>
        <div class="col-6 col-md-4">
            <div class="form-check">
                <mycheckbox v-model="wed" @checkbox_change="checkbox_change"></mycheckbox>
            </div>
        </div>
        <div class="col-6 col-md-4">
            <div class="form-check">
                <mycheckbox v-model="thu" @checkbox_change="checkbox_change"></mycheckbox>
            </div>
        </div>
        <div class="col-6 col-md-4">
            <div class="form-check">
                <mycheckbox v-model="fir" @checkbox_change="checkbox_change"></mycheckbox>
            </div>
        </div>
        <div class="col-6 col-md-4">
            <div class="form-check">
                <mycheckbox v-model="sat" @checkbox_change="checkbox_change"></mycheckbox>
            </div>
        </div>
        <div class="col-6 col-md-4">
            <div class="form-check">
                <mycheckbox v-model="sun" @checkbox_change="checkbox_change"></mycheckbox>
            </div>
        </div>
        <div class="col-6 col-md-4">
            <div class="form-check">
                <mycheckbox v-model="pub" @checkbox_change="checkbox_change"></mycheckbox>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import mycheckbox from '../my-checkbox/my-checkbox.vue';

const model = defineModel();
const mon = ref({
    label: '星期一',
    id: 'MON',
    ischecked: false,
    valid: -1,
    feedback: '',
});
const tue = ref({
    label: '星期二',
    id: 'TUE',
    ischecked: false,
    valid: -1,
    feedback: '',
});
const wed = ref({
    label: '星期三',
    id: 'WED',
    ischecked: false,
    valid: -1,
    feedback: '',
});
const thu = ref({
    label: '星期四',
    id: 'THU',
    ischecked: false,
    valid: -1,
    feedback: '',
});
const fir = ref({
    label: '星期五',
    id: 'FRI',
    ischecked: false,
    valid: -1,
    feedback: '',
});
const sat = ref({
    label: '星期六',
    id: 'SAT',
    ischecked: false,
    valid: -1,
    feedback: '',
});
const sun = ref({
    label: '星期日',
    id: 'SUN',
    ischecked: false,
    valid: -1,
    feedback: '必須填寫',
});
const pub = ref({
    label: '公眾假期',
    id: 'PUB',
    ischecked: false,
    valid: -1,
    feedback: '必須填寫',
});

const checkbox_change = () => {
    let week = '';
    console.log('checkbox_change');
    if (mon.value.ischecked) {
        week = week + ' ' + 'MON';
    }
    if (tue.value.ischecked) {
        week = week + ' ' + 'TUE';
    }
    if (wed.value.ischecked) {
        week = week + ' ' + 'WED';
    }
    if (thu.value.ischecked) {
        week = week + ' ' + 'THU';
    }
    if (fir.value.ischecked) {
        week = week + ' ' + 'FRI';
    }
    if (sat.value.ischecked) {
        week = week + ' ' + 'SAT';
    }
    if (sun.value.ischecked) {
        week = week + ' ' + 'SUN';
    }
    if (pub.value.ischecked) {
        week = week + ' ' + 'PUBLIC-HOLIDAY';
    }

    model.value.content = week;
    if (week != '') {
        model.value.valid = 0;
    }
};
</script>

<style scoped>
.invalid {
    color: red; /* 改变文本颜色为红色 */
}
</style>
