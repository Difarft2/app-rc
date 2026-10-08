<script setup>
import { MapPinned } from "lucide-vue-next";

const locations = [
  {
    title: "Gedung 1",
    address: "Jl. Kapten Martono No.11, Klangon, Bojonegoro",
    embed:
      "https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d494.8503862202649!2d111.87652831065904!3d-7.148753379446757!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7781f425d967c7%3A0x9c7eadb536325392!2sBimbingan%20Belajar%20Rumah%20Cerdas!5e0!3m2!1sid!2sid!4v1782797955162!5m2!1sid!2sid",
    maps:
      "https://maps.app.goo.gl/6rt3hCt33DgpXncm6",
  },
  {
    title: "Gedung 2",
    address:
      "Jl. Ade Irma Suryani, Perum GPA Blok 4 No.7, Klangon, Bojonegoro",
    embed:
      "https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3958.7553001970728!2d111.8753838760478!3d-7.154265970190405!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7781fceea88993%3A0x4f037d8d58941f2d!2sGriya%20Permata%20Ade%20Irma!5e0!3m2!1sid!2sid!4v1782798739964!5m2!1sid!2sid ",
    maps:
      "https://maps.google.com/?q=Perum+GPA+Blok+4+No.7+Bojonegoro",
  },
];
</script>

<template>
  <section class="py-24 bg-slate-50" id="lokasi">
    <div class="max-w-7xl mx-auto px-6 lg:px-12">

      <!-- Heading -->
      <div class="text-center mb-14">

        <span
          class="inline-flex items-center gap-2 rounded-full bg-teal-100 px-4 py-2 text-teal-700 font-semibold"
        >
          <MapPinned :size="18" />
          Lokasi Kami
        </span>

        <h2
          class="mt-5 text-4xl md:text-5xl font-black text-slate-900"
        >
          Rumah Cerdas
          <span class="text-gradient">
            Bojonegoro
          </span>
        </h2>

        <p
          class="mt-5 max-w-2xl mx-auto text-slate-600 leading-8"
        >
          Kami memiliki dua lokasi belajar yang nyaman dan mudah dijangkau.
          Silakan pilih lokasi yang paling dekat dengan Anda.
        </p>

      </div>

      <!-- Maps -->
      <div class="grid lg:grid-cols-2 gap-8">

        <div
          v-for="item in locations"
          :key="item.title"
          class="overflow-hidden rounded-3xl bg-white shadow-lg border border-slate-200"
        >

          <iframe
            :src="item.embed"
            class="w-full h-80"
            style="border:0"
            loading="lazy"
            allowfullscreen
            referrerpolicy="no-referrer-when-downgrade"
          ></iframe>

          <div class="p-6">

            <h3
              class="text-2xl font-bold text-slate-900"
            >
              {{ item.title }}
            </h3>

            <p
              class="mt-3 text-slate-600 leading-7"
            >
              {{ item.address }}
            </p>

            <a
              :href="item.maps"
              target="_blank"
              class="inline-flex items-center mt-6 rounded-full bg-teal-600 px-6 py-3 text-white font-semibold hover:bg-teal-700 transition"
            >
              Buka Google Maps
            </a>

          </div>

        </div>

      </div>

    </div>
  </section>
</template>