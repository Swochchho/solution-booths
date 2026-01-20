<template>
  <div class="container-fluid mt-4">
    <!-- Header section -->
    <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
        <h2>Manage Portfolio Projects</h2>
        <p class="text-muted">Add, edit, and organize your portfolio projects</p>
      </div>
      <div>
        <router-link to="/portfolio/categories" class="btn btn-outline-primary me-2">
          Manage Categories
        </router-link>
        <button @click="openAddModal" class="btn btn-primary">
          <i class="fas fa-plus me-2"></i> Add Project
        </button>
      </div>
    </div>

    <!-- Projects Table -->
    <div class="card shadow-sm">
      <div class="card-body p-0">
        <table class="table table-hover mb-0">
          <thead>
            <tr>
              <th width="80px">Image</th>
              <th>Title</th>
              <th>Category</th>
              <th>Featured</th>
              <th>Status</th>
              <th width="150px">Actions</th>
            </tr>
          </thead>
          <tbody>
            <tr v-if="loading">
              <td colspan="6" class="text-center py-4">
                <div class="spinner-border text-primary" role="status">
                  <span class="visually-hidden">Loading...</span>
                </div>
              </td>
            </tr>

            <tr v-else-if="projects.length === 0">
              <td colspan="6" class="text-center py-4 text-muted">
                No projects found. Add your first project!
              </td>
            </tr>

            <tr v-for="project in projects" :key="project.id">
              <td>
                <img :src="`/storage/${project.image}`" class="img-thumbnail" width="60" alt="Project">
              </td>
              <td>{{ project.title }}</td>
              <td>
                <span class="badge" :class="getCategoryClass(project.category_id)">
                  {{ getCategoryName(project.category_id) }}
                </span>
              </td>
              <td>
                <i class="fas" :class="project.is_featured ? 'fa-check text-success' : 'fa-times text-muted'"></i>
              </td>
              <td>
                <span class="badge" :class="project.is_active ? 'bg-success' : 'bg-secondary'">
                  {{ project.is_active ? 'Active' : 'Inactive' }}
                </span>
              </td>
              <td>
                <div class="d-flex">
                  <button @click="editProject(project)" class="btn btn-sm btn-outline-primary me-2">
                    <i class="fas fa-edit"></i>
                  </button>
                  <button @click="confirmDelete(project.id)" class="btn btn-sm btn-outline-danger">
                    <i class="fas fa-trash-alt"></i>
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Project Form Modal -->
    <div v-if="showForm" class="modal-backdrop fade show" @click.self="closeModal"></div>
    <div v-if="showForm" class="modal fade show d-block" tabindex="-1" style="overflow: hidden;">
      <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content" @click.stop>
          <div class="modal-header bg-primary text-white sticky-top">
            <h5 class="modal-title">{{ editingProject ? 'Edit Project' : 'Add New Project' }}</h5>
            <button @click="closeModal" class="btn-close btn-close-white"></button>
          </div>
          
          <div class="modal-body" style="max-height: calc(100vh - 200px); overflow-y: auto;">
            <form @submit.prevent="handleSubmit">
              <div class="row">
                <div class="col-md-6">
                  <div class="mb-3">
                    <label class="form-label fw-bold">Title*</label>
                    <input v-model="form.title" class="form-control" required>
                  </div>

                  <div class="mb-3">
                    <label class="form-label fw-bold">Category*</label>
                    <select v-model="form.category_id" class="form-control" required>
                      <option value="" disabled>Select a category</option>
                      <option v-for="category in categories" 
                              :value="category.id" 
                              :key="category.id"
                              :disabled="!category.is_active">
                        {{ category.name }}
                      </option>
                    </select>
                    <small v-if="!form.category_id" class="text-danger">Category is required</small>
                  </div>

                  <div class="mb-3">
                    <label class="form-label fw-bold">Short Description*</label>
                    <textarea v-model="form.short_description" class="form-control" rows="3" required></textarea>
                  </div>

                  <div class="mb-3">
                    <label class="form-label fw-bold">Technologies (comma separated)</label>
                    <input v-model="form.technologies" class="form-control" placeholder="Laravel, Vue.js, MySQL">
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="mb-3">
                    <label class="form-label fw-bold">Project Image*</label>
                    <input type="file" class="form-control" @change="handleImageUpload"
                          :required="!editingProject">
                    <small class="text-muted">Recommended size: 800x600px</small>
                    <div v-if="form.existing_image" class="mt-2">
                      <img :src="`/storage/${form.existing_image}`" width="150" class="img-thumbnail">
                    </div>
                  </div>

                  <div class="mb-3">
                    <label class="form-label fw-bold">Project Link</label>
                    <input v-model="form.link" type="url" class="form-control" placeholder="https://example.com">
                  </div>

                  <div class="mb-3">
                    <label class="form-label fw-bold">Client Name</label>
                    <input v-model="form.client" class="form-control" placeholder="Client or Company">
                  </div>

                  <div class="row">
                    <div class="col-md-6">
                      <div class="form-check form-switch mb-3">
                        <input v-model="form.is_featured" type="checkbox" class="form-check-input" id="featuredSwitch">
                        <label class="form-check-label" for="featuredSwitch">Featured Project</label>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="form-check form-switch mb-3">
                        <input v-model="form.is_active" type="checkbox" class="form-check-input" id="activeSwitch" checked>
                        <label class="form-check-label" for="activeSwitch">Active</label>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <div class="mb-3">
                <label class="form-label fw-bold">Detailed Description*</label>
                <textarea v-model="form.long_description" class="form-control" rows="5" required></textarea>
              </div>
            </form>
          </div>

          <div class="modal-footer sticky-bottom bg-white border-top">
            <button type="button" @click="closeModal" class="btn btn-secondary">
              Cancel
            </button>
            <button type="submit" class="btn btn-primary" :disabled="saving || !form.category_id" @click="handleSubmit">
              <span v-if="saving">
                <i class="fas fa-spinner fa-spin"></i> Saving...
              </span>
              <span v-else>
                <i class="fas fa-save"></i> Save Project
              </span>
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div v-if="showDeleteModal" class="modal-backdrop fade show" @click.self="showDeleteModal = false"></div>
    <div v-if="showDeleteModal" class="modal fade show d-block" tabindex="-1">
      <div class="modal-dialog">
        <div class="modal-content" @click.stop>
          <div class="modal-header">
            <h5 class="modal-title">Confirm Delete</h5>
            <button @click="showDeleteModal = false" class="btn-close"></button>
          </div>
          <div class="modal-body">
            <p>Are you sure you want to delete this project? This action cannot be undone.</p>
          </div>
          <div class="modal-footer">
            <button @click="showDeleteModal = false" class="btn btn-secondary">
              Cancel
            </button>
            <button @click="deleteProject" class="btn btn-danger">
              Delete
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import axios from 'axios';

