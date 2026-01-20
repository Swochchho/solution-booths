<template>
  <div class="container-fluid py-4">
    <Toast position="top-right" />
    <div class="card shadow-sm">
      <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Manage Slider</h5>
        <button class="btn btn-primary slider-btn" @click="openAddModal">
          <i class="fas fa-plus me-2"></i>Add New Slide
        </button>
      </div>

      <div class="card-body">
        <div v-if="loading" class="text-center py-5">
          <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Loading...</span>
          </div>
          <p class="mt-2 text-muted">Loading slides...</p>
        </div>

        <div v-else-if="error" class="alert alert-danger">
          <i class="fas fa-exclamation-triangle me-2"></i>
          {{ error }}
          <button class="btn btn-sm btn-outline-danger ms-3" @click="fetchSlides">
            <i class="fas fa-sync-alt me-1"></i>Retry
          </button>
        </div>

        <div v-else-if="slides.length === 0" class="text-center py-5">
          <i class="fas fa-images fa-3x text-muted mb-3"></i>
          <h5 class="text-muted">No slides added yet</h5>
          <button class="btn btn-primary mt-3" @click="openAddModal">
            <i class="fas fa-plus me-2"></i>Add First Slide
          </button>
        </div>

        <div v-else class="table-responsive">
          <table class="table table-hover align-middle">
            <thead class="table-light">
              <tr>
                <th @click="sortBy('title')" class="cursor-pointer">
                  Title <i class="fas fa-sort ms-1"></i>
                </th>
                <th>Details</th>
                <th>Image</th>
                <th @click="sortBy('created_at')" class="cursor-pointer">
                  Created <i class="fas fa-sort ms-1"></i>
                </th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="slide in sortedSlides" :key="slide.id">
                <td>{{ slide.title }}</td>
                <td>{{ slide.details.substring(0, 50) }}...</td>
                <td>
                  <img :src="`/uploads/${slide.photo}`" alt="Slide" style="width: 100px; height: auto;">
                </td>
                <td>{{ formatDate(slide.created_at) }}</td>
                <td>
                  <div class="btn-group btn-group-sm">
                    <button class="btn btn-outline-primary" @click="openEditModal(slide)">
                      <i class="fas fa-edit"></i>
                    </button>
                    <button class="btn btn-outline-danger" @click="confirmDelete(slide)">
                      <i class="fas fa-trash-alt"></i>
                    </button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Add/Edit Modal -->
    <div class="modal fade" :class="{ show: showSlideModal }" :style="{ display: showSlideModal ? 'block' : 'none' }">
      <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <div class="modal-header" :class="isEditing ? 'bg-warning text-white' : 'bg-primary text-white'">
            <h5 class="modal-title">{{ isEditing ? 'Edit Slide' : 'Add Slide' }}</h5>
            <button type="button" class="btn-close btn-close-white" @click="closeModal"></button>
          </div>
          <form @submit.prevent="submitSlide">
            <div class="modal-body">
              <div class="row g-3">
                <div class="col-md-12">
                  <label class="form-label">Title <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" v-model="currentSlide.title" required>
                </div>
                <div class="col-md-12">
                  <label class="form-label">Details <span class="text-danger">*</span></label>
                  <textarea class="form-control" v-model="currentSlide.details" rows="3" required></textarea>
                </div>
                <div class="col-md-12">
                  <label class="form-label">Image <span class="text-danger" v-if="!isEditing">*</span></label>
                  <input type="file" class="form-control" @change="handleFileUpload" accept="image/*" :required="!isEditing">
                  <small class="text-muted">Recommended size: 1920x1080 pixels (Max 2MB)</small>
                </div>
                <div class="col-md-12" v-if="isEditing && currentSlide.photo">
                  <label class="form-label">Current Image</label>
                  <div>
                    <img :src="`/uploads/${currentSlide.photo}`" alt="Current Slide" style="max-width: 100%; height: auto;">
                  </div>
                </div>
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" @click="closeModal">Cancel</button>
              <button type="submit" class="btn" :class="isEditing ? 'btn-warning' : 'btn-primary'"
                :disabled="isSubmitting">
                <template v-if="isSubmitting">
                  <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>
                  Saving...
                </template>
                <template v-else>
                  <i class="fas fa-save me-1"></i>Save
                </template>
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
    <div class="modal-backdrop fade" :class="{ show: showSlideModal }"
      :style="{ display: showSlideModal ? 'block' : 'none' }"></div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" :class="{ show: showDeleteModal }" :style="{ display: showDeleteModal ? 'block' : 'none' }">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header bg-danger text-white">
            <h5 class="modal-title">Confirm Deletion</h5>
            <button type="button" class="btn-close btn-close-white" @click="showDeleteModal = false"></button>
          </div>
          <div class="modal-body">
            <p>Are you sure you want to delete <strong>"{{ currentSlide.title }}"</strong>?</p>
            <p class="text-danger"><i class="fas fa-exclamation-triangle me-2"></i>This action cannot be undone.</p>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" @click="showDeleteModal = false">Cancel</button>
            <button type="button" class="btn btn-danger" @click="deleteSlide" :disabled="isSubmitting">
              <template v-if="isSubmitting">
                <span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>
                Deleting...
              </template>
              <template v-else>
                <i class="fas fa-trash-alt me-1"></i>Delete
              </template>
            </button>
          </div>
        </div>
      </div>
    </div>
    <div class="modal-backdrop fade" :class="{ show: showDeleteModal }"
      :style="{ display: showDeleteModal ? 'block' : 'none' }"></div>
  </div>
