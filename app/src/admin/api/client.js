import apiFetch from '@wordpress/api-fetch'
import { addQueryArgs } from '@wordpress/url'

const NAMESPACE = '/shipsync/v1'

export const ordersApi = {
  list: (params = {}) => apiFetch({
    path: addQueryArgs(`${NAMESPACE}/orders`, params),
  }),
  get: (id) => apiFetch({
    path: `${NAMESPACE}/orders/${id}`,
  }),
  stats: () => apiFetch({
    path: `${NAMESPACE}/orders/stats`,
  }),
  updateStatus: (id, data) => apiFetch({
    path: `${NAMESPACE}/orders/${id}/status`,
    method: 'PATCH',
    data,
  }),
  ship: (id, data) => apiFetch({
    path: `${NAMESPACE}/orders/${id}/ship`,
    method: 'POST',
    data,
  }),
}

export const courierOrdersApi = {
  list: (params = {}) => apiFetch({
    path: addQueryArgs(`${NAMESPACE}/courier-orders`, params),
  }),
  stats: () => apiFetch({
    path: `${NAMESPACE}/courier-orders/stats`,
  }),
}

export const couriersApi = {
  list: () => apiFetch({
    path: `${NAMESPACE}/couriers`,
  }),
  get: (slug) => apiFetch({
    path: `${NAMESPACE}/couriers/${slug}`,
  }),
  test: (slug) => apiFetch({
    path: `${NAMESPACE}/couriers/${slug}/test`,
    method: 'POST',
  }),
  balance: (slug) => apiFetch({
    path: `${NAMESPACE}/couriers/${slug}/balance`,
  }),
}

export const settingsApi = {
  get: () => apiFetch({
    path: `${NAMESPACE}/settings`,
  }),
  update: (data) => apiFetch({
    path: `${NAMESPACE}/settings`,
    method: 'POST',
    data,
  }),
}

export const trackingApi = {
  get: (code) => apiFetch({
    path: `${NAMESPACE}/tracking/${code}`,
  }),
}
