import tailwindcss from "@tailwindcss/vite";

export default defineNuxtConfig({
  compatibilityDate: "2025-07-15",

  devtools: {
    enabled: true,
  },

  vite: {
    plugins: [tailwindcss()],
  },

  css: ["~/assets/css/main.css"],

  modules: ["@nuxtjs/sitemap", "@nuxtjs/robots"],

  app: {
    head: {
      title: "Rumah Cerdas",
      meta: [
        {
          name: "description",
          content: "Rumah Cerdas Bojonegoro hadir sebagai tempat bimbingan belajar untuk anak mulai dari jenjang TK hingga SMP. Kami percaya bahwa setiap anak memiliki potensi yang luar biasa dan layak mendapatkan pendampingan belajar yang menyenangkan, interaktif, serta penuh perhatian.",
        },
      ],
    },
  },

  sitemap: {
    hostname: "https://home.rumahcerdasbojonegoro.my.id",
  },

  robots: {
    UserAgent: "*",
    Allow: "/",
    Sitemap: "https://home.rumahcerdasbojonegoro.my.id/sitemap.xml",
  },
});
