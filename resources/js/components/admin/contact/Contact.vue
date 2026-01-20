<template>
  <div class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">
      <Header />
      <Menu />

      <div class="content-wrapper">
        <div class="content-header">
          <div class="container-fluid">
            <div class="row mb-2">
              <div class="col-sm-6">
                <h1 class="m-0">Contact Messages</h1>
              </div>
              <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                  <li class="breadcrumb-item"><a href="#">Home</a></li>
                  <li class="breadcrumb-item active">Messages</li>
                </ol>
              </div>
            </div>
          </div>
        </div>

        <section class="content">
          <div class="container-fluid">
            <div class="card card-primary card-outline">
              <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                  <h3 class="m-0">Messages</h3>
                  <div class="input-group" style="width: 300px;">
                    <input 
                      type="text" 
                      class="form-control" 
                      placeholder="Search messages..." 
                      v-model="searchQuery"
                      @input="filterMessages"
                    >
                    <div class="input-group-append">
                      <span class="input-group-text">
                        <i class="fas fa-search"></i>
                      </span>
                    </div>
                  </div>
                </div>
              </div>

              <div class="card-body" >
                <div v-if="isLoading" class="text-center py-5">
                  <i class="fas fa-spinner fa-spin fa-3x"></i>
                  <p class="mt-3">Loading messages...</p>
                </div>

                <div v-else>
                  <div v-if="filteredMessages.length === 0" class="text-center py-5">
                    <i class="far fa-envelope-open fa-3x text-muted"></i>
                    <p class="mt-3">No messages found</p>
                  </div>

                  <div v-else class="table-responsive" style="overflow: hidden;">
                    <table class="table table-bordered table-hover">
                      <thead class="thead-light">
                        <tr>
                          <th @click="sortBy('name')" style="cursor: pointer;">
                            Name
                            <i class="fas fa-sort float-right" 
                              :class="{
                                'fa-sort-up': sortColumn === 'name' && sortDirection === 'asc',
                                'fa-sort-down': sortColumn === 'name' && sortDirection === 'desc'
                              }">
                            </i>
                          </th>
                          <th>Email</th>
                          <th>Subject</th>
                          <th>Message</th>
                          <th @click="sortBy('created_at')" style="cursor: pointer;">
                            Date
                            <i class="fas fa-sort float-right" 
                              :class="{
                                'fa-sort-up': sortColumn === 'created_at' && sortDirection === 'asc',
                                'fa-sort-down': sortColumn === 'created_at' && sortDirection === 'desc'
                              }">
                            </i>
                          </th>
                          <th>Actions</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr v-for="(message, index) in paginatedMessages" :key="message.id">
                          <td>{{ message.name }}</td>
                          <td><a :href="`mailto:${message.email}`">{{ message.email }}</a></td>
                          <td>{{ message.sub }}</td>
                          <td class="message-cell">
                            <div class="message-preview" @click="viewMessage(message)">
                              {{ truncateMessage(message.msg) }}
                            </div>
                          </td>
                          <td>{{ formatDate(message.created_at) }}</td>
                          <td>
                            <button class="btn btn-sm btn-info mr-2" @click="viewMessage(message)">
                              <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn btn-sm btn-danger" @click="confirmDelete(message.id)">
                              <i class="fas fa-trash"></i>
                            </button>
                          </td>
                        </tr>
                      </tbody>
                    </table>

                    <div class="row mt-3">
                      <div class="col-md-6">
                        <div class="dataTables_info">
                          Showing {{ pagination.from }} to {{ pagination.to }} of {{ filteredMessages.length }} messages
                        </div>
                      </div>
                      <div class="col-md-6">
                        <nav class="float-right">
                          <ul class="pagination">
                            <li class="page-item" :class="{disabled: pagination.currentPage === 1}">
                              <a class="page-link" href="#" @click.prevent="prevPage">Previous</a>
                            </li>
                            <li class="page-item" v-for="page in pages" :key="page" 
                                :class="{active: page === pagination.currentPage}">
                              <a class="page-link" href="#" @click.prevent="changePage(page)">{{ page }}</a>
                            </li>
                            <li class="page-item" :class="{disabled: pagination.currentPage === pagination.totalPages}">
                              <a class="page-link" href="#" @click.prevent="nextPage">Next</a>
                            </li>
                          </ul>
                        </nav>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>
      </div>

      <Footer />

      <!-- Message View Modal -->
      <div v-if="showMessageModal" class="modal-backdrop fade show"></div>
      <div class="modal fade" :class="{show: showMessageModal}" 
           :style="{display: showMessageModal ? 'block' : 'none'}" 
           tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">Message Details</h5>
              <button type="button" class="close" @click="closeMessageModal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <div v-if="selectedMessage" class="message-details">
                <div class="row mb-3">
                  <div class="col-md-6">
                    <p><strong>Name:</strong> {{ selectedMessage.name }}</p>
                  </div>
                  <div class="col-md-6">
                    <p><strong>Email:</strong> <a :href="`mailto:${selectedMessage.email}`">{{ selectedMessage.email }}</a></p>
                  </div>
                </div>
                <div class="row mb-3">
                  <div class="col-md-12">
                    <p><strong>Subject:</strong> {{ selectedMessage.sub }}</p>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-12">
                    <p><strong>Message:</strong></p>
                    <div class="message-content p-3 bg-light rounded">
                      {{ selectedMessage.msg }}
                    </div>
                  </div>
                </div>
                <div class="row mt-3">
                  <div class="col-md-6">
                    <p><strong>Received:</strong> {{ formatDateTime(selectedMessage.created_at) }}</p>
                  </div>
                </div>
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" @click="closeMessageModal">Close</button>
            </div>
          </div>
        </div>
      </div>

      <!-- Delete Confirmation Modal -->
      <div v-if="showDeleteModal" class="modal-backdrop fade show"></div>
      <div class="modal fade" :class="{show: showDeleteModal}" 
           :style="{display: showDeleteModal ? 'block' : 'none'}" 
           tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">Confirm Deletion</h5>
              <button type="button" class="close" @click="closeDeleteModal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <p>Are you sure you want to delete this message? This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" @click="closeDeleteModal">Cancel</button>
              <button type="button" class="btn btn-danger" @click="deleteMessage">Delete</button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import Header from "../Header.vue";
