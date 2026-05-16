<template>
    <div class="modal" tabindex="-1" style="display: block; background: rgba(0, 0, 0, 0.5)">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header text-white" :class="box_class">
                    <h5 class="modal-title">{{ title }}</h5>
                    <button type="button" class="btn-close" @click="close_click"></button>
                </div>
                <div class="modal-body">
                    <vfloading_mask_input v-model="sms_vcode" :mask="'######'" class="w-75"></vfloading_mask_input>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" @click="ok_click">{{ ok_btn_label }}</button>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import vfloading_mask_input from '../floading/vfloading-mask-input.vue';
import { post, BASE_URL } from '../../http';

const sms_verify_ok = defineModel();
const emit = defineEmits(['sms_closed']);

const props = defineProps({
    title: String,
    box_class: String,
    ok_btn_label: String,
    mobile: String,
});

const sms_vcode = ref({
    label: '輸入6位數字 手機驗證碼 *',
    content: '',
    valid: 0,
    feedback: '必須填寫',
});

const ok_click = async () => {
    let form_data = new FormData();
    form_data.append('mobile', props.mobile);
    form_data.append('code', sms_vcode.value.content);

    let result = await post(BASE_URL + '/do_verify.php', form_data);
    let json = JSON.parse(result);
    if (json.status == 0) {
        sms_vcode.value.valid = 2;
        sms_vcode.value.feedback = json.msg;
    } else {
        sms_verify_ok.value = true;
        emit('sms_closed', sms_verify_ok.value);
    }
};

const close_click = () => {
    emit('sms_closed', sms_verify_ok);
};
</script>
