<template>
  <div>
    <Nav />
    <div class="container-fluid py-5">
      <div class="container py-5">
        <!-- Breadcrumb Navigation -->
        <nav aria-label="breadcrumb" class="mb-5">
          <ol class="breadcrumb">
            <li class="breadcrumb-item">
              <router-link to="/portfolio">Portfolio</router-link>
            </li>
            <li class="breadcrumb-item">
              <router-link :to="`/portfolio/${category.slug}`">{{ category.name }}</router-link>
            </li>
            <li class="breadcrumb-item active" aria-current="page">{{ project.title }}</li>
          </ol>
        </nav>

        <!-- Project Details -->
        <div class="row g-5">
          <div class="col-lg-8">
            <div class="mb-5">
              <h1 class="fw-bold mb-4">{{ project.title }}</h1>
              <div class="d-flex flex-wrap gap-2 mb-4">
                <span class="badge bg-primary" v-for="tech in projectTechnologies" :key="tech">
                  {{ tech }}
                </span>
              </div>
              <div v-html="project.long_description" class="project-description"></div>
            </div>

            <div v-if="project.link" class="mt-5">
              <a :href="project.link" target="_blank" class="btn btn-primary px-4 py-2">
                <i class="fas fa-external-link-alt me-2"></i> Visit Live Project
              </a>
            </div>
          </div>

          <div class="col-lg-4">
            <div class="card shadow-sm border-0">
              <img :src="`/storage/${project.image}`" class="card-img-top" :alt="project.title">
              <div class="card-body">
                <h5 class="card-title fw-bold">Project Details</h5>
                <ul class="list-group list-group-flush">
                  <li class="list-group-item d-flex justify-content-between">
                    <span>Category:</span>
                    <span class="fw-bold">{{ category.name }}</span>
                  </li>
                  <li class="list-group-item d-flex justify-content-between">
                    <span>Date:</span>
                    <span class="fw-bold">{{ formatDate(project.created_at) }}</span>
                  </li>
                  <li v-if="project.client" class="list-group-item d-flex justify-content-between">
                    <span>Client:</span>
                    <span class="fw-bold">{{ project.client }}</span>
                  </li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <Footer />
  </div>
</template>

<script>
import Nav from "./Nav.vue";
import Foot from "./Foot.vue";
import axios from "axios";

export default {
  components: { Nav, Foot },
  props: ['category', 'id'],
  data() {
    return {
      project: {},
      categories: [],
      loading: true
    };
  },
  computed: {
    category() {
      return this.categories.find(c => c.slug === this.$route.params.category) || {};
    },
    projectTechnologies() {
      return this.project.technologies 
        ? this.project.technologies.split(',').map(t => t.trim())
        : [];
    }
  },
  methods: {
    async fetchData() {
      try {
        const [projectRes, categoriesRes] = await Promise.all([
          axios.get(`api/portfolio/${this.$route.params.id}`),
          axios.get('api/portfolio-categories')
        ]);
        
        this.project = projectRes.data.data || projectRes.data;
        this.categories = categoriesRes.data;
      } catch (error) {
        console.error('Error fetching data:', error);
        this.$router.push('/portfolio');
      } finally {
        this.loading = false;
      }
    },
    formatDate(dateString) {
      const options = { year: 'numeric', month: 'long', day: 'numeric' };
      return new Date(dateString).toLocaleDateString(undefined, options);
    }
  },
  async created() {
    await this.fetchData();
  }
};
</script>

<style scoped>
.project-description {
  line-height: 1.8;
}

.project-description >>> img {
  max-width: 100%;
  height: auto;
  border-radius: 8px;
  margin: 1rem 0;
}

.breadcrumb {
  background-color: transparent;
  padding: 0;
}

.badge {
  font-size: 0.85rem;
  font-weight: 500;
  padding: 0.5em 0.8em;
}
</style>