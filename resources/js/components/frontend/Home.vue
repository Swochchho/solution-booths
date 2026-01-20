<template>
    <div class="main d-flex flex-column min-vh-100">
        <Nav />
    <div class="flex-grow-1">
        <!-- Enhanced Hero/Slider Section -->
        <div class="hero-slider-container">
            <div id="header-carousel" class="carousel slide carousel-fade" data-bs-ride="carousel"
                data-bs-interval="5000">
                <div class="carousel-inner">
                    <div v-for="(slide, index) in slider" :key="slide.id"
                        :class="['carousel-item', index === 0 ? 'active' : '']">
                        <!-- Background Image with Parallax Effect -->
                        <div class="hero-bg" :style="`background-image: url('/uploads/${slide.photo}')`">
                            <div class="hero-overlay"></div>
                        </div>

                        <!-- Content -->
                        <div class="carousel-caption">
                            <div class="container">
                                <div class="row justify-content-center">
                                    <div class="col-lg-10">
                                        <div class="hero-content">
                                            <!-- Animated Badge -->
                                            <div
                                                class="hero-badge animate__animated animate__fadeInUp animate__delay-1s">
                                                <span class="badge-text">{{ slide.title }}</span>
                                            </div>

                                            <!-- Main Heading with Gradient -->
                                            <h1
                                                class="hero-title animate__animated animate__fadeInUp animate__delay-2s">
                                                {{ slide.details }}
                                            </h1>

                                            <!-- CTA Button with Hover Effects -->
                                            <div
                                                class="hero-actions animate__animated animate__fadeInUp animate__delay-3s">
                                                <router-link to="/contact" class="btn-hero btn-primary">
                                                    <span>Contact Us</span>
                                                    <i class="fas fa-arrow-right"></i>
                                                </router-link>
                                                <router-link to="/portfolio" class="btn-hero btn-secondary">
                                                    <span>Our Services</span>
                                                    <i class="fas fa-play"></i>
                                                </router-link>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Custom Navigation Arrows -->
                <button class="carousel-control-prev custom-nav-btn" type="button" data-bs-target="#header-carousel"
                    data-bs-slide="prev">
                    <div class="nav-btn-inner">
                        <i class="fas fa-chevron-left"></i>
                    </div>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next custom-nav-btn" type="button" data-bs-target="#header-carousel"
                    data-bs-slide="next">
                    <div class="nav-btn-inner">
                        <i class="fas fa-chevron-right"></i>
                    </div>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>
        <!-- End Enhanced Hero/Slider Section -->

        <PortfolioSection />
        
        <Test />

        <!-- Facts Section -->
        <section class="facts py-5" style="margin-top: 50px;">
            <div class="container">
                <div class="row g-5 justify-content-center">
                    <div v-for="fact in facts" :key="fact.id" class="col-lg-4 col-md-6 wow zoomIn"
                        :data-wow-delay="fact.delay">
                        <div :class="['d-flex align-items-center shadow-sm h-100', fact.bgColor]">
                            <div :class="['d-flex align-items-center bg-primary justify-content-center flex-shrink-0 h-100', fact.iconBgColor]"
                                style="width: 150px; height: 120px;">
                                <i :class="fact.icon" style="font-size: 3rem; color: #fff;"></i>
                            </div>
                            <div class="ms-6 p-3 ml-4">
                                <h3 :class="fact.bgColor === 'bg-primary' ? 'text-white' : 'text-primary'">
                                    {{ fact.title }}
                                </h3>
                                <h2 class="mb-0 text-primary s ml-5">
                                    {{ fact.count.toString().padStart(2, '0') }}
                                </h2>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Fact Section ends -->

        <!-- Features -->
        <div class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s">
            <div class="container py-5">
                <div class="section-title text-center position-relative pb-3 mb-5 mx-auto" style="max-width: 600px;">
                    <h5 class="fw-bold text-primary text-uppercase">Why Choose Us</h5>
                    <h1 class="mb-0">We Are Here to Grow Your Business Exponentially</h1>
                </div>
                <div class="row g-5">
                    <div class="col-lg-4">
                        <div class="row g-5">
                            <div class="col-12 wow zoomIn" data-wow-delay="0.2s">
                                <div class="bg-primary rounded d-flex align-items-center justify-content-center mb-3"
                                    style="width: 60px; height: 60px;">
                                    <i class="fa fa-cubes text-white"></i>
                                </div>
                                <h4>Best In Industry</h4>
                                <p class="mb-0">We have the highest levels of technical expertise and accreditations to
                                    resolve your issues, but we also have a genuine passion for understanding your
                                    organisation</p>
                            </div>
                            <div class="col-12 wow zoomIn" data-wow-delay="0.6s">
                                <div class="bg-primary rounded d-flex align-items-center justify-content-center mb-3"
                                    style="width: 60px; height: 60px;">
                                    <i class="fa fa-award text-white"></i>
                                </div>
                                <h4>Award Winning</h4>
                                <p class="mb-0">We have the highest levels of technical expertise and accreditations to
                                    resolve your issues, but we also have a genuine passion for understanding your
                                    organisation</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4  wow zoomIn" data-wow-delay="0.9s" style="min-height: 350px;">
                        <div class="position-relative h-100">
                            <img class="position-absolute w-100 h-100 rounded wow zoomIn" data-wow-delay="0.1s"
                                src="frontend/img/feature.jpg" style="object-fit: cover;">
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="row g-5">
                            <div class="col-12 wow zoomIn" data-wow-delay="0.4s">
                                <div class="bg-primary rounded d-flex align-items-center justify-content-center mb-3"
                                    style="width: 60px; height: 60px;">
                                    <i class="fa fa-users-cog text-white"></i>
                                </div>
                                <h4>Professional Staff</h4>
                                <p class="mb-0">We have the highest levels of technical expertise and accreditations to
                                    resolve your issues, but we also have a genuine passion for understanding your
                                    organisation</p>
                            </div>
                            <div class="col-12 wow zoomIn" data-wow-delay="0.8s">
                                <div class="bg-primary rounded d-flex align-items-center justify-content-center mb-3"
                                    style="width: 60px; height: 60px;">
                                    <i class="fa fa-phone-alt text-white"></i>
                                </div>
                                <h4>24/7 Support</h4>
                                <p class="mb-0">We have the highest levels of technical expertise and accreditations to
                                    resolve your issues, but we also have a genuine passion for understanding your
                                    organisation</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Details Section Ends -->
        
        <!-- Contact Section -->
        <div class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s">
            <div class="container py-5">
                <div class="section-title text-center position-relative pb-3 mb-5 mx-auto" style="max-width: 600px;">
                    <h5 class="fw-bold text-primary text-uppercase">Contact Us</h5>
                </div>
                <div class="row g-5">
                    <!-- Contact Form -->
                    <div class="col-lg-6">
                        <ContactForm />
                    </div>
                    <!-- Contact Text -->
                    <div class="col-lg-6">
                        <div class="position-relative pb-3 mb-5 mx-auto" style="max-width: 600px;">
                            <h1 class="mb-0">Let's Start A Conversation</h1>
                            <p class="text-muted mt-3">Have a question or want to work together? We'd love to hear from you.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <Foot />
    </div>
