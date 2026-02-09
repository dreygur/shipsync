import { createRouter, createWebHashHistory } from 'vue-router'

const routes = [
  {
    path: '/',
    redirect: '/orders',
  },
  {
    path: '/orders',
    name: 'orders',
    component: () => import('../pages/OrdersPage.vue'),
  },
  {
    path: '/courier-orders',
    name: 'courier-orders',
    component: () => import('../pages/CourierOrdersPage.vue'),
  },
  {
    path: '/courier-settings',
    name: 'courier-settings',
    component: () => import('../pages/CourierSettingsPage.vue'),
  },
  {
    path: '/settings',
    name: 'settings',
    component: () => import('../pages/SettingsPage.vue'),
  },
]

export const router = createRouter({
  history: createWebHashHistory(),
  routes,
})
