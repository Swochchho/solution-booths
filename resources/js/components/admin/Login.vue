<template>
  <div class="login-box" style="margin: 10% auto; width: 400px;">
    <!-- Error Modal -->
    <div v-if="showErrorModal" class="modal fade show" style="display: block; background: rgba(0,0,0,0.5)">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header bg-danger text-white">
            <h5 class="modal-title">Login Error</h5>
            <button type="button" class="close" @click="closeModal">
              <span>&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <div v-if="Object.keys(validationErrors).length > 0">
              <ul class="mb-0">
                <li v-for="(value, key) in validationErrors" :key="key">{{ value[0] }}</li>
              </ul>
            </div>
            <div v-else-if="authError">
              {{ authError }}
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" @click="closeModal">Close</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Login Form -->
    <div class="login-logo">
      <img style="height: 40px; padding-right: 10px;" src="/uploads/solutionbooths.jpg" />
      <b>LOG</b>IN
    </div>
    <div class="card">
      <div class="card-body login-card-body">
        <p class="login-box-msg">Sign in to start your session</p>

        <form @submit.prevent="signIn">
          <div class="input-group mb-3">
            <input type="email" class="form-control" placeholder="Email" v-model="email" required />
            <div class="input-group-append">
              <div class="input-group-text"><span class="fas fa-envelope"></span></div>
            </div>
          </div>

          <div class="input-group mb-3">
            <input type="password" class="form-control" placeholder="Password" v-model="password" required />
            <div class="input-group-append">
              <div class="input-group-text"><span class="fas fa-lock"></span></div>
            </div>
          </div>

          <div class="row">
            <div class="col-4 offset-8">
              <button type="submit" class="btn btn-primary btn-block" :disabled="processing || authLoading">
                {{ (processing || authLoading) ? 'Please wait...' : 'Login' }}
              </button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script>
import { mapActions, mapGetters } from 'vuex';

export default {
  name: 'Login',
  data() {
    return {
      email: '',
      password: '',
      validationErrors: {},
      processing: false,
      showErrorModal: false
    };
  },
  computed: {
    ...mapGetters('auth', ['isLoading', 'error', 'isAuthenticated']),
    authLoading() {
      return this.isLoading;
    },
    authError() {
      return this.error;
    }
  },
  methods: {
    ...mapActions('auth', ['login']),
    
    async signIn() {
      this.processing = true;
      this.validationErrors = {};
      
      try {
        const userData = await this.login({ 
          email: this.email, 
          password: this.password 
        });
        
        console.log('Login successful, user data:', userData);
        console.log('Is authenticated:', this.isAuthenticated);
        
        // Double-check authentication state
        if (this.isAuthenticated) {
          const redirectTo = this.$route.query.redirect || '/dashboard';
          console.log('Redirecting to:', redirectTo);
          
          // Use replace instead of push to prevent back button issues
          await this.$router.replace(redirectTo);
        } else {
          console.error('Authentication failed - user not authenticated after login');
          this.showErrorModal = true;
        }
        
      } catch (error) {
        console.error('Login error:', error);
        
        if (error.response?.status === 422) {
          this.validationErrors = error.response.data.errors || {};
        }
        this.showErrorModal = true;
      } finally {
        this.processing = false;
      }
    },
    
    closeModal() {
      this.showErrorModal = false;
      this.validationErrors = {};
      this.$store.commit('auth/SET_ERROR', null);
    }
  },
  
  // Check if user is already authenticated when component mounts
  async mounted() {
    this.$store.commit('auth/SET_ERROR', null);
    
    // If already authenticated, redirect to dashboard
    if (this.isAuthenticated) {
      const redirectTo = this.$route.query.redirect || '/dashboard';
      await this.$router.replace(redirectTo);
    }
  }
};
</script>

<style scoped>
.login-box {
  max-width: 400px;
}

/* Modal Styles */
.modal {
  overflow-y: auto;
}
.modal.show {
  display: block;
}
.modal-backdrop.show {
  opacity: 0.5;
}
</style>