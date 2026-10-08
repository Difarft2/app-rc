
export const registerPlugins = app => {
  const imports = import.meta.glob(['../../plugins/*.{ts,js}', '../../plugins/*/index.{ts,js}'], { eager: true })

  const vuetifyPath = Object.keys(imports).find(path =>
    path.includes('vuetify')
  )

  // Jalankan Vuetify dulu
  if (vuetifyPath) {
    const pluginVuetify = imports[vuetifyPath]
    pluginVuetify.default?.(app)
  }

  // Jalankan sisanya, kecuali vuetify
  Object.entries(imports).forEach(([path, plugin]) => {
    if (path !== vuetifyPath) {
      plugin.default?.(app)
    }
  })

  // Register pinia store
  const piniaPath = Object.keys(imports).find(path => path.includes('pinia'))
  if (piniaPath) {
    const pluginPinia = imports[piniaPath]
    pluginPinia.default?.(app)
  } 
}

