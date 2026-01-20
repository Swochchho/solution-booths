<template>
  <!-- Navbar & Carousel Start -->
  <div class="container-fluid position-relative p-0">
    <nav class="navbar navbar-expand-lg navbar-dark px-5 py-3 py-lg-0">
      <router-link to="/" class="navbar-brand p-0">
        <div class="d-flex align-items-center">
          <img v-if="navSettings.logo_path" :src="navSettings.logo_path" alt="Logo" class="me-2" style="height: 40px;">
          <h1 class="m-0">
            <img style="height: 40px;" src="../../../../public/uploads/solutionbooths.jpg" v-if="!navSettings.logo_path"/>
            {{ navSettings.site_name || 'Solution Booths' }}
          </h1>
        </div>
      </router-link>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
        <span class="fa fa-bars"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarCollapse">
        <div class="navbar-nav ms-auto py-0">
          <router-link to="/" class="nav-item nav-link">Home</router-link>
          <router-link to="/about" class="nav-item nav-link">About</router-link>
          <router-link to="/portfolio" class="nav-item nav-link">Portfolio</router-link>
          <router-link to="/contact" class="nav-item nav-link">Contact</router-link>
        </div>
      </div>
    </nav>
  </div>

  <!-- Full Screen Search Start -->
  <div class="modal fade" id="searchModal" tabindex="-1">
    <div class="modal-dialog modal-fullscreen">
      <div class="modal-content" style="background: rgba(9, 30, 62, .7);">
        <div class="modal-header border-0">
          <button type="button" class="btn bg-white btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <Search />
      </div>
    </div>
  </div>
  <!-- Full Screen Search End -->

  <main>
    <router-view></router-view>
  </main>
</template>

<script>
import axios from 'axios';

export default {
  name: 'Nav',
  data() {
    return {
      navSettings: {
        site_name: '',
        logo_path: ''
      }
    };
  },
  methods: {
    fetchNavSettings() {
      axios.get('/api/navbar-settings')
        .then(response => {
          this.navSettings = response.data;
        })
        .catch(error => {
          console.error('Error fetching navbar settings:', error);
        });
    }
  },
  mounted() {
    this.fetchNavSettings();
  }
};
</script>

<style>
.fixed-height {
  height: 45px;
}


.navbar-brand img {
  object-fit: contain;
  max-width: 180px;
}
</style>