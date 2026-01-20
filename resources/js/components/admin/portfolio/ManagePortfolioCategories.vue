<template>
    <div class="container-fluid mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2>Manage Portfolio Categories</h2>
                <p class="text-muted">Organize your portfolio into categories</p>
            </div>
            <div>
                <router-link to="/portfolio/manage" class="btn btn-outline-primary me-2">
                    Manage Projects
                </router-link>
                <button @click="openAddModal" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i> Add Category
                </button>
            </div>
        </div>

        <!-- Categories Table -->
        <div class="card shadow-sm">
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Slug</th>
                            <th>Order</th>
                            <th>Projects</th>
                            <th width="150px">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-if="loading">
                            <td colspan="5" class="text-center py-4">
                                <div class="spinner-border text-primary" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                            </td>
                        </tr>

                        <tr v-else-if="categories.length === 0">
                            <td colspan="5" class="text-center py-4 text-muted">
                                No categories found. Add your first category!
                            </td>
                        </tr>

                        <tr v-for="category in sortedCategories" :key="category.id">
                            <td>
                                <div class="d-flex align-items-center">
                                    <div v-if="category.icon" class="me-2">
                                        <i :class="category.icon"></i>
                                    </div>
                                    {{ category.name }}
                                </div>
                            </td>
                            <td>{{ category.slug }}</td>
                            <td>{{ category.order }}</td>
                            <td>{{ getProjectCount(category.id) }}</td>
                            <td>
                                <div class="d-flex">
                                    <button @click="editCategory(category)" class="btn btn-sm btn-outline-primary me-2">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button @click="confirmDelete(category.id)" class="btn btn-sm btn-outline-danger"
                                        :disabled="getProjectCount(category.id) > 0">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Category Form Modal -->
        <div v-if="showForm" class="modal-backdrop fade show" @click.self="closeModal"></div>
        <div v-if="showForm" class="modal fade show d-block" tabindex="-1" style="overflow-y: auto;">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content" @click.stop>
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title">{{ editingCategory ? 'Edit Category' : 'Add New Category' }}</h5>
                        <button @click="closeModal" class="btn-close btn-close-white"></button>
                    </div>
                    <div class="modal-body">
                        <form @submit.prevent="handleSubmit">
                            <div class="mb-3">
                                <label class="form-label">Name*</label>
                                <input v-model="form.name" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Slug*</label>
                                <input v-model="form.slug" class="form-control" required>
                                <small class="text-muted">URL-friendly identifier</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Icon Class (optional)</label>
                                <input v-model="form.icon" class="form-control" placeholder="fas fa-code">
                                <small class="text-muted">Font Awesome icon class</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea v-model="form.description" class="form-control" rows="3"></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Order</label>
                                <input v-model="form.order" type="number" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Image</label>
                                <input type="file" class="form-control" @change="handleImageUpload">
                                <small class="text-muted">Optional category image</small>
                                <div v-if="form.existing_image" class="mt-2">
                                    <img :src="`/storage/${form.existing_image}`" width="150" class="img-thumbnail">
                                </div>
                            </div>

                            <div class="modal-footer sticky-bottom bg-white pt-3 border-top">
                                <button type="button" @click="closeModal" class="btn btn-secondary">
                                    Cancel
                                </button>
                                <button type="submit" class="btn btn-primary" :disabled="saving">
                                    <span v-if="saving">
                                        <i class="fas fa-spinner fa-spin"></i> Saving...
                                    </span>
                                    <span v-else>
                                        <i class="fas fa-save"></i> Save Category
                                    </span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Delete Confirmation Modal -->
        <div v-if="showDeleteModal" class="modal-backdrop fade show" @click.self="showDeleteModal = false"></div>
        <div v-if="showDeleteModal" class="modal fade show d-block" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content" @click.stop>
                    <div class="modal-header">
                        <h5 class="modal-title">Confirm Delete</h5>
                        <button @click="showDeleteModal = false" class="btn-close"></button>
                    </div>
                    <div class="modal-body">
                        <p v-if="getProjectCount(deleteId) > 0">
                            This category contains projects and cannot be deleted. Please reassign or delete the
                            projects first.
                        </p>
                        <p v-else>
                            Are you sure you want to delete this category? This action cannot be undone.
                        </p>
                    </div>
                    <div class="modal-footer">
                        <button @click="showDeleteModal = false" class="btn btn-secondary">
                            Cancel
                        </button>
                        <button @click="deleteCategory" class="btn btn-danger"
                            :disabled="getProjectCount(deleteId) > 0">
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
            categories: [],
            projects: [],
            loading: true,
            showForm: false,
            showDeleteModal: false,
            saving: false,
            deleteId: null,
            editingCategory: null,
            form: {
                name: '',
                slug: '',
                icon: '',
                description: '',
                order: 0,
                image: null,
                existing_image: ''
            }
        }
    },
    computed: {
        sortedCategories() {
            return [...this.categories].sort((a, b) => a.order - b.order);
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
                const [categoriesRes, projectsRes] = await Promise.all([
                    axios.get('/api/portfolio-categories'),
                    axios.get('/api/portfolio')
                ]);

                this.categories = categoriesRes.data;
                this.projects = projectsRes.data.data || projectsRes.data;
            } catch (error) {
                console.error('Error fetching data:', error);
            } finally {
                this.loading = false;
            }
        },
        getProjectCount(categoryId) {
            return this.projects.filter(p => p.category_id === categoryId).length;
        },
        openAddModal() {
            this.editingCategory = null;
            this.resetForm();
            this.showForm = true;
            document.body.style.overflow = 'hidden';
        },
        editCategory(category) {
            this.editingCategory = category;
            this.form = {
                name: category.name,
                slug: category.slug,
                icon: category.icon || '',
                description: category.description || '',
                order: category.order || 0,
                image: null,
                existing_image: category.image || ''
            };
            this.showForm = true;
            document.body.style.overflow = 'hidden';
        },
        handleImageUpload(event) {
            if (event.target.files && event.target.files[0]) {
                this.form.image = event.target.files[0];
                this.form.existing_image = '';
            }
        },
        async handleSubmit() {
            try {
                this.saving = true;
                const formData = new FormData();

                // Append all form data
                formData.append('name', this.form.name);
                formData.append('slug', this.form.slug);
                formData.append('icon', this.form.icon || '');
                formData.append('description', this.form.description || '');
                formData.append('order', this.form.order || 0);

                // Handle image upload
                if (this.form.image) {
                    formData.append('image', this.form.image);
                }
                if (this.form.existing_image && !this.form.image) {
                    formData.append('existing_image', this.form.existing_image);
                }

                const url = this.editingCategory
                    ? `/api/portfolio-categories/${this.editingCategory.id}`
                    : '/api/portfolio-categories';

                const method = this.editingCategory ? 'put' : 'post';

                const response = await axios[method](url, formData, {
                    headers: {
                        'Content-Type': 'multipart/form-data'
                    }
                });

                this.showNotification(
                    this.editingCategory
                        ? 'Category updated successfully'
                        : 'Category added successfully'
                );

                this.closeModal();
                await this.fetchData();
            } catch (error) {
                console.error('Save error:', error.response?.data || error);
                this.showNotification(
                    error.response?.data?.message ||
                    error.response?.data?.error ||
                    error.message ||
                    'Failed to save category',
                    'error'
                );
            } finally {
                this.saving = false;
            }
        },
        confirmDelete(id) {
            this.deleteId = id;
            this.showDeleteModal = true;
            document.body.style.overflow = 'hidden';
        },
        async deleteCategory() {
            try {
                await axios.delete(`/api/portfolio-categories/${this.deleteId}`);
                this.showNotification('Category deleted successfully');
                await this.fetchData();
            } catch (error) {
                console.error('Delete error:', error.response?.data || error);
                let errorMessage = 'Failed to delete category';

                if (error.response?.data?.message) {
                    errorMessage = error.response.data.message;
                } else if (error.message) {
                    errorMessage = error.message;
                }

                this.showNotification(errorMessage, 'error');
            } finally {
                this.showDeleteModal = false;
                this.deleteId = null;
                document.body.style.overflow = '';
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
            document.body.style.overflow = '';
        },
        resetForm() {
            this.form = {
                name: '',
                slug: '',
                icon: '',
                description: '',
                order: 0,
                image: null,
                existing_image: ''
            };
            this.editingCategory = null;
        }
    }
}
</script>

<style scoped>
.badge {
    font-size: 0.85rem;
    font-weight: 500;
    padding: 0.5em 0.75em;
}

.modal {
    overflow-y: auto;
}

.modal-dialog {
    max-height: calc(100vh - 2rem);
}

.modal-content {
    max-height: calc(100vh - 2rem);
    display: flex;
    flex-direction: column;
}

.modal-body {
    overflow-y: auto;
    flex: 1;
}

.modal-footer.sticky-bottom {
    position: sticky;
    bottom: 0;
    z-index: 1050;
    background-color: white;
}

.img-thumbnail {
    max-height: 150px;
    object-fit: contain;
}

.table th,
.table td {
    vertical-align: middle;
}
</style>