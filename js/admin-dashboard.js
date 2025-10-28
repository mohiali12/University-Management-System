// Admin Dashboard JavaScript Functions

// Global variables
let studentsData = [];
let programsData = [];
let performanceData = [];
let performanceStudents = [];

// Initialize dashboard when page loads
document.addEventListener('DOMContentLoaded', async function() {
    loadDashboardStats();
    loadPrograms();
    loadStudents();
    loadStudentsForPerformance();
    // Initialize empty performance table
    initializeEmptyPerformanceTable();
    await loadPerformanceStats();
});

// Tab switching functionality
async function showTab(tabName) {
    // Hide all tab contents
    const tabContents = document.querySelectorAll('.tab-content');
    tabContents.forEach(tab => tab.classList.remove('active'));
    
    // Remove active class from all tab buttons
    const tabButtons = document.querySelectorAll('.tab-btn');
    tabButtons.forEach(btn => btn.classList.remove('active'));
    
    // Show selected tab content
    document.getElementById(tabName).classList.add('active');
    
    // Add active class to clicked button
    event.target.classList.add('active');
    
    // Load data based on tab
    if (tabName === 'students') {
        loadStudents();
    } else if (tabName === 'overview') {
        loadDashboardStats();
    } else if (tabName === 'performance') {
        // Initialize empty performance table instead of loading existing data
        initializeEmptyPerformanceTable();
        await loadPerformanceStats();
        loadStudentsForPerformance();
    }
}

// Load dashboard statistics
function loadDashboardStats() {
    fetch('php/admin-api.php?action=getStats')
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.text();
        })
        .then(text => {
            console.log('Raw response:', text);
            try {
                const data = JSON.parse(text);
                if (data.success) {
                    document.getElementById('totalStudents').textContent = data.stats.totalStudents || 0;
                    document.getElementById('activeStudents').textContent = data.stats.activeStudents || 0;
                    document.getElementById('totalPrograms').textContent = data.stats.totalPrograms || 0;
                    document.getElementById('totalDepartments').textContent = data.stats.totalDepartments || 0;
                } else {
                    console.error('API error:', data.message);
                }
            } catch (e) {
                console.error('JSON parse error:', e);
                console.error('Response text:', text);
            }
        })
        .catch(error => {
            console.error('Error loading stats:', error);
        });
}

// Load programs for dropdown
function loadPrograms() {
    fetch('php/admin-api.php?action=getPrograms')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                programsData = data.programs;
                const programSelect = document.getElementById('program');
                programSelect.innerHTML = '<option value="">Select Program</option>';
                
                data.programs.forEach(program => {
                    const option = document.createElement('option');
                    option.value = program.id;
                    option.textContent = `${program.name} (${program.code})`;
                    programSelect.appendChild(option);
                });
            }
        })
        .catch(error => {
            console.error('Error loading programs:', error);
        });
}

// Load students data
function loadStudents() {
    fetch('php/admin-api.php?action=getStudents')
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.text();
        })
        .then(text => {
            console.log('Raw students response:', text);
            try {
                const data = JSON.parse(text);
                if (data.success) {
                    studentsData = data.students;
                    displayStudents(data.students);
                } else {
                    showAlert('Error loading students: ' + data.message, 'error', 'alertContainer');
                }
            } catch (e) {
                console.error('JSON parse error:', e);
                console.error('Response text:', text);
                showAlert('Error parsing student data. Please try again.', 'error', 'alertContainer');
            }
        })
        .catch(error => {
            console.error('Error loading students:', error);
            showAlert('Error loading students. Please try again.', 'error', 'alertContainer');
        });
}

