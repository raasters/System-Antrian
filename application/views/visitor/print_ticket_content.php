<div class="ticket" style="width: 80mm; height: 100mm; max-width: 80mm; max-height: 100mm; margin: 0 auto; background: white; border: 1px solid #ddd; padding: 15px; box-sizing: border-box; text-align: center; overflow: hidden; display: flex; flex-direction: column; justify-content: space-between; font-family: 'Courier New', monospace;">
    <!-- Logo -->
    <div class="logo" style="text-align: center; margin-bottom: 8px; padding: 5px 0; flex-shrink: 0;">
        <img src="<?= base_url('assets/images/logo-rsud.jpg') ?>" alt="Logo RSUD" style="width: 60px; height: 60px; object-fit: contain; border-radius: 8px;" onerror="this.style.display='none'">
    </div>
    
    <!-- Hospital Name -->
    <div class="hospital-name" style="font-size: 14px; font-weight: bold; color: #1e40af; margin-bottom: 8px; line-height: 1.2; flex-shrink: 0;">RSUD R.A. KARTINI JEPARA</div>
    
    <!-- Ticket Number -->
    <div class="ticket-number" style="font-size: 32px; font-weight: 900; color: #1e40af; margin-bottom: 8px; letter-spacing: 2px; font-family: 'Courier New', monospace; flex-shrink: 0;"><?= isset($ticket->ticket_no) ? $ticket->ticket_no : 'ERROR: No Ticket Number' ?></div>
    
    <!-- Thank You Message -->
    <div class="thank-you" style="font-size: 12px; color: #6b7280; margin-bottom: 8px; flex-shrink: 0;">Terima Kasih</div>
    
    <!-- Date Information -->
    <div class="date-info" style="font-size: 12px; color: #6b7280; margin: 10px 0 15px 0; flex-shrink: 0;">
        <?= date('d/m/Y') ?>
    </div>
</div>
