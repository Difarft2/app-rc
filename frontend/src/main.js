import { createApp } from 'vue'
import App from './App.vue'
import { createPinia } from 'pinia'
import Vue3Geolocation from 'vue3-geolocation'
import { registerSW } from 'virtual:pwa-register'


// PWA
registerSW({ immediate: true })

// Router
import router from './plugins/router'

// Toast
import ToastPlugin from 'vue-toast-notification'
import 'vue-toast-notification/dist/theme-sugar.css'

// Vuetify
import { createVuetify } from 'vuetify'
import 'vuetify/styles'
import '@styles/styles.scss' 
import '@core/scss/template/index.scss'
import '@layouts/styles/index.scss'

//font icons
import 'remixicon/fonts/remixicon.css'

// Vuetify theme and defaults
import { themes } from './plugins/vuetify/theme'
import defaults from './plugins/vuetify/defaults'

const app = createApp(App)

app.use(ToastPlugin)
app.use(router)
app.use(Vue3Geolocation)

const vuetify = createVuetify({
  defaults,
  theme: {
    defaultTheme: 'light',
    themes,
  },
})
const pinia = createPinia()
app.use(pinia)

app.use(vuetify)
app.mount('#app')