</template>

<script>
import axios from "axios";
import Nav from "./Nav.vue";
import Foot from "./Foot.vue";
import PortfolioSection from "./PortfolioSection.vue"; // Changed import
import Tem from "./Tem.vue";
import Ven from "./Ven.vue";
import Test from "./Test.vue";
import ContactForm from "./contact/ContactForm.vue";
import Blg from "./Blg.vue";

export default {
    name: "Home",
    components: { Nav, Foot, PortfolioSection, Tem, Ven, Test, ContactForm, Blg }, // Updated component registration

    data() {
        return {
            slider: [],
            facts: [],
            about: [],
            loading: true,
        };
    },

    methods: {
        async getslider() {
            try {
                const response = await axios.get("/api/slider/public");
                this.slider = response.data.data;
                this.loading = false;
            } catch (error) {
                console.error("Error fetching slider:", error);
                this.loading = false;
            }
        },

        async getfacts() {
            try {
                const response = await axios.get("/api/facts");
                this.facts = response.data;
            } catch (error) {
                console.error("Error fetching facts:", error);
            }
        },

        async getabout() {
            try {
                const response = await axios.get("/api/about");
                this.about = response.data;
            } catch (error) {
                console.error("Error fetching about:", error);
            }
        },
    },

    mounted() {
        this.getslider();
        this.getfacts();
        this.getabout();
    },
};
</script>

