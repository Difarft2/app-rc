<script setup>
import {
  GraduationCap,
  MapPin,
  Phone,
  Mail,
  Instagram,
  Facebook,
  MessageCircle,
  ChevronRight,
} from "lucide-vue-next";

const menus = [
  {
    name: "Beranda",
    link: "#beranda",
  },
  {
    name: "Program",
    link: "#program",
  },
  {
    name: "Lokasi",
    link: "#lokasi",
  },
  {
    name: "Kontak",
    link: "#footer",
  },
];
</script>

<template>
  <footer class="bg-slate-950 text-white" id="footer">
    <!-- Top -->
    <div class="max-w-7xl mx-auto px-6 lg:px-12 py-20">
      <div class="grid lg:grid-cols-4 gap-12">
        <!-- Brand -->

        <div class="lg:col-span-2">
          <div class="flex items-center gap-3">
            <div
              class="w-14 h-14 rounded-2xl bg-teal-600 flex items-center justify-center"
            >
              <GraduationCap :size="28" />
            </div>

            <div>
              <h2 class="text-2xl font-black">Rumah Cerdas</h2>

              <p class="text-teal-400">Bojonegoro</p>
            </div>
          </div>

          <p class="mt-6 max-w-md text-slate-400 leading-8">
            Rumah Cerdas Bojonegoro merupakan tempat bimbingan belajar untuk
            jenjang TK hingga SMP dengan semangat
            <span class="text-white font-semibold">
              "Mendidik Dengan Hati"
            </span>
            demi menciptakan generasi yang cerdas, berkarakter, dan percaya
            diri.
          </p>
        </div>

        <!-- Menu -->

        <div>
          <h3 class="text-lg font-bold mb-5">Menu</h3>

          <ul class="space-y-4">
            <li v-for="menu in menus" :key="menu.name">
              <a
                :href="menu.link"
                class="flex items-center gap-2 text-slate-400 hover:text-teal-400 transition"
              >
                <ChevronRight :size="16" />

                {{ menu.name }}
              </a>
            </li>
          </ul>
        </div>

        <!-- Contact -->

        <div>
          <h3 class="text-lg font-bold mb-5">Hubungi Kami</h3>

          <div class="space-y-5">
            <div class="flex gap-3">
              <MapPin class="text-teal-400 mt-1 shrink-0" :size="18" />

              <div>
                <p class="font-semibold">Gedung 1</p>

                <p class="text-slate-400 text-sm">Jl. Kapten Martono No.11</p>
              </div>
            </div>

            <div class="flex gap-3">
              <MapPin class="text-teal-400 mt-1 shrink-0" :size="18" />

              <div>
                <p class="font-semibold">Gedung 2</p>

                <p class="text-slate-400 text-sm">
                  Jl. Ade Irma Suryani, Perum GPA Blok 4 No.7
                </p>
              </div>
            </div>

            <div class="flex items-center gap-3">
              <Phone class="text-teal-400" :size="18" />

              <span class="text-slate-400"> 089 676 053 325 </span>
            </div>

            <div class="flex items-center gap-3">
              <Instagram class="text-teal-400" :size="18" />

              <span class="text-slate-400">@rumah_cerdas_bojonegoro</span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Divider -->

    <div class="border-t border-slate-800">
      <div
        class="max-w-7xl mx-auto px-6 lg:px-12 py-6 flex flex-col md:flex-row items-center justify-between gap-5"
      >
        <p class="text-slate-500 text-sm">
          © {{ new Date().getFullYear() }}
          Rumah Cerdas Bojonegoro. All Rights Reserved.
        </p>

        <!-- Social -->

        <div class="flex items-center gap-3">
          <a
            href="https://www.instagram.com/rumah_cerdas_bojonegoro/"
            target="_blank"
            class="w-11 h-11 rounded-full bg-slate-900 hover:bg-teal-600 transition flex items-center justify-center"
          >
            <Instagram :size="20" />
          </a>

          <a
            href="https://wa.me/6289676053325"
            target="_blank"
            class="w-11 h-11 rounded-full bg-slate-900 hover:bg-teal-600 transition flex items-center justify-center"
          >
            <MessageCircle :size="20" />
          </a>
        </div>
      </div>
    </div>
  </footer>
</template>