// Display students in table
function displayStudents(students) {
    const tbody = document.getElementById('studentsTableBody');
    tbody.innerHTML = '';
    
    if (students.length === 0) {
        tbody.innerHTML = '<tr><td colspan="7" style="text-align: center; padding: 20px;">No students found</td></tr>';
        return;
    }
    
    students.forEach(student => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${student.student_id}</td>
            <td>${student.full_name}</td>
            <td>${student.email}</td>
            <td>${student.program_name || 'Not assigned'}</td>
            <td>${student.current_semester || 'N/A'}</td>
            <td><span class="status-badge status-${student.status.toLowerCase()}">${student.status}</span></td>
            <td class="action-buttons">
                <button class="btn btn-primary btn-sm" onclick="editStudent(${student.id})">Edit</button>
                <button class="btn btn-danger btn-sm" onclick="deleteStudent(${student.id}, '${student.student_id}')">Delete</button>
            </td>
        `;
        tbody.appendChild(row);
    });
}

// Search students
function searchStudents() {
    const searchTerm = document.getElementById('searchInput').value.toLowerCase();
    const filteredStudents = studentsData.filter(student => 
        student.student_id.toLowerCase().includes(searchTerm) ||
        student.full_name.toLowerCase().includes(searchTerm) ||
        student.email.toLowerCase().includes(searchTerm)
    );
    displayStudents(filteredStudents);
}

// Add new student
function addStudent(event) {
    event.preventDefault();
    
    const formData = new FormData(event.target);
    formData.append('action', 'addStudent');
    
    fetch('php/admin-api.php', {
        method: 'POST',
        body: formData
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.text();
    })
    .then(text => {
        console.log('Raw add student response:', text);
        try {
            const data = JSON.parse(text);
            if (data.success) {
                showAlert('Student added successfully!', 'success', 'addStudentAlert');
                event.target.reset();
                loadStudents();
                loadDashboardStats();
            } else {
                showAlert('Error: ' + data.message, 'error', 'addStudentAlert');
            }
        } catch (e) {
            console.error('JSON parse error:', e);
            console.error('Response text:', text);
            showAlert('Error parsing response. Please try again.', 'error', 'addStudentAlert');
        }
    })
    .catch(error => {
        console.error('Error adding student:', error);
        showAlert('Error adding student. Please try again.', 'error', 'addStudentAlert');
    });
}

// Edit student
function editStudent(userId) {
    const student = studentsData.find(s => s.id == userId);
    if (!student) {
        showAlert('Student not found', 'error', 'alertContainer');
        return;
    }
    
    // Populate edit form
    document.getElementById('editUserId').value = student.id;
    
    const editFormFields = document.getElementById('editFormFields');
    editFormFields.innerHTML = `
        <div class="form-grid">
            <div class="form-group">
                <label for="editStudentId">Student ID *</label>
                <input type="text" id="editStudentId" name="studentId" value="${student.student_id}" required>
            </div>
            
            <div class="form-group">
                <label for="editEmail">Email *</label>
                <input type="email" id="editEmail" name="email" value="${student.email}" required>
            </div>
            
            <div class="form-group">
                <label for="editFirstName">First Name *</label>
                <input type="text" id="editFirstName" name="firstName" value="${student.first_name}" required>
            </div>
            
            <div class="form-group">
                <label for="editLastName">Last Name *</label>
                <input type="text" id="editLastName" name="lastName" value="${student.last_name}" required>
            </div>
            
            <div class="form-group">
                <label for="editPhone">Phone</label>
                <input type="tel" id="editPhone" name="phone" value="${student.phone || ''}">
            </div>
            
            <div class="form-group">
                <label for="editGender">Gender</label>
                <select id="editGender" name="gender">
                    <option value="">Select Gender</option>
                    <option value="Male" ${student.gender === 'Male' ? 'selected' : ''}>Male</option>
                    <option value="Female" ${student.gender === 'Female' ? 'selected' : ''}>Female</option>
                    <option value="Other" ${student.gender === 'Other' ? 'selected' : ''}>Other</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="editProgram">Program</label>
                <select id="editProgram" name="program">
                    <option value="">Select Program</option>
                    ${programsData.map(program => 
                        `<option value="${program.id}" ${student.program_id == program.id ? 'selected' : ''}>${program.name} (${program.code})</option>`
                    ).join('')}
                </select>
            </div>
            
            <div class="form-group">
                <label for="editSemester">Semester</label>
                <select id="editSemester" name="semester">
                    <option value="">Select Semester</option>
                    ${[1,2,3,4,5,6,7,8].map(sem => 
                        `<option value="${sem}" ${student.semester == sem ? 'selected' : ''}>${sem}${getSemesterSuffix(sem)} Semester</option>`
                    ).join('')}
                </select>
            </div>
            
            <div class="form-group">
                <label for="editStatus">Status</label>
                <select id="editStatus" name="status">
                    <option value="Active" ${student.status === 'Active' ? 'selected' : ''}>Active</option>
                    <option value="Inactive" ${student.status === 'Inactive' ? 'selected' : ''}>Inactive</option>
                    <option value="Suspended" ${student.status === 'Suspended' ? 'selected' : ''}>Suspended</option>
                </select>
            </div>
        </div>
        
        <div class="form-group">
            <label for="editAddress">Address</label>
            <textarea id="editAddress" name="address" rows="3">${student.address || ''}</textarea>
        </div>
    `;
    
    // Show modal
    document.getElementById('editModal').style.display = 'block';
}

// Update student
function updateStudent(event) {
    event.preventDefault();
    
    const formData = new FormData(event.target);
    formData.append('action', 'updateStudent');
    
    fetch('php/admin-api.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert('Student updated successfully!', 'success', 'editStudentAlert');
            setTimeout(() => {
                closeEditModal();
                loadStudents();
                loadDashboardStats();
            }, 1500);
        } else {
            showAlert('Error: ' + data.message, 'error', 'editStudentAlert');
        }
    })
    .catch(error => {
        console.error('Error updating student:', error);
        showAlert('Error updating student. Please try again.', 'error', 'editStudentAlert');
    });
}

// Delete student
function deleteStudent(userId, studentId) {
    if (!confirm(`Are you sure you want to delete student ${studentId}? This action cannot be undone.`)) {
        return;
    }
    
    const formData = new FormData();
    formData.append('action', 'deleteStudent');
    formData.append('userId', userId);
    
    fetch('php/admin-api.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert('Student deleted successfully!', 'success', 'alertContainer');
            loadStudents();
            loadDashboardStats();
        } else {
            showAlert('Error: ' + data.message, 'error', 'alertContainer');
        }
    })
    .catch(error => {
        console.error('Error deleting student:', error);
        showAlert('Error deleting student. Please try again.', 'error', 'alertContainer');
    });
}

// Close edit modal
function closeEditModal() {
    document.getElementById('editModal').style.display = 'none';
    document.getElementById('editStudentAlert').innerHTML = '';
}

// Show alert message
function showAlert(message, type, containerId) {
    const container = document.getElementById(containerId);
    container.innerHTML = `<div class="alert alert-${type}">${message}</div>`;
    
    setTimeout(() => {
        container.innerHTML = '';
    }, 5000);
}

// Helper function for semester suffix
function getSemesterSuffix(num) {
    const suffixes = ['st', 'nd', 'rd', 'th', 'th', 'th', 'th', 'th'];
    return suffixes[num - 1] || 'th';
}

// Close modal when clicking outside
window.onclick = function(event) {
    const modal = document.getElementById('editModal');
    if (event.target === modal) {
        closeEditModal();
    }
}

// Add some CSS for status badges
const style = document.createElement('style');
style.textContent = `
    .status-badge {
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
    }
    
    .status-active {
        background-color: #d4edda;
        color: #155724;
    }
    
    .status-inactive {
        background-color: #f8d7da;
        color: #721c24;
    }
    
    .status-suspended {
        background-color: #fff3cd;
        color: #856404;
    }
`;
document.head.appendChild(style);

// ==================== PERFORMANCE MONITORING FUNCTIONS ====================

// Load students for performance filtering
async function loadStudentsForPerformance() {
    try {
        const response = await fetch('php/students-public-api.php?action=getStudents');
        const data = await response.json();
        
        if (data.success) {
            performanceStudents = data.students;
            populateFilterDropdown();
        } else {
            console.error('Error loading students:', data.message);
            showAlert('Failed to load students: ' + data.message, 'error', 'performance');
        }
    } catch (error) {
        console.error('Error:', error);
        showAlert('Failed to load students. Please refresh the page.', 'error', 'performance');
    }
}

// Populate filter dropdown only (no longer need main dropdown)
function populateFilterDropdown() {
    const filterStudentSelect = document.getElementById('filterStudent');
    
    if (filterStudentSelect) {
        // Clear existing options (except first one)
        filterStudentSelect.innerHTML = '<option value="">All Students</option>';
        
        performanceStudents.forEach(student => {
            const option = new Option(`${student.full_name} (${student.student_id})`, student.id);
            filterStudentSelect.appendChild(option);
        });
    }
}

// Load performance statistics
function loadPerformanceStats() {
    fetch('php/performance-api.php?action=getPerformanceStats')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const stats = data.stats;
                document.getElementById('totalPerformanceRecords').textContent = stats.total_records || 0;
                document.getElementById('avgGPA').textContent = stats.avg_gpa || '0.00';
                document.getElementById('avgCGPA').textContent = stats.avg_cgpa || '0.00';
                document.getElementById('avgPercentage').textContent = (stats.avg_percentage || 0) + '%';
            } else {
                console.error('Error loading performance stats:', data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
        });
}

// Initialize empty performance table
function initializeEmptyPerformanceTable() {
    const tbody = document.getElementById('performanceTableBody');
    tbody.innerHTML = `
        <tr>
            <td colspan="6" style="text-align: center; padding: 40px; color: #666;">
                <i class="fas fa-chart-line" style="font-size: 48px; margin-bottom: 15px; opacity: 0.3;"></i>
                <br>No performance records found. Add some records to get started.
            </td>
        </tr>
    `;
}

// Load performance data
// Removed duplicate function - using async version below

// Display performance data in table
function displayPerformanceData(data) {
    const tbody = document.getElementById('performanceTableBody');
    
    if (data.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="6" style="text-align: center; padding: 40px; color: #666;">
                    <i class="fas fa-chart-line" style="font-size: 48px; margin-bottom: 15px; opacity: 0.3;"></i>
                    <br>No performance records found. Add some records to get started.
                </td>
            </tr>
        `;
        return;
    }
    
    tbody.innerHTML = data.map(record => `
        <tr>
            <td>${record.student_id}</td>
            <td>${record.semester}</td>
            <td>${record.gpa || 'N/A'}</td>
            <td>${record.cgpa || 'N/A'}</td>
            <td>${record.percentage ? record.percentage + '%' : 'N/A'}</td>
            <td>
                <button onclick="editPerformance(${record.id})" class="btn btn-sm btn-primary" style="margin-right: 5px;">
                    <i class="fas fa-edit"></i>
                </button>
                <button onclick="deletePerformance(${record.id})" class="btn btn-sm btn-danger">
                    <i class="fas fa-trash"></i>
                </button>
            </td>
        </tr>
    `).join('');
}

