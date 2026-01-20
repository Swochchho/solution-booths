<template>
    <Nav />

    <!-- Contact Section -->
    <div class="container-fluid py-5">
        <div class="container py-5">
            <!-- Section Title -->
            <div class="section-title text-center position-relative pb-3 mb-5 mx-auto" style="max-width: 600px;">
                <h5 class="fw-bold text-primary text-uppercase">Contact Us</h5>
                <h1 class="mb-0">Let's Start A Conversation</h1>
                <p class="text-muted mt-3">Have a question or want to work together? We'd love to hear from you.</p>
            </div>

            <!-- Contact Info Cards -->
            <div class="row g-4 mb-5">
                <div class="col-lg-4" v-for="(item, index) in contactInfo" :key="index">
                    <div class="contact-info-card h-100 p-4 rounded shadow-sm border-0">
                        <div class="d-flex align-items-center">
                            <div class="contact-icon bg-primary d-flex align-items-center justify-content-center rounded-circle me-3"
                                style="width: 60px; height: 60px;">
                                <i :class="item.icon + ' text-white fa-lg'"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h5 class="mb-2 fw-bold">{{ item.title }}</h5>
                                <p class="text-muted mb-1">{{ item.subtitle }}</p>
                                <h6 class="text-primary mb-0 fw-semibold">{{ item.value }}</h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Form and Map -->
            <div class="row g-5">
                <!-- Contact Form -->
                <div class="col-lg-6">
                    <ContactForm />
                </div>

                <!-- Map Section -->
                <div class="col-lg-6">
                    <Locations />
                </div>
            </div>

            <!-- Business Hours -->
            <div class="row g-4 mt-5">
                <div class="col-lg-8 mx-auto text-center">
                    <div class="bg-light p-4 rounded">
                        <h5 class="mb-3">Business Hours</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <p class="mb-1"><strong>Monday - Friday:</strong></p>
                                <p class="text-muted">9:00 AM - 6:00 PM</p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-1"><strong>Saturday - Sunday:</strong></p>
                                <p class="text-muted">10:00 AM - 4:00 PM</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <Foot />
</template>

<script>
import axios from 'axios';
import Foot from './Foot.vue';
import Nav from './Nav.vue';
import ContactForm from './contact/ContactForm.vue';
import Locations from './contact/Locations.vue';

export default {
    components: { Nav, Foot, ContactForm, Locations },
    data() {
        return {
            // Contact info
            contactInfo: [
                {
                    icon: 'fas fa-phone-alt',
                    title: 'Call Us',
                    subtitle: 'Call to ask any question',
                    value: 'Loading...'
                },
                {
                    icon: 'fas fa-envelope',
                    title: 'Email Us',
                    subtitle: 'Email to get free quote',
                    value: 'Loading...'
                },
                {
                    icon: 'fas fa-map-marker-alt',
                    title: 'Visit Us',
                    subtitle: 'Visit our office',
                    value: 'Loading...'
                }
            ]
        };
    },
    methods: {
        async fetchContactInfo() {
            try {
                const response = await axios.get('/api/contact-info');
                if (response.data) {
                    this.contactInfo[0].value = response.data.phone || 'Not available';
                    this.contactInfo[1].value = response.data.email || 'Not available';
                    this.contactInfo[2].value = response.data.address || 'Not available';
                }
            } catch (error) {
                console.error('Error loading contact info:', error);
            }
        }
    },
    mounted() {
        this.fetchContactInfo();
    }
};
</script>

<style scoped>
.contact-info-card {
    transition: transform 0.3s;
}

.contact-info-card:hover {
    transform: translateY(-5px);
}

.contact-icon {
    transition: all 0.3s ease;
}

.contact-info-card:hover .contact-icon {
    transform: scale(1.1);
}
</style>