</template>

<script>
import { useToast } from 'vue-toastification'

export default {
  setup() {
    const toast = useToast()
    return { toast }
  },
  data() {
    return {
      slides: [],
      loading: false,
      error: null,
      isSubmitting: false,
      file: null,

      showSlideModal: false,
      showDeleteModal: false,
      isEditing: false,

      sortField: 'created_at',
      sortDirection: 'desc',

      currentSlide: {
        id: null,
        title: '',
        details: '',
        photo: ''
      }
    }
  },
  computed: {
    sortedSlides() {
      return [...this.slides].sort((a, b) => {
        let modifier = this.sortDirection === 'asc' ? 1 : -1
        if (a[this.sortField] < b[this.sortField]) return -1 * modifier
        if (a[this.sortField] > b[this.sortField]) return 1 * modifier
        return 0
      })
    }
  },
  methods: {
    async fetchSlides() {
      this.loading = true
      this.error = null

      try {
        const response = await axios.get('/api/slider')
        this.slides = response.data.data
      } catch (error) {
        console.error('Error fetching slides:', error)
        this.error = 'Failed to load slides. Please try again.'
        this.toast.error('Failed to load slides')
      } finally {
        this.loading = false
      }
    },

    openAddModal() {
      this.currentSlide = {
        id: null,
        title: '',
        details: '',
        photo: ''
      }
      this.file = null
      this.isEditing = false
      this.showSlideModal = true
    },

    openEditModal(slide) {
      this.currentSlide = { ...slide }
      this.file = null
      this.isEditing = true
      this.showSlideModal = true
    },

    handleFileUpload(event) {
      this.file = event.target.files[0]
    },

    async submitSlide() {
      this.isSubmitting = true

      try {
        const formData = new FormData()
        formData.append('title', this.currentSlide.title)
        formData.append('details', this.currentSlide.details)
        
        if (this.file) {
          formData.append('file', this.file)
        }

        if (this.isEditing) {
          await axios.post(`/api/slider/${this.currentSlide.id}`, formData, {
            headers: {
              'Content-Type': 'multipart/form-data'
            }
          })
          this.toast.success('Slide updated successfully')
        } else {
          await axios.post('/api/slider', formData, {
            headers: {
              'Content-Type': 'multipart/form-data'
            }
          })
          this.toast.success('Slide added successfully')
        }

        this.closeModal()
        await this.fetchSlides()
      } catch (error) {
        console.error('Error saving slide:', error)
        this.toast.error(error.response?.data?.message || 'Failed to save slide')
      } finally {
        this.isSubmitting = false
      }
    },

    confirmDelete(slide) {
      this.currentSlide = { ...slide }
      this.showDeleteModal = true
    },

    async deleteSlide() {
      this.isSubmitting = true

      try {
        await axios.delete(`/api/slider/${this.currentSlide.id}`)
        this.toast.success('Slide deleted successfully')
        this.showDeleteModal = false
        await this.fetchSlides()
      } catch (error) {
        console.error('Error deleting slide:', error)
        this.toast.error(error.response?.data?.message || 'Failed to delete slide')
      } finally {
        this.isSubmitting = false
      }
    },

    formatDate(dateString) {
      const options = { year: 'numeric', month: 'short', day: 'numeric' }
      return new Date(dateString).toLocaleDateString(undefined, options)
    },

    closeModal() {
      this.showSlideModal = false
      this.showDeleteModal = false
    },

    sortBy(field) {
      if (this.sortField === field) {
        this.sortDirection = this.sortDirection === 'asc' ? 'desc' : 'asc'
      } else {
        this.sortField = field
        this.sortDirection = 'asc'
      }
    }
  },
  mounted() {
    this.fetchSlides()
  }
}
</script>

<style scoped>
.cursor-pointer {
  cursor: pointer;
}

.slider-btn {
   transform: translateX(38rem);
}

.table th {
  font-weight: 600;
  background-color: #f8f9fa;
  white-space: nowrap;
}

.modal {
  backdrop-filter: blur(2px);
}

.modal-backdrop {
  opacity: 0.5;
}

.btn-group .btn {
  border-radius: 0.25rem;
}

.btn-outline-primary:hover,
.btn-outline-danger:hover {
  color: white;
}

@media (max-width: 768px) {
  .btn-group {
    flex-wrap: wrap;
    gap: 0.25rem;
  }

  .btn-group .btn {
    padding: 0.25rem 0.5rem;
    font-size: 0.8rem;
  }

  .table-responsive {
    font-size: 0.9rem;
  }
  
  .slider-btn {
    transform: none;
  }
}
</style>