import Menu from "../Menu.vue";
import Footer from "../Footer.vue";

export default {
  components: { Header, Menu, Footer },
  name: "ContactMessages",

  data() {
    return {
      messages: [],
      filteredMessages: [],
      isLoading: true,
      message: "",
      error: "",
      searchQuery: "",
      sortColumn: 'created_at',
      sortDirection: 'desc',
      
      // Modal controls
      showMessageModal: false,
      showDeleteModal: false,
      selectedMessage: null,
      messageToDelete: null,
      
      // Pagination
      pagination: {
        currentPage: 1,
        perPage: 10,
        totalPages: 0,
        from: 0,
        to: 0
      }
    };
  },

  computed: {
    pages() {
      const pages = [];
      const maxVisiblePages = 5;
      let startPage = Math.max(1, this.pagination.currentPage - Math.floor(maxVisiblePages / 2));
      let endPage = startPage + maxVisiblePages - 1;
      
      if (endPage > this.pagination.totalPages) {
        endPage = this.pagination.totalPages;
        startPage = Math.max(1, endPage - maxVisiblePages + 1);
      }
      
      for (let i = startPage; i <= endPage; i++) {
        pages.push(i);
      }
      return pages;
    },
    
    paginatedMessages() {
      const start = (this.pagination.currentPage - 1) * this.pagination.perPage;
      const end = start + this.pagination.perPage;
      return this.filteredMessages.slice(start, end);
    }
  },

  methods: {
    async getMessages() {
      this.isLoading = true;
      try {
        const response = await axios.get("api/contact");
        this.messages = response.data.data;
        this.filterMessages();
        this.updatePagination();
      } catch (error) {
        console.error("Error fetching messages:", error);
        this.error = "Failed to load messages. Please try again.";
        this.$toast.error("Failed to load messages");
      } finally {
        this.isLoading = false;
      }
    },

    filterMessages() {
      if (this.searchQuery) {
        const query = this.searchQuery.toLowerCase();
        this.filteredMessages = this.messages.filter(message => 
          message.name.toLowerCase().includes(query) ||
          message.email.toLowerCase().includes(query) ||
          message.sub.toLowerCase().includes(query) ||
          message.msg.toLowerCase().includes(query)
        );
      } else {
        this.filteredMessages = [...this.messages];
      }
      
      this.sortMessages();
      this.updatePagination();
      this.pagination.currentPage = 1;
    },

    sortMessages() {
      this.filteredMessages.sort((a, b) => {
        let valA = a[this.sortColumn];
        let valB = b[this.sortColumn];
        
        if (this.sortColumn === 'created_at') {
          valA = new Date(valA);
          valB = new Date(valB);
        } else {
          valA = valA?.toString().toLowerCase() || '';
          valB = valB?.toString().toLowerCase() || '';
        }
        
        if (valA < valB) return this.sortDirection === 'asc' ? -1 : 1;
        if (valA > valB) return this.sortDirection === 'asc' ? 1 : -1;
        return 0;
      });
    },

    sortBy(column) {
      if (this.sortColumn === column) {
        this.sortDirection = this.sortDirection === 'asc' ? 'desc' : 'asc';
      } else {
        this.sortColumn = column;
        this.sortDirection = 'asc';
      }
      this.sortMessages();
    },

    updatePagination() {
      this.pagination.totalPages = Math.ceil(this.filteredMessages.length / this.pagination.perPage);
      this.pagination.from = (this.pagination.currentPage - 1) * this.pagination.perPage + 1;
      this.pagination.to = Math.min(
        this.pagination.currentPage * this.pagination.perPage,
        this.filteredMessages.length
      );
    },

    changePage(page) {
      if (page >= 1 && page <= this.pagination.totalPages) {
        this.pagination.currentPage = page;
        window.scrollTo({ top: 0, behavior: 'smooth' });
      }
    },

    prevPage() {
      this.changePage(this.pagination.currentPage - 1);
    },

    nextPage() {
      this.changePage(this.pagination.currentPage + 1);
    },

    viewMessage(message) {
      this.selectedMessage = message;
      this.showMessageModal = true;
      document.body.classList.add('modal-open');
    },

    closeMessageModal() {
      this.showMessageModal = false;
      document.body.classList.remove('modal-open');
    },

    confirmDelete(id) {
      this.messageToDelete = id;
      this.showDeleteModal = true;
      document.body.classList.add('modal-open');
    },

    closeDeleteModal() {
      this.showDeleteModal = false;
      document.body.classList.remove('modal-open');
    },

    async deleteMessage() {
      try {
        await axios.delete(`api/contact/${this.messageToDelete}`);
        this.$toast.success("Message deleted successfully");
        await this.getMessages();
        this.closeDeleteModal();
      } catch (error) {
        console.error("Error deleting message:", error);
        this.$toast.error("Failed to delete message");
      }
    },

    formatDate(dateString) {
      const options = { year: 'numeric', month: 'short', day: 'numeric' };
      return new Date(dateString).toLocaleDateString(undefined, options);
    },

    formatDateTime(dateString) {
      const options = { 
        year: 'numeric', 
        month: 'short', 
        day: 'numeric',
        hour: '2-digit', 
        minute: '2-digit'
      };
      return new Date(dateString).toLocaleDateString(undefined, options);
    },

    truncateMessage(message, length = 50) {
      if (!message) return '';
      if (message.length <= length) return message;
      return message.substring(0, length) + '...';
    }
  },

  mounted() {
    this.getMessages();
  }
};
</script>

<style scoped>
.message-cell {
  max-width: 100%;
}

.message-preview {
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
  cursor: pointer;
  
}

.message-content {
  white-space: pre-wrap;
}

.modal-backdrop {
  position: fixed;
  top: 0;
  left: 0;
  z-index: 1040;
  width: 100vw;
  height: 100vh;
  background-color: rgba(0, 0, 0, 0.5);
}

.modal {
  position: fixed;
  top: 0;
  left: 0;
  z-index: 1050;
  width: 100%;
  height: 100%;
  overflow: hidden;
  outline: 0;
}

.modal.show {
  background-color: rgba(0, 0, 0, 0.3);
}

.table th {
  position: relative;
}

.table th i.fa-sort {
  opacity: 0.3;
  transition: opacity 0.2s;
}

.table th:hover i.fa-sort {
  opacity: 0.7;
}

.table th i.fa-sort-up, 
.table th i.fa-sort-down {
  opacity: 1;
}

.dataTables_info {
  padding-top: 0.75em;
}

.btn-sm {
  padding: 0.25rem 0.5rem;
  font-size: 0.875rem;
}

.modal-body .message-details p {
  margin-bottom: 0.5rem;
}

.modal-open {
  overflow: hidden;
  padding-right: 0 !important;
}
</style>