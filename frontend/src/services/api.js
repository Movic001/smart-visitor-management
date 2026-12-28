import axios from 'axios'

const apiOrigin = import.meta.env.VITE_API_BASE_URL?.replace(/\/+$/, '')

export const API_BASE_URL = `${apiOrigin || ''}/api`

const api = axios.create({
  baseURL: apiOrigin || '/',
  withCredentials: true, // Send Laravel's session cookies with requests.
  headers: {
    Accept: 'application/json',
    'Content-Type': 'application/json',
  },
})

export default api