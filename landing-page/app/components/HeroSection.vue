<script setup>
import { GraduationCap, ArrowRight, ChevronDown } from "lucide-vue-next";
</script>

<template>
  <section
    id="beranda"
    class="relative h-screen overflow-hidden"
  >
    <!-- Background -->
    <img
      src="/images/hero.webp"
      alt="Rumah Cerdas Bojonegoro"
      class="hero-image absolute inset-0 h-full w-full object-cover"
      data-aos="zoom-out"
      data-aos-duration="1800"
    />

    <!-- Overlay -->
    <div
      class="absolute inset-0 bg-linear-to-r from-slate-950/85 via-slate-900/45 to-transparent"
    ></div>

    <!-- Glow -->
    <div class="glow glow-teal top-10 -left-24"></div>
    <div class="glow glow-cyan bottom-0 right-0"></div>

    <!-- Content -->
    <div
      class="relative z-20 mx-auto flex h-full max-w-7xl items-center px-6 lg:px-12"
    >
      <div class="max-w-3xl">

        <!-- Badge -->
        <div
          class="flex items-center gap-4"
          data-aos="fade-right"
        >
          <div class="h-px w-12 bg-teal-400"></div>

          <div class="flex items-center gap-2">
            <GraduationCap
              :size="18"
              class="text-teal-300"
            />

            <span
              class="text-xs font-semibold uppercase tracking-[0.35em] text-teal-300"
            >
              Penerimaan Peserta Didik Baru
            </span>
          </div>
        </div>

        <!-- Title -->
        <h1
          class="mt-8 font-black leading-[0.9] tracking-tight"
          data-aos="fade-up"
          data-aos-delay="150"
        >
          <span class="block text-5xl text-white md:text-7xl xl:text-8xl">
            RUMAH
          </span>

          <span class="text-gradient block text-5xl md:text-7xl xl:text-8xl">
            CERDAS
          </span>

          <span
            class="mt-3 block text-4xl text-white md:text-6xl xl:text-7xl"
          >
            BOJONEGORO
          </span>
        </h1>

        <!-- Motto -->
        <p
          class="mt-8 text-xl font-semibold text-white md:text-2xl"
          data-aos="fade-up"
          data-aos-delay="350"
        >
          Mendidik Dengan Hati
        </p>

        <!-- Button -->
        <div
          class="mt-10 flex flex-wrap gap-5"
          data-aos="fade-up"
          data-aos-delay="550"
        >
          <a href="#program" class="btn-primary">
            Daftar Sekarang
            <ArrowRight :size="18" />
          </a>

          <a
            href="#tentang-kami"
            class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-8 py-4 font-semibold text-white backdrop-blur-md transition-all duration-300 hover:bg-white/20"
          >
            Pelajari Lebih Lanjut
            <ArrowRight :size="18" />
          </a>
        </div>

      </div>
    </div>

    <!-- Decoration -->
    <h2
      class="pointer-events-none absolute right-12 bottom-0 hidden select-none text-[220px] leading-none font-black text-white/4 xl:block"
      data-aos="fade-left"
      data-aos-delay="400"
    >
      RC
    </h2>

    <!-- Scroll -->
    <div
      class="absolute bottom-8 left-1/2 -translate-x-1/2"
      data-aos="fade-up"
      data-aos-delay="900"
      data-aos-duration="1000"
    >
      <ChevronDown
        :size="34"
        class="float text-white/60"
      />
    </div>
  </section>
</template>