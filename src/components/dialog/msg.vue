<template>
    <div class="modal" tabindex="-1" style="display: block; background: rgba(0, 0, 0, 0.5)">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header text-white" :class="box_class">
                    <h5 class="modal-title">{{ title }}</h5>
                    <button type="button" class="btn-close" @click="close_click"></button>
                </div>
                <div class="modal-body">
                    {{ msg }}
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
const emit = defineEmits(['msg_closed']);

const props = defineProps({
    title: String,
    box_class: String,
    ok_btn_label: String,
    msg: String,
});

const ok_click = async () => {
    emit('msg_closed', 'closed');
};

const close_click = () => {
    emit('msg_closed', 'ok');
};
</script>
