<script setup>
import {
  Baby,
  BookOpen,
  GraduationCap,
  ArrowRight,
  Monitor,
  Languages,
  Calculator,
} from "lucide-vue-next";

const programs = [
  {
    title: "Calistung",
    subtitle: "Membaca, Menulis, dan Berhitung",
    icon: Baby,
    color: "from-pink-500 to-rose-500",
    bg: "bg-pink-50",
    desc: "Membantu anak menguasai kemampuan membaca, menulis, dan berhitung melalui pembelajaran yang menyenangkan dan bertahap.",
    items: [
      "Mengenal huruf dan angka",
      "Membaca dan menulis",
      "Berhitung dasar",
    ],
  },

  {
    title: "English Kidz",
    subtitle: "Belajar Bahasa Inggris dengan Menyenangkan",
    icon: Languages,
    color: "from-teal-500 to-cyan-500",
    bg: "bg-teal-50",
    desc: "Mengenalkan Bahasa Inggris kepada anak melalui pembelajaran yang menyenangkan dan interaktif sesuai usia mereka.",
    items: [
      "Vocabulary sehari-hari",
      "Percakapan sederhana",
      "Speaking dan pronunciation",
    ],
  },

  {
    title: "Jari-Jari Cerdas",
    subtitle: "Mengembangkan Kemampuan Berhitung Anak",
    icon: Calculator,
    color: "from-amber-500 to-orange-500",
    bg: "bg-amber-50",
    desc: "Melatih kemampuan berhitung, konsentrasi, dan kecepatan anak melalui metode belajar yang mudah dan menyenangkan.",
    items: [
      "Berhitung lebih cepat",
      "Melatih konsentrasi",
      "Meningkatkan kemampuan berhitung",
    ],
  },

  {
    title: "Baca Cepat 32 Jam",
    subtitle: "Program Roudhoh",
    icon: BookOpen,
    color: "from-violet-500 to-indigo-500",
    bg: "bg-violet-50",
    desc: "Membantu anak meningkatkan kemampuan membaca agar lebih lancar, cepat, dan percaya diri melalui metode pembelajaran yang terstruktur.",
    items: [
      "Membaca lebih lancar",
      "Meningkatkan kecepatan membaca",
      "Meningkatkan pemahaman bacaan",
    ],
  },

  {
    title: "Mengaji",
    subtitle: "Belajar Membaca Al-Qur'an",
    icon: BookOpen,
    color: "from-emerald-500 to-green-500",
    bg: "bg-emerald-50",
    desc: "Membimbing anak belajar membaca Al-Qur'an secara bertahap sesuai kemampuan mereka dengan suasana belajar yang nyaman.",
    items: [
      "Mengenal huruf hijaiyah",
      "Belajar membaca Al-Qur'an",
      "Bimbingan sesuai kemampuan",
    ],
  },

  {
    title: "Informatika",
    subtitle: "Mengenal Dunia Teknologi",
    icon: Monitor,
    color: "from-blue-500 to-indigo-500",
    bg: "bg-blue-50",
    desc: "Mengenalkan dasar-dasar teknologi dan komputer agar siswa dapat memahami serta menggunakan teknologi secara positif.",
    items: [
      "Pengenalan teknologi",
      "Dasar-dasar komputer",
      "Belajar Informatika",
    ],
  },

  {
    title: "Pendampingan SD",
    subtitle: "Bimbingan Belajar Sekolah Dasar",
    icon: BookOpen,
    color: "from-cyan-500 to-sky-500",
    bg: "bg-cyan-50",
    desc: "Membantu siswa SD memahami materi pelajaran, mengerjakan tugas, dan mempersiapkan diri menghadapi ulangan maupun ujian.",
    items: [
      "Semua mata pelajaran",
      "Memahami materi sekolah",
      "Persiapan ulangan dan ujian",
    ],
  },

  {
    title: "SMP",
    subtitle: "Program Belajar untuk Siswa SMP",
    icon: GraduationCap,
    color: "from-fuchsia-500 to-purple-500",
    bg: "bg-fuchsia-50",
    desc: "Membantu siswa SMP memahami materi pelajaran dan mempersiapkan diri menghadapi ujian serta Tes Kemampuan Akademik.",
    items: [
      "Matematika, IPA, dan Bahasa Inggris",
      "Pendalaman materi",
      "Persiapan ujian dan TKA",
    ],
  },
];
</script>

