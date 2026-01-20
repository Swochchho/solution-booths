<template>
    <div class="container mt-4">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2>Navbar Settings</h2>
                <p class="text-muted">Customize your site navigation</p>
            </div>
        </div>

        <!-- Settings Card -->
        <div class="card shadow-sm">
            <div class="card-body">
                <form @submit.prevent="saveSettings">
                    <!-- Site Name -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Site Name</label>
                        <input v-model="form.site_name" type="text" class="form-control" required>
                    </div>

                    <!-- Logo Upload -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Logo</label>
                        <input type="file" @change="handleLogoUpload" class="form-control">
                        <small class="text-muted">Recommended size: 180×60px</small>
                        <div v-if="form.logo_path" class="mt-2">
                            <img :src="form.logo_path" class="img-thumbnail" width="150">
                        </div>
                    </div>

                    <!-- Save Button -->
                    <div class="d-flex justify-content-end mt-4">
                        <button type="submit" class="btn btn-primary" :disabled="saving">
                            <span v-if="saving">
                                <i class="fas fa-spinner fa-spin me-1"></i> Saving...
                            </span>
                            <span v-else>
                                <i class="fas fa-save me-1"></i> Save Settings
                            </span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Success Notification -->
        <div v-if="showSuccess" class="alert alert-success alert-dismissible fade show mt-3" role="alert">
            Settings saved successfully!
            <button type="button" class="btn-close" @click="showSuccess = false"></button>
        </div>
    </div>
</template>

<script>
export default {
    data() {
        return {
            form: {
                site_name: '',
                logo_path: '',
            },
            logoFile: null,
            saving: false,
            showSuccess: false
        }
    },
    methods: {
        async fetchSettings() {
            try {
                const { data } = await this.$axios.get('/api/navbar-settings');
                this.form = data;
            } catch (error) {
                console.error('Error loading settings:', error);
                this.showNotification('Failed to load settings', 'error');
            }
        },
        handleLogoUpload(e) {
            if (e.target.files && e.target.files[0]) {
                this.logoFile = e.target.files[0];
                // Create preview
                const reader = new FileReader();
                reader.onload = (event) => {
                    this.form.logo_path = event.target.result;
                };
                reader.readAsDataURL(this.logoFile);
            }
        },
       
        async saveSettings() {
            try {
                this.saving = true;
                const formData = new FormData();
                
                formData.append('site_name', this.form.site_name);
                if (this.logoFile) formData.append('logo', this.logoFile);

                const { data } = await this.$axios.post('/api/navbar-settings', formData, {
                    headers: {
                        'Content-Type': 'multipart/form-data'
                    }
                });

                this.form = data;
                this.showSuccess = true;
                this.$emit('settings-updated');
                
                // Hide success message after 3 seconds
                setTimeout(() => {
                    this.showSuccess = false;
                }, 3000);

            } catch (error) {
                console.error('Save error:', error);
                this.showNotification(
                    error.response?.data?.message || 
                    'Failed to save settings', 
                    'error'
                );
            } finally {
                this.saving = false;
            }
        },
        showNotification(message, type = 'success') {
            if (this.$toast) {
                this.$toast[type](message);
            } else {
                alert(`${type.toUpperCase()}: ${message}`);
            }
        }
    },
    mounted() {
        this.fetchSettings();
    }
}
</script>

<style scoped>
.card {
    border: none;
    border-radius: 8px;
}

.img-thumbnail {
    max-height: 80px;
    object-fit: contain;
    background-color: #f8f9fa;
    border: 1px solid #dee2e6;
}

.form-control {
    border-radius: 4px;
    padding: 10px 12px;
}

.btn-primary {
    padding: 8px 16px;
    border-radius: 4px;
    font-weight: 500;
}

.alert {
    border-radius: 4px;
}

.text-muted {
    font-size: 0.875rem;
}

.fw-bold {
    font-weight: 600;
}
</style>