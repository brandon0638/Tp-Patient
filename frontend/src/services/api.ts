import axios from 'axios'

const api = axios.create({
  baseURL: '/patient',
  withCredentials: true,
})

export default api