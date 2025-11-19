<template>
  <div>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark"> 
      <div class="container-fluid"> 

        <!-- Logo -->
        <router-link class="navbar-brand d-flex align-items-center" to="/">
          <img src="/logo.png" alt="Logo" height="60" class="me-2" />
        </router-link>

        <!-- Ham Button in small devices -->
        <button
          class="navbar-toggler"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#navbarNav"
        >
          <span class="navbar-toggler-icon"></span>
        </button>


        <!-- Navigation items -->
        <div class="collapse navbar-collapse" id="navbarNav">

          <!-- Left items -->
          <ul class="navbar-nav me-auto">
            <li class="nav-item">
              <router-link class="nav-link text-white" to="/news">News</router-link>
            </li>
            <li class="nav-item">
              <router-link class="nav-link text-white" to="/about">About</router-link>
            </li>
            <li class="nav-item">
              <router-link class="nav-link text-white" to="/posts">Products</router-link>
            </li>
          </ul>

          <!-- Right items -->
          <ul class="navbar-nav ms-auto d-flex flex-column flex-sm-row align-items-sm-center gap-2">
            <template v-if="!authState.token">
              <li class="nav-item flex-fill">
                <router-link
                  class="btn btn-light text-dark w-100"
                  to="/login"
                  >Login</router-link>
              </li>
              <li class="nav-item flex-fill">
                <router-link
                  class="btn btn-danger text-white w-100"
                  to="/register"
                  >Register</router-link>
              </li>
            </template>

            <template v-else>
              <li class="nav-item flex-fill">
                <a
                  class="btn btn-light text-dark w-100"
                  href="#"
                  @click.prevent="logout"
                  >Logout</a>
              </li>
            </template>
          </ul>
        </div>
      </div>
    </nav>

    <!-- Content pages -->
    <div class="container mt-4">
      <router-view />
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-3 mt-auto">
      © 2025
      <a href="https://tibsigner.com" target="_blank" class="text-decoration-none text-white fw-bold ms-1">Tylor Le</a>
    </footer>

  </div>
</template>

<script>
import { authState, clearToken } from './plugins/auth'

export default {
  name: 'App',
  setup() {
    return { authState }
  },
  methods: {
    logout() {
      clearToken()
      localStorage.removeItem('currentUserId')  // Remove stored user ID
      localStorage.removeItem('username')  // Remove stored username
      this.$router.push('/login')
    }
  }
}
</script>
