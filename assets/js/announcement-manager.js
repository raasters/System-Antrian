/**
 * Centralized Announcement Manager
 * Handles queue system for multiple lokets calling simultaneously
 * Ensures announcements are made in rotation/sequence
 */
class AnnouncementManager {
    constructor() {
        this.announcementQueue = [];
        this.isProcessing = false;
        this.currentLoketIndex = 0;
        this.loketRotation = []; // Will store active lokets for rotation
        this.queueTTS = null;
        this.processingDelay = 500; // Delay between checking queue
        this.announcementDuration = 5000; // Estimated time for one announcement
        
        console.log('🎯 AnnouncementManager initialized - Queue system active');
        
        // Start processing queue
        this.startQueueProcessor();
        
        // Initialize QueueTTS when available
        this.initializeTTS();
    }
    
    /**
     * Initialize TTS system
     */
    initializeTTS() {
        if (typeof QueueTTS !== 'undefined') {
            this.queueTTS = new QueueTTS();
            console.log('✅ AnnouncementManager: QueueTTS initialized');
        } else {
            // Retry after a short delay
            setTimeout(() => this.initializeTTS(), 100);
        }
    }
    
    /**
     * Add announcement to queue with loket rotation
     */
    addToQueue(ticketCode, loketNumber, priority = 'normal') {
        const announcement = {
            id: Date.now() + Math.random(),
            ticketCode: ticketCode,
            loketNumber: parseInt(loketNumber, 10),
            priority: priority, // 'high', 'normal', 'low'
            timestamp: new Date(),
            attempts: 0,
            maxAttempts: 3
        };
        
        // Add to queue based on priority
        if (priority === 'high') {
            this.announcementQueue.unshift(announcement);
        } else {
            this.announcementQueue.push(announcement);
        }
        
        // Update loket rotation if new loket
        this.updateLoketRotation(loketNumber);
        
        console.log(`📢 QUEUE: Added ${ticketCode} → Loket ${loketNumber} (Priority: ${priority})`);
        console.log(`📊 Queue length: ${this.announcementQueue.length}`);
        
        return announcement.id;
    }
    
    /**
     * Update loket rotation list
     */
    updateLoketRotation(loketNumber) {
        if (!this.loketRotation.includes(loketNumber)) {
            this.loketRotation.push(loketNumber);
            this.loketRotation.sort((a, b) => a - b); // Keep sorted
            console.log(`🔄 Loket rotation updated:`, this.loketRotation);
        }
    }
    
    /**
     * Get next loket in rotation
     */
    getNextLoketInRotation() {
        if (this.loketRotation.length === 0) return null;
        
        const nextLoket = this.loketRotation[this.currentLoketIndex];
        this.currentLoketIndex = (this.currentLoketIndex + 1) % this.loketRotation.length;
        
        return nextLoket;
    }
    
    /**
     * Process announcement queue - now uses backend API
     */
    async processQueue() {
        if (this.isProcessing) {
            return;
        }
        
        this.isProcessing = true;
        
        try {
            // Get next announcement from backend API
            const response = await fetch(`${window.location.origin}/antrianv2/announcementqueue/get_next_announcement`);
            const data = await response.json();
            
            if (data.success && data.data) {
                const announcement = data.data;
                console.log(`🎯 BACKEND QUEUE: Processing ${announcement.ticket_code} → Loket ${announcement.loket_number}`);
                
                // Mark as processing
                await this.updateAnnouncementStatus(announcement.id, 'processing');
                
                // Make the announcement
                await this.makeAnnouncementFromBackend(announcement);
                
                // Mark as completed
                await this.updateAnnouncementStatus(announcement.id, 'completed');
                
                console.log(`✅ COMPLETED: ${announcement.ticket_code} → Loket ${announcement.loket_number}`);
            } else {
                console.log('📭 No announcements in backend queue');
            }
            
        } catch (error) {
            console.error('❌ Error processing backend announcement:', error);
        } finally {
            this.isProcessing = false;
            
            // Continue processing after delay
            setTimeout(() => {
                this.processQueue();
            }, this.processingDelay);
        }
    }
    
