<template>
    <div class="ui-login-container">
        <!-- Left Side: Login Form -->
        <div class="ui-login-content">
            <div class="ui-login-header">
                <div class="ui-logo">TeaTime</div>
            </div>
            
            <div class="ui-form-container">
                <h1 class="ui-heading">Sign in</h1>
                <p class="ui-subtitle">Welcome back to your workspace</p>
                
                <form @submit.prevent="handleLogin" class="ui-form">
                    <div class="ui-input-group">
                        <input
                            v-model="form.email"
                            class="ui-input"
                            type="email" placeholder="Email" required />
                    </div>
                    <div class="ui-input-group">
                        <input
                            v-model="form.password"
                            class="ui-input"
                            type="password" placeholder="Password" required />
                    </div>
                    
                    <div v-if="error" class="ui-error-badge">
                        {{ error }}
                    </div>

                    <button type="submit" class="ui-btn-primary">
                        Sign In
                    </button>
                    
                    <p class="ui-footer-text">
                        A project by Razzaq Permana
                    </p>
                </form>
            </div>
        </div>
        
        <!-- Right Side: Feature Illustration -->
        <div class="ui-feature-side">
            <div class="ui-feature-card">
                <!-- Illustration -->
                <div class="ui-illustration"></div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { userStore } from '@/services/userStore';
import { useRouter } from 'vue-router';
import axios from 'axios';

const router = useRouter();
const form = ref({
    email: '',
    password: '',
});
const error = ref(null);

const handleLogin = async () => {
    error.value = null;
    try {
        await axios.get('/sanctum/csrf-cookie');
        const loginResponse = await axios.post('/api/login', form.value);

        const token = loginResponse.data.token;
        localStorage.setItem('token', token);
        axios.defaults.headers.common['Authorization'] = `Bearer ${token}`;

        const userResponse = await axios.get('/api/user');
        userStore.setUser(userResponse.data);

        // Redirect based on role
        if (userStore.user.role === 'owner') {
            router.push('/owner');
        } else if (userStore.user.role === 'cashier') {
            router.push('/cashier');
        }

    } catch (e) {
        error.value = 'Failed to login. Please check your credentials.';
        localStorage.removeItem('token');
        delete axios.defaults.headers.common['Authorization'];
        console.error(e);
    }
};
</script>

<style scoped>
/* Miro Design System Tokens */
.ui-login-container {
    --color-primary: #1c1c1e;
    --color-on-primary: #ffffff;
    --color-brand-yellow: #ffd02f;
    --color-brand-blue: #4262ff;
    --color-canvas: #ffffff;
    --color-surface-soft: #fafbfc;
    --color-hairline-strong: #c7cad5;
    --color-ink: #1c1c1e;
    --color-steel: #6b6f7e;
    --color-brand-red: #fbd4d4;
    --color-coral-dark: #600000;
    
    --font-family: 'Roobert PRO', 'Inter', 'Outfit', system-ui, -apple-system, BlinkMacSystemFont, sans-serif;
    
    --spacing-sm: 12px;
    --spacing-md: 16px;
    --spacing-xl: 24px;
    --spacing-xxl: 32px;
    --spacing-hero: 120px;
    
    --rounded-md: 8px;
    --rounded-full: 9999px;
    --rounded-feature: 32px;
    
    display: flex;
    min-height: 100vh;
    background-color: var(--color-canvas);
    font-family: var(--font-family);
    color: var(--color-ink);
}

/* Left Side Content */
.ui-login-content {
    flex: 1;
    display: flex;
    flex-direction: column;
    padding: var(--spacing-xxl);
    max-width: 600px;
    margin: 0 auto;
}

.ui-login-header {
    display: flex;
    justify-content: flex-start;
    margin-bottom: var(--spacing-hero);
}

.ui-logo {
    background-color: var(--color-brand-yellow);
    color: var(--color-primary);
    font-weight: 600;
    font-size: 24px;
    padding: 8px 16px;
    border-radius: var(--rounded-md);
    letter-spacing: -0.5px;
}

/* Form Area */
.ui-form-container {
    display: flex;
    flex-direction: column;
    align-items: center;
    width: 100%;
    max-width: 400px;
    margin: 0 auto;
}

.ui-heading {
    font-size: 48px;
    font-weight: 500;
    line-height: 1.15;
    letter-spacing: -1px;
    margin: 0;
    margin-bottom: var(--spacing-sm);
    color: var(--color-ink);
    text-align: center;
}

.ui-subtitle {
    font-size: 18px;
    font-weight: 400;
    color: var(--color-steel);
    margin: 0;
    margin-bottom: var(--spacing-xxl);
    text-align: center;
}

.ui-form {
    width: 100%;
    display: flex;
    flex-direction: column;
    gap: var(--spacing-md);
}

.ui-input-group {
    width: 100%;
}

.ui-input {
    width: 100%;
    height: 44px;
    background-color: var(--color-canvas);
    color: var(--color-ink);
    font-size: 16px;
    font-weight: 400;
    border: 1px solid var(--color-hairline-strong);
    border-radius: var(--rounded-md);
    padding: var(--spacing-sm) var(--spacing-md);
    transition: all 0.2s ease;
    box-sizing: border-box;
}

.ui-input:focus {
    outline: none;
    border: 2px solid var(--color-brand-blue);
    padding: calc(var(--spacing-sm) - 1px) calc(var(--spacing-md) - 1px);
}

.ui-input::placeholder {
    color: #a5a8b5;
}

.ui-error-badge {
    background-color: var(--color-brand-red);
    color: var(--color-coral-dark);
    font-size: 13px;
    font-weight: 600;
    padding: 8px 12px;
    border-radius: var(--rounded-md);
    text-align: center;
}

.ui-btn-primary {
    background-color: var(--color-primary);
    color: var(--color-on-primary);
    font-size: 16px;
    font-weight: 500;
    border: none;
    border-radius: var(--rounded-full);
    padding: 14px 24px;
    cursor: pointer;
    transition: background-color 0.2s ease, transform 0.1s ease;
    margin-top: var(--spacing-sm);
    width: 100%;
    display: flex;
    justify-content: center;
    align-items: center;
}

.ui-btn-primary:hover {
    background-color: #2c2c34;
}

.ui-btn-primary:active {
    transform: scale(0.98);
}

.ui-footer-text {
    margin-top: var(--spacing-xxl);
    font-size: 14px;
    color: var(--color-steel);
    text-align: center;
}

/* Right Side Feature Card */
.ui-feature-side {
    flex: 1;
    display: none;
    padding: var(--spacing-xxl);
    background-color: var(--color-surface-soft);
}

@media (min-width: 1024px) {
    .ui-feature-side {
        display: flex;
        align-items: center;
        justify-content: center;
    }
}

.ui-feature-card {
    background-color: var(--color-brand-yellow);
    border-radius: var(--rounded-feature);
    width: 100%;
    height: 100%;
    max-height: 800px;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    position: relative;
    box-shadow: rgba(5, 0, 56, 0.04) 0px 1px 2px 0px;
}

.ui-illustration {
    width: 80%;
    height: 80%;
    background-image: url('https://storage.googleapis.com/devitary-image-host.appspot.com/15848031292911696601-undraw_designer_life_w96d.svg');
    background-size: contain;
    background-position: center;
    background-repeat: no-repeat;
}
</style>
