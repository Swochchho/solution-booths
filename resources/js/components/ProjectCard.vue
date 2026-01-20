<template>
  <div class="card h-100 border-0 shadow-sm portfolio-card">
    <div class="image-wrapper">
      <img :src="`/storage/${project.image}`" class="card-img-top" :alt="project.title">
    </div>
    <div class="card-body">
      <h5 class="card-title fw-bold">{{ project.title }}</h5>
      <p class="card-text text-muted">{{ project.short_description }}</p>
      <div class="d-flex flex-wrap gap-2 mb-3">
        <span class="badge bg-secondary" v-for="tech in projectTechnologies" :key="tech">
          {{ tech }}
        </span>
      </div>
      <router-link 
        :to="`/portfolio/${categorySlug}/project/${project.id}`" 
        class="btn btn-outline-primary stretched-link"
      >
        View Details
      </router-link>
    </div>
  </div>
</template>

<script>
export default {
  props: {
    project: {
      type: Object,
      required: true
    },
    categories: {
      type: Array,
      default: () => []
    }
  },
  computed: {
    projectTechnologies() {
      return this.project.technologies 
        ? this.project.technologies.split(',').map(t => t.trim())
        : [];
    },
    categorySlug() {
      const category = this.categories.find(c => c.id === this.project.category_id);
      return category ? category.slug : 'all';
    }
  }
};
</script>

<style scoped>
.portfolio-card {
  transition: all 0.3s ease;
  border-radius: 8px;
  overflow: hidden;
}

.portfolio-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
}

.image-wrapper {
  height: 200px;
  overflow: hidden;
}

.image-wrapper img {
  object-fit: cover;
  width: 100%;
  height: 100%;
  transition: transform 0.5s ease;
}

.portfolio-card:hover .image-wrapper img {
  transform: scale(1.05);
}

.card-body {
  padding: 1.5rem;
}

.badge {
  font-size: 0.75rem;
  font-weight: 500;
}
</style>