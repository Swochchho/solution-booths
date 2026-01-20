<template>
    <div>
        <div v-if="loadingLocations" class="d-flex align-items-center justify-content-center h-100">
            <div class="text-center">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
            </div>
        </div>

        <template v-else>
            <!-- Location Selector -->
            <div class="location-selector mb-3" v-if="maps.length > 1">
                <div class="btn-group btn-group-justified w-100" role="group">
                    <button v-for="(map, index) in maps" :key="map.id" @click="activeLocation = index"
                        :class="['btn', activeLocation === index ? 'btn-primary' : 'btn-outline-primary']">
                        {{ map.name }}
                    </button>
                </div>
            </div>

            <!-- Map Container -->
            <div class="map-container rounded overflow-hidden shadow-sm" v-if="maps.length > 0">
                <iframe :src="currentMap.map_url" width="100%" height="400" style="border:0;" allowfullscreen
                    loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>

            <!-- Location Details -->
            <div class="location-details mt-3" v-if="maps.length > 0">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title d-flex align-items-center">
                            <i class="fas fa-map-marker-alt text-primary me-2"></i>
                            {{ currentMap.name }}
                        </h5>
                        <p class="card-text text-muted mb-2">
                            <i class="fas fa-map-pin me-2 text-primary"></i>
                            {{ currentMap.address }}
                        </p>
                        <p class="card-text">
                            <small class="text-muted">
                                <i class="fas fa-info-circle me-2 text-primary"></i>
                                {{ currentMap.description }}
                            </small>
                        </p>
                    </div>
                </div>
            </div>
        </template>
    </div>
</template>

<script>
import axios from 'axios';

export default {
    data() {
        return {
            loadingLocations: false,
            maps: [],
            activeLocation: 0
        };
    },
    computed: {
        currentMap() {
            return this.maps.length > 0 ? this.maps[this.activeLocation] : {};
        }
    },
    methods: {
        async fetchMapLocations() {
            this.loadingLocations = true;
            try {
                const response = await axios.get('/api/maps/public/locations');
                this.maps = response.data.data;
            } catch (error) {
                console.error('Error loading locations:', error);
                this.$emit('map-error', "Couldn't load our locations. Please refresh the page.");
            } finally {
                this.loadingLocations = false;
            }
        }
    },
    mounted() {
        this.fetchMapLocations();
    }
};
</script>

<style scoped>
.map-container {
    position: relative;
    height: 400px;
    border-radius: 8px;
    overflow: hidden;
    transition: all 0.3s ease;
}

.location-selector .btn {
    flex: 1;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    border-radius: 0;
}

.location-selector .btn-group .btn:first-child {
    border-top-left-radius: 50px !important;
    border-bottom-left-radius: 50px !important;
}

.location-selector .btn-group .btn:last-child {
    border-top-right-radius: 50px !important;
    border-bottom-right-radius: 50px !important;
}

.location-details .card {
    border-left: 3px solid var(--bs-primary);
    transition: transform 0.3s ease;
}

.location-details .card:hover {
    transform: translateY(-3px);
}

@media (max-width: 768px) {
    .location-selector .btn-group {
        flex-direction: column;
    }

    .location-selector .btn-group .btn {
        border-radius: 50px !important;
        margin-bottom: 5px;
    }

    .map-container {
        height: auto;
        min-height: 300px;
    }
}
</style>