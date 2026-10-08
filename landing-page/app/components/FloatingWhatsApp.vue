<script setup>
import { MessageCircle } from "lucide-vue-next";
</script>

<template>
  <a
    href="https://wa.me/6289676053325"
    target="_blank"
    aria-label="Chat WhatsApp"
    class="group fixed bottom-6 right-6 z-9999"
  >
    <!-- Ping Animation -->
    <span
      class="absolute inset-0 rounded-full bg-green-500 animate-ping opacity-30"
    ></span>

    <!-- Button -->
    <div
      class="relative flex h-16 w-16 items-center justify-center rounded-full bg-[#25D366] shadow-2xl transition-all duration-300 group-hover:scale-110 group-hover:rotate-6"
    >
      <MessageCircle
        :size="30"
        class="text-white"
      />
    </div>
  </a>
</template>