// Add performance record
document.getElementById('addPerformanceForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    formData.append('action', 'addPerformance');
    
    try {
        const response = await fetch('php/performance-api.php', {
            method: 'POST',
            body: formData
        });
        
        const data = await response.json();
        
        if (data.success) {
            showAlert('Performance record added successfully!', 'success', 'performance');
            
            // Add the new record to the table immediately
            if (data.performance) {
                const tbody = document.getElementById('performanceTableBody');
                
                // If table is empty, clear the "no records" message
                if (tbody.innerHTML.includes('No performance records found')) {
                    tbody.innerHTML = '';
                }
                
                // Create new row for the added record
                const newRow = document.createElement('tr');
                newRow.innerHTML = `
                    <td>${data.performance.student_id}</td>
                    <td>${data.performance.semester}</td>
                    <td>${data.performance.gpa || 'N/A'}</td>
                    <td>${data.performance.cgpa || 'N/A'}</td>
                    <td>${data.performance.percentage ? data.performance.percentage + '%' : 'N/A'}</td>
                    <td>
                        <button onclick="editPerformance(${data.performance.id})" class="btn btn-sm btn-primary" style="margin-right: 5px;">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button onclick="deletePerformance(${data.performance.id})" class="btn btn-sm btn-danger">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                `;
                
                // Add the new row to the beginning of the table
                tbody.insertBefore(newRow, tbody.firstChild);
            }
            
            clearPerformanceForm();
            await loadPerformanceStats();
        } else {
            showAlert('Error: ' + data.message, 'error', 'performance');
        }
    } catch (error) {
        console.error('Error:', error);
        showAlert('An error occurred while adding the performance record.', 'error', 'performance');
    }
});

