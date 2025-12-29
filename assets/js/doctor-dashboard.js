$(document).ready(function() {
    // Set minimum date to today
    const today = new Date().toISOString().split('T')[0];
    $('#date').attr('min', today);
    
    // Toggle notes section - utility function for UI behavior
    $(document).on('click', '.toggle-notes', function() {
        $userId = $(this).data('user-id');
        $notesSection = $(this).closest('.appointment-card').find('.notes-section');
        
        if ($notesSection.is(':visible')) {
            $notesSection.hide();
            $(this).text('View/Add Notes');
        } else {
            $notesSection.show();
            $(this).text('Hide Notes');
            // Load previous notes if not loaded yet
            if (!$notesSection.find('.previous-notes-content').hasClass('loaded')) {
                loadPreviousNotes($userId, $notesSection.find('.previous-notes-content'));
            }
        }
    });
});