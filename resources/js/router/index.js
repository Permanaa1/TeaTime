import { createRouter, createWebHistory } from 'vue-router';
import { userStore } from '@/services/userStore';
import axios from 'axios';

// Layouts
import OwnerLayout from '@/pages/owner/OwnerLayout.vue';
import CashierLayout from '@/pages/cashier/CashierLayout.vue';

// General Pages
import Login from '@/pages/Login.vue';

// Owner Pages
import OwnerDashboard from '@/pages/owner/Dashboard.vue';
import BranchManagement from '@/pages/owner/BranchManagement.vue';
import UserManagement from '@/pages/owner/UserManagement.vue';
import ProductManagement from '@/pages/owner/ProductManagement.vue';
import TransactionHistoryOwner from '@/pages/owner/TransactionHistory.vue';
import BranchTransactionHistory from '@/pages/owner/BranchTransactionHistory.vue';

// Cashier Pages
import CashierTransaction from '@/pages/cashier/CashierTransaction.vue';
import TransactionHistoryCashier from '@/pages/cashier/TransactionHistory.vue';

const ownerGuard = async (to, from, next) => {
    if (userStore.user && userStore.user.role === 'owner') return next();
    
    try {
        const { data } = await axios.get('/api/user');
        userStore.setUser(data);
        if (userStore.user.role === 'owner') return next();
        if (userStore.user.role === 'cashier') return next('/cashier');
    } catch (e) {
        return next('/login');
    }
};

const cashierGuard = async (to, from, next) => {
    if (userStore.user && userStore.user.role === 'cashier') return next();

    try {
        const { data } = await axios.get('/api/user');
        userStore.setUser(data);
        if (userStore.user.role === 'cashier') return next();
        if (userStore.user.role === 'owner') return next('/owner');
    } catch (e) {
        return next('/login');
    }
};


const routes = [
    {
        path: '/login',
        name: 'login',
        component: Login,
    },
    {
        path: '/owner',
        component: OwnerLayout,
        beforeEnter: ownerGuard,
        children: [
            { path: '', name: 'owner.dashboard', component: OwnerDashboard },
            { path: 'branches', name: 'owner.branches', component: BranchManagement },
            { path: 'branches/:id/history', name: 'owner.branches.history', component: BranchTransactionHistory, props: true },
            { path: 'users', name: 'owner.users', component: UserManagement },
            { path: 'products', name: 'owner.products', component: ProductManagement },
            { path: 'transactions', name: 'owner.transactions', component: TransactionHistoryOwner },
        ]
    },
    {
        path: '/cashier',
        component: CashierLayout,
        beforeEnter: cashierGuard,
        children: [
            { path: '', name: 'cashier.transaction', component: CashierTransaction },
            { path: 'history', name: 'cashier.history', component: TransactionHistoryCashier },
        ]
    },
    // Redirect root to login or dashboard based on auth status
    {
        path: '/',
        redirect: '/login',
    },
];

const router = createRouter({
    history: createWebHistory(),
    routes,
});

router.beforeEach(async (to, from, next) => {
    const isLoggedIn = (userStore.user !== null);

    if ((to.path === '/' || to.path === '/login') && isLoggedIn) {
        return next(`/${userStore.user.role}`);
    }
    
    // If user is not in store, try to fetch from API
    if(!isLoggedIn && (to.path !== '/login')) {
        try {
            const { data } = await axios.get('/api/user');
            userStore.setUser(data);
            if (to.path === '/' || to.path === '/login') {
                return next(`/${userStore.user.role}`);
            }
        } catch (error) {
            // Not logged in
        }
    }

    next();
});

export default router;