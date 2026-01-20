<template>
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="/" class="nav-link">Home</a>
      </li>
    </ul>

   <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
      <li class="nav-item ml-5">
        <button class="btn-logout">
          <a href="#" class="nav-link" @click.prevent="logout">Logout</a>
        </button>
      </li>
    </ul>
  </nav>
</template>


<style>
.btn-logout {
  border: 2px solid white;
  border-radius: 15px;
  padding-left: 2px;
  padding-right: 2px;
  padding-top: 0px !important;
  padding-bottom: 2px !important;
  background-color: inherit;
}

.btn-logout a {
  color: black !important;
  font-family: system-ui, sans-serif;
}

.btn-logout:hover {

  cursor: pointer;
  color: white !important;
  background-color: #dc3545;
  transition: all 0.3s;
}

.btn-logout a:hover {
  color: white !important;
}
</style>

<script>
export default {
  name: 'Header',
  methods: {
    async logout() {
      try {
        await this.$store.dispatch('auth/logout');
        // Redirect to login page after logout
        this.$router.push('/login');
      } catch (error) {
        console.error('Logout failed:', error);
      }
    }
  }
}
</script>