export default {
  data() {
    return {
      projects: [],
      categories: [],
      loading: true,
      showForm: false,
      showDeleteModal: false,
      saving: false,
      projectToDelete: null,
      editingProject: null,
      form: {
        title: '',
        category_id: null,
        short_description: '',
        long_description: '',
        technologies: '',
        image: null,
        existing_image: '',
        link: '',
        client: '',
        is_featured: false,
        is_active: true // Default to active
      }
    }
  },
  async created() {
    await this.fetchData();
    document.addEventListener('keydown', this.handleKeydown);
  },
  beforeUnmount() {
    document.removeEventListener('keydown', this.handleKeydown);
  },
  methods: {
    handleKeydown(e) {
      if (e.key === 'Escape') {
        this.closeModal();
        this.showDeleteModal = false;
      }
    },
    async fetchData() {
      try {
        this.loading = true;
        const [projectsRes, categoriesRes] = await Promise.all([
          axios.get('/api/portfolio'),
          axios.get('/api/portfolio-categories')
        ]);
        
        this.projects = projectsRes.data.data || projectsRes.data;
        this.categories = categoriesRes.data;
        
        // Set default category to first active category
        if (this.categories.length > 0) {
          const defaultCategory = this.categories.find(c => c.is_active) || this.categories[0];
          this.form.category_id = defaultCategory.id;
        }
      } catch (error) {
        console.error('Error fetching data:', error);
      } finally {
        this.loading = false;
      }
    },
    getCategoryName(categoryId) {
      const category = this.categories.find(c => c.id === categoryId);
      return category ? category.name : 'Uncategorized';
    },
    getCategoryClass(categoryId) {
      const category = this.categories.find(c => c.id === categoryId);
      return category && category.is_active ? 'bg-primary' : 'bg-secondary';
    },
    openAddModal() {
      this.editingProject = null;
      this.resetForm();
      this.showForm = true;
    },
    editProject(project) {
      this.editingProject = project;
      this.form = {
        title: project.title,
        category_id: project.category_id, // Ensure category is set
        short_description: project.short_description,
        long_description: project.long_description,
        technologies: project.technologies || '',
        image: null,
        existing_image: project.image,
        link: project.link || '',
        client: project.client || '',
        is_featured: project.is_featured || false,
        is_active: project.is_active !== undefined ? project.is_active : true
      };
      this.showForm = true;
    },
    handleImageUpload(event) {
      if (event.target.files && event.target.files[0]) {
        this.form.image = event.target.files[0];
        this.form.existing_image = '';
      }
    },
    async handleSubmit() {
      try {
        // Validate required fields
        if (!this.form.category_id) {
          throw new Error('Category is required');
        }

        this.saving = true;
        const formData = new FormData();

        // Append all form data including category_id
        Object.entries(this.form).forEach(([key, value]) => {
          if (value !== null && value !== undefined && key !== 'existing_image') {
            if (typeof value === 'boolean') {
              formData.append(key, value ? 1 : 0);
            } else {
              formData.append(key, value);
            }
          }
        });

        if (this.editingProject) {
            formData.append('_method', 'PUT');
        }

        const url = this.editingProject
          ? `/api/portfolio/${this.editingProject.id}`
          : '/api/portfolio';

        const response = await axios.post(url, formData, {
          headers: {
            'Content-Type': 'multipart/form-data'
          }
        });

        this.showNotification(
          this.editingProject
            ? 'Project updated successfully'
            : 'Project added successfully'
        );

        this.closeModal();
        await this.fetchData();
      } catch (error) {
        console.error('Save error:', error.response?.data || error);
        this.showNotification(
          error.response?.data?.message ||
          error.response?.data?.error ||
          error.message ||
          'Failed to save project',
          'error'
        );
      } finally {
        this.saving = false;
      }
    },
    confirmDelete(id) {
      this.projectToDelete = id;
      this.showDeleteModal = true;
    },
    async deleteProject() {
      try {
        await axios.delete(`/api/portfolio/${this.projectToDelete}`);
        this.showNotification('Project deleted successfully');
        await this.fetchData();
      } catch (error) {
        console.error('Delete error:', error.response?.data || error);
        this.showNotification(
          error.response?.data?.message ||
          error.response?.data?.error ||
          error.message ||
          'Failed to delete project',
          'error'
        );
      } finally {
        this.showDeleteModal = false;
        this.projectToDelete = null;
      }
    },
    showNotification(message, type = 'success') {
      if (this.$toast) {
        this.$toast[type](message);
      } else {
        console[type === 'error' ? 'error' : 'log'](message);
        alert(`${type.toUpperCase()}: ${message}`);
      }
    },
    closeModal() {
      this.showForm = false;
      this.resetForm();
    },
    resetForm() {
      // Reset form but maintain default category
      const defaultCategory = this.categories.find(c => c.is_active) || (this.categories[0] || null);
      this.form = {
        title: '',
        category_id: defaultCategory ? defaultCategory.id : null,
        short_description: '',
        long_description: '',
        technologies: '',
        image: null,
        existing_image: '',
        link: '',
        client: '',
        is_featured: false,
        is_active: true // Default to active
      };
      this.editingProject = null;
    }
  }
}
</script>

<style scoped>
.modal-body {
  padding: 20px;
}

.sticky-top {
  top: 0;
  z-index: 1020;
}

.sticky-bottom {
  bottom: 0;
  z-index: 1020;
  border-top: 1px solid #dee2e6;
}

.modal-content {
  max-height: 90vh;
  display: flex;
  flex-direction: column;
}

.badge {
  font-size: 0.85rem;
  font-weight: 500;
  padding: 0.5em 0.75em;
}

.text-danger {
  color: #dc3545;
  font-size: 0.875rem;
}
</style>