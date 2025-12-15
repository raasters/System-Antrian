/**
 * Custom JavaScript untuk Sistem Antrian RSUD RA. Kartini Jepara
 * Berisi fungsi-fungsi tambahan yang dapat digunakan di seluruh aplikasi
 */

// Utility Functions
const Utils = {
    // Format waktu ke format Indonesia
    formatTime: function(date) {
        return date.toLocaleTimeString('id-ID', {
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit'
        });
    },
    
    // Format tanggal ke format Indonesia
    formatDate: function(date) {
        return date.toLocaleDateString('id-ID', {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });
    },
    
    // Format waktu relatif (misal: "2 menit yang lalu")
    formatRelativeTime: function(date) {
        const now = new Date();
        const diff = now - date;
        const minutes = Math.floor(diff / 60000);
        const hours = Math.floor(diff / 3600000);
        const days = Math.floor(diff / 86400000);
        
        if (days > 0) return `${days} hari yang lalu`;
        if (hours > 0) return `${hours} jam yang lalu`;
        if (minutes > 0) return `${minutes} menit yang lalu`;
        return 'Baru saja';
    },
    
    // Generate random ID
    generateId: function() {
        return Math.random().toString(36).substr(2, 9);
    },
    
    // Debounce function
    debounce: function(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    },
    
    // Throttle function
    throttle: function(func, limit) {
        let inThrottle;
        return function() {
            const args = arguments;
            const context = this;
            if (!inThrottle) {
                func.apply(context, args);
                inThrottle = true;
                setTimeout(() => inThrottle = false, limit);
            }
        };
    }
};

// Notification System
const Notification = {
    show: function(message, type = 'info', duration = 5000) {
        // Remove existing notifications
        const existing = document.querySelectorAll('.notification');
        existing.forEach(n => n.remove());
        
        // Create notification element
        const notification = document.createElement('div');
        notification.className = `notification ${type}`;
        notification.textContent = message;
        
        // Add to body
        document.body.appendChild(notification);
        
        // Auto remove after duration
        setTimeout(() => {
            if (notification.parentNode) {
                notification.remove();
            }
        }, duration);
        
        // Click to dismiss
        notification.addEventListener('click', () => {
            notification.remove();
        });
        
        return notification;
    },
    
    success: function(message, duration) {
        return this.show(message, 'success', duration);
    },
    
    warning: function(message, duration) {
        return this.show(message, 'warning', duration);
    },
    
    error: function(message, duration) {
        return this.show(message, 'error', duration);
    },
    
    info: function(message, duration) {
        return this.show(message, 'info', duration);
    }
};

// Audio System
const AudioSystem = {
    // Play notification sound
    playNotification: function() {
        try {
            const audio = new Audio('data:audio/wav;base64,UklGRnoGAABXQVZFZm10IBAAAAABAAEAQB8AAEAfAAABAAgAZGF0YQoGAACBhYqFbF1fdJivrJBhNjVgodDbq2EcBj+a2/LDciUFLIHO8tiJNwgZaLvt559NEAxQp+PwtmMcBjiR1/LMeSwFJHfH8N2QQAoUXrTp66hVFApGn+DyvmwhBSuBzvLZiTYIG2m98OScTgwOUarm7blmGgU7k9n1unEiBC13yO/eizEIHWq+8+OWT');
            audio.volume = 0.3;
            audio.play();
        } catch (e) {
            console.log('Audio play failed:', e);
        }
    },
    
    // Play success sound
    playSuccess: function() {
        try {
            const audio = new Audio('data:audio/wav;base64,UklGRnoGAABXQVZFZm10IBAAAAABAAEAQB8AAEAfAAABAAgAZGF0YQoGAACBhYqFbF1fdJivrJBhNjVgodDbq2EcBj+a2/LDciUFLIHO8tiJNwgZaLvt559NEAxQp+PwtmMcBjiR1/LMeSwFJHfH8N2QQAoUXrTp66hVFApGn+DyvmwhBSuBzvLZiTYIG2m98OScTgwOUarm7blmGgU7k9n1unEiBC13yO/eizEIHWq+8+OWT');
            audio.volume = 0.3;
            audio.play();
        } catch (e) {
            console.log('Audio play failed:', e);
        }
    }
};


