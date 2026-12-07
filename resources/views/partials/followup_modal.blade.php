<!-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Follow-up Modal</title>
    <style>
        .modal-content {
            border-radius: 1rem;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            border: none;
        }
        .modal-header {
            background-color: #aec736 !important;
            color: white;
            border-top-left-radius: 1rem;
            border-top-right-radius: 1rem;
            border-bottom: none;
            display: flex;
            align-items: center;
        }
        .modal-body {
            padding: 1.5rem;
        }
        .list-group-item {
            border-color: #e9ecef;
            transition: background-color 0.2s ease-in-out;
        }
        .list-group-item:hover {
            background-color: #f8f9fa;
        }
        .btn-custom-primary {
            background-color: #aec736;
            color: white;
            border: none;
            font-weight: 600;
            padding: 0.75rem 1.25rem;
            border-radius: 0.75rem;
            transition: transform 0.2s ease, background-color 0.2s ease;
        }
        .btn-custom-primary:hover {
            background-color: #93a62f;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(174, 199, 54, 0.2);
        }
        .btn-primary {
            --bs-btn-bg: #aec736;
            --bs-btn-border-color: #aec736;
            --bs-btn-hover-bg: #93a62f;
            --bs-btn-hover-border-color: #93a62f;
            --bs-btn-active-bg: #80902a;
            --bs-btn-active-border-color: #80902a;
            --bs-btn-disabled-bg: #aec736;
            --bs-btn-disabled-border-color: #aec736;
        }
        .badge-type {
            font-size: 0.7rem;
            padding: 0.25rem 0.5rem;
            border-radius: 0.5rem;
        }
        .type-contact {
            background-color: #e3f2fd;
            color: #1976d2;
        }
        .type-lead {
            background-color: #f3e5f5;
            color: #7b1fa2;
        }
    </style>
</head>
<body>
    <div class="modal fade" id="followUpAlertModal" tabindex="-1" aria-labelledby="followUpAlertModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header text-white">
                    <h5 class="modal-title" id="followUpAlertModalLabel">🔔 Today's Follow-ups!</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="text-muted">You have follow-ups scheduled for today. Don't forget to check them!</p>
                    <ul class="list-group list-group-flush" id="followUpList">
                        {{-- Follow-ups will be dynamically added here --}}
                    </ul>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <a href="{{ route('activities.index') }}" class="btn btn-primary w-100">Go to Activities</a>
                </div>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const todayFollowUps = @json($todayFollowUps ?? []);
            
            if (todayFollowUps.length > 0) {
                const list = document.getElementById('followUpList');
                if (list) {
                    list.innerHTML = '';

                    todayFollowUps.forEach(followUp => {
                        const remarks = followUp.remarks ? followUp.remarks : 'No remarks.';
                        let name = 'N/A';
                        let type = 'N/A';
                        let typeClass = '';

                        // Check if it's a contact follow-up
                        if (followUp.contact && followUp.contact.name) {
                            name = followUp.contact.name;
                            type = 'Contact';
                            typeClass = 'type-contact';
                        } 
                        // Check if it's a lead follow-up
                        else if (followUp.lead && followUp.lead.name) {
                            name = followUp.lead.name;
                            type = 'Lead';
                            typeClass = 'type-lead';
                        }
                        
                        const listItem = document.createElement('li');
                        listItem.className = 'list-group-item';
                        listItem.innerHTML = `
                            <div class="d-flex w-100 justify-content-between align-items-center mb-2">
                                <h6 class="mb-0 fw-bold">${followUp.status}</h6>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge badge-type ${typeClass}">${type}</span>
                                    <small class="text-muted">${new Date(followUp.follow_up_date).toLocaleDateString()}</small>
                                </div>
                            </div>
                            <p class="mb-1 text-muted small">${remarks}</p>
                            <small class="text-muted fw-medium">${name}</small>
                        `;
                        list.appendChild(listItem);
                    });

                    const myModal = new bootstrap.Modal(document.getElementById('followUpAlertModal'));
                    myModal.show();
                }
            }
            
            const followUpModal = document.getElementById('followUpAlertModal');
            if (followUpModal) {
                followUpModal.addEventListener('hidden.bs.modal', function() {
                    document.body.classList.remove('modal-open');
                    document.body.style.overflow = '';
                    document.body.style.paddingRight = '';
                    const backdrop = document.querySelector('.modal-backdrop');
                    if (backdrop) {
                        backdrop.remove();
                    }
                });
            }
        });
    </script>
</body>
</html> -->