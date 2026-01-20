<template>
    <div class="content-wrapper">
      <section class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1>Contact Settings</h1>
            </div>
          </div>
        </div>
      </section>
  
      <section class="content">
        <div class="container-fluid">
          <div class="card card-primary">
            <div class="card-header">
              <h3 class="card-title">Contact Information</h3>
            </div>
            <form @submit.prevent="saveSettings">
              <div class="card-body">
                <div class="form-group">
                  <label>Contact Email</label>
                  <input type="email" class="form-control" v-model="settings.contact_email">
                </div>
                <div class="form-group">
                  <label>Notification Email</label>
                  <input type="email" class="form-control" v-model="settings.notification_email">
                </div>
                <div class="form-group">
                  <label>Email Subject Prefix</label>
                  <input type="text" class="form-control" v-model="settings.email_prefix">
                </div>
              </div>
              <div class="card-footer">
                <button type="submit" class="btn btn-primary">Save Settings</button>
              </div>
            </form>
          </div>
        </div>
      </section>
    </div>
  </template>
  
  <script>
  export default {
    data() {
      return {
        settings: {
          contact_email: '',
          notification_email: '',
          email_prefix: ''
        }
      }
    },
    methods: {
      saveSettings() {
        axios.post('/api/contact/settings', this.settings)
          .then(response => {
            toastr.success('Settings saved successfully');
          })
          .catch(error => {
            toastr.error('Error saving settings');
          });
      }
    },
    mounted() {
      axios.get('/api/contact/settings')
        .then(response => {
          this.settings = response.data;
        });
    }
  }
  </script>