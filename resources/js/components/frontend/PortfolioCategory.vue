<template>
  <div class="d-flex flex-column min-vh-100">
    <Nav />
    <div class="container-fluid py-5 mt-5">
      <div class="container py-5">
        <!-- Back Button -->
        <div class="mb-5">
          <router-link to="/portfolio" class="btn btn-outline-primary">
            <i class="fas fa-arrow-left me-2"></i> Back to All Categories
          </router-link>
        </div>

        <!-- Category Header -->
        <div class="text-center mb-5">
          <h1 class="fw-bold mb-3">{{ category.name }}</h1>
          <p class="lead text-muted" v-if="category.description">{{ category.description }}</p>
        </div>

        <!-- Projects Grid -->
        <div class="row g-4">
          <div 
            v-for="project in filteredProjects" 
            :key="project.id"
            class="col-lg-4 col-md-6"
          >
            <ProjectCard :project="project" :categories="categories" />
          </div>

          <!-- Empty State -->
          <div v-if="filteredProjects.length === 0" class="col-12 text-center py-5">
            <div class="empty-state-icon mb-4">
              <i class="fas fa-folder-open fa-4x text-muted"></i>
            </div>
            <h4 class="fw-bold mb-3">No projects found</h4>
            <p class="text-muted mb-4">
              We don't have any projects in this category yet.
            </p>
          </div>
        </div>
      </div>
    </div>
    <Foot />
  </div>
</template>

<script>
import Nav from "./Nav.vue";
import Foot from "./Foot.vue";
import ProjectCard from "../ProjectCard.vue";
import axios from "axios";

export default {
  components: { Nav, Foot, ProjectCard },
  props: ['category'],
  data() {
    return {
      projects: [],
      categories: [],
      loading: true
    };
  },
  computed: {
    category() {
      return this.categories.find(c => c.slug === this.$route.params.category) || {};
    },
    filteredProjects() {
      if (!this.category.id) return [];
      return this.projects.filter(p => p.category_id === this.category.id);
    }
  },
  methods: {
    async fetchData() {
      try {
        const [projectsRes, categoriesRes] = await Promise.all([
          axios.get('api/portfolio'),
          axios.get('api/portfolio-categories')
        ]);
        
        this.projects = projectsRes.data.data || projectsRes.data;
        this.categories = categoriesRes.data;
      } catch (error) {
        console.error('Error fetching data:', error);
      } finally {
        this.loading = false;
      }
    }
  },
  async created() {
    await this.fetchData();
  }
};
</script>

<style scoped>
.empty-state-icon {
  opacity: 0.3;
}
</style>