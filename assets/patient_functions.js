// Patient Functions JavaScript

// Global variables
let currentPatientId = null;

// Function to open the add patient modal
function openAddPatientModal() {
    currentPatientId = null;
    document.getElementById('patientModalTitle').textContent = 'Ajouter un nouveau patient';
    document.getElementById('patientForm').reset();
    document.getElementById('patientId').value = '';
    setFormMode('edit'); // Enable editing for new patient
    openModal('patientModal');
}

// Function to open the view patient modal
function openViewPatientModal(patientId) {
    currentPatientId = patientId;
    document.getElementById('patientModalTitle').textContent = 'Détails du patient';
    loadPatientData(patientId, 'view');
    openModal('patientModal');
}

// Function to open the edit patient modal
function openEditPatientModal(patientId) {
    currentPatientId = patientId;
    document.getElementById('patientModalTitle').textContent = 'Modifier le patient';
    loadPatientData(patientId, 'edit');
    openModal('patientModal');
}

// Function to load patient data into the modal
function loadPatientData(patientId, mode) {
    fetch('patient_ajax.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'action=get_patient&patient_id=' + patientId
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const patient = data.patient;
            
            // Fill form fields
            document.getElementById('firstName').value = patient.first_name || '';
            document.getElementById('lastName').value = patient.last_name || '';
            document.getElementById('birthDate').value = patient.birth_date || '';
            document.getElementById('gender').value = patient.gender || '';
            document.getElementById('email').value = patient.email || '';
            document.getElementById('phone').value = patient.phone || '';
            document.getElementById('address').value = patient.address || '';
            document.getElementById('city').value = patient.city || '';
            document.getElementById('postalCode').value = patient.postal_code || '';
            document.getElementById('country').value = patient.country || 'France';
            document.getElementById('socialSecurityNumber').value = patient.social_security_number || '';
            document.getElementById('occupation').value = patient.occupation || '';
            document.getElementById('familySituation').value = patient.family_situation || '';
            document.getElementById('childrenCount').value = patient.children_count || '';
            document.getElementById('referringDoctor').value = patient.referring_doctor || '';
            document.getElementById('doctorContact').value = patient.doctor_contact || '';
            document.getElementById('insuranceCompany').value = patient.insurance_company || '';
            document.getElementById('insuranceNumber').value = patient.insurance_number || '';
            document.getElementById('medicalHistory').value = patient.medical_history || '';
            document.getElementById('currentMedications').value = patient.current_medications || '';
            document.getElementById('knownAllergies').value = patient.known_allergies || '';
            document.getElementById('lifestyleHabits').value = patient.lifestyle_habits || '';
            document.getElementById('initialComplaint').value = patient.initial_complaint || '';
            document.getElementById('status').value = patient.status || 'active';
            
            // Set form mode (view or edit)
            setFormMode(mode);
        } else {
            showNotification('Erreur lors du chargement des données du patient: ' + data.message, 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Erreur lors du chargement des données du patient', 'error');
    });
}

// Function to set form mode (view or edit)
function setFormMode(mode) {
    const isViewMode = mode === 'view';
    const formElements = document.querySelectorAll('#patientForm input, #patientForm select, #patientForm textarea');
    
    formElements.forEach(element => {
        if (element.id !== 'patientId') {
            element.disabled = isViewMode;
        }
    });
    
    // Show/hide appropriate buttons
    document.getElementById('savePatientBtn').style.display = isViewMode ? 'none' : 'inline-block';
    document.getElementById('editPatientBtn').style.display = isViewMode ? 'inline-block' : 'none';
    document.getElementById('deletePatientBtn').style.display = isViewMode ? 'inline-block' : 'none';
    document.getElementById('closePatientBtn').style.display = 'inline-block';
}

// Function to save patient data
function savePatient() {
    const formData = new FormData(document.getElementById('patientForm'));
    formData.append('action', 'save_patient');
    
    if (currentPatientId) {
        formData.append('patientId', currentPatientId);
    }
    
    fetch('patient_ajax.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification('Patient enregistré avec succès!', 'success');
            closeModal('patientModal');
            // Refresh the patient list
            refreshPatients();
        } else {
            showNotification('Erreur lors de l\'enregistrement: ' + data.message, 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Erreur lors de l\'enregistrement du patient', 'error');
    });
}

