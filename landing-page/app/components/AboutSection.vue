```vue
<script setup>
import {
  HeartHandshake,
  GraduationCap,
  BookOpen,
  Languages,
  Calculator,
  BookMarked,
  Phone,
  ArrowRight,
} from "lucide-vue-next";

const programs = [
  {
    title: "Calistung & Baca Cepat",
    icon: GraduationCap,
    color: "bg-teal-500",
  },
  {
    title: "Pendampingan SD - SMP",
    icon: BookOpen,
    color: "bg-sky-500",
  },
  {
    title: "English Kids",
    icon: Languages,
    color: "bg-violet-500",
  },
  {
    title: "Jari-jari Cerdas",
    icon: Calculator,
    color: "bg-amber-500",
  },
  {
    title: "Mengaji",
    icon: BookMarked,
    color: "bg-emerald-500",
  },
];
</script>

<template>
  <section
    id="tentang-kami"
    class="relative overflow-hidden bg-white py-24"
  >

    <!-- Background Decoration -->
    <div
      class="absolute -top-24 -left-24 h-64 w-64 rounded-full bg-teal-100 opacity-20 blur-3xl"
    ></div>

    <div
      class="absolute -bottom-24 right-0 h-72 w-72 rounded-full bg-cyan-100 opacity-20 blur-3xl"
    ></div>

    <div class="relative mx-auto max-w-7xl px-6 lg:px-12">

      <div class="grid items-center gap-16 lg:grid-cols-2">

        <!-- Left -->
        <div>

          <span
            data-aos="fade-up"
            class="inline-flex items-center gap-2 rounded-full bg-teal-100 px-4 py-2 text-sm font-semibold text-teal-700"
          >
            <HeartHandshake :size="18" />
            Tentang Kami
          </span>

          <h2
            data-aos="fade-up"
            data-aos-delay="100"
            class="mt-6 text-4xl font-black leading-tight text-slate-900 md:text-5xl"
          >
            Mendidik Dengan
            <span class="text-gradient">
              Hati
            </span>
          </h2>

          <p
            data-aos="fade-up"
            data-aos-delay="150"
            class="mt-6 text-lg leading-8 text-slate-600"
          >
            Rumah Cerdas Bojonegoro hadir sebagai tempat bimbingan belajar
            untuk anak mulai dari jenjang
            <strong>TK hingga SMP</strong>.
            Kami percaya bahwa setiap anak memiliki potensi yang luar biasa
            dan layak mendapatkan pendampingan belajar yang menyenangkan,
            interaktif, serta penuh perhatian.
          </p>

          <p
            data-aos="fade-up"
            data-aos-delay="200"
            class="mt-4 text-lg leading-8 text-slate-600"
          >
            Dengan tenaga pendidik yang berpengalaman dan metode pembelajaran
            yang kreatif, kami berkomitmen membantu setiap siswa berkembang
            secara akademik maupun karakter.
          </p>

          <div
            data-aos="fade-up"
            data-aos-delay="250"
            class="mt-10 flex flex-wrap gap-4"
          >

            <a
              href="#program"
              class="btn-primary"
            >
              Lihat Program
              <ArrowRight :size="18" />
            </a>

            <a
              href="#footer"
              class="inline-flex items-center gap-2 rounded-full border border-slate-300 px-7 py-4 font-semibold text-slate-700 transition duration-300 hover:bg-slate-900 hover:text-white"
            >
              <Phone :size="18" />
              Hubungi Kami
            </a>

          </div>

        </div>

        <!-- Right -->
        <div class="grid gap-5 sm:grid-cols-2">

          <div
            v-for="(program, index) in programs"
            :key="program.title"
            data-aos="fade-up"
            :data-aos-delay="index * 80"
            class="group rounded-3xl border border-slate-200 bg-white p-6 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg"
          >

            <div
              :class="program.color"
              class="flex h-14 w-14 items-center justify-center rounded-2xl text-white transition-transform duration-300 group-hover:scale-105"
            >
              <component
                :is="program.icon"
                :size="26"
              />
            </div>

            <h3 class="mt-5 text-xl font-bold text-slate-900">
              {{ program.title }}
            </h3>

            <p class="mt-2 leading-7 text-slate-500">
              Belajar lebih mudah, menyenangkan, dan sesuai kebutuhan anak.
            </p>

          </div>

        </div>

      </div>

    </div>

  </section>
</template>
```
