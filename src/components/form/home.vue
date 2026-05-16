<template>
    <div class="row mt-5">
        <h5>✨ 破天荒會員福利✨【會員專屬 · 友伴同樂班】</h5>
        <div>邀約家長好友組團，為孩子們打造一個熱鬧又好玩的私家英語玩樂時光！</div>
    </div>
    <div class="row mt-5">
        <div>📚 什麼是【會員專屬 · 友伴同樂班】？</div>
        <div>寰宇家庭會員可預訂指定日期時段的英語活動，帶同2-7組育有6-24個月大寶寶的非會員朋友家庭一起參與，共同享受充滿音樂、遊戲與互動的英語世界！</div>
        <div>✅ 獨家時段，只有您與朋友參與，環境更自在</div>
        <div>✅ 為朋友提供難得的試玩機會，共同享受高質英語互動體驗</div>
        <div>✅ 讓好友和寶寶齊齊玩住學，輕鬆啟蒙英語</div>
    </div>
    <div class="row mt-5">
        <div>🎁 會員專屬優惠：</div>
        <div>原價每個家庭（2 位成人 + 1 位幼兒）$170-310</div>
        <div>👉 現只需 $800 即可包場一整節活動，容納最多 8 個家庭！</div>
        <div>⚠️每個非會員家庭只可參與此推廣活動並享受優惠一次。</div>
    </div>
    <div class="row mt-5">
        <div>📝 預訂流程：</div>
        <div>1. 於此預訂表格查看可選之活動及時段🔍</div>
        <div>2. 與好友選定活動及時段後，填妥並提交預訂表格 (僅限寰宇家庭會員預訂‼️)</div>
        <div>3. 隨即進入PayPal頁面完成付款程序💳</div>
        <div>4. 付款後會收到WhatsApp確認訊息 (內含您的專屬推薦連結🔗)</div>
    </div>
    <div class="row mt-5">
        <div>*名額有限，額滿即止。</div>
    </div>
    <div class="row mt-4" ref="section1">
        <div class="col-12 mb-3">
            <vfloading_input class="w-100" v-model="form.parent" @input_changed="changed"> </vfloading_input>
        </div>
    </div>
    <div class="row">
        <div class="col-12 mb-3">
            <vfloading_mask_input class="w-100" v-model="form.memno" :mask="memno_mask"> </vfloading_mask_input>
        </div>
    </div>
    <div class="row">
        <div class="col-5 col-md-3 mb-3" ref="section2">
            <vfloading_select v-model="form.tel_area" :select_options="area_codes" @select_onchange="changed_area"></vfloading_select>
        </div>
        <div class="col-7 col-md-9 mb-6">
            <vfloading_mask_input class="w-100" v-model="form.tel_mobile" ref="form.tel_mobile.ref" @input_changed="changed" :mask="tel_mask"> </vfloading_mask_input>
        </div>
    </div>
    <div class="row mb-3" ref="section3">
        <vfloading_select v-model="form.event" :select_options="state.event_options" :class="'w-100'" :is_array="false"></vfloading_select>
    </div>
    <div class="row mb-3">
        <vfloading_select v-model="form.people" :select_options="people_options" :class="'w-100'"></vfloading_select>
    </div>

    <div class="row mt-5">
        <div>條款及細則：<a href="https://leads.worldfamily.com.hk/member_private_class/images/Terms_n_Conditions_v2.pdf" target="_blank">按此詳閱</a></div>
    </div>

    <div class="row mt-5">
        <div class="form-check" :class="{ 'is-invalid': form.agreed == 2 }">
            <mycheckbox v-model="form.agreed"></mycheckbox>
        </div>
    </div>

    <div class="row mt-5 mb-5">
        <div class="col d-flex justify-content-center">
            <button v-if="!submiting" class="btn btn-secondary shadow-sm p-3 w-25" @click="submit">提交</button>
            <button v-if="submiting" class="btn btn-secondary shadow-sm p-3 w-25" type="button" disabled>
                <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true" @click="submit"></span>
                提交中...
            </button>
        </div>
    </div>

    <msg_box v-if="show_msg_box" :title="'錯誤信息'" :msg="msg" :ok_btn_label="'知道'" :box_class="'bg-danger bg-gradient'" @msg_closed="msg_closed"></msg_box>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { post, BASE_URL } from '../../http';
import vfloading_input from '../floading/vfloading-input.vue';
import vfloading_select from '../floading/vfloading-select.vue';
import vfloading_mask_input from '../floading/vfloading-mask-input.vue';
import mycheckbox from '../my-checkbox/my-checkbox.vue';
import msg_box from '../dialog/msg.vue';
import { useRouter } from 'vue-router';
import { state } from '../../store';

state.paypal_completed = false;

