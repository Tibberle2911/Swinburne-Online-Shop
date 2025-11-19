import { createApp } from 'vue'
import App from './App.vue'
import router from './router'
import 'bootstrap/dist/css/bootstrap.min.css'
import 'bootstrap/dist/js/bootstrap.bundle.min.js'

import vuetify from './plugins/vuetify'  // Import Vuetify plugin

const app = createApp(App)

app.use(router)
app.use(vuetify)  // Use Vuetify plugin

app.mount('#app')






