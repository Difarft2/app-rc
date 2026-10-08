<script setup>
import {
  ShieldCheck,
  Users,
  HeartHandshake,
  BookOpen,
  Trophy,
} from "lucide-vue-next";

const features = [
  {
    icon: HeartHandshake,
    title: "Mendidik Dengan Hati",
    desc: "Pendekatan yang penuh perhatian agar setiap anak merasa nyaman dan percaya diri saat belajar.",
  },
  {
    icon: BookOpen,
    title: "Metode Belajar Menyenangkan",
    desc: "Pembelajaran interaktif sehingga anak lebih mudah memahami materi tanpa merasa terbebani.",
  },
  {
    icon: Users,
    title: "Pendampingan Intensif",
    desc: "Setiap siswa mendapatkan bimbingan sesuai kemampuan dan kebutuhan belajarnya.",
  },
  {
    icon: Trophy,
    title: "Mendorong Prestasi",
    desc: "Tidak hanya meningkatkan nilai akademik, tetapi juga membangun karakter dan rasa percaya diri.",
  },
];
</script>

<template>
  <section
    id="keunggulan"
    class="relative py-28 bg-slate-50 overflow-hidden"
  >
    <!-- Background -->
    <div
      class="absolute -top-32 -left-32 w-80 h-80 rounded-full bg-teal-100 blur-3xl opacity-40"
    ></div>

    <div
      class="absolute -bottom-32 -right-32 w-96 h-96 rounded-full bg-cyan-100 blur-3xl opacity-40"
    ></div>

    <div class="relative max-w-7xl mx-auto px-6 lg:px-12">

      <div class="grid lg:grid-cols-2 gap-20 items-center">

        <!-- LEFT -->
        <div>

          <span
            data-aos="fade-right"
            class="inline-flex items-center gap-2 rounded-full bg-teal-100 px-4 py-2 font-semibold text-teal-700"
          >
            <ShieldCheck :size="18" />

            Mengapa Memilih Kami
          </span>

          <h2
            data-aos="fade-right"
            data-aos-delay="100"
            class="mt-6 text-4xl md:text-5xl font-black leading-tight text-slate-900"
          >
            Belajar Lebih

            <span class="text-gradient">
              Nyaman,
            </span>

            Prestasi Lebih Baik
          </h2>

          <p
            data-aos="fade-right"
            data-aos-delay="200"
            class="mt-6 text-lg leading-8 text-slate-600"
          >
            Rumah Cerdas Bojonegoro menjadi tempat belajar yang tidak hanya
            berfokus pada nilai akademik, tetapi juga membangun karakter,
            kepercayaan diri, serta semangat belajar setiap anak.
          </p>

          <!-- Stats -->

          <div
            class="grid grid-cols-2 gap-6 mt-12"
          >

            <div
              data-aos="zoom-in"
              data-aos-delay="300"
              class="rounded-3xl border border-slate-200 bg-white p-8 shadow-sm transition-all duration-300 hover:-translate-y-2 hover:border-teal-500 hover:shadow-xl"
            >
              <h3
                class="text-5xl font-black text-teal-600"
              >
                TK
              </h3>

              <p class="mt-3 text-slate-500">
                Mulai Jenjang
              </p>

            </div>

            <div
              data-aos="zoom-in"
              data-aos-delay="400"
              class="rounded-3xl border border-slate-200 bg-white p-8 shadow-sm transition-all duration-300 hover:-translate-y-2 hover:border-teal-500 hover:shadow-xl"
            >
              <h3
                class="text-5xl font-black text-teal-600"
              >
                SMP
              </h3>

              <p class="mt-3 text-slate-500">
                Sampai Jenjang
              </p>

            </div>

            <div
              data-aos="zoom-in"
              data-aos-delay="500"
              class="rounded-3xl border border-slate-200 bg-white p-8 shadow-sm transition-all duration-300 hover:-translate-y-2 hover:border-teal-500 hover:shadow-xl"
            >
              <h3
                class="text-5xl font-black text-teal-600"
              >
                5+
              </h3>

              <p class="mt-3 text-slate-500">
                Program Belajar
              </p>

            </div>

            <div
              data-aos="zoom-in"
              data-aos-delay="600"
              class="rounded-3xl border border-slate-200 bg-white p-8 shadow-sm transition-all duration-300 hover:-translate-y-2 hover:border-teal-500 hover:shadow-xl"
            >
              <h3
                class="text-5xl font-black text-teal-600"
              >
                100%
              </h3>

              <p class="mt-3 text-slate-500">
                Mendidik Dengan Hati
              </p>

            </div>

          </div>

        </div>

        <!-- RIGHT -->

        <div class="space-y-6">

          <div
            v-for="(item, index) in features"
            :key="item.title"
            data-aos="fade-left"
            :data-aos-delay="150 * (index + 1)"
            class="group rounded-3xl border border-slate-200 bg-white p-7 transition-all duration-500 hover:-translate-y-2 hover:border-teal-500 hover:shadow-2xl"
          >

            <div class="flex gap-5">

              <div
                class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-teal-100 transition-all duration-500 group-hover:rotate-6 group-hover:scale-110 group-hover:bg-teal-500"
              >

                <component
                  :is="item.icon"
                  :size="28"
                  class="text-teal-600 transition-all duration-500 group-hover:scale-110 group-hover:text-white"
                />

              </div>

              <div>

                <h3
                  class="text-xl font-bold text-slate-900"
                >
                  {{ item.title }}
                </h3>

                <p
                  class="mt-2 leading-7 text-slate-600"
                >
                  {{ item.desc }}
                </p>

              </div>

            </div>

          </div>

        </div>

      </div>

    </div>
  </section>
</template>