/*if (document.querySelector('.modal-wrapper'))
    {
        // Open the modal
        document.querySelectorAll('.modal-trigger').forEach(btn => {
            toggleModal('add', btn);
        });
        
        // close the modal
        document.querySelectorAll('.close-modal').forEach(btn => {
            toggleModal('remove', btn);
        });
    }
    
    new DataTable ( '#example', {
        layout: {
            topStart: {
                buttons: ['copy', 'csv', 'excel', 'pdf', 'print']
            }
        }
    });*/

/*    new DataTable('#example', {
        layout: {
            topStart: {
                buttons: ['copy', 'csv', 'excel', 'pdf', 'print']
            }
        }
    });*/

    
    $(document).ready(function() {
        $('#example').DataTable({
            dom: 'Bfrtip', // B stands for Buttons
            buttons: [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ]
        });
    });