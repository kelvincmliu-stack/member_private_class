<template>
    <div class="vbox mt-5 w-100 h-100">
        <div class="floating">
            <input type="text" class="control h-100" placeholder="Label" @input="changed" />
            <label class="label">Label</label>
            <div class="feedback">Feeback</div>
        </div>
        <!-- <div v-if="didValidate" class="feedback">Please enter a message in the textarea.</div> -->
    </div>
</template>

<script setup></script>

<style scoped lang="scss">
.floating {
    position: relative;
}

.floating > .control,
.floating > .control-plaintext {
    height: calc(3.5rem + calc(var(--bs-border-width) * 2));
    min-height: calc(3.5rem + calc(var(--bs-border-width) * 2));
    line-height: 1.25;
    padding: 1rem 0.75rem;
}
.control {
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
.control:focus {
    // color: var(--bs-body-color);
    background-color: var(--bs-body-bg);
    outline: 0;
    box-shadow: 0 0 0 0.05rem rgba(13, 110, 253, 0.25);
    font-size: 20px;
    border: 1px solid rgb(134, 134, 134);
}
.floating > .control:focus ~ label,
.floating > .control:not(:placeholder-shown) ~ label,
.floating > .control-plaintext ~ label {
    // color: rgba(var(--bs-body-color-rgb), 1);
    transform: scale(0.85) translateY(-2rem) translateX(0.15rem);
}
.floating > .control:focus,
.floating > .control:not(:placeholder-shown),
.floating > .control-plaintext:focus,
.floating > .control-plaintext:not(:placeholder-shown) {
    padding-top: 10px;
    padding-bottom: 0.625rem;
}
.floating > label {
    position: absolute;
    top: 0;
    left: 0;
    z-index: 2;
    height: 100%;
    padding: 1rem 0.75rem;
    overflow: hidden;
    text-align: start;
    text-overflow: ellipsis;
    white-space: nowrap;
    pointer-events: none;
    border: var(--bs-border-width) solid transparent;
    transform-origin: 0 0;
    transition: opacity 0.1s ease-in-out, transform 0.1s ease-in-out;
}
</style>
