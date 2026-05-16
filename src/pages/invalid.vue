<template>
    <div class="col-12 mt-5">
        <h3>{{ msg }}</h3>
    </div>
</template>

<script setup>
const props = defineProps({
    msg: {
        type: String,
        default: '目前沒有可報名的活動',
    },
});
</script>
