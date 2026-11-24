<script setup lang="ts">
import type { HTMLAttributes } from 'vue';

defineOptions({
    inheritAttrs: false,
});

type Props = {
    className?: HTMLAttributes['class'];
};

defineProps<Props>();
</script>

<template>
    <svg
        xmlns="http://www.w3.org/2000/svg"
        viewBox="0 0 64 64"
        :class="className"
        v-bind="$attrs"
        aria-hidden="true"
    >
        <rect width="64" height="64" rx="16" fill="#007A61" />
        <path
            d="M18 19h16c6.075 0 11 4.925 11 11 0 4.45-2.646 8.286-6.44 10.02L45 45h-7.2l-5.7-4.2H25V45h-7V19Zm7 6v9.8h8.6c2.706 0 4.9-2.194 4.9-4.9S36.306 25 33.6 25H25Z"
            fill="#FFFFFF"
        />
    </svg>
</template>
