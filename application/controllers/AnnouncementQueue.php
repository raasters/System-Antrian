<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Announcement Queue Controller
 * Manages centralized announcement queue for multiple lokets
 */
class AnnouncementQueue extends CI_Controller {

    private $queue_file;

    public function __construct() {
        parent::__construct();
        $this->load->model('Antrian_model');
        $this->load->helper('file');
        
        // Queue file path
        $this->queue_file = APPPATH . 'cache/announcement_queue.json';
        
        // Ensure cache directory exists
        if (!is_dir(APPPATH . 'cache')) {
            mkdir(APPPATH . 'cache', 0755, true);
        }
        
        // Initialize queue file if not exists
        if (!file_exists($this->queue_file)) {
            $this->save_queue([]);
        }
    }

    /**
     * Add announcement to queue
     */
    public function add_to_queue() {
        header('Content-Type: application/json');
        
        try {
            $input = json_decode($this->input->raw_input_stream, true);
            
            if (!$input) {
                $input = [
                    'ticket_code' => $this->input->post('ticket_code'),
                    'loket_number' => $this->input->post('loket_number'),
                    'priority' => $this->input->post('priority') ?: 'normal'
                ];
            }
            
            // Validate input
            if (empty($input['ticket_code']) || empty($input['loket_number'])) {
                echo json_encode([
                    'success' => false,
                    'message' => 'Ticket code and loket number required'
                ]);
                return;
            }
            
            // Create announcement entry
            $announcement = [
                'id' => uniqid('ann_', true),
                'ticket_code' => $input['ticket_code'],
                'loket_number' => intval($input['loket_number']),
                'priority' => $input['priority'] ?: 'normal',
                'timestamp' => date('Y-m-d H:i:s'),
                'created_at' => time(),
                'attempts' => 0,
                'max_attempts' => 3,
                'status' => 'pending' // pending, processing, completed, failed
            ];
            
            // Load current queue
            $queue = $this->load_queue();
            
            // Add to queue based on priority
            if ($announcement['priority'] === 'high') {
                array_unshift($queue, $announcement);
            } else {
                array_push($queue, $announcement);
            }
            
            // Save queue
            $this->save_queue($queue);
            
            // Log the addition
            log_message('info', "Announcement added to queue: {$input['ticket_code']} → Loket {$input['loket_number']}");
            
            echo json_encode([
                'success' => true,
                'message' => 'Added to announcement queue',
                'data' => [
                    'announcement_id' => $announcement['id'],
                    'queue_position' => count($queue),
                    'ticket_code' => $announcement['ticket_code'],
                    'loket_number' => $announcement['loket_number']
                ]
            ]);
            
        } catch (Exception $e) {
            log_message('error', 'Error adding to announcement queue: ' . $e->getMessage());
            
            echo json_encode([
                'success' => false,
                'message' => 'Error adding to queue: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Get next announcement from queue (with rotation)
     */
    public function get_next_announcement() {
        header('Content-Type: application/json');
        
        try {
            $queue = $this->load_queue();
            
            if (empty($queue)) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Queue is empty',
                    'data' => null
                ]);
                return;
            }
            
            // Get loket rotation
            $rotation = $this->get_loket_rotation($queue);
            $next_loket = $this->get_next_loket_in_rotation($rotation);
            
            log_message('info', "📋 Queue status: " . count($queue) . " items, Rotation: [" . implode(', ', $rotation) . "], Next loket: {$next_loket}");
            
            // Find next announcement based on rotation
            $next_announcement = null;
            
            // Strategy: Always try rotation first, then fallback to priority
            if ($next_loket) {
                foreach ($queue as $index => $announcement) {
                    if ($announcement['loket_number'] == $next_loket && $announcement['status'] == 'pending') {
                        $next_announcement = $announcement;
                        $next_announcement['queue_index'] = $index;
                        log_message('info', "✅ ROTATION: Found {$announcement['ticket_code']} for loket {$next_loket}");
                        break;
                    }
                }
            }
            
            // If no announcement from expected loket, get highest priority from any loket
            if (!$next_announcement) {
                $next_announcement = $this->get_highest_priority_announcement($queue);
                if ($next_announcement) {
                    log_message('info', "⚡ FALLBACK: No ticket for rotation loket {$next_loket}, using {$next_announcement['ticket_code']} from loket {$next_announcement['loket_number']}");
                }
            }
            
            if ($next_announcement) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Next announcement found',
                    'data' => $next_announcement
                ]);
            } else {
                echo json_encode([
                    'success' => true,
                    'message' => 'No pending announcements',
                    'data' => null
                ]);
            }
            
        } catch (Exception $e) {
            log_message('error', 'Error getting next announcement: ' . $e->getMessage());
            
            echo json_encode([
                'success' => false,
                'message' => 'Error getting next announcement: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Mark announcement as processing/completed/failed
     */
    public function update_announcement_status() {
        header('Content-Type: application/json');
        
        try {
            $input = json_decode($this->input->raw_input_stream, true);
            
            if (!$input) {
                $input = [
                    'announcement_id' => $this->input->post('announcement_id'),
                    'status' => $this->input->post('status')
                ];
            }
            
            $announcement_id = $input['announcement_id'];
            $status = $input['status']; // processing, completed, failed
            
            if (empty($announcement_id) || empty($status)) {
                echo json_encode([
                    'success' => false,
                    'message' => 'Announcement ID and status required'
                ]);
                return;
            }
            
            $queue = $this->load_queue();
            $updated = false;
            
            foreach ($queue as &$announcement) {
                if ($announcement['id'] === $announcement_id) {
                    $announcement['status'] = $status;
                    $announcement['updated_at'] = time();
                    
                    if ($status === 'failed') {
                        $announcement['attempts'] = ($announcement['attempts'] ?? 0) + 1;
                    }
                    
                    $updated = true;
                    break;
                }
            }
            
            if ($updated) {
                // Remove completed or failed (max attempts) announcements
                if ($status === 'completed' || 
                    ($status === 'failed' && ($announcement['attempts'] ?? 0) >= ($announcement['max_attempts'] ?? 3))) {
                    
                    $queue = array_filter($queue, function($ann) use ($announcement_id) {
                        return $ann['id'] !== $announcement_id;
                    });
                    $queue = array_values($queue); // Re-index
                }
                
                $this->save_queue($queue);
                
                echo json_encode([
                    'success' => true,
                    'message' => "Announcement status updated to: {$status}",
                    'data' => [
                        'announcement_id' => $announcement_id,
                        'status' => $status,
                        'queue_length' => count($queue)
                    ]
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Announcement not found in queue'
                ]);
            }
            
        } catch (Exception $e) {
            log_message('error', 'Error updating announcement status: ' . $e->getMessage());
            
            echo json_encode([
                'success' => false,
                'message' => 'Error updating status: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Get queue status
     */
    public function get_queue_status() {
        header('Content-Type: application/json');
        
        try {
            $queue = $this->load_queue();
            $rotation = $this->get_loket_rotation($queue);
            
            // Get current rotation index
            $rotation_file = APPPATH . 'cache/loket_rotation_index.txt';
            $current_rotation_index = 0;
            if (file_exists($rotation_file)) {
                $current_rotation_index = intval(file_get_contents($rotation_file));
            }
            
            $next_loket = null;
            if (!empty($rotation)) {
                $next_loket = $rotation[$current_rotation_index % count($rotation)];
            }
            
            echo json_encode([
                'success' => true,
                'data' => [
                    'queue_length' => count($queue),
                    'pending_count' => count(array_filter($queue, function($ann) {
                        return $ann['status'] === 'pending';
                    })),
                    'processing_count' => count(array_filter($queue, function($ann) {
                        return $ann['status'] === 'processing';
                    })),
                    'loket_rotation' => $rotation,
                    'current_rotation_index' => $current_rotation_index,
                    'next_loket' => $next_loket,
                    'queue_items' => array_slice($queue, 0, 10), // First 10 items
                    'debug_info' => [
                        'queue_file_exists' => file_exists($this->queue_file),
                        'rotation_file_exists' => file_exists($rotation_file),
                        'timestamp' => date('Y-m-d H:i:s')
                    ]
                ]
            ]);
            
        } catch (Exception $e) {
            echo json_encode([
                'success' => false,
                'message' => 'Error getting queue status: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Clear queue (emergency)
     */
    public function clear_queue() {
        header('Content-Type: application/json');
        
        try {
            $this->save_queue([]);
            
            log_message('info', 'Announcement queue cleared');
            
            echo json_encode([
                'success' => true,
                'message' => 'Queue cleared successfully'
            ]);
            
        } catch (Exception $e) {
            echo json_encode([
                'success' => false,
                'message' => 'Error clearing queue: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Load queue from file
     */
    private function load_queue() {
        if (!file_exists($this->queue_file)) {
            return [];
        }
        
        $content = file_get_contents($this->queue_file);
        $queue = json_decode($content, true);
        
        return is_array($queue) ? $queue : [];
    }

    /**
     * Save queue to file
     */
    private function save_queue($queue) {
        $json = json_encode($queue, JSON_PRETTY_PRINT);
        file_put_contents($this->queue_file, $json, LOCK_EX);
    }

    /**
     * Get loket rotation from queue
     */
    private function get_loket_rotation($queue) {
        $lokets = [];
        
        foreach ($queue as $announcement) {
            if (!in_array($announcement['loket_number'], $lokets)) {
                $lokets[] = $announcement['loket_number'];
            }
        }
        
        sort($lokets);
        return $lokets;
    }

    /**
     * Get next loket in rotation with persistent file-based tracking
     */
    private function get_next_loket_in_rotation($rotation) {
        if (empty($rotation)) return null;
        
        $rotation_file = APPPATH . 'cache/loket_rotation_index.txt';
        
        // Get current index from file
        $current_index = 0;
        if (file_exists($rotation_file)) {
            $current_index = intval(file_get_contents($rotation_file));
        }
        
        // Get next loket
        $next_loket = $rotation[$current_index % count($rotation)];
        
        // Update index for next call
        $next_index = ($current_index + 1) % count($rotation);
        file_put_contents($rotation_file, $next_index, LOCK_EX);
        
        log_message('info', "Loket rotation: Index {$current_index} → Loket {$next_loket} → Next index {$next_index}");
        
        return $next_loket;
    }

    /**
     * Get highest priority announcement
     */
    private function get_highest_priority_announcement($queue) {
        $pending_queue = array_filter($queue, function($ann) {
            return $ann['status'] === 'pending';
        });
        
        if (empty($pending_queue)) return null;
        
        $priority_order = ['high' => 3, 'normal' => 2, 'low' => 1];
        
        $highest = null;
        $highest_priority = 0;
        $earliest_time = PHP_INT_MAX;
        
        foreach ($pending_queue as $index => $announcement) {
            $priority_value = $priority_order[$announcement['priority']] ?? 2;
            $created_time = $announcement['created_at'] ?? time();
            
            if ($priority_value > $highest_priority || 
                ($priority_value == $highest_priority && $created_time < $earliest_time)) {
                
                $highest = $announcement;
                $highest['queue_index'] = $index;
                $highest_priority = $priority_value;
                $earliest_time = $created_time;
            }
        }
        
        return $highest;
    }
}
