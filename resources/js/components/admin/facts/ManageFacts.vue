<template>
  <div class="container-fluid py-4">
    <!-- Toast Notifications Container -->
    <Toast position="top-right" />

    <!-- Main Card -->
    <div class="card shadow-sm">
      <!-- Card Header -->
      <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Manage Facts</h5>
        <button class="btn btn-primary fact-btn" @click="openAddModal">
          <i class="fas fa-plus me-2"></i>Add New Fact
        </button>
      </div>

      <!-- Card Body -->
      <div class="card-body">
        <!-- Loading State -->
        <div v-if="loading" class="text-center py-5">
          <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Loading...</span>
          </div>
          <p class="mt-2 text-muted">Loading facts...</p>
        </div>

        <!-- Error State -->
        <div v-else-if="error" class="alert alert-danger">
          <i class="fas fa-exclamation-triangle me-2"></i>
          {{ error }}
          <button class="btn btn-sm btn-outline-danger ms-3" @click="fetchFacts">
            <i class="fas fa-sync-alt me-1"></i>Retry
          </button>
        </div>

        <!-- Empty State -->
        <div v-else-if="facts.length === 0" class="text-center py-5">
          <i class="fas fa-chart-bar fa-3x text-muted mb-3"></i>
          <h5 class="text-muted">No facts added yet</h5>
          <button class="btn btn-primary mt-3" @click="openAddModal">
            <i class="fas fa-plus me-2"></i>Add First Fact
          </button>
        </div>

        <!-- Facts Table -->
        <div v-else class="table-responsive">
          <table class="table table-hover align-middle">
            <thead class="table-light">
              <tr>
                <th @click="sortBy('title')" class="cursor-pointer">
                  Title <i class="fas fa-sort ms-1"></i>
                </th>
                <th @click="sortBy('count')" class="cursor-pointer">
                  Count <i class="fas fa-sort ms-1"></i>
                </th>
                <th>Icon</th>
                <th @click="sortBy('status')" class="cursor-pointer">
                  Status <i class="fas fa-sort ms-1"></i>
                </th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="fact in sortedFacts" :key="fact.id">
                <td>{{ fact.title }}</td>
                <td>{{ fact.count }}</td>
                <td><i :class="fact.icon"></i> {{ fact.icon }}</td>
                <td>
                  <span class="badge" :class="fact.status === 'Active' ? 'bg-success' : 'bg-secondary'">
                    {{ fact.status }}
                  </span>
                </td>
                <td>
                  <div class="btn-group btn-group-sm">
                    <button class="btn btn-outline-primary" @click="openEditModal(fact)">
                      <i class="fas fa-edit"></i>
                    </button>
                    <button class="btn btn-outline-danger" @click="confirmDelete(fact)">
                      <i class="fas fa-trash-alt"></i>
                    </button>
                    <button class="btn"
                      :class="fact.status === 'Active' ? 'btn-outline-secondary' : 'btn-outline-success'"
                      @click="toggleStatus(fact)">
                      <i :class="fact.status === 'Active' ? 'fas fa-eye-slash' : 'fas fa-eye'"></i>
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
    <div class="modal fade" :class="{ show: showFactModal }" :style="{ display: showFactModal ? 'block' : 'none' }">
      <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <div class="modal-header" :class="isEditing ? 'bg-warning text-white' : 'bg-primary text-white'">
            <h5 class="modal-title">{{ isEditing ? 'Edit Fact' : 'Add Fact' }}</h5>
            <button type="button" class="btn-close btn-close-white" @click="closeModal"></button>
          </div>
          <form @submit.prevent="submitFact">
            <div class="modal-body">
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label">Title <span class="text-danger">*</span></label>
                  <input type="text" class="form-control" v-model="currentFact.title" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Count <span class="text-danger">*</span></label>
                  <input type="number" class="form-control" v-model="currentFact.count" required min="0">
                </div>
                <div class="col-md-6">
                  <label class="form-label">Icon <span class="text-danger">*</span></label>
                  <div class="input-group">
                    <span class="input-group-text"><i :class="currentFact.icon || 'fas fa-icons'"></i></span>
                    <input type="text" class="form-control" v-model="currentFact.icon" placeholder="fas fa-icon-name"
                      required>
                  </div>
                  <small class="text-muted">Font Awesome icon class (e.g. fas fa-users)</small>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Status <span class="text-danger">*</span></label>
                  <select class="form-select" v-model="currentFact.status" required>
                    <option value="Active">Active</option>
                    <option value="Inactive">Inactive</option>
                  </select>
                </div>
                <div class="col-12">
                  <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                      <label class="form-label">Icon Preview</label>
                    </div>
                    <div class="ps-3">
                      <div class="bg-primary rounded p-3">
                        <i :class="currentFact.icon || 'fas fa-icons'" style="font-size: 2rem; color: white;"></i>
                      </div>
                    </div>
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
    <div class="modal-backdrop fade" :class="{ show: showFactModal }"
      :style="{ display: showFactModal ? 'block' : 'none' }"></div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" :class="{ show: showDeleteModal }" :style="{ display: showDeleteModal ? 'block' : 'none' }">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header bg-danger text-white">
            <h5 class="modal-title">Confirm Deletion</h5>
            <button type="button" class="btn-close btn-close-white" @click="showDeleteModal = false"></button>
          </div>
          <div class="modal-body">
            <p>Are you sure you want to delete <strong>"{{ currentFact.title }}"</strong>?</p>
            <p class="text-danger"><i class="fas fa-exclamation-triangle me-2"></i>This action cannot be undone.</p>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" @click="showDeleteModal = false">Cancel</button>
            <button type="button" class="btn btn-danger" @click="deleteFact" :disabled="isSubmitting">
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
      facts: [],
      loading: false,
      error: null,
      isSubmitting: false,

      // Modal states
      showFactModal: false,
      showDeleteModal: false,
      isEditing: false,

      // Sorting
      sortField: 'title',
      sortDirection: 'asc',

      // Current fact being edited/deleted
      currentFact: {
        id: null,
        title: '',
        count: 0,
        icon: '',
        status: 'Active'
      }
    }
  },
  computed: {
    sortedFacts() {
      return [...this.facts].sort((a, b) => {
        let modifier = this.sortDirection === 'asc' ? 1 : -1
        if (a[this.sortField] < b[this.sortField]) return -1 * modifier
        if (a[this.sortField] > b[this.sortField]) return 1 * modifier
        return 0
      })
    }
  },
  methods: {
    async fetchFacts() {
      this.loading = true
      this.error = null

      try {
        const response = await axios.get('/api/facts')
        this.facts = response.data
      } catch (error) {
        console.error('Error fetching facts:', error)
        this.error = 'Failed to load facts. Please try again.'
        this.toast.error('Failed to load facts')
      } finally {
        this.loading = false
      }
    },

    openAddModal() {
      this.currentFact = {
        id: null,
        title: '',
        count: 0,
        icon: 'fas fa-chart-bar',
        status: 'Active'
      }
      this.isEditing = false
      this.showFactModal = true
    },

    openEditModal(fact) {
      this.currentFact = { ...fact }
      this.isEditing = true
      this.showFactModal = true
    },

    async submitFact() {
      this.isSubmitting = true

      try {
        if (this.isEditing) {
          await axios.put(`/api/facts/${this.currentFact.id}`, this.currentFact)
          this.toast.success('Fact updated successfully')
        } else {
          await axios.post('/api/facts', this.currentFact)
          this.toast.success('Fact added successfully')
        }

        this.closeModal()
        await this.fetchFacts()
      } catch (error) {
        console.error('Error saving fact:', error)
        this.toast.error(error.response?.data?.message || 'Failed to save fact')
      } finally {
        this.isSubmitting = false
      }
    },

    confirmDelete(fact) {
      this.currentFact = { ...fact }
      this.showDeleteModal = true
    },

    async deleteFact() {
      this.isSubmitting = true

      try {
        await axios.delete(`/api/facts/${this.currentFact.id}`)
        this.toast.success('Fact deleted successfully')
        this.showDeleteModal = false
        await this.fetchFacts()
      } catch (error) {
        console.error('Error deleting fact:', error)
        this.toast.error(error.response?.data?.message || 'Failed to delete fact')
      } finally {
        this.isSubmitting = false
      }
    },

    async toggleStatus(fact) {
      try {
        const newStatus = fact.status === 'Active' ? 'Inactive' : 'Active'
        await axios.patch(`/api/facts/${fact.id}`, { status: newStatus })
        this.toast.success(`Fact ${newStatus === 'Active' ? 'activated' : 'deactivated'}`)
        await this.fetchFacts()
      } catch (error) {
        console.error('Error toggling status:', error)
        this.toast.error('Failed to update status')
      }
    },

    closeModal() {
      this.showFactModal = false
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
    this.fetchFacts()
  }
}
</script>

<style scoped>
.cursor-pointer {
  cursor: pointer;
}

.fact-btn {
   transform: translateX(38rem);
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
}
</style>