const router = useRouter();
const section1 = ref(null);
const section2 = ref(null);
const section3 = ref(null);
const tel_mask = ref('########');
const memno_mask = ref('A######');
const submiting = ref(false);
const msg = ref('');
// sms
const show_msg_box = ref(false);
const area_codes = ['852', '853', '86'];
const people_options = ['2', '3', '4', '5', '6', '7'];
// form
const form = ref({
    event: {
        label: '活動時段',
        content: '',
        selected_idx: 0,
        valid: 0, //-1=no need validate, 0=non-check, 1=valid, 2=invalid
        feedback: '必須填寫',
        required: true,
    },
    parent: {
        label: '家長姓名',
        content: '',
        valid: 0, //-1=no need validate, 0=non-check, 1=valid, 2=invalid
        feedback: '必須填寫',
        required: true,
    },
    memno: {
        label: '會員編號',
        content: '',
        valid: 0, //-1=no need validate, 0=non-check, 1=valid, 2=invalid
        feedback: '必須填寫',
        required: true,
    },
    tel_area: {
        content: '852',
    },
    tel_mobile: {
        label: '聯絡電話',
        content: '',
        valid: 0,
        feedback: '必須填寫',
        required: true,
    },
    people: {
        label: '同行家庭數目（必須為非會員；活動最多可接納8個家庭）',
        content: '',
        valid: 0,
        feedback: '必須填寫',
        required: true,
    },
    agreed: {
        label: '我已閱讀並同意以上條款及細則',
        content: false,
        valid: 0,
        feedback: '必須同意條款及細則',
        required: true,
    },
});

const changed = () => {};
const changed_area = () => {
    tel_mask.value = form.value.tel_area.content == '86' ? '###########' : '########';
    form.value.tel_mobile.content = '';
    return;
};
const do_validate = () => {
    if (form.value.event.valid != -1) form.value.event.valid = form.value.event.content == '' ? 2 : 1;
    if (form.value.parent.valid != -1) form.value.parent.valid = form.value.parent.content == '' ? 2 : 1;
    if (form.value.memno.valid != -1) form.value.memno.valid = form.value.memno.content == '' ? 2 : 1;
    if (form.value.people.valid != -1) form.value.people.valid = form.value.people.content == '' ? 2 : 1;
    if (form.value.agreed.valid != -1) form.value.agreed.valid = form.value.agreed.ischecked ? 1 : 2;

    form.value.tel_mobile.valid = 1;
    if (form.value.tel_mobile.valid != -1) {
        if (form.value.tel_area.content != '86') {
            if (form.value.tel_mobile.content.length != 8) {
                form.value.tel_mobile.valid = 2;
                form.value.tel_mobile.feedback = '電話號碼必須是8位數字';
            }
        } else {
            if (form.value.tel_mobile.content.length != 11) {
                form.value.tel_mobile.valid = 2;
                form.value.tel_mobile.feedback = '電話號碼必須是11位數字';
            }
        }
    }

    let is_error = false;
    if (form.value.parent.valid == 2 || form.value.memno.valid == 2) {
        is_error = true;
        section1.value.scrollIntoView({ behavior: 'smooth' });
    } else if (form.value.tel_mobile.valid == 2 || form.value.tel_mobile.valid == 2) {
        is_error = true;
        section2.value.scrollIntoView({ behavior: 'smooth' });
    } else if (form.value.event.valid == 2 || form.value.people.valid == 2) {
        is_error = true;
        section3.value.scrollIntoView({ behavior: 'smooth' });
    } else if (form.value.agreed.valid == 2) {
        is_error = true;
    }

    return !is_error;
};
const submit = async () => {
    const isValid = do_validate();

    if (isValid) {
        //submiting.value = true;
        let mobile = form.value.tel_area.content + form.value.tel_mobile.content;
        let event_text = state.event_options[form.value.event.selected_idx - 1].text;
        let form_data = new FormData();
        form_data.append('mem_name', form.value.parent.content);
        form_data.append('mobile', mobile);
        form_data.append('memno', form.value.memno.content.toUpperCase());
        form_data.append('event', form.value.event.content);
        form_data.append('event_text', event_text);
        form_data.append('people', form.value.people.content);
        let result = await post(BASE_URL + 'php/submit.php', form_data);
        let json = JSON.parse(result);
        if (json.code == 200) {
            submiting.value = false;
            state.paypal = json.paypal;
            state.itemdes = `${event_text}`;
            // 保存到 localStorage，以便刷新后恢复
            localStorage.setItem('pay_rid', json.paypal.pay_rid);
            console.log('pay_rid', json.paypal.pay_rid);
            router.push({ path: `/checkout` });
        } else {
            submiting.value = false;
            msg.value = json.msg;
            show_msg_box.value = true;
        }
    }
};
const msg_closed = () => {
    show_msg_box.value = false;
};
</script>

<style scoped lang="scss">
.radio-label {
    padding: 15px;
    width: 100px;
}
.btn-group {
    height: 55px;
}
.form-control {
    display: block;
    width: 100%;
    padding: 0.375rem 0.75rem;
    font-size: 1rem;
    font-weight: 400;
    line-height: 1.5;
    color: var(--bs-body-color);
    -webkit-appearance: none;
    -moz-appearance: none;
    appearance: none;
    background-color: var(--bs-body-bg);
    background-clip: padding-box;
    border: var(--bs-border-width) solid var(--bs-border-color);
    border-radius: var(--bs-border-radius);
    transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
}
.form-control:focus {
    // color: var(--bs-body-color);
    background-color: var(--bs-body-bg);
    outline: 0;
    box-shadow: 0 0 0 0.05rem rgba(13, 110, 253, 0.25);
    font-size: 20px;
    border: 1px solid rgb(134, 134, 134);
}
</style>
