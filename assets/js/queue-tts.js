/**
 * Queue TTS System - Text-to-Speech untuk Sistem Pemanggilan Antrian
 * Format: "Nomor antrian. Huruf [HURUF]. Angka [ANGKA]. Silahkan menuju loket [ANGKA]."
 */

class QueueTTS {
    constructor() {
        this.isEnabled = 'speechSynthesis' in window;
        this.defaultSettings = {
            lang: 'id-ID',
            rate: 0.8,  // Slower for better clarity and understanding
            pitch: 1.0,
            volume: 1.0
        };
        
        console.log('QueueTTS initialized. Speech synthesis available:', this.isEnabled);
    }

    /**
     * Main function to announce queue ticket
     * @param {string} ticketCode - Kode antrian (contoh: "A1", "D5", "G12")
     * @param {number} loketNumber - Nomor loket tujuan
     */
    announceTicket(ticketCode, loketNumber) {
        console.log('🎯 QueueTTS.announceTicket called:', { ticketCode, loketNumber, isEnabled: this.isEnabled });
        
        if (!this.isEnabled) {
            console.error('❌ Speech synthesis not supported');
            return false;
        }

        if (!ticketCode || !loketNumber) {
            console.error('❌ Invalid input: ticketCode and loketNumber required');
            return false;
        }
        
        // Check if speech synthesis is actually available
        if (!window.speechSynthesis) {
            console.error('❌ speechSynthesis not available in window');
            return false;
        }

        // Ensure loketNumber is a valid integer
        const validLoketNumber = parseInt(loketNumber, 10);
        if (isNaN(validLoketNumber) || validLoketNumber < 1) {
            console.error('Invalid loket number:', loketNumber);
            return false;
        }

        console.log('Announcing ticket:', ticketCode, 'to loket:', validLoketNumber);

        // Parse ticket code
        const parsedTicket = this.parseTicketCode(ticketCode);
        if (!parsedTicket) {
            console.error('Invalid ticket code format:', ticketCode);
            return false;
        }

        // Convert numbers to Indonesian words
        const numberInWords = this.numberToIndonesian(parsedTicket.number);
        const loketInWords = this.numberToIndonesian(validLoketNumber);

        // Debug logging
        console.log('Number conversion debug:', {
            ticketNumber: parsedTicket.number,
            numberInWords: numberInWords,
            loketNumber: validLoketNumber,
            loketInWords: loketInWords
        });

        // Fallback if loket conversion fails
        const finalLoketWords = loketInWords || validLoketNumber.toString();

        // Create TTS text - without "Huruf" and "Angka" descriptors
        const ttsText = `Nomor antrian ${parsedTicket.letter} ${numberInWords}. Silahkan menuju loket ${finalLoketWords}.`;
        
        console.log('TTS Text:', ttsText);

        // Speak the announcement
        this.speak(ttsText);
        
        return true;
    }

    /**
     * Parse ticket code into letter and number
     * @param {string} ticketCode - Kode antrian (contoh: "A1", "D5", "G12")
     * @returns {object|null} - {letter: string, number: number}
     */
    parseTicketCode(ticketCode) {
        if (!ticketCode || typeof ticketCode !== 'string') {
            return null;
        }

        // Extract letter and number from ticket code
        const match = ticketCode.match(/^([A-Z])(\d+)$/);
        if (!match) {
            return null;
        }

        // Apply letter pronunciation mapping for clarity
        const letterMap = {
            A: 'A', B: 'B', C: 'C', D: 'D', E: 'E', F: 'F', G: 'Ge', H: 'H',
            I: 'I', J: 'J', K: 'K', L: 'L', M: 'M', N: 'N', O: 'O', P: 'P',
            Q: 'Q', R: 'R', S: 'S', T: 'T', U: 'U', V: 'V', W: 'W', X: 'X',
            Y: 'Y', Z: 'Z'
        };

        return {
            letter: letterMap[match[1]] || match[1],
            number: parseInt(match[2], 10)
        };
    }

