import { createRouter, createWebHistory } from 'vue-router';
import LandingPage from '../pages/LandingPage.vue';
import LoginPage from '../pages/LoginPage.vue';
import CampaignPage from '../pages/CampaignPage.vue'
import CampaignDetailPage from '../pages/CampaignDetailPage.vue'
import MyDonationsPage from '../pages/MyDonationsPage.vue'
import { useAuthStore } from '../stores/auth.js'
import AdminPage from '../pages/AdminPage.vue'




const routes = [
  {
    path: '/',
    name: 'Landing',
    component: LandingPage,
  },
  {
    path: '/login',
    name: 'Login',
    component: LoginPage,
  },{
  path: '/campaigns',
  name: 'Campaigns',
  component: CampaignPage,
},{
  path: '/campaigns/:id',
  name: 'CampaignDetail',
  component: CampaignDetailPage,
},{
  path: '/my-donations',
  name: 'MyDonations',
  component: MyDonationsPage,
},{
  path: '/admin',
  name: 'Admin',
  component: AdminPage,
}
];

const router = createRouter({
  history: createWebHistory(),
  routes,
});

// Navigation guard — blocks non-admins from /admin routes
router.beforeEach((to, from, next) => {
  const authStore = useAuthStore()

  if (to.path.startsWith('/admin') && !authStore.isAdmin()) {
    next('/')
  } else {
    next()
  }
})
export default router;