// Clear performance form
function clearPerformanceForm() {
    document.getElementById('addPerformanceForm').reset();
}

// Edit performance record
// Removed duplicate editPerformance function - using async version below

// Update performance record
document.getElementById('editPerformanceForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    formData.append('action', 'updatePerformance');
    
    try {
        const response = await fetch('php/performance-api.php', {
            method: 'POST',
            body: formData
        });
        const data = await response.json();
        
        if (data.success) {
            showAlert('Performance record updated successfully!', 'success', 'performance');
            closeEditPerformanceModal();
            await loadPerformanceData();
            await loadPerformanceStats();
        } else {
            showAlert('Error: ' + data.message, 'error', 'performance');
        }
    } catch (error) {
        console.error('Error:', error);
        showAlert('An error occurred while updating the performance record.', 'error', 'performance');
    }
});

// Delete performance record
// Close edit performance modal
function closeEditPerformanceModal() {
    document.getElementById('editPerformanceModal').style.display = 'none';
}

// Filter performance records
// Removed duplicate filterPerformanceRecords function - using the more robust version below

// Refresh performance data
// Removed duplicate function - using async version below

// ==================== END PERFORMANCE MONITORING FUNCTIONS ====================

// Performance monitoring functions
async function addPerformance(event) {
    event.preventDefault();
    
    try {
        const formData = new FormData(event.target);
        formData.append('action', 'addPerformance');
        
        // Get form values
        const studentName = formData.get('student_name');
        const semester = formData.get('semester');
        
        // Validation
        if (!studentName || !semester) {
            showAlert('Please fill in all required fields', 'error', 'performance');
            return;
        }
        
        // Client-side validation
        const errors = [];
        const gpa = parseFloat(formData.get('gpa')) || null;
        const cgpa = parseFloat(formData.get('cgpa')) || null;
        const percentage = parseFloat(formData.get('percentage')) || null;
        
        // Validate ranges
        if (gpa !== null && (gpa < 0 || gpa > 4)) {
            errors.push('GPA must be between 0.00 and 4.00');
        }
        if (cgpa !== null && (cgpa < 0 || cgpa > 4)) {
            errors.push('CGPA must be between 0.00 and 4.00');
        }
        if (percentage !== null && (percentage < 0 || percentage > 100)) {
            errors.push('Percentage must be between 0 and 100');
        }
        
        if (errors.length > 0) {
            showAlert(errors.join(', '), 'error', 'performance');
            return;
        }
        
        const response = await fetch('php/performance-api.php', {
            method: 'POST',
            body: formData
        });
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const result = await response.json();
        
        if (result.success) {
            showAlert('Performance record added successfully!', 'success', 'performance');
            clearPerformanceForm();
            await loadPerformanceData();
            await loadPerformanceStats();
        } else {
            showAlert(result.message || 'Failed to add performance record', 'error', 'performance');
        }
    } catch (error) {
        console.error('Error adding performance:', error);
        showAlert('Network error: Unable to add performance record. Please check your connection and try again.', 'error', 'performance');
    }
}

async function loadPerformanceData() {
    try {
        const response = await fetch('php/performance-api.php?action=getStudentPerformance');
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const result = await response.json();
        
        if (result.success) {
            performanceData = result.performance;
            displayPerformanceData(result.performance);
        } else {
            throw new Error(result.message || 'Failed to load performance data');
        }
    } catch (error) {
        console.error('Error loading performance data:', error);
        showAlert('Failed to load performance data: ' + error.message, 'error', 'performance');
        
        // Show empty state
        const tbody = document.getElementById('performanceTableBody');
        if (tbody) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="10" style="text-align: center; padding: 40px; color: #666;">
                        <i class="fas fa-exclamation-triangle" style="font-size: 48px; margin-bottom: 15px; opacity: 0.3;"></i>
                        <br>Failed to load performance data. Please refresh the page.
                    </td>
                </tr>
            `;
        }
    }
}

async function loadPerformanceStats() {
    try {
        const response = await fetch('php/performance-api.php?action=getPerformanceStats');
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const result = await response.json();
        
        if (result.success) {
            const stats = result.stats;
            document.getElementById('totalPerformanceRecords').textContent = stats.total_records || '0';
            document.getElementById('avgGPA').textContent = parseFloat(stats.avg_gpa || 0).toFixed(2);
            document.getElementById('avgCGPA').textContent = parseFloat(stats.avg_cgpa || 0).toFixed(2);
            document.getElementById('avgPercentage').textContent = parseFloat(stats.avg_percentage || 0).toFixed(2) + '%';
        } else {
            throw new Error(result.message || 'Failed to load performance statistics');
        }
    } catch (error) {
        console.error('Error loading performance stats:', error);
        // Set default values on error
        document.getElementById('totalPerformanceRecords').textContent = '0';
        document.getElementById('avgGPA').textContent = '0.00';
        document.getElementById('avgCGPA').textContent = '0.00';
        document.getElementById('avgPercentage').textContent = '0.00%';
    }
}

async function editPerformance(id) {
    try {
        const response = await fetch(`php/performance-api.php?action=getPerformanceById&id=${id}`);
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const result = await response.json();
        
        if (result.success) {
            const performance = result.data;
            
            // Populate edit form
            document.getElementById('editPerformanceId').value = performance.id;
            
            const formFields = `
                <div class="form-grid">
                    <div class="form-group">
                        <label>Student ID</label>
                        <input type="text" value="${performance.student_id}" readonly style="background: #f8f9fa;">
                    </div>
                    <div class="form-group">
                        <label>Student Name</label>
                        <input type="text" value="${performance.student_name}" readonly style="background: #f8f9fa;">
                    </div>
                    <div class="form-group">
                        <label for="editSemester">Semester *</label>
                        <select id="editSemester" name="semester" required>
                            <option value="1" ${performance.semester == '1' ? 'selected' : ''}>1st Semester</option>
                            <option value="2" ${performance.semester == '2' ? 'selected' : ''}>2nd Semester</option>
                            <option value="3" ${performance.semester == '3' ? 'selected' : ''}>3rd Semester</option>
                            <option value="4" ${performance.semester == '4' ? 'selected' : ''}>4th Semester</option>
                            <option value="5" ${performance.semester == '5' ? 'selected' : ''}>5th Semester</option>
                            <option value="6" ${performance.semester == '6' ? 'selected' : ''}>6th Semester</option>
                            <option value="7" ${performance.semester == '7' ? 'selected' : ''}>7th Semester</option>
                            <option value="8" ${performance.semester == '8' ? 'selected' : ''}>8th Semester</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="editGPA">GPA (0.00 - 4.00)</label>
                        <input type="number" id="editGPA" name="gpa" step="0.01" min="0" max="4" value="${performance.gpa || ''}">
                    </div>
                    <div class="form-group">
                        <label for="editCGPA">CGPA (0.00 - 4.00)</label>
                        <input type="number" id="editCGPA" name="cgpa" step="0.01" min="0" max="4" value="${performance.cgpa || ''}">
                    </div>
                    <div class="form-group">
                        <label for="editPercentage">Percentage (0 - 100)</label>
                        <input type="number" id="editPercentage" name="percentage" step="0.01" min="0" max="100" value="${performance.percentage || ''}">
                    </div>
                </div>
            `;
            
            document.getElementById('editPerformanceFormFields').innerHTML = formFields;
            document.getElementById('editPerformanceModal').style.display = 'block';
        } else {
            throw new Error(result.message || 'Failed to load performance record');
        }
    } catch (error) {
        console.error('Error loading performance record:', error);
        showAlert('Failed to load performance record: ' + error.message, 'error', 'performance');
    }
}

async function updatePerformance(event) {
    event.preventDefault();
    
    try {
        const formData = new FormData(event.target);
        formData.append('action', 'updatePerformance');
        
        // Client-side validation
        const errors = [];
        const gpa = parseFloat(formData.get('gpa')) || null;
        const cgpa = parseFloat(formData.get('cgpa')) || null;
        const percentage = parseFloat(formData.get('percentage')) || null;
        const totalCreditHours = parseInt(formData.get('total_credit_hours')) || null;
        
        // Validate ranges
        if (gpa !== null && (gpa < 0 || gpa > 4)) {
            errors.push('GPA must be between 0.00 and 4.00');
        }
        if (cgpa !== null && (cgpa < 0 || cgpa > 4)) {
            errors.push('CGPA must be between 0.00 and 4.00');
        }
        if (percentage !== null && (percentage < 0 || percentage > 100)) {
            errors.push('Percentage must be between 0 and 100');
        }
        
        if (errors.length > 0) {
            showAlert(errors.join(', '), 'error', 'performance');
            return;
        }
        
        const response = await fetch('php/performance-api.php', {
            method: 'POST',
            body: formData
        });
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const result = await response.json();
        
        if (result.success) {
            showAlert('Performance record updated successfully!', 'success', 'performance');
            closeEditPerformanceModal();
            await loadPerformanceData();
            await loadPerformanceStats();
        } else {
            showAlert(result.message || 'Failed to update performance record', 'error', 'performance');
        }
    } catch (error) {
        console.error('Error updating performance:', error);
        showAlert('Network error: Unable to update performance record. Please check your connection and try again.', 'error', 'performance');
    }
}

async function deletePerformance(id) {
    if (!confirm('Are you sure you want to delete this performance record? This action cannot be undone.')) {
        return;
    }
    
    try {
        const formData = new FormData();
        formData.append('action', 'deletePerformance');
        formData.append('id', id);
        
        const response = await fetch('php/performance-api.php', {
            method: 'POST',
            body: formData
        });
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const result = await response.json();
        
        if (result.success) {
            showAlert('Performance record deleted successfully!', 'success', 'performance');
            await loadPerformanceData();
            await loadPerformanceStats();
        } else {
            showAlert(result.message || 'Failed to delete performance record', 'error', 'performance');
        }
    } catch (error) {
        console.error('Error deleting performance:', error);
        showAlert('Network error: Unable to delete performance record. Please check your connection and try again.', 'error', 'performance');
    }
}

function filterPerformanceRecords() {
    const filterValue = document.getElementById('filterStudent').value.toLowerCase();
    const table = document.getElementById('performanceTable');
    const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');
    
    try {
        for (let i = 0; i < rows.length; i++) {
            const row = rows[i];
            const studentName = row.cells[0]?.textContent.toLowerCase() || '';
            const studentId = row.cells[1]?.textContent.toLowerCase() || '';
            
            if (filterValue === '' || studentName.includes(filterValue) || studentId.includes(filterValue)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        }
    } catch (error) {
        console.error('Error filtering performance records:', error);
        showAlert('Error filtering records', 'error', 'performance');
    }
}

async function refreshPerformanceData() {
    try {
        showAlert('Refreshing performance data...', 'success', 'performance');
        await Promise.all([
            loadPerformanceData(),
            loadPerformanceStats(),
            loadStudentsForPerformance()
        ]);
        showAlert('Performance data refreshed successfully!', 'success', 'performance');
    } catch (error) {
        console.error('Error refreshing performance data:', error);
        showAlert('Failed to refresh performance data', 'error', 'performance');
    }
}

// ==================== END PERFORMANCE MONITORING FUNCTIONS ====================