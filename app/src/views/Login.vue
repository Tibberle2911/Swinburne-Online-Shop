<template>
  <div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="card shadow p-4" style="min-width: 300px; max-width: 500px; width: 100%">
      <h2 class="mb-5 fw-bold">Login</h2>

      <!-- Login form -->
      <form @submit.prevent="login" novalidate>

        <!-- Username and password fields -->
        <div class="mb-3">
          <label for="username" class="form-label">Username</label>
          <input
            id="username"
            v-model="input.username"
            class="form-control"
            placeholder="Enter your username"
          />
        </div>
        <div class="mb-5">
          <label for="password" class="form-label">Password</label>
          <input
            id="password"
            type="password"
            v-model="input.password"
            class="form-control"
            placeholder="Enter your password"
          />
        </div>

        <button type="submit" class="btn btn-danger w-100 fw-bold text-white">Login</button>
      </form>

      <!-- Message display -->
      <p class="mt-3 text-center" :class="msgClass">{{ msg }}</p>
    </div>
  </div>
</template>


<script>
import { setToken } from '../plugins/auth'

export default {
  data() {
    return {
      input: { username: '', password: '' },
      msg: '',
      msgClass: 'text-muted'
    }
  },
  methods: {

    // Function to handle login
    login() {
      fetch('https://mercury.swin.edu.au/cos30043/s104763860/Project/backend/login.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(this.input)
      })
        .then(res => res.json())
        .then(data => {
          if (data.token) {
            setToken(data.token)
            localStorage.setItem('currentUserId', data.userId);  // store current user id
            localStorage.setItem('username', data.username);
            this.$router.push('/')
          } else {
            this.msg = data.error || 'Login failed'
            this.msgClass = 'text-danger';
          }
        })
        .catch(() => {
          this.msg = 'Login request failed'
          this.msgClass = 'text-danger';
        })
    }
  }
}
</script>
