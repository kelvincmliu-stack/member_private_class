<template>
    <div v-if="state.paypal && state.paypal.pay_rid">
        <div class="text-center mb-4">
            <h3>訂單詳情</h3>
        </div>

        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>{{ state.itemdes }}</div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-bold fs-5">支付金額：HK$ {{ state.paypal?.amount || '0.00' }}</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="mt-2">
            <div id="paypal-button-container" v-show="showPayPalButton"></div>
            <div v-if="!showPayPalButton" class="alert alert-warning text-center">支付按钮已过期，请刷新页面重新开始</div>
        </div>
    </div>

    <msg_box v-if="show_msg_box" :title="'錯誤信息'" :msg="msg" :ok_btn_label="'知道'" :box_class="'bg-danger bg-gradient'" @msg_closed="msg_closed"></msg_box>
</template>

<script setup>
import { onMounted, onUnmounted, ref, computed } from 'vue';
import { BASE_URL, post } from '../http';
import { state } from '../store';
import { useRouter } from 'vue-router';
import msg_box from '../components/dialog/msg.vue';

const router = useRouter();
const msg = ref('');
const show_msg_box = ref(false);
const showPayPalButton = ref(true);
let autoRedirectTimer = null;
const shouldRedirectOnClose = ref(false);

// 关闭 PayPal 对话框的函数
const closePayPalDialog = () => {
    // 隐藏 PayPal 按钮容器
    showPayPalButton.value = false;

    // 关闭所有 PayPal 相关的 iframe
    const paypalIframes = document.querySelectorAll('iframe[src*="paypal.com"], iframe[src*="paypalobjects.com"]');
    paypalIframes.forEach(iframe => {
        try {
            iframe.style.display = 'none';
            iframe.style.visibility = 'hidden';
            iframe.remove();
        } catch (e) {
            console.log('无法关闭 PayPal iframe:', e);
        }
    });

    // 关闭 PayPal zoid 对话框（PayPal SDK 使用的对话框框架）
    const zoidFrames = document.querySelectorAll('[data-zoid], [class*="zoid"], [id*="zoid"]');
    zoidFrames.forEach(frame => {
        try {
            frame.style.display = 'none';
            frame.style.visibility = 'hidden';
            frame.style.opacity = '0';
        } catch (e) {
            console.log('无法关闭 zoid 框架:', e);
        }
    });

    // 关闭所有可能的弹窗覆盖层
    const overlays = document.querySelectorAll('[class*="overlay"], [class*="modal"], [class*="dialog"]');
    overlays.forEach(overlay => {
        try {
            const style = window.getComputedStyle(overlay);
            // 检查是否是 PayPal 相关的覆盖层（通常有较高的 z-index）
            if (parseInt(style.zIndex) > 1000 || overlay.querySelector('iframe[src*="paypal"]')) {
                overlay.style.display = 'none';
                overlay.style.visibility = 'hidden';
            }
        } catch (e) {
            console.log('无法关闭覆盖层:', e);
        }
    });

    // 清空 PayPal 按钮容器
    const container = document.getElementById('paypal-button-container');
    if (container) {
        container.innerHTML = '';
    }
};

const paypal_cancel = async () => {
    if (!state.paypal || !state.paypal.pay_rid) {
        return null;
    }
    let form_data = new FormData();
    form_data.append('pay_rid', state.paypal.pay_rid);
    let result = await post(BASE_URL + 'php/paypal_cancel.php', form_data);
    let json = JSON.parse(result);
    return json;
};

const clearAutoRedirectTimer = () => {
    if (autoRedirectTimer) {
        clearTimeout(autoRedirectTimer);
        autoRedirectTimer = null;
    }
};