// Local Storage Manager
const Storage = {
    set: function(key, value) {
        try {
            localStorage.setItem(key, JSON.stringify(value));
        } catch (e) {
            console.log('Storage set failed:', e);
        }
    },
    
    get: function(key, defaultValue = null) {
        try {
            const item = localStorage.getItem(key);
            return item ? JSON.parse(item) : defaultValue;
        } catch (e) {
            console.log('Storage get failed:', e);
            return defaultValue;
        }
    },
    
    remove: function(key) {
        try {
            localStorage.removeItem(key);
        } catch (e) {
            console.log('Storage remove failed:', e);
        }
    },
    
    clear: function() {
        try {
            localStorage.clear();
        } catch (e) {
            console.log('Storage clear failed:', e);
        }
    }
};

// API Helper
const API = {
    // Base URL
    baseUrl: window.location.origin + window.location.pathname.replace(/\/$/, ''),
    
    // GET request
    get: function(url, options = {}) {
        return fetch(this.baseUrl + url, {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json',
                ...options.headers
            },
            ...options
        }).then(response => response.json());
    },
    
    // POST request
    post: function(url, data = {}, options = {}) {
        return fetch(this.baseUrl + url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                ...options.headers
            },
            body: JSON.stringify(data),
            ...options
        }).then(response => response.json());
    },
    
    // PUT request
    put: function(url, data = {}, options = {}) {
        return fetch(this.baseUrl + url, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                ...options.headers
            },
            body: JSON.stringify(data),
            ...options
        }).then(response => response.json());
    },
    
    // DELETE request
    delete: function(url, options = {}) {
        return fetch(this.baseUrl + url, {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                ...options.headers
            },
            ...options
        }).then(response => response.json());
    }
};

// Queue Management
const QueueManager = {
    // Get waiting summary
    getWaitingSummary: function() {
        return API.get('/visitor/waiting_summary');
    },
    
    // Create ticket
    createTicket: function(queueCode) {
        return API.post('/visitor/choose/' + queueCode);
    },
    
    // Get waiting list for loket
    getWaitingList: function() {
        return API.get('/loket/list_waiting');
    },
    
    // Call next ticket
    callNext: function(loketId) {
        return API.post('/loket/call_next/' + loketId);
    },
    
    // Repeat call
    repeatCall: function(ticketId, loketId) {
        return API.post('/loket/repeat_call/' + ticketId + '/' + loketId);
    },
    
    // Get serving list
    getServingList: function() {
        return API.get('/loket/list_serving');
    },
    
    // Get display data
    getDisplayData: function() {
        return API.get('/display/get_data');
    },
    
    // Get settings
    getSettings: function() {
        return API.get('/settings/get');
    }
};

// Auto Refresh Manager
const AutoRefresh = {
    intervals: {},
    
    // Start auto refresh
    start: function(key, callback, interval = 3000) {
        this.stop(key);
        this.intervals[key] = setInterval(callback, interval);
    },
    
    // Stop auto refresh
    stop: function(key) {
        if (this.intervals[key]) {
            clearInterval(this.intervals[key]);
            delete this.intervals[key];
        }
    },
    
    // Stop all intervals
    stopAll: function() {
        Object.keys(this.intervals).forEach(key => {
            this.stop(key);
        });
    }
};

// Print Manager
const PrintManager = {
    // Print ticket
    printTicket: function(ticketId) {
        const url = API.baseUrl + '/visitor/print_ticket/' + ticketId;
        const printWindow = window.open(url, '_blank');
        if (printWindow) {
            printWindow.focus();
        }
    },
    
    // Print current page
    printCurrentPage: function() {
        window.print();
    }
};

// Export to global scope
window.Utils = Utils;
window.Notification = Notification;
window.AudioSystem = AudioSystem;
window.Storage = Storage;
window.API = API;
window.QueueManager = QueueManager;
window.AutoRefresh = AutoRefresh;
window.PrintManager = PrintManager;

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    console.log('Custom JavaScript loaded successfully');
    
    // Set up global error handler
    window.addEventListener('error', function(e) {
        console.error('Global error:', e.error);
        Notification.error('Terjadi kesalahan sistem', 10000);
    });
    
    // Set up unhandled promise rejection handler
    window.addEventListener('unhandledrejection', function(e) {
        console.error('Unhandled promise rejection:', e.reason);
        Notification.error('Terjadi kesalahan sistem', 10000);
    });
    
});
