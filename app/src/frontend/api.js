import apiFetch from '@wordpress/api-fetch'

export const trackingApi = {
  search: (query) =>
    apiFetch({ path: `/shipsync/v1/tracking/${encodeURIComponent(query)}` }),
}
