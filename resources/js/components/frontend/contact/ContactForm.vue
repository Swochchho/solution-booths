<template>
    <div class="contact-form bg-light p-4 rounded">
        <h4 class="mb-4">Send Us A Message</h4>

        <div v-if="message" class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            {{ message }}
            <button type="button" class="btn-close" @click="message = ''" aria-label="Close"></button>
        </div>

        <div v-if="errorMessage" class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>
            {{ errorMessage }}
            <button type="button" class="btn-close" @click="errorMessage = ''" aria-label="Close"></button>
        </div>

        <form @submit.prevent="submit">
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="form-floating">
                        <input type="text" class="form-control" id="name" placeholder="Your Name" v-model="formData.name"
                            required />
                        <label for="name">Your Name *</label>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-floating">
                        <input type="email" class="form-control" id="email" placeholder="Your Email"
                            v-model="formData.email" required />
                        <label for="email">Your Email *</label>
                    </div>
                </div>
                <div class="col-12">
                    <div class="form-floating">
                        <input type="text" class="form-control" id="subject" placeholder="Subject"
                            v-model="formData.subject" required />
                        <label for="subject">Subject *</label>
                    </div>
                </div>
                <div class="col-12">
                    <div class="form-floating">
                        <textarea class="form-control" id="message" placeholder="Leave a message here"
                            style="height: 120px" v-model="formData.message" required></textarea>
                        <label for="message">Message *</label>
                    </div>
                </div>
                <div class="col-12">
                    <button class="btn btn-primary w-100 py-3" type="submit" :disabled="isSubmitting">
                        <span v-if="isSubmitting">
                            <i class="fas fa-spinner fa-spin me-2"></i> Sending...
                        </span>
                        <span v-else>
                            <i class="fas fa-paper-plane me-2"></i> Send Message
                        </span>
                    </button>
                </div>
            </div>
        </form>
    </div>
</template>

<script>
import axios from 'axios';

export default {
    data() {
        return {
            // Form data
            formData: {
                name: '',
                email: '',
                subject: '',
                message: ''
            },
            // UI states
            message: '',
            errorMessage: '',
            isSubmitting: false
        };
    },
    methods: {
        async submit() {
            this.isSubmitting = true;
            this.message = '';
            this.errorMessage = '';

            try {
                await axios.post('/api/contact', {
                    name: this.formData.name,
                    email: this.formData.email,
                    subject: this.formData.subject,
                    message: this.formData.message
                });

                this.message = "Thank you! Your message has been sent.";
                this.resetForm();
            } catch (error) {
                console.error('Error submitting form:', error);
                this.errorMessage = error.response?.data?.message ||
                    "Failed to send message. Please try again.";
            } finally {
                this.isSubmitting = false;
            }
        },
        resetForm() {
            this.formData = {
                name: '',
                email: '',
                subject: '',
                message: ''
            };
        }
    }
};
</script>

<style scoped>
.contact-form {
    background-color: #fff;
    border-radius: 8px;
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.05);
}

.btn-primary {
    background-color: #007bff;
    border-color: #007bff;
    transition: all 0.3s ease;
}

.btn-primary:hover {
    background-color: #0069d9;
    border-color: #0062cc;
    transform: translateY(-2px);
}

.form-control:focus {
    border-color: #007bff;
    box-shadow: 0 0 0 0.25rem rgba(0, 123, 255, 0.25);
}

.alert {
    margin-top: 15px;
    border-radius: 8px;
}
</style>