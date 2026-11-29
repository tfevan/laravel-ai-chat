<script setup lang="ts">
import { ref } from "vue";

const count = ref<number>(0);
</script>

<template>
    <div class="p-6">
        <h1 class="text-2xl font-bold">Laravel 13 + Vue 3 + TypeScript</h1>
        <button
            class="mt-4 rounded bg-black px-4 py-2 text-white"
            @click="count++"
        >
            Count: {{ count }}
        </button>
    </div>
</template>