<style scoped>
/* Import animations */
@import url('https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css');
@import url('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css');

.main {
    overflow-x: hidden;
    width: 100%;
}

/* Hero Slider Container */
.hero-slider-container {
    position: relative;
    height: 100vh;
    min-height: 700px;
    overflow: hidden;
}

/* Carousel Items */
.carousel-item {
    position: relative;
    height: 100vh;
    min-height: 700px;
}

/* Background with Parallax Effect */
.hero-bg {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-size: cover;
    background-position: center;
    background-attachment: fixed;
    transform: translateZ(0);
    will-change: transform;
    transition: transform 0.5s ease-out;
}

.carousel-item.active .hero-bg {
    transform: scale(1.05);
}

/* Gradient Overlay */
.hero-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg,
            rgba(13, 110, 253, 0.8) 0%,
            rgba(13, 202, 240, 0.6) 50%,
            rgba(25, 135, 84, 0.8) 100%);
    opacity: 0.9;
}

/* Carousel Caption */
.carousel-caption {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0;
    z-index: 10;
}

/* Hero Content */
.hero-content {
    text-align: center;
    color: white;
    max-width: 800px;
    margin: 0 auto;
}

/* Animated Badge */
.hero-badge {
    display: inline-block;
    margin-bottom: 2rem;
    position: relative;
}

.badge-text {
    background: rgba(255, 255, 255, 0.2);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.3);
    padding: 12px 30px;
    border-radius: 50px;
    font-size: 1rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 2px;
    color: #fff;
    position: relative;
    overflow: hidden;
}

.badge-text::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
    transition: left 0.5s;
}

.hero-badge:hover .badge-text::before {
    left: 100%;
}

/* Hero Title */
.hero-title {
    font-size: 2rem;
    font-weight: 800;
    line-height: 1.2;
    margin-bottom: 3rem;
    background: linear-gradient(135deg, #fff 0%, #e3f2fd 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    text-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
}

/* Hero Actions */
.hero-actions {
    display: flex;
    gap: 1.5rem;
    justify-content: center;
    align-items: center;
    margin-bottom: 4rem;
    flex-wrap: wrap;
}

/* Enhanced Buttons */
.btn-hero {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 18px 35px;
    border-radius: 50px;
    font-weight: 600;
    font-size: 1.1rem;
    text-decoration: none;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
    border: 2px solid transparent;
    backdrop-filter: blur(10px);
}

.btn-hero.btn-primary {
    background: linear-gradient(135deg, #007bff, #0056b3);
    color: white;
    box-shadow: 0 10px 30px rgba(0, 123, 255, 0.3);
}

.btn-hero.btn-secondary {
    background: rgba(255, 255, 255, 0.1);
    color: white;
    border: 2px solid rgba(255, 255, 255, 0.3);
}

.btn-hero::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
    transition: left 0.5s;
}

.btn-hero:hover::before {
    left: 100%;
}

.btn-hero:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
}

