<script setup>
import "@fontsource/inter";

useSeoMeta({
  title: "Rumah Cerdas Bojonegoro",
  description:
    "Rumah Cerdas Bojonegoro hadir sebagai tempat bimbingan belajar untuk anak mulai dari jenjang TK hingga SMP. Kami percaya bahwa setiap anak memiliki potensi yang luar biasa dan layak mendapatkan pendampingan belajar yang menyenangkan, interaktif, serta penuh perhatian.",

  applicationName: "Rumah Cerdas Bojonegoro",

  author: "Rumah Cerdas Bojonegoro",

  keywords:
    "Rumah Cerdas Bojonegoro,bimbel bojonegoro,bimbingan belajar bojonegoro,bimbel tk,bimbel sd,bimbel smp,calistung,english kids,mengaji",

  robots: "index, follow",

  themeColor: "#0f766e",

  viewport: "width=device-width, initial-scale=1",

  ogType: "website",

  ogSiteName: "Rumah Cerdas Bojonegoro",

  ogTitle: "Rumah Cerdas Bojonegoro",

  ogDescription:
    "Rumah Cerdas Bojonegoro hadir sebagai tempat bimbingan belajar untuk anak mulai dari jenjang TK hingga SMP.",

  ogImage: "/images/logo.png",

  ogImageWidth: "1200",

  ogImageHeight: "630",

  ogLocale: "id_ID",

  twitterCard: "summary_large_image",

  twitterTitle: "Rumah Cerdas Bojonegoro",

  twitterDescription:
    "Rumah Cerdas Bojonegoro hadir sebagai tempat bimbingan belajar untuk anak mulai dari jenjang TK hingga SMP.",

  twitterImage: "/images/logo.png",
});

useHead({
  script: [
    {
      type: "application/ld+json",
      children: JSON.stringify({
        "@context": "https://schema.org",
        "@type": "EducationalOrganization",

        name: "Rumah Cerdas Bojonegoro",

        url: "https://home.rumahcerdasbojonegoro.my.id",

        logo:
          "https://home.rumahcerdasbojonegoro.my.id/logo.png",

        telephone: "+6289676053325",

        address: {
          "@type": "PostalAddress",

          streetAddress:
            "Jl. Kapten Martono No.11, Klangon, Bojonegoro",

          addressLocality:
            "Bojonegoro",

          addressCountry: "ID",
        },
      }),
    },
  ],
});
</script>

<template>
  <NuxtLayout>
    <NuxtPage />
  </NuxtLayout>
</template>