onMounted(() => {
    // 设置 1 分钟后自动返回 index 页面
    autoRedirectTimer = setTimeout(async () => {
        // 清除定时器引用
        clearAutoRedirectTimer();
        // 关闭 PayPal 对话框
        closePayPalDialog();
        if (state.paypal && state.paypal.pay_rid) {
            await paypal_cancel();
        }
        msg.value = '支付超時，請刷新頁面重新開始';
        show_msg_box.value = true;
        shouldRedirectOnClose.value = true; // 标记需要在关闭消息框时跳转
        console.log('支付超時，請刷新頁面重新開始');
    }, 15 * 60 * 1000); // 1 分钟 = 60 * 1000 毫秒

    // 使用可选链和空值合并，确保安全访问
    const memno = state.paypal?.memno || '';
    const event_id = state.paypal?.event_id || '';
    const description = `會員私人課程報名費用 - ${memno} - ${event_id}`;
    console.log('description', description);
    // PayPal 配置
    const paypalConfig = {
        //env: 'sandbox', // 'sandbox' 或 'production'
        env: 'production',
        client: {
            //sandbox: 'AQOUq0XvN6xDRrQ3IkiH87EOu3KHPC6-20WjP-GaMp9RKbE9WrWkISaUBzuOwYrzlKWuR08RU48VzCeB', // 替换为你的PayPal沙盒客户端ID
            production: 'AX9rXoj8IRNg4gvUBm2hlFrThIe20CR8okIzyjY5JkAnno-eud-b4S73IENKtfEIid-R05wITqXwygbn', // 替换为你的PayPal生产客户端ID
        },
        commit: true, // 显示付款或授权按钮
        // timeout 选项仅用于订单创建超时，不能关闭对话框
        // 需要在超时时手动关闭 PayPal 对话框
        style: {
            layout: 'vertical',
            color: 'blue',
            shape: 'pill',
            label: 'pay',
            height: 45,
        },
        createOrder: function (data, actions) {
            return actions.order.create({
                purchase_units: [
                    {
                        amount: {
                            value: state.paypal.amount,
                            // value: '1.00',
                        },
                        description: description,
                    },
                ],
                application_context: {
                    shipping_preference: 'NO_SHIPPING',
                },
            });
        },
        // 支付完成后调用的函数
        onApprove: (data, actions) => {
            // 清除自动返回计时器，因为支付已完成
            if (autoRedirectTimer) {
                clearTimeout(autoRedirectTimer);
                autoRedirectTimer = null;
                // 清除 pay_rid 和 itemdes
                localStorage.removeItem('pay_rid');
            }
            // 清除跳转标志
            shouldRedirectOnClose.value = false;
            let orderID = data.orderID;
            state.paypal_completed = true;
            let json = paypal_success(orderID);
        },
        onCancel: async data => {
            shouldRedirectOnClose.value = true;
            await paypal_cancel();
            msg.value = '用户取消了交易';
            show_msg_box.value = true;
        },
        onError: err => {
            //alert('发生错误: ' + err);
            msg.value = '发生错误: ' + err;
            show_msg_box.value = true;
            // 在这里处理发生错误后的逻辑
        },
    };

    // 加载 PayPal SDK
    const script = document.createElement('script');
    // 根据环境替换客户端ID
    // dev:AQOUq0XvN6xDRrQ3IkiH87EOu3KHPC6-20WjP-GaMp9RKbE9WrWkISaUBzuOwYrzlKWuR08RU48VzCeB
    // live:AX9rXoj8IRNg4gvUBm2hlFrThIe20CR8okIzyjY5JkAnno-eud-b4S73IENKtfEIid-R05wITqXwygbn
    script.src =
        'https://www.paypal.com/sdk/js?client-id=AX9rXoj8IRNg4gvUBm2hlFrThIe20CR8okIzyjY5JkAnno-eud-b4S73IENKtfEIid-R05wITqXwygbn&disable-funding=credit,card&currency=HKD';
    script.async = true;
    script.onload = () => {
        // 渲染 PayPal 按钮
        window.paypal.Buttons(paypalConfig).render('#paypal-button-container');
    };
    document.body.appendChild(script);
});

onUnmounted(() => {
    // 清理自动返回计时器
    clearAutoRedirectTimer();
    // 清除 sessionStorage 标记（可选，如果希望每次进入都重新检测）
    // sessionStorage.removeItem('checkout_page_loaded');
});

const paypal_success = async orderID => {
    if (!state.paypal || !state.paypal.pay_rid) {
        router.push('/index');
        return null;
    }
    let form_data = new FormData();
    form_data.append('pay_rid', state.paypal.pay_rid);
    form_data.append('orderID', orderID);
    let result = await post(BASE_URL + 'php/paypal_success.php', form_data);
    let json = JSON.parse(result);

    if (json.result == 0) {
        show_msg_box.value = true;
        msg.value = json.msg;
    } else {
        // 支付成功，清除 localStorage 中的数据
        localStorage.removeItem('paypal_data');
        localStorage.removeItem('itemdes');
        router.push('/thankyou');
    }

    return json;
};

const msg_closed = async clicked => {
    show_msg_box.value = false;
    // 如果是超时消息，关闭后跳转到首页
    if (shouldRedirectOnClose.value) {
        shouldRedirectOnClose.value = false;
        router.push('/index');
    }
};
</script>
