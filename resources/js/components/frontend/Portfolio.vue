<template>
  <div class="d-flex flex-column min-vh-100">
    <Nav />
    <PortfolioSection />
    <Foot />
  </div>
</template>

<script>
import Nav from "./Nav.vue";
import Foot from "./Foot.vue";
import PortfolioSection from "./PortfolioSection.vue";

export default {
  components: { Nav, Foot, PortfolioSection },
};
</script>

<style scoped>
.category-tab {
  border-radius: 8px;
  transition: all 0.3s ease;
  border: 2px solid #dee2e6;
  min-width: 200px;
  text-align: center;
}

.category-tab:hover {
  transform: translateY(-3px);
  box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
}

.category-tab.active {
  background-color: var(--bs-primary);
  color: white;
  border-color: var(--bs-primary);
}

.badge {
  font-size: 0.75rem;
  font-weight: 500;
}
</style>