    /**
     * Update announcement status in backend
     */
    async updateAnnouncementStatus(announcementId, status) {
        try {
            const response = await fetch(`${window.location.origin}/antrianv2/announcementqueue/update_announcement_status`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    announcement_id: announcementId,
                    status: status
                })
            });
            
            const data = await response.json();
            if (data.success) {
                console.log(`📝 Status updated: ${announcementId} → ${status}`);
            }
            
            return data.success;
        } catch (error) {
            console.error('❌ Error updating announcement status:', error);
            return false;
        }
    }
    
    /**
     * Make announcement from backend data
     */
    async makeAnnouncementFromBackend(announcement) {
        return new Promise((resolve, reject) => {
            try {
                if (!this.queueTTS) {
                    throw new Error('QueueTTS not initialized');
                }
                
                console.log(`🔊 ANNOUNCING: ${announcement.ticket_code} → Loket ${announcement.loket_number}`);
                
                // Make the announcement
                const success = this.queueTTS.announceTicket(
                    announcement.ticket_code, 
                    announcement.loket_number
                );
                
                if (success) {
                    // Wait for announcement to complete
                    setTimeout(() => {
                        console.log(`✅ ANNOUNCEMENT COMPLETED: ${announcement.ticket_code} → Loket ${announcement.loket_number}`);
                        resolve();
                    }, this.announcementDuration);
                } else {
                    throw new Error('TTS announcement failed');
                }
                
            } catch (error) {
                console.error(`❌ FAILED: ${announcement.ticket_code} → Loket ${announcement.loket_number}:`, error);
                reject(error);
            }
        });
    }
    
    /**
     * Get next announcement based on loket rotation
     */
    getNextAnnouncementByRotation() {
        if (this.announcementQueue.length === 0) return null;
        
        // First, try to get announcement from next loket in rotation
        const nextLoket = this.getNextLoketInRotation();
        
        if (nextLoket) {
            const nextFromRotation = this.announcementQueue.find(
                ann => ann.loketNumber === nextLoket
            );
            
            if (nextFromRotation) {
                return nextFromRotation;
            }
        }
        
        // If no announcement from expected loket, get highest priority
        return this.announcementQueue.reduce((highest, current) => {
            const priorityOrder = { 'high': 3, 'normal': 2, 'low': 1 };
            const currentPriority = priorityOrder[current.priority] || 2;
            const highestPriority = priorityOrder[highest.priority] || 2;
            
            if (currentPriority > highestPriority) return current;
            if (currentPriority === highestPriority && current.timestamp < highest.timestamp) return current;
            
            return highest;
        });
    }
    
    /**
     * Make the actual announcement
     */
    async makeAnnouncement(announcement) {
        return new Promise((resolve, reject) => {
            try {
                if (!this.queueTTS) {
                    throw new Error('QueueTTS not initialized');
                }
                
                console.log(`🔊 ANNOUNCING: ${announcement.ticketCode} → Loket ${announcement.loketNumber}`);
                
                // Make the announcement
                const success = this.queueTTS.announceTicket(
                    announcement.ticketCode, 
                    announcement.loketNumber
                );
                
                if (success) {
                    // Wait for announcement to complete
                    setTimeout(() => {
                        console.log(`✅ COMPLETED: ${announcement.ticketCode} → Loket ${announcement.loketNumber}`);
                        resolve();
                    }, this.announcementDuration);
                } else {
                    throw new Error('TTS announcement failed');
                }
                
            } catch (error) {
                console.error(`❌ FAILED: ${announcement.ticketCode} → Loket ${announcement.loketNumber}:`, error);
                
                // Retry logic
                announcement.attempts++;
                if (announcement.attempts < announcement.maxAttempts) {
                    console.log(`🔄 RETRY ${announcement.attempts}/${announcement.maxAttempts}: ${announcement.ticketCode}`);
                    // Re-add to queue for retry
                    setTimeout(() => {
                        this.announcementQueue.push(announcement);
                    }, 1000);
                }
                
                reject(error);
            }
        });
    }
    
    /**
     * Start queue processor
     */
    startQueueProcessor() {
        setInterval(() => {
            this.processQueue();
        }, this.processingDelay);
        
        console.log('🚀 Queue processor started');
    }
    
    /**
     * Get queue status
     */
    getQueueStatus() {
        return {
            queueLength: this.announcementQueue.length,
            isProcessing: this.isProcessing,
            currentRotation: this.loketRotation,
            nextLoketIndex: this.currentLoketIndex,
            nextLoket: this.loketRotation[this.currentLoketIndex] || null
        };
    }
    
    /**
     * Clear queue (emergency)
     */
    clearQueue() {
        this.announcementQueue = [];
        console.log('🧹 Queue cleared');
    }
    
    /**
     * Remove specific announcement
     */
    removeFromQueue(announcementId) {
        const initialLength = this.announcementQueue.length;
        this.announcementQueue = this.announcementQueue.filter(
            ann => ann.id !== announcementId
        );
        
        const removed = initialLength - this.announcementQueue.length;
        if (removed > 0) {
            console.log(`🗑️ Removed ${removed} announcement(s) from queue`);
        }
        
        return removed > 0;
    }
    
    /**
     * Set announcement duration (for timing)
     */
    setAnnouncementDuration(duration) {
        this.announcementDuration = duration;
        console.log(`⏱️ Announcement duration set to ${duration}ms`);
    }
    
    /**
     * Add high priority announcement (emergency)
     */
    addHighPriority(ticketCode, loketNumber) {
        return this.addToQueue(ticketCode, loketNumber, 'high');
    }
    
    /**
     * Get next announcement preview
     */
    getNextAnnouncement() {
        return this.getNextAnnouncementByRotation();
    }
}

// Global instance
window.AnnouncementManager = AnnouncementManager;

// Auto-initialize if in display environment
if (typeof document !== 'undefined') {
    document.addEventListener('DOMContentLoaded', function() {
        // Only initialize on display pages, not loket pages
        if (window.location.pathname.includes('/display/') || 
            window.location.pathname.includes('display') ||
            document.title.includes('Display')) {
            
            // Wait a bit for other scripts to load
            setTimeout(() => {
                window.announcementManager = new AnnouncementManager();
                console.log('🎯 Global AnnouncementManager initialized for display - Backend queue processor active');
            }, 1000);
        }
    });
}
