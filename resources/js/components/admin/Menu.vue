<template>
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <router-link to="/dashboard" class="brand-link">
      <img :src="navSettings.logo_path || '/uploads/solutionbooths.jpg'" class="brand-image img-circle elevation-3"
        style="opacity: .8">
      <span class="brand-text font-weight-light">{{ navSettings.site_name || 'Admin Panel' }}</span>
    </router-link>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- User Panel -->
      <!-- Search Form -->
      <div class="form-inline">
        <div class="input-group" data-widget="sidebar-search">
          <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
          <div class="input-group-append">
            <button class="btn btn-sidebar">
              <i class="fas fa-search fa-fw"></i>
            </button>
          </div>
        </div>
      </div>

      <!-- Complete Menu Structure -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

          <!-- Dashboard -->
          <li class="nav-item">
            <router-link to="/dashboard" class="nav-link" :class="{ active: $route.path === '/dashboard' }">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>Dashboard</p>
            </router-link>
          </li>

          <!-- Navbar Settings -->
          <li class="nav-item">
            <router-link to="/navbar-settings" class="nav-link" :class="{ active: $route.path === '/navbar-settings' }">
              <i class="nav-icon fas fa-cog"></i>
              <p>Nav Settings</p>
            </router-link>
          </li>

          <!-- Home Section -->
          <li class="nav-item" :class="{ 'menu-open': isMenuOpen('home') }">
            <a href="#" class="nav-link" @click.prevent="toggleMenu('home')">
              <i class="nav-icon fas fa-home"></i>
              <p>
                Home Content
                <i class="right fas" :class="isMenuOpen('home') ? 'fa-angle-down' : 'fa-angle-left'"></i>
              </p>
            </a>
            <ul class="nav nav-treeview" v-show="isMenuOpen('home')">
              <li class="nav-item">
                <a href="/manage-facts" class="nav-link" :class="{ active: $route.path === '/manage-facts' }">
                  <i class="fas fa-angle-right nav-icon"></i>
                  <p>Manage Facts</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="/slider" class="nav-link" :class="{ active: $route.path === '/slider' }">
                  <i class="fas fa-angle-right nav-icon"></i>
                  <p>Manage Slider</p>
                </a>
              </li>
            </ul>
          </li>

          <!-- Contact Management -->
          <li class="nav-item" :class="{ 'menu-open': isMenuOpen('contact') }">
            <a href="#" class="nav-link" @click.prevent="toggleMenu('contact')">
              <i class="nav-icon fas fa-envelope"></i>
              <p>
                Contact
                <i class="right fas" :class="isMenuOpen('contact') ? 'fa-angle-down' : 'fa-angle-left'"></i>
              </p>
            </a>
            <ul class="nav nav-treeview" v-show="isMenuOpen('contact')">
              <li class="nav-item">
                <a href="/admin/contact" class="nav-link" :class="{ active: $route.path === '/admin/contact' }">
                  <i class="fas fa-angle-right nav-icon"></i>
                  <p>Messages</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="/admin/maps" class="nav-link" :class="{ active: $route.path === '/admin/maps' }">
                  <i class="fas fa-angle-right nav-icon"></i>
                  <p>Map Locations</p>
                </a>
              </li>
            </ul>
          </li>

          <!-- Portfolio -->
          <li class="nav-item" :class="{ 'menu-open': isMenuOpen('portfolio') }">
            <a href="#" class="nav-link" @click.prevent="toggleMenu('portfolio')">
              <i class="nav-icon fa fa-images"></i>
              <p>
                Portfolio
                <i class="right fas" :class="isMenuOpen('portfolio') ? 'fa-angle-down' : 'fa-angle-left'"></i>
              </p>
            </a>
            <ul class="nav nav-treeview" v-show="isMenuOpen('portfolio')">
              <li class="nav-item">
                <a href="/portfolio/manage" class="nav-link" :class="{ active: $route.path === '/portfolio/manage' }">
                  <i class="fas fa-angle-right nav-icon"></i>
                  <p>Manage Projects</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="/portfolio/add" class="nav-link" :class="{ active: $route.path === '/portfolio/add' }">
                  <i class="fas fa-angle-right nav-icon"></i>
                  <p>Add New Project</p>
                </a>
              </li>
            </ul>
          </li>

          <!-- General Info -->
          <li class="nav-item">
            <router-link to="/adgen" class="nav-link" :class="{ active: $route.path === '/adgen' }">
              <i class="nav-icon fas fa-info-circle"></i>
              <p>General Info</p>
            </router-link>
          </li>

          <!-- Authentication -->
          <li class="nav-item">
            <a href="#" class="nav-link" @click.prevent="logout">
              <i class="nav-icon fas fa-sign-out-alt"></i>
              <p>Logout</p>
            </a>
          </li>
        </ul>
      </nav>
    </div>
  </aside>
</template>

<script>
import { mapActions } from 'vuex';
import axios from 'axios';

export default {
  name: 'DashboardMenu',
  data() {
    return {
      activeMenus: [],
      navSettings: {
        site_name: '',
        logo_path: ''
      },
    };
  },
  methods: {
    ...mapActions({
      signout: 'auth/logout'
    }),
    logout() {
      this.signout();
    },
    toggleMenu(menu) {
      const index = this.activeMenus.indexOf(menu);
      if (index !== -1) {
        this.activeMenus.splice(index, 1);
      } else {
        this.activeMenus.push(menu);
      }
    },
    isMenuOpen(menu) {
      return this.activeMenus.includes(menu);
    },
    fetchNavSettings() {
      axios.get('/api/navbar-settings')
        .then(response => {
          this.navSettings = response.data;
        })
        .catch(error => {
          console.error('Error fetching navbar settings:', error);
          // Fallback values
          this.navSettings = {
            site_name: 'Admin Panel',
            logo_path: 'admin/dist/img/AdminLTELogo.png'
          };
        });
    },
    handleImageError(e) {
      e.target.src = 'admin/dist/img/user2-160x160.jpg';
    }
  },
  mounted() {
    this.fetchNavSettings();
    if (this.$store.state.auth.user?.avatar) {
      this.userAvatar = this.$store.state.auth.user.avatar;
    }
  },
  computed: {
    displaySiteName() {
      return this.navSettings.site_name || 'Admin Panel';
    },
    displayLogo() {
      return this.navSettings.logo_path || 'admin/dist/img/AdminLTELogo.png';
    }
  }
};
</script>

<style scoped>
.brand-image {
  object-fit: contain;
  max-height: 33px;
  width: auto;
}

.nav-item {
  position: relative;
}

.nav-link.active {
  background-color: rgba(255, 255, 255, .1);
}

.nav-link.router-link-exact-active {
  font-weight: 600;
}

.new-color {
  color: gray;
}

/* Additional styles for smooth transitions */
.nav-treeview {
  transition: all 0.3s ease;
}

.menu-open>.nav-treeview {
  display: block !important;
}

.has-treeview>.nav-link>.right {
  transition: transform 0.3s ease;
}

.menu-open>.nav-link>.right {
  transform: rotate(90deg);
}
</style>