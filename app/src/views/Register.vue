<template>
  <div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="card shadow p-4" style="min-width: 300px; max-width: 500px; width: 100%">
      <h2 class="mb-5 fw-bold">Register</h2>

      <!-- Register form -->
      <form @submit.prevent="register" novalidate>

        <!-- Username -->
        <div class="mb-3">
          <label for="username" class="form-label">Username</label>
          <input
            id="username"
            v-model="input.username"
            class="form-control"
            placeholder="Enter your username"
          />
        </div>

        <!-- Password -->
        <div class="mb-3">
          <label for="password" class="form-label">Password</label>
          <input
            id="password"
            type="password"
            v-model="input.password"
            class="form-control"
            placeholder="Enter your password"
          />
        </div>

        <!-- Confirm Password -->
        <div class="mb-4">
          <label for="confirm" class="form-label">Confirm Password</label>
          <input
            id="confirm"
            type="password"
            v-model="input.confirmPassword"
            class="form-control"
            placeholder="Confirm your password"
          />
        </div>

        <button type="submit" class="btn btn-danger w-100 fw-bold text-white" :disabled="loading">
          {{ loading ? 'Checking...' : 'Register' }}
        </button>
      </form>

      <!-- Message display -->
      <p class="mt-3 text-center" :class="msgClass">{{ msg }}</p>
    </div>
  </div>
</template>

<script>
export default {
  data() {
    return {
      input: {
        username: '',
        password: '',
        confirmPassword: ''
      },
      msg: '',
      msgClass: 'text-muted',
      loading: false
    };
  },
  methods: {
    validateUsername(username) {
      return /^[^\s]{6,12}$/.test(username);
    },
    validatePassword(password) {
      return password.length >= 8 && /[!@#$%^]/.test(password);
    },


    // Check username function
    async checkUsernameExists(username) {
      try {
        const res = await fetch('https://mercury.swin.edu.au/cos30043/s104763860/Project/backend/check_username.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ username })
        });
        const data = await res.json();
        return data.exists;
      } catch {
        this.msg = 'Error checking username availability.';
        this.msgClass = 'text-danger';
        return true; // Assume exists to prevent proceeding
      }
    },

    // Register function
    async register() {
      this.msg = '';
      this.msgClass = 'text-muted';

      const { username, password, confirmPassword } = this.input;

      if (!this.validateUsername(username)) {
        this.msg = 'Username must be 6–12 characters long and contain no spaces.';
        this.msgClass = 'text-danger';
        return;
      }

      if (!this.validatePassword(password)) {
        this.msg = 'Password must be at least 8 characters and include a special character (!@#$%^).';
        this.msgClass = 'text-danger';
        return;
      }

      if (password !== confirmPassword) {
        this.msg = 'Passwords do not match.';
        this.msgClass = 'text-danger';
        return;
      }

      // sync the checkUsernameExists function
      this.loading = true;
      const exists = await this.checkUsernameExists(username);
      this.loading = false;

      // Display error message
      if (exists) {
        this.msg = 'Username already exists. Please choose another.';
        this.msgClass = 'text-danger';
        return;
      }

      // Proceed to register
      fetch('https://mercury.swin.edu.au/cos30043/s104763860/Project/backend/register.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ username, password })
      })
        .then(res => res.json())
        .then(data => {
          if (data.success) {
            this.msg = 'Registration successful!';
            this.msgClass = 'text-success';
            this.input.username = '';
            this.input.password = '';
            this.input.confirmPassword = '';
          } else {
            this.msg = data.message || 'Registration failed.';
            this.msgClass = 'text-danger';
          }
        })
        .catch(() => {
          this.msg = 'An error occurred during registration.';
          this.msgClass = 'text-danger';
        });
    }
  }
};
</script>