    /**
     * Convert number to Indonesian words
     * @param {number} num - Angka yang akan dikonversi
     * @returns {string} - Angka dalam bahasa Indonesia
     */
    numberToIndonesian(num) {
        // Add debugging
        console.log('Converting number to Indonesian:', num, 'Type:', typeof num);
        
        if (!Number.isInteger(num) || num < 0) {
            console.log('Invalid number for conversion:', num);
            return '';
        }

        if (num === 0) return 'nol';

        const units = ['', 'satu', 'dua', 'tiga', 'empat', 'lima', 'enam', 'tujuh', 'delapan', 'sembilan'];
        
        // Handle numbers 1-99
        const convertUnderHundred = (n) => {
            if (n < 10) return units[n];
            if (n === 10) return 'sepuluh';
            if (n === 11) return 'sebelas';
            if (n < 20) return `${units[n - 10]} belas`;
            
            const tens = Math.floor(n / 10);
            const remainder = n % 10;
            
            if (remainder === 0) {
                return `${units[tens]} puluh`;
            } else {
                return `${units[tens]} puluh ${units[remainder]}`;
            }
        };

        // Handle numbers 1-999
        const convertUnderThousand = (n) => {
            if (n < 100) return convertUnderHundred(n);
            
            const hundreds = Math.floor(n / 100);
            const remainder = n % 100;
            
            let result = '';
            if (hundreds === 1) {
                result = 'seratus';
            } else {
                result = `${units[hundreds]} ratus`;
            }
            
            if (remainder > 0) {
                result += ` ${convertUnderHundred(remainder)}`;
            }
            
            return result;
        };

        // Handle numbers up to 9999
        if (num < 1000) {
            const result = convertUnderThousand(num);
            console.log('Number < 1000, result:', result);
            return result;
        }
        
        if (num === 1000) return 'seribu';
        
        if (num < 2000) {
            const remainder = num - 1000;
            return `seribu ${convertUnderThousand(remainder)}`;
        }
        
        if (num < 10000) {
            const thousands = Math.floor(num / 1000);
            const remainder = num % 1000;
            
            let result = `${units[thousands]} ribu`;
            if (remainder > 0) {
                result += ` ${convertUnderThousand(remainder)}`;
            }
            
            return result;
        }

        // For numbers >= 10000, spell out digits
        const result = num.toString().split('').map(digit => units[parseInt(digit)]).join(' ');
        console.log('Number >= 10000, spelled out:', result);
        return result;
    }

    /**
     * Speak text using speechSynthesis
     * @param {string} text - Teks yang akan diucapkan
     * @param {object} options - Pengaturan TTS (optional)
     */
    speak(text, options = {}) {
        console.log('🔊 QueueTTS.speak called:', { text, options, isEnabled: this.isEnabled });
        
        if (!this.isEnabled) {
            console.error('❌ Speech synthesis not supported in speak method');
            return;
        }

        // Stop any current speech
        speechSynthesis.cancel();
        
        // Wait a bit for cancel to take effect
        setTimeout(() => {
            // Create utterance
            const utterance = new SpeechSynthesisUtterance(text);
            
            // Apply settings
            utterance.lang = options.lang || this.defaultSettings.lang;
            utterance.rate = options.rate || this.defaultSettings.rate;
            utterance.pitch = options.pitch || this.defaultSettings.pitch;
            utterance.volume = options.volume || this.defaultSettings.volume;

            // Try to set Indonesian voice
            this.setIndonesianVoice(utterance);

            // Event handlers
            utterance.onstart = () => {
                console.log('✅ TTS STARTED:', text);
            };

            utterance.onend = () => {
                console.log('✅ TTS COMPLETED:', text);
            };

            utterance.onerror = (event) => {
                console.error('❌ TTS ERROR:', event.error);
            };

            // Speak
            console.log('🎤 Calling speechSynthesis.speak...');
            speechSynthesis.speak(utterance);
        }, 100); // 100ms delay after cancel
    }

    /**
     * Set Indonesian voice if available
     * @param {SpeechSynthesisUtterance} utterance - Utterance object
     */
    setIndonesianVoice(utterance) {
        try {
            const voices = speechSynthesis.getVoices();
            
            // Find Indonesian voice
            const indonesianVoice = voices.find(voice => {
                const lang = voice.lang.toLowerCase();
                const name = voice.name.toLowerCase();
                
                return lang.startsWith('id') || 
                       name.includes('indonesia') || 
                       name.includes('bahasa');
            });

            if (indonesianVoice) {
                utterance.voice = indonesianVoice;
                console.log('Using Indonesian voice:', indonesianVoice.name);
            } else {
                console.log('Indonesian voice not found, using default');
            }
        } catch (error) {
            console.error('Error setting voice:', error);
        }
    }

    /**
     * Get available voices
     * @returns {array} - Array of available voices
     */
    getAvailableVoices() {
        if (!this.isEnabled) return [];
        return speechSynthesis.getVoices();
    }

    /**
     * Stop current speech
     */
    stop() {
        if (this.isEnabled) {
            speechSynthesis.cancel();
        }
    }

    /**
     * Test function with sample announcements
     */
    test() {
        console.log('Testing QueueTTS with sample announcements...');
        
        const testCases = [
            { ticket: 'A1', loket: 1 },
            { ticket: 'D5', loket: 2 },
            { ticket: 'G12', loket: 3 }
        ];

        testCases.forEach((testCase, index) => {
            setTimeout(() => {
                console.log(`Test ${index + 1}:`, testCase);
                this.announceTicket(testCase.ticket, testCase.loket);
            }, index * 8000); // 8 second delay between tests
        });
    }
}

// Usage Examples:
/*
// Initialize TTS system
const queueTTS = new QueueTTS();

// Announce single ticket
queueTTS.announceTicket('A1', 1);
queueTTS.announceTicket('D5', 2);
queueTTS.announceTicket('G12', 3);

// Test all examples
queueTTS.test();

// Stop current announcement
queueTTS.stop();

// Check available voices
console.log('Available voices:', queueTTS.getAvailableVoices());
*/

// Auto-initialize if needed
if (typeof window !== 'undefined') {
    window.QueueTTS = QueueTTS;
    console.log('QueueTTS class available globally');
}
