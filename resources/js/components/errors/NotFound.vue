<template>
  <div class="not-found-page">
    <div class="container">
      <div class="content">
        <h1>404</h1>
        <h2>Page Not Found</h2>
        <p>Oops! The page you're looking for doesn't exist or has been moved.</p>
        
        <div class="actions">
          <router-link to="/" class="btn btn-primary">
            Go to Homepage
          </router-link>
          <button @click="goBack" class="btn btn-secondary">
            Go Back
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'NotFound',
  methods: {
    goBack() {
      this.$router.go(-1);
    }
  }
}
</script>

<style scoped>
.not-found-page {
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  text-align: center;
  background-color: #f8f9fa;
  padding: 2rem;
}

.container {
  max-width: 600px;
}

h1 {
  font-size: 8rem;
  font-weight: 700;
  color: #dc3545;
  margin-bottom: 0.5rem;
  line-height: 1;
}

h2 {
  font-size: 2rem;
  margin-bottom: 1rem;
  color: #343a40;
}

p {
  font-size: 1.25rem;
  color: #6c757d;
  margin-bottom: 2rem;
}

.actions {
  display: flex;
  gap: 1rem;
  justify-content: center;
}

.btn {
  padding: 0.75rem 1.5rem;
  border-radius: 0.375rem;
  text-decoration: none;
  font-weight: 500;
  transition: all 0.2s ease;
}

.btn-primary {
  background-color: #0d6efd;
  color: white;
  border: none;
}

.btn-primary:hover {
  background-color: #0b5ed7;
}

.btn-secondary {
  background-color: #6c757d;
  color: white;
  border: none;
}

.btn-secondary:hover {
  background-color: #5c636a;
}
</style>