.btn-hero.btn-primary:hover {
    background: linear-gradient(135deg, #0056b3, #004085);
}

.btn-hero.btn-secondary:hover {
    background: rgba(255, 255, 255, 0.2);
    border-color: rgba(255, 255, 255, 0.5);
}

/* Scroll Indicator */
.scroll-indicator {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 10px;
    color: rgba(255, 255, 255, 0.8);
    font-size: 0.9rem;
    font-weight: 500;
}

.scroll-mouse {
    width: 30px;
    height: 50px;
    border: 2px solid rgba(255, 255, 255, 0.5);
    border-radius: 15px;
    position: relative;
}

.scroll-wheel {
    width: 4px;
    height: 10px;
    background: rgba(255, 255, 255, 0.8);
    border-radius: 2px;
    position: absolute;
    top: 8px;
    left: 50%;
    transform: translateX(-50%);
    animation: scroll-wheel 2s infinite;
}

@keyframes scroll-wheel {

    0%,
    100% {
        opacity: 1;
        transform: translateX(-50%) translateY(0);
    }

    50% {
        opacity: 0.5;
        transform: translateX(-50%) translateY(15px);
    }
}

/* Custom Navigation Buttons */
.custom-nav-btn {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    z-index: 15;
    width: 70px;
    height: 70px;
}

.custom-nav-btn.carousel-control-prev {
    left: 50px;
}

.custom-nav-btn.carousel-control-next {
    right: 50px;
}

.nav-btn-inner {
    width: 100%;
    height: 100%;
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
}

.nav-btn-inner i {
    color: white;
    font-size: 1.2rem;
}

.custom-nav-btn:hover .nav-btn-inner {
    background: rgba(255, 255, 255, 0.2);
    transform: scale(1.1);
}

/* Custom Indicators */
.carousel-indicators {
    bottom: 30px;
    z-index: 15;
}

.carousel-indicators button {
    width: 15px;
    height: 15px;
    border-radius: 50%;
    margin: 0 8px;
    background: rgba(255, 255, 255, 0.5);
    border: 2px solid rgba(255, 255, 255, 0.3);
    transition: all 0.3s ease;
}

.carousel-indicators button.active {
    background: white;
    transform: scale(1.2);
}

/* Floating Shapes */
.floating-shapes {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    pointer-events: none;
    z-index: 5;
}

.shape {
    position: absolute;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    animation: float 6s ease-in-out infinite;
}

.shape-1 {
    width: 120px;
    height: 120px;
    top: 20%;
    left: 10%;
    animation-delay: 0s;
}

.shape-2 {
    width: 80px;
    height: 80px;
    top: 70%;
    right: 15%;
    animation-delay: 2s;
}

.shape-3 {
    width: 60px;
    height: 60px;
    top: 40%;
    right: 20%;
    animation-delay: 4s;
}

@keyframes float {

    0%,
    100% {
        transform: translateY(0px) rotate(0deg);
    }

    50% {
        transform: translateY(-20px) rotate(180deg);
    }
}

/* Responsive Design */
@media (max-width: 768px) {
    .hero-slider-container {
        height: 100vh;
        min-height: 600px;
    }

    .carousel-item {
        height: 100vh;
        min-height: 600px;
    }

    .hero-title {
        font-size: 2.5rem;
        margin-bottom: 2rem;
    }

    .hero-actions {
        flex-direction: column;
        gap: 1rem;
        margin-bottom: 2rem;
    }

    .btn-hero {
        padding: 15px 30px;
        font-size: 1rem;
    }

    .custom-nav-btn {
        width: 50px;
        height: 50px;
    }

    .custom-nav-btn.carousel-control-prev {
        left: 20px;
    }

    .custom-nav-btn.carousel-control-next {
        right: 20px;
    }

    .hero-bg {
        background-attachment: scroll;
    }

    .floating-shapes {
        display: none;
    }
}

@media (max-width: 480px) {
    .hero-title {
        font-size: 2rem;
    }

    .hero-badge {
        margin-bottom: 1.5rem;
    }

    .badge-text {
        padding: 10px 20px;
        font-size: 0.9rem;
    }
}

/* Smooth transitions for carousel fade effect */
.carousel-fade .carousel-item {
    opacity: 0;
    transition: opacity 1.5s cubic-bezier(0.4, 0, 0.2, 1);
}

.carousel-fade .carousel-item.active {
    opacity: 1;
}
</style>