<template>
  <section
    id="program"
    class="relative overflow-hidden bg-white py-24"
  >
    <!-- Background -->
    <div
      class="absolute -top-24 right-0 h-64 w-64 rounded-full bg-teal-100 opacity-20 blur-3xl"
    ></div>

    <div
      class="absolute -bottom-24 -left-16 h-72 w-72 rounded-full bg-cyan-100 opacity-20 blur-3xl"
    ></div>

    <div class="relative mx-auto max-w-7xl px-6 lg:px-12">
      <!-- Heading -->
      <div class="mx-auto max-w-3xl text-center">
        <span
          data-aos="fade-up"
          class="inline-flex rounded-full bg-teal-100 px-4 py-2 font-semibold text-teal-700"
        >
          Pilih Program
        </span>

        <h2
          data-aos="fade-up"
          data-aos-delay="100"
          class="mt-5 text-4xl font-black text-slate-900 md:text-5xl"
        >
          Program Belajar

          <span class="text-gradient">
            Rumah Cerdas
          </span>
        </h2>

        <p
          data-aos="fade-up"
          data-aos-delay="150"
          class="mt-5 text-lg leading-8 text-slate-600"
        >
          Kami menyediakan berbagai program pembelajaran untuk membantu
          mengembangkan kemampuan akademik, keterampilan, dan potensi anak
          melalui metode pembelajaran yang menyenangkan, interaktif, dan
          mendidik dengan hati.
        </p>
      </div>

      <!-- Cards -->
      <div class="mt-16 grid gap-8 lg:grid-cols-3">
        <div
          v-for="(program, index) in programs"
          :key="program.title"
          data-aos="fade-up"
          :data-aos-delay="index * 80"
          class="overflow-hidden rounded-3xl border border-slate-200 bg-white transition duration-300 hover:-translate-y-1 hover:shadow-lg"
        >
          <!-- Header -->
          <div
            :class="`bg-linear-to-r ${program.color}`"
            class="p-8 text-white"
          >
            <div
              class="flex h-16 w-16 items-center justify-center rounded-2xl bg-white/20 transition-transform duration-300 hover:scale-105"
            >
              <component
                :is="program.icon"
                :size="30"
              />
            </div>

            <h3 class="mt-6 text-4xl font-black">
              {{ program.title }}
            </h3>

            <p class="mt-2 opacity-90">
              {{ program.subtitle }}
            </p>
          </div>

          <!-- Body -->
          <div class="p-8">
            <p class="leading-7 text-slate-600">
              {{ program.desc }}
            </p>

            <ul class="mt-6 space-y-4">
              <li
                v-for="item in program.items"
                :key="item"
                class="flex items-start gap-3"
              >
                <div
                  :class="program.bg"
                  class="mt-2 h-2.5 w-2.5 shrink-0 rounded-full"
                ></div>

                <span class="text-slate-700">
                  {{ item }}
                </span>
              </li>
            </ul>

            <a
              href="https://rumahcerdasbojonegoro.my.id/pendaftaran"
              target="_blank"
              rel="noopener noreferrer"
              class="group mt-8 flex w-full items-center justify-center gap-2 rounded-2xl bg-slate-900 py-4 font-semibold text-white transition duration-300 hover:bg-teal-600"
            >
              Daftar Sekarang

              <ArrowRight
                :size="18"
                class="transition duration-300 group-hover:translate-x-1"
              />
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>