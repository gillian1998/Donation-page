import { defineStore } from 'pinia'
import { ref } from 'vue'
import axios, { setAuthToken } from '../utils/axios'

export const useAuthStore = defineStore('auth', () => {
    // State: logged-in user and JWT token
    const user = ref(null)
    const token = ref(localStorage.getItem('auth_token') || null)

    // Restore token on page refresh so axios sends it automatically
    if (token.value) setAuthToken(token.value)

    // POST /auth/login — saves token and user on success
    const login = async (email, password) => {
        try {
            const response = await axios.post('/auth/login', { email, password })
            token.value = response.data.token
            user.value = response.data.user
            setAuthToken(token.value)
        } catch (error) {
            console.error('Login failed:', error)
            throw error
        }
    }

    // GET /auth/me — loads current user from backend (called on page load)
    const fetchCurrentUser = async () => {
        const response = await axios.get('/auth/me')
        user.value = response.data
    }

    // Clears user, token and removes Authorization header
    const logout = () => {
        token.value = null
        user.value = null
        setAuthToken(null)
    }

    const isLoggedIn = () => !!token.value
    const isAdmin = () => user.value?.role === 'admin'

    return { user, token, login, fetchCurrentUser, logout, isLoggedIn, isAdmin }
})