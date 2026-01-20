<template>
  <div class="container-fluid py-5">
    <div class="container py-5">
      <!-- Section Header -->
      <div class="section-title text-center position-relative pb-3 mb-5 mx-auto" style="max-width: 600px;">
        <h5 class="fw-bold text-primary text-uppercase">Our Portfolio</h5>
        <h1 class="mb-0">Browse Our Amazing Work</h1>
      </div>

      <!-- Featured Projects Carousel -->
      <div v-if="featuredProjects.length > 0" class="featured-section mb-5 pb-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
          <h2 class="fw-bold mb-0">Featured Projects</h2>
          <div class="carousel-nav-buttons d-none d-md-flex gap-2">
            <button class="btn btn-outline-primary rounded-circle featured-prev">
              <i class="fas fa-chevron-left"></i>
            </button>
            <button class="btn btn-outline-primary rounded-circle featured-next">
              <i class="fas fa-chevron-right"></i>
            </button>
          </div>
        </div>
        
        <div class="owl-carousel featured-carousel wow fadeInUp" data-wow-delay="0.1s">
          <div v-for="project in featuredProjects" :key="project.id" class="p-2">
            <ProjectCard :project="project" :categories="categories" />
          </div>
        </div>
      </div>

      <!-- Projects by Categories -->
      <div v-for="category in activeCategories" :key="category.id" class="category-section mb-5 py-4">
        <div class="category-header d-flex align-items-center gap-3 mb-4 pb-2 border-bottom">
          <div class="category-icon bg-primary text-white rounded p-2" v-if="category.icon">
            <i :class="category.icon"></i>
          </div>
          <h3 class="fw-bold mb-0">{{ category.name }}</h3>
          <span class="badge bg-primary rounded-pill">
            {{ getProjectCount(category.id) }} Projects
          </span>
        </div>

        <div class="row g-4">
          <div 
            v-for="project in getProjectsByCategory(category.id)" 
            :key="project.id"
            class="col-lg-4 col-md-6 wow zoomIn"
            data-wow-delay="0.1s"
          >
            <ProjectCard :project="project" :categories="categories" />
          </div>
        </div>
      </div>

      <!-- Loading State -->
      <div v-if="loading" class="text-center py-5">
        <div class="spinner-border text-primary" role="status">
          <span class="visually-hidden">Loading...</span>
        </div>
      </div>

      <!-- Empty State -->
      <div v-if="!loading && projects.length === 0" class="text-center py-5">
        <i class="fas fa-folder-open fa-3x text-muted mb-3"></i>
        <h3>No projects found</h3>
        <p class="text-muted">Stay tuned! We're working on some exciting projects.</p>
      </div>
    </div>
  </div>
</template>

<script>
import ProjectCard from "../ProjectCard.vue";
import axios from "axios";

export default {
  name: 'PortfolioSection',
  components: { ProjectCard },
  data() {
    return {
      projects: [],
      categories: [],
      loading: true,
      carouselInitialized: false
    };
  },
  computed: {
    activeCategories() {
      return this.categories
        .filter(category => this.getProjectCount(category.id) > 0)
        .sort((a, b) => a.order - b.order);
    },
    featuredProjects() {
      return this.projects.filter(p => p.is_featured);
    }
  },
  methods: {
    async fetchData() {
      try {
        const [projectsRes, categoriesRes] = await Promise.all([
          axios.get('api/portfolio'),
          axios.get('api/portfolio-categories')
        ]);
        
        this.projects = (projectsRes.data.data || projectsRes.data).filter(p => p.is_active);
        this.categories = categoriesRes.data;
      } catch (error) {
        console.error('Error fetching data:', error);
      } finally {
        this.loading = false;
        this.$nextTick(() => {
            this.initializeCarousel();
        });
      }
    },
    getProjectCount(categoryId) {
      return this.projects.filter(p => p.category_id === categoryId).length;
    },
    getProjectsByCategory(categoryId) {
      return this.projects.filter(p => p.category_id === categoryId && !p.is_featured);
    },
    initializeCarousel() {
      if (this.featuredProjects.length > 0 && !this.carouselInitialized) {
        const owl = $(".featured-carousel").owlCarousel({
          loop: this.featuredProjects.length > 3,
          margin: 20,
          nav: false,
          dots: true,
          autoplay: true,
          autoplayTimeout: 4000,
          responsive: {
            0: { items: 1 },
            768: { items: 2 },
            1200: { items: 3 }
          }
        });

        $('.featured-next').click(() => owl.trigger('next.owl.carousel'));
        $('.featured-prev').click(() => owl.trigger('prev.owl.carousel'));
        
        this.carouselInitialized = true;
      }
    }
  },
  async created() {
    await this.fetchData();
  },
  updated() {
      if (!this.carouselInitialized) {
          this.initializeCarousel();
      }
  }
};
</script>

<style scoped>
.category-header {
  border-width: 2px !important;
}

.category-icon {
  width: 40px;
  height: 40px;
  display: flex;
  align-items: center;
  justify-content: center;
}

.carousel-nav-buttons .btn {
  width: 40px;
  height: 40px;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: all 0.3s ease;
}

.carousel-nav-buttons .btn:hover {
  background-color: var(--bs-primary);
  color: white;
  transform: translateY(-2px);
}

.category-section:last-child {
  margin-bottom: 0 !important;
}

.owl-carousel >>> .owl-dots {
  text-align: center;
  margin-top: 20px;
}

.owl-carousel >>> .owl-dot {
  width: 10px;
  height: 10px;
  background: #dee2e6 !important;
  display: inline-block;
  margin: 0 5px;
  border-radius: 50%;
  transition: all 0.3s ease;
}

.owl-carousel >>> .owl-dot.active {
  background: var(--bs-primary) !important;
  width: 25px;
  border-radius: 10px;
}
</style>
