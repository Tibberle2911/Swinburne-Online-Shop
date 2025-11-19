import { createRouter, createWebHashHistory } from 'vue-router'
import Home from '../views/Home.vue'
import News from '../views/News.vue'
import About from '../views/About.vue'
import ContentList from '../views/ContentList.vue'
import Login from '../views/Login.vue'
import Register from '../views/Register.vue'

const routes = [
  { path: '/', name: 'Home', component: Home },
  { path: '/news', name: 'News', component: News },
  { path: '/about', name: 'About', component: About },
  { path: '/posts', name: 'Posts', component: ContentList, props: true },
  { path: '/login', name: 'Login', component: Login },
  { path: '/register', name: 'Register', component: Register },
]

const router = createRouter({
  history: createWebHashHistory('/cos30043/s104763860/Project/app'), // Ensure the app is displayed at mercury.swin.edu.au/cos30043/s104763860/Project/app
  routes
})

// Authentication checks to customize user views
router.beforeEach((to, from, next) => {
  const isAuthenticated = localStorage.getItem('token') !== null // use token in localStorage to define
  if (to.meta.requiresAuth && !isAuthenticated) {
    next('/login')
  } else {
    next()
  }
})

export default router
