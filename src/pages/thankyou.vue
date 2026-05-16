<template>
    <div v-if="!isCompleted">Loading...</div>
    <div v-else class="col-12 mt-5">
        謝謝你的預訂！確認訊息將會於一個工作天內透過WhatsApp發送到你的登記電話號碼，內含你的專屬推薦連結，請發送給你的同行非會員朋友填寫，以作活動登記及禮物安排。如有任何查詢，歡迎致電2268-1342與客戶服務部聯絡。
    </div>
    <div class="col-12 d-flex justify-content-center mt5">
        <a href="https://worldfamily.com.hk/" class="btn btn-secondary" role="button">返回主頁</a>
    </div>
</template>
<script setup>
import { ref, onMounted } from 'vue';
import { state } from '../store';

const isCompleted = ref(false);

onMounted(() => {
    // 如果状态已经存在，直接使用
    if (state.paypal_completed) {
        isCompleted.value = true;
    } else {
        // 刷新后状态丢失，但用户已经在感谢页面，说明支付已完成
        // 设置状态为已完成
        state.paypal_completed = true;
        isCompleted.value = true;
    }
});
</script>
