import { defineStore } from 'pinia'
import { ref } from 'vue'
import { settingsApi } from '@/api/client'
import { logError } from '@/utils/logger'

export const useSettingsStore = defineStore('settings', () => {
  const settings = ref({})
  const loading = ref(false)
  const saving = ref(false)

  async function fetchSettings() {
    loading.value = true
    try {
      const data = await settingsApi.get()
      settings.value = data
    } catch (error) {
      logError('Failed to fetch settings:', error)
    } finally {
      loading.value = false
    }
  }

  async function updateSettings(data) {
    saving.value = true
    try {
      const result = await settingsApi.update(data)
      // Merge the updated values back into settings state.
      if (result.settings) {
        settings.value = result.settings
      }
      return result
    } catch (error) {
      logError('Failed to update settings:', error)
      throw error
    } finally {
      saving.value = false
    }
  }

  return {
    settings,
    loading,
    saving,
    fetchSettings,
    updateSettings,
  }
})
