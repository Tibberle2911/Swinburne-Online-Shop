<template>
  <div class="container py-5">
    <div class="text-center mb-4">
      <h2 class="fw-bold">About This App</h2>
      <p class="text-muted">
        A modern Vue 3 application showcasing component-based architecture, routing, and responsive design using Bootstrap.
      </p>
    </div>

    <!-- Welcome Form -->
    <div class="row justify-content-center mb-5">
      <div class="col-md-6">
        <div class="card p-4 shadow-sm">
          <h5 class="mb-3">Personalize Greeting</h5>
          <input
            v-model="firstName"
            placeholder="First Name"
            class="form-control mb-2"
          />
          <input
            v-model="lastName"
            placeholder="Last Name"
            class="form-control mb-3"
          />
          <p class="mb-0">👋 Welcome, <strong>{{ fullName }}</strong>!</p>
        </div>
      </div>
    </div>

    <!-- Learn More with 2 Toggle sections -->
    <div class="text-center mb-4">
      <h4 class="fw-semibold">Learn More</h4>
      <div class="btn-group mt-2">
        <input
          type="radio"
          class="btn-check"
          id="author"
          value="author"
          v-model="selectedImage"
        />
        <label class="btn btn-outline-danger" for="author">
          About the Author
        </label>

        <input
          type="radio"
          class="btn-check"
          id="uni"
          value="uni"
          v-model="selectedImage"
        />
        <label class="btn btn-outline-danger" for="uni">
          About Swinburne University
        </label>
      </div>
    </div>

    <!-- Author Section - display when user clicks on author Toggle button -->
    <div v-if="selectedImage === 'author'" class="row align-items-center justify-content-center mb-5">
      <div class="col-md-4 text-center mb-3 mb-md-0">
        <img
          :src="imageSrc"
          alt="Author"
          class="img-fluid rounded shadow"
          style="max-width: 250px;"
        />
      </div>
      <div class="col-md-6">
        <p>
          This app was developed by <strong>Tylor Le</strong>, a passionate web developer and software engineering student at
          <strong>Swinburne University</strong>. He focuses on clean design, intuitive user experiences, and hands-on exploration of modern web technologies.
        </p>
        <p>
          <a href="https://tibsigner.com" target="_blank" class="btn btn-link text-danger px-0">🌐 Personal Website</a><br />
          <a href="https://www.linkedin.com/in/tib-designer/" target="_blank" class="btn btn-link text-danger px-0">🔗 LinkedIn Profile</a>
        </p>
      </div>
    </div>

    <!-- University Section - display when user clicks on uni Toggle button -->
    <div v-else-if="selectedImage === 'uni'" class="row align-items-center justify-content-center mb-5">
      <div class="col-md-4 text-center mb-3 mb-md-0">
        <img
          :src="imageSrc"
          alt="Swinburne University"
          class="img-fluid rounded shadow"
          style="max-width: 250px;"
        />
      </div>
      <div class="col-md-6">
        <p>
          <strong>Swinburne University of Technology</strong> is a leading university in Melbourne, Australia, known for innovation and industry-focused learning. It delivers world-class education in technology, design, and business.
        </p>
        <p>
          <a href="https://swinburne.edu.au" target="_blank" class="btn btn-link text-danger px-0">🏫 Visit Swinburne Website</a>
        </p>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'About',
  data() {
    return {
      firstName: '',
      lastName: '',
      selectedImage: 'author'
    };
  },
  computed: {
    fullName() {
      return `${this.firstName} ${this.lastName}`;
    },
    imageSrc() {
      const base = import.meta.env.BASE_URL || '/'; // ensure the src link to images are correct
      return this.selectedImage === 'author'
        ? `${base}/author.jpg`
        : `${base}/uni.png`;
    }
  }
};
</script>