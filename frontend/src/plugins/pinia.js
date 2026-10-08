import { createPinia } from 'pinia'

export default function (app) {
  const store = createPinia()
  app.use(store)
}
