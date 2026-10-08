<script setup>
import {
  Sparkles,
  Brain,
  Trophy,
  BookOpen,
  ShieldCheck,
  GraduationCap,
} from "lucide-vue-next";

const visi = [
  {
    title: "Berkarakter Mulia",
    icon: ShieldCheck,
  },
  {
    title: "Cerdas",
    icon: Brain,
  },
  {
    title: "Berprestasi Terbaik",
    icon: Trophy,
  },
];

const misi = [
  {
    title:
      "Menerapkan pembelajaran kecerdasan karakter religius pada upaya meningkatkan ketakwaan kepada Tuhan YME",
    icon: BookOpen,
  },
  {
    title: "Meningkatkan kualitas siswa yang unggul dan kompetitif",
    icon: GraduationCap,
  },
  {
    title: "Meningkatkan prestasi akademik siswa",
    icon: Sparkles,
  },
];
</script>

<template>
  <section class="py-20 bg-sky-50 overflow-hidden">
    <div class="max-w-7xl mx-auto px-6">
      <!-- Heading -->

      <div data-aos="fade-down" class="text-center mb-16">
        <span
          class="px-5 py-2 rounded-full bg-sky-100 text-sky-600 font-semibold"
        >
          VISI & MISI
        </span>

        <h2 class="mt-5 text-4xl md:text-5xl font-bold text-slate-800">
          Rumah Cerdas Bojonegoro
        </h2>

        <p class="text-slate-500 mt-3">Mendidik Dengan Hati</p>
      </div>

      <!-- VISI -->

      <div class="mb-20">
        <h3
          data-aos="fade-right"
          class="text-3xl font-bold text-slate-800 mb-8"
        >
          Visi
        </h3>

        <div class="grid md:grid-cols-3 gap-6">
          <div
            v-for="(item, index) in visi"
            :key="item.title"
            :data-aos="'zoom-in-up'"
            :data-aos-delay="index * 200"
            class="bg-white rounded-3xl p-8 shadow-lg hover:-translate-y-2 hover:shadow-2xl transition-all duration-500"
          >
            <component :is="item.icon" class="w-14 h-14 text-sky-500 mb-4" />

            <h4 class="text-2xl font-bold text-slate-800">
              {{ item.title }}
            </h4>
          </div>
        </div>
      </div>

      <!-- MISI -->

      <div>
        <h3 data-aos="fade-left" class="text-3xl font-bold text-slate-800 mb-8">
          Misi
        </h3>

        <div class="space-y-5">
          <div
            v-for="(item, index) in misi"
            :key="item.title"
            data-aos="fade-up"
            :data-aos-delay="index * 150"
            class="bg-white rounded-2xl p-6 shadow-md flex gap-5 items-center hover:shadow-xl transition"
          >
            <div
              class="w-14 h-14 rounded-full bg-sky-100 flex items-center justify-center"
            >
              <component :is="item.icon" class="w-7 h-7 text-sky-600" />
            </div>

            <p class="text-slate-700 leading-relaxed">
              {{ item.title }}
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>