// Function to delete a patient
function deletePatient() {
    if (!currentPatientId) {
        showNotification('Aucun patient sélectionné', 'error');
        return;
    }
    
    if (confirm('Êtes-vous sûr de vouloir supprimer ce patient ? Cette action est irréversible.')) {
        fetch('patient_ajax.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'action=delete_patient&patient_id=' + currentPatientId
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showNotification('Patient supprimé avec succès!', 'success');
                closeModal('patientModal');
                // Refresh the patient list
                refreshPatients();
            } else {
                showNotification('Erreur lors de la suppression: ' + data.message, 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Erreur lors de la suppression du patient', 'error');
        });
    }
}

// Function to view patient appointments
function viewPatientAppointments(patientId) {
    currentPatientId = patientId;
    document.getElementById('patientModalTitle').textContent = 'Rendez-vous du patient';
    loadPatientAppointments(patientId);
    openModal('patientModal');
}

// Function to load patient appointments
function loadPatientAppointments(patientId) {
    fetch('patient_ajax.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'action=get_appointments&patient_id=' + patientId
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Clear the form and show appointments
            const formContainer = document.querySelector('#patientForm').parentElement;
            formContainer.innerHTML = `
                <div class="mb-6">
                    <h4 class="text-lg font-medium text-gray-900 mb-4">Rendez-vous du patient</h4>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead>
                                <tr>
                                    <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                    <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Heure</th>
                                    <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                                    <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                                    <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                ${data.appointments.map(appointment => `
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${appointment.appointment_date}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${appointment.start_time} - ${appointment.end_time}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${appointment.appointment_type}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-${getStatusColor(appointment.status)}-100 text-${getStatusColor(appointment.status)}-800">
                                                ${appointment.status}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <button onclick="viewAppointmentDetails(${appointment.id})" class="text-blue-600 hover:text-blue-900 mr-2">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button onclick="editAppointment(${appointment.id})" class="text-gray-600 hover:text-gray-900">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                        </td>
                                    </tr>
                                `).join('')}
                                ${data.appointments.length === 0 ? `
                                    <tr>
                                        <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500">
                                            Aucun rendez-vous trouvé pour ce patient
                                        </td>
                                    </tr>
                                ` : ''}
                            </tbody>
                        </table>
                    </div>
                </div>
            `;
            
            // Hide save button and show close button only
            document.getElementById('savePatientBtn').style.display = 'none';
            document.getElementById('editPatientBtn').style.display = 'none';
            document.getElementById('deletePatientBtn').style.display = 'none';
        } else {
            showNotification('Erreur lors du chargement des rendez-vous: ' + data.message, 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('Erreur lors du chargement des rendez-vous', 'error');
    });
}

// Helper function to get status color
function getStatusColor(status) {
    const statusColors = {
        'scheduled': 'blue',
        'confirmed': 'green',
        'in_progress': 'yellow',
        'completed': 'green',
        'cancelled': 'red',
        'no_show': 'gray'
    };
    return statusColors[status] || 'gray';
}

// Function to view appointment details
function viewAppointmentDetails(appointmentId) {
    showNotification(`Voir les détails du rendez-vous #${appointmentId}`, 'info');
}

// Function to edit appointment
function editAppointment(appointmentId) {
    showNotification(`Modifier le rendez-vous #${appointmentId}`, 'info');
}

// Function to open a modal
function openModal(modalId) {
    document.getElementById(modalId).classList.remove('hidden');
    document.body.classList.add('overflow-hidden');
}

// Function to close a modal
function closeModal(modalId) {
    document.getElementById(modalId).classList.add('hidden');
    document.body.classList.remove('overflow-hidden');
}

// Function to refresh the patient list
function refreshPatients() {
    // Reload the page to refresh the patient list
    window.location.reload();
}

// Event listeners
document.addEventListener('DOMContentLoaded', function() {
    // Close modal when clicking on the backdrop
    const modals = document.querySelectorAll('.modal');
    modals.forEach(modal => {
        modal.addEventListener('click', function(e) {
            if (e.target === modal) {
                closeModal(modal.id);
            }
        });
    });
    
    // Close modal with Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            const openModal = document.querySelector('.modal:not(.hidden)');
            if (openModal) {
                closeModal(openModal.id);
            }
        }
    });
});