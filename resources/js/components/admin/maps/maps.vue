<template>
  <div class="container-fluid py-4">
    <!-- Toast Notifications Container -->
    <Toast position="top-right" />

    <!-- Main Card -->
    <div class="card shadow-sm">
      <!-- Card Header -->
      <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Manage Locations</h5>
        <button class="btn btn-primary map-btn" @click="openAddModal">
          <i class="fas fa-plus me-2"></i>Add New Location
        </button>
      </div>

      <!-- Card Body -->
      <div class="card-body">
        <!-- Loading State -->
        <div v-if="loading" class="text-center py-5">
          <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Loading...</span>
          </div>
          <p class="mt-2 text-muted">Loading locations...</p>
        </div>

        <!-- Error State -->
        <div v-else-if="error" class="alert alert-danger">
          <i class="fas fa-exclamation-triangle me-2"></i>
          {{ error }}
          <button class="btn btn-sm btn-outline-danger ms-3" @click="fetchMaps">
            <i class="fas fa-sync-alt me-1"></i>Retry
          </button>
        </div>

        <!-- Empty State -->
        <div v-else-if="maps.length === 0" class="text-center py-5">
          <i class="fas fa-map-marked-alt fa-3x text-muted mb-3"></i>
          <h5 class="text-muted">No locations added yet</h5>
          <button class="btn btn-primary mt-3" @click="openAddModal">
            <i class="fas fa-plus me-2"></i>Add First Location
          </button>
        </div>

        <!-- Map List Table -->
        <div v-else class="table-responsive">
          <table class="table table-hover align-middle">
            <thead class="table-light">
              <tr>
                <th @click="sortBy('name')" class="cursor-pointer">
                  Name <i class="fas fa-sort ms-1"></i>
                </th>
                <th>Address</th>
                <th @click="sortBy('is_active')" class="cursor-pointer">
                  Status <i class="fas fa-sort ms-1"></i>
                </th>
                <th @click="sortBy('sort_order')" class="cursor-pointer">
                  Order <i class="fas fa-sort ms-1"></i>
                </th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="map in sortedMaps" :key="map.id">
                <td>{{ map.name }}</td>
                <td class="text-truncate" style="max-width: 200px;" :title="map.address">
                  {{ map.address }}
                </td>
                <td>
                  <span class="badge" :class="map.is_active ? 'bg-success' : 'bg-secondary'">
                    {{ map.is_active ? 'Active' : 'Inactive' }}
                  </span>
                </td>
                <td>{{ map.sort_order }}</td>
                <td>
                  <div class="btn-group btn-group-sm">
                    <button class="btn btn-outline-primary mr-2" @click="openEditModal(map)">
                      <i class="fas fa-edit"></i>
                    </button>
                    <button class="btn btn-outline-danger mr-2" @click="confirmDelete(map)">
                      <i class="fas fa-trash-alt"></i>
                    </button>
                    <button class="btn" :class="map.is_active ? 'btn-outline-secondary' : 'btn-outline-success'"
                      @click="toggleStatus(map)">
                      <i :class="map.is_active ? 'fas fa-eye-slash' : 'fas fa-eye'"></i>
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
    <div class="modal fade" :class="{ show: showMapModal }" :style="{ display: showMapModal ? 'block' : 'none' }">
      <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">{{ isEditing ? 'Edit Location' : 'Add Location' }}</h5>
            <button type="button" class="btn-close" @click="closeModal"></button>
          </div>
          <form @submit.prevent="submitMap">
            <div class="modal-body">
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label">Name <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" v-model="currentMap.name" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Sort Order <span class="text-danger">*</span></label>
                  <input type="number" class="form-control" v-model="currentMap.sort_order" required min="0">
                </div>
                <div class="col-12">
                  <label class="form-label">Address <span class="text-danger">*</span></label>
                  <textarea class="form-control" v-model="currentMap.address" rows="2" required></textarea>
                </div>
                <div class="col-12">
                  <label class="form-label">Description <span class="text-danger">*</span></label>
                  <textarea class="form-control" v-model="currentMap.description" rows="3" required></textarea>
                </div>
                <div class="col-12">
                  <label class="form-label">Google Maps URL <span class="text-danger">*</span></label>
                  <input type="url" class="form-control" v-model="currentMap.map_url" 
                    placeholder="https://www.google.com/maps/embed?..." required>
                  <small class="text-muted">Must be a Google Maps embed URL</small>
                </div>
                <div class="col-md-6">
                  <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="activeSwitch" v-model="currentMap.is_active">
                    <label class="form-check-label" for="activeSwitch">Active Location</label>
                  </div>
                </div>
                <div class="col-md-6 text-end" v-if="currentMap.map_url">
                  <a href="#" @click.prevent="previewMap = true" v-if="!previewMap">Show Preview</a>
                  <a href="#" @click.prevent="previewMap = false" v-else>Hide Preview</a>
                </div>
                <div class="col-12" v-if="previewMap && currentMap.map_url">
                  <div class="map-preview border p-2 rounded">
                    <iframe :src="currentMap.map_url" width="100%" height="300" style="border:0;" 
                      allowfullscreen loading="lazy"></iframe>
                  </div>
                </div>
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" @click="closeModal">Cancel</button>
              <button type="submit" class="btn btn-primary" :disabled="isSubmitting">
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
    <div class="modal-backdrop fade" :class="{ show: showMapModal }" 
         :style="{ display: showMapModal ? 'block' : 'none' }"></div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" :class="{ show: showDeleteModal }" :style="{ display: showDeleteModal ? 'block' : 'none' }">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Confirm Deletion</h5>
            <button type="button" class="btn-close" @click="showDeleteModal = false"></button>
          </div>
          <div class="modal-body">
            <p>Are you sure you want to delete <strong>"{{ currentMap.name }}"</strong>?</p>
            <p class="text-danger"><i class="fas fa-exclamation-triangle me-2"></i>This action cannot be undone.</p>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" @click="showDeleteModal = false">Cancel</button>
            <button type="button" class="btn btn-danger" @click="deleteMap" :disabled="isSubmitting">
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
      maps: [],
      loading: false,
      error: null,
      isSubmitting: false,
      
      // Modal states
      showMapModal: false,
      showDeleteModal: false,
      isEditing: false,
      previewMap: false,
      
      // Sorting
      sortField: 'sort_order',
      sortDirection: 'asc',
      
      // Current map being edited/deleted
      currentMap: {
        id: null,
        name: '',
        address: '',
        description: '',
        map_url: '',
        is_active: true,
        sort_order: 0
      }
    }
  },
  computed: {
    sortedMaps() {
      return [...this.maps].sort((a, b) => {
        let modifier = this.sortDirection === 'asc' ? 1 : -1
        if (a[this.sortField] < b[this.sortField]) return -1 * modifier
        if (a[this.sortField] > b[this.sortField]) return 1 * modifier
        return 0
      })
    }
  },
  methods: {
    async fetchMaps() {
      this.loading = true
      this.error = null
      
      try {
        const response = await axios.get('/api/maps')
        this.maps = response.data.data
      } catch (error) {
        console.error('Error fetching maps:', error)
        this.error = 'Failed to load locations. Please try again.'
        this.toast.error('Failed to load locations')
      } finally {
        this.loading = false
      }
    },
    
    openAddModal() {
      this.currentMap = {
        id: null,
        name: '',
        address: '',
        description: '',
        map_url: '',
        is_active: true,
        sort_order: this.maps.length > 0 ? 
          Math.max(...this.maps.map(m => m.sort_order)) + 1 : 0
      }
      this.isEditing = false
      this.showMapModal = true
      this.previewMap = false
    },
    
    openEditModal(map) {
      this.currentMap = { ...map }
      this.isEditing = true
      this.showMapModal = true
      this.previewMap = false
    },
    
    async submitMap() {
      this.isSubmitting = true
      
      try {
        if (this.isEditing) {
          await axios.put(`/api/maps/${this.currentMap.id}`, this.currentMap)
          this.toast.success('Location updated successfully')
        } else {
          await axios.post('/api/maps', this.currentMap)
          this.toast.success('Location added successfully')
        }
        
        this.closeModal()
        await this.fetchMaps()
      } catch (error) {
        console.error('Error saving map:', error)
        this.toast.error(error.response?.data?.message || 'Failed to save location')
      } finally {
        this.isSubmitting = false
      }
    },
    
    confirmDelete(map) {
      this.currentMap = { ...map }
      this.showDeleteModal = true
    },
    
    async deleteMap() {
      this.isSubmitting = true
      
      try {
        await axios.delete(`/api/maps/${this.currentMap.id}`)
        this.toast.success('Location deleted successfully')
        this.showDeleteModal = false
        await this.fetchMaps()
      } catch (error) {
        console.error('Error deleting map:', error)
        this.toast.error(error.response?.data?.message || 'Failed to delete location')
      } finally {
        this.isSubmitting = false
      }
    },
    
    async toggleStatus(map) {
      try {
        await axios.patch(`/api/maps/${map.id}/toggle-status`)
        this.toast.success(`Location ${!map.is_active ? 'activated' : 'deactivated'}`)
        await this.fetchMaps()
      } catch (error) {
        console.error('Error toggling status:', error)
        this.toast.error('Failed to update status')
      }
    },
    
    closeModal() {
      this.showMapModal = false
      this.showDeleteModal = false
      this.previewMap = false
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
    this.fetchMaps()
  }
}
</script>

<style scoped>
.cursor-pointer {
  cursor: pointer;
}

.map-btn {
   transform: translateX(35rem);
}

.table th {
  font-weight: 600;
  background-color: #f8f9fa;
  white-space: nowrap;
}

.badge {
  font-size: 0.8rem;
  font-weight: 500;
  padding: 0.35em 0.65em;
}

.modal {
  backdrop-filter: blur(2px);
}

.modal-backdrop {
  opacity: 0.5;
}

.form-switch .form-check-input {
  width: 2.5em;
  height: 1.5em;
}

.btn-group .btn {
  border-radius: 0.25rem;
}

.btn-outline-primary:hover, .btn-outline-danger:hover {
  color: white;
}

.map-preview {
  background-color: #f8f9fa;
  border-radius: 0.5rem;
}

.text-truncate {
  max-width: 200px;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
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
}
</style>