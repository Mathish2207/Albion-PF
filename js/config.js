// ============================================================
// SANCTUARY - Configuration Supabase
// Remplacez les valeurs ci-dessous par celles de votre projet
// Dashboard Supabase > Settings > API
// ============================================================

const SUPABASE_URL = 'https://vadyifrcdfpkttxbehyb.supabase.co';
const SUPABASE_ANON_KEY = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6InZhZHlpZnJjZGZwa3R0eGJlaHliIiwicm9sZSI6ImFub24iLCJpYXQiOjE3NzUyMDgzMTAsImV4cCI6MjA5MDc4NDMxMH0.7Q9Utm5jwUcHgVswIAn2HR-skWvEJtZfHtFFxJFOtiU';
    
const { createClient } = supabase;
const db = createClient(SUPABASE_URL, SUPABASE_ANON_KEY);

const Auth = {
    login() { sessionStorage.setItem('sanctuary_admin', '1'); },
    logout() { sessionStorage.removeItem('sanctuary_admin'); },
    isAdmin() { return sessionStorage.getItem('sanctuary_admin') === '1'; },
    requireAdmin() {
        if (!this.isAdmin()) { window.location.href = 'index.html'; }
    }
};
