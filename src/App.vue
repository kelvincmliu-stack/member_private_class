<template>
    <div class="container p-0">
        <img v-if="img" class="banner" :src="img" />
        <div class="content mt-5">
            <router-view v-if="!loading" />
            <div v-else class="loading">
                <div class="spinner-border mt-5" role="status">
                    <span class="sr-only"></span>
                </div>
            </div>
        </div>
        <br /><br />
    </div>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue';
import { useRouter } from 'vue-router';
import { post, BASE_URL } from './http';
import { state } from './store.js';

const router = useRouter();
const queryString = window.location.search;
const url = new URL(window.location.href);
const params = new URLSearchParams(url.search);

// 获取具体的参数值
const sc = params.get('sc'); // "value1"
const img = ref(null);
const urlParts = ref([]);
const loading = ref(true);

onMounted(async () => {
    img.value = BASE_URL + 'images/2512_MPC.jpg';

    const pay_rid = localStorage.getItem('pay_rid');
    // 检查 state.paypal 是否存在且包含 pay_rid
    console.log(pay_rid);
    if (pay_rid && pay_rid > 0) {
        let form_data = new FormData();
        form_data.append('pay_rid', pay_rid);
        await post(BASE_URL + 'php/paypal_cancel.php', form_data);
    }

    let result = await post(BASE_URL + 'php/read_event.php');
    let json = JSON.parse(result);
    if (json.code == 200) {
        state.event_options = json.event_options;
        router.push({ path: `/index` });
    } else {
        router.push({ path: `/invalid` });
    }
    loading.value = false;
});
</script>

<style>
.loading {
    display: flex;
    justify-content: center;
    align-items: center;
}
header {
    line-height: 1.5;
}
.banner {
    width: 100%;
}
.logo {
    display: block;
    margin: 0 auto 2rem;
}
.content {
    padding: 0 1rem;
}
@media (min-width: 1024px) {
    header {
        display: flex;
        place-items: center;
        padding-right: calc(var(--section-gap) / 2);
    }

    .logo {
        margin: 0 2rem 0 0;
    }

    header .wrapper {
        display: flex;
        place-items: flex-start;
        flex-wrap: wrap;
    }
}
.dp__input {
    border: 0px;
}
</style>
