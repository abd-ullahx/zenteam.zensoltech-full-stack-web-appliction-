/* jshint ignore:start */
/**
 * Project Manager Panel JavaScript
 * Project management functionality without chat
 */

document.addEventListener('DOMContentLoaded', function() {
    // Set current user ID from meta tag or global variable
    const userIdMeta = document.querySelector('meta[name="user-id"]');
    if (userIdMeta) {
        window.currentUserId = userIdMeta.getAttribute('content');
    }
    
    initManagerProjects();
    initProjectPortfolio();
    initCreateModalTeamMembers();
    initManagerNotifications();
    
    // Initialize chat system
    if (typeof initProjectChat === 'function') {
        initProjectChat();
    }
});

function initManagerProjects() {
    // Initialize project management functionality
    console.log('Manager projects initialized');
}

// Initialize Create Modal Team Member Functionality
function initCreateModalTeamMembers() {
    const searchInput = document.getElementById('employeeSearch');
    const employeeList = document.getElementById('employeeList');
    const employeeItems = document.querySelectorAll('.employee-item');
    const selectedEmployeesList = document.getElementById('selectedEmployeesList');
    
    if (!searchInput || !employeeList || !selectedEmployeesList) return;
    
    // Cache employee data
    const employeeData = [];
    employeeItems.forEach(item => {
        employeeData.push({
            element: item,
            name: item.dataset.name,
            department: item.dataset.department,
            id: item.dataset.id,
            empName: item.dataset.empName
        });
    });
    
    // Store selected employees
    const selectedEmployees = new Map();
    window.projectSelectedEmployees = selectedEmployees;
    
    // Search functionality
    searchInput.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase().trim();
        
        if (searchTerm === '') {
            employeeList.style.display = 'block';
            employeeData.forEach(emp => {
                emp.element.style.display = selectedEmployees.has(emp.id) ? 'none' : 'block';
            });
        } else {
            employeeList.style.display = 'block';
            
            let hasResults = false;
            employeeData.forEach(emp => {
                if (selectedEmployees.has(emp.id)) {
                    emp.element.style.display = 'none';
                    return;
                }
                
                const matchesSearch = (emp.name || '').toLowerCase().includes(searchTerm) || 
                                   (emp.department || '').toLowerCase().includes(searchTerm);
                
                emp.element.style.display = matchesSearch ? 'block' : 'none';
                if (matchesSearch) hasResults = true;
            });
            
            if (!hasResults) {
                employeeList.style.display = 'none';
            }
        }
    });
    
    searchInput.addEventListener('focus', function() {
        employeeList.style.display = 'block';
    });
    
    // Checkbox change listeners - use event delegation
    employeeList.addEventListener('change', function(e) {
        if (e.target && e.target.matches('input[type="checkbox"]')) {
            const checkbox = e.target;
            const employeeItem = checkbox.closest('.employee-item');
            const employeeId = employeeItem.dataset.id;
            const employeeName = employeeItem.dataset.empName;
            
            if (checkbox.checked) {
                selectedEmployees.set(employeeId, {
                    id: employeeId,
                    name: employeeName
                });
                
                // Hide the selected item from list
                employeeItem.style.display = 'none';
                
                // Clear search
                searchInput.value = '';
                employeeList.style.display = 'none';
            } else {
                selectedEmployees.delete(employeeId);
            }
            
            updateSelectedDisplay();
            updateSelectedCount();
        }
    });
    
    // Update selected employees display
    function updateSelectedDisplay() {
        if (!selectedEmployeesList) return;
        selectedEmployeesList.innerHTML = '';
        
        selectedEmployees.forEach((emp, id) => {
            const memberBadge = document.createElement('div');
            memberBadge.className = 'badge bg-primary text-white d-flex align-items-center gap-1 p-2';
            memberBadge.innerHTML = `
                ${emp.name}
                <button type="button" class="btn-close btn-close-white ms-1" style="font-size: 10px;" onclick="removeEmployee('${id}')"></button>
            `;
            selectedEmployeesList.appendChild(memberBadge);
        });
    }
}

// Remove employee from create selection
function removeEmployee(employeeId) {
    const checkbox = document.querySelector(`.employee-item input[value="${employeeId}"]`);
    if (checkbox) {
        checkbox.checked = false;
        checkbox.closest('.employee-item').style.display = 'block';
    }
    
    if (window.projectSelectedEmployees instanceof Map) {
        window.projectSelectedEmployees.delete(employeeId);
    }
    
    updateSelectedCount();
    
    // Refresh the display - find and remove the badge
    const selectedList = document.getElementById('selectedEmployeesList');
    if (selectedList) {
        const checkboxes = document.querySelectorAll('.employee-item input[type="checkbox"]:checked');
        selectedList.innerHTML = '';
        checkboxes.forEach(cb => {
            const empName = cb.closest('.employee-item').dataset.empName;
            const empId = cb.value;
            const memberBadge = document.createElement('div');
            memberBadge.className = 'badge bg-primary text-white d-flex align-items-center gap-1 p-2';
            memberBadge.innerHTML = `
                ${empName}
                <button type="button" class="btn-close btn-close-white ms-1" style="font-size: 10px;" onclick="removeEmployee('${empId}')"></button>
            `;
            selectedList.appendChild(memberBadge);
        });
    }
}

// Clear all selection
function clearSelection() {
    const checkboxes = document.querySelectorAll('.employee-item input[type="checkbox"]:checked');
    checkboxes.forEach(cb => {
        cb.checked = false;
        cb.closest('.employee-item').style.display = 'block';
    });
    
    const selectedList = document.getElementById('selectedEmployeesList');
    if (selectedList) {
        selectedList.innerHTML = '';
    }
    
    updateSelectedCount();
}

// Function to set project details for simple alert display
function setProjectDetails(project) {
    // Store current project ID for reference
    window.currentProjectId = project.id;
    console.log('Project selected:', project.name);
}

// Helper function to capitalize first letter
function ucfirst(str) {
    if (!str) return '';
    return str.charAt(0).toUpperCase() + str.slice(1);
}

// Update selected count function - globally accessible
function updateSelectedCount() {
    const checked = document.querySelectorAll('input[name="team_members[]"]:checked');
    const selectedCount = document.getElementById('selectedCount');
    if (selectedCount) {
        selectedCount.textContent = checked.length;
    }
    
    // Update team size input field (1 for manager + selected members)
    const teamSizeInput = document.getElementById('teamSizeInput');
    if (teamSizeInput) {
        teamSizeInput.value = 1 + checked.length;
    }
    
    // Update team size input field for edit modal
    const editTeamSizeInput = document.getElementById('editTeamSizeInput');
    if (editTeamSizeInput) {
        const editChecked = document.querySelectorAll('.employee-item-edit input[type="checkbox"]:checked');
        editTeamSizeInput.value = 1 + editChecked.length;
    }
}

// Open Edit Modal with Project Data
function openEditModal(project) {
    // Set project data in form fields
    document.getElementById('editProjectId').value = project.id;
    document.getElementById('editProjectName').value = project.name || '';
    document.getElementById('editProjectDescription').value = project.description || '';
    document.getElementById('editStartDate').value = project.start_date ? project.start_date.substring(0, 10) : '';
    document.getElementById('editEndDate').value = project.end_date ? project.end_date.substring(0, 10) : '';
    const teamSizeEl = document.getElementById('editTeamSizeInput');
    if (teamSizeEl) teamSizeEl.value = project.team_size || '';
    document.getElementById('editStatus').value = project.status || 'active';

    // Set form action URL for the project
    const form = document.getElementById('editProjectForm');
    form.action = `/project_manager/project/${project.id}`;

    // Clear previous team member selections
    const checkboxes = document.querySelectorAll('.edit-employee-item input[type="checkbox"]');
    checkboxes.forEach(checkbox => {
        checkbox.checked = false;
        checkbox.closest('.edit-employee-item').style.display = 'block';
    });

    // Load current team members if available
    // team_members can be array of objects (from blade) or array of IDs
    window.editSelectedEmployees.clear();
    if (project.team_members && Array.isArray(project.team_members)) {
        project.team_members.forEach(member => {
            // member could be an object with id and name, or just an id
            const memberId = typeof member === 'object' ? member.id : member;
            const memberName = typeof member === 'object' ? member.name : null;

            const checkbox = document.querySelector(`.edit-employee-item input[type="checkbox"][value="${memberId}"]`);
            if (checkbox) {
                checkbox.checked = true;
                // Hide selected items from the list
                checkbox.closest('.edit-employee-item').style.display = 'none';

                // Add to global store
                const empName = memberName || checkbox.closest('.edit-employee-item').dataset.empName;
                window.editSelectedEmployees.set(memberId.toString(), {
                    id: memberId.toString(),
                    name: empName
                });
            }
        });
    }

    // Update the selected display
    updateSelectedDisplayEdit();

    // Initialize edit modal team member functionality
    initializeEditTeamMembers();

    // Show modal
    const modal = new bootstrap.Modal(document.getElementById('editProjectModal'));
    modal.show();
}

// Global store for edit modal selected employees
if (typeof window.editSelectedEmployees === 'undefined') {
    window.editSelectedEmployees = new Map();
}

// Update selected employees display for edit modal (global function)
function updateSelectedDisplayEdit() {
    const selectedEmployeesList = document.getElementById('editSelectedEmployeesList');
    if (!selectedEmployeesList) return;
    selectedEmployeesList.innerHTML = '';

    window.editSelectedEmployees.forEach((emp, id) => {
        const memberBadge = document.createElement('div');
        memberBadge.className = 'badge bg-primary text-white d-flex align-items-center gap-1 p-2';
        memberBadge.innerHTML = `
            ${emp.name}
            <button type="button" class="btn-close btn-close-white ms-1" style="font-size: 10px;" onclick="removeEmployeeEdit('${id}')"></button>
        `;
        selectedEmployeesList.appendChild(memberBadge);
    });
}

// Initialize Edit Modal Team Member Functionality
function initializeEditTeamMembers() {
    const searchInput = document.getElementById('editEmployeeSearch');
    const employeeList = document.getElementById('editEmployeeList');
    const employeeItems = document.querySelectorAll('.edit-employee-item');

    // Cache employee data
    const employeeData = [];
    employeeItems.forEach(item => {
        employeeData.push({
            element: item,
            name: item.dataset.name,
            department: item.dataset.department,
            id: item.dataset.id,
            empName: item.dataset.empName
        });
    });

    // Clear and re-initialize selected employees from current checkboxes
    window.editSelectedEmployees.clear();
    const checkedBoxes = document.querySelectorAll('.edit-employee-item input[type="checkbox"]:checked');
    checkedBoxes.forEach(checkbox => {
        const employeeItem = checkbox.closest('.edit-employee-item');
        window.editSelectedEmployees.set(checkbox.value, {
            id: checkbox.value,
            name: employeeItem.dataset.empName
        });
    });
    updateSelectedDisplayEdit();
    
    // Search functionality
    if (searchInput) {
        // Remove existing listeners to avoid duplicates
        const newSearchInput = searchInput.cloneNode(true);
        searchInput.parentNode.replaceChild(newSearchInput, searchInput);
        
        newSearchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase().trim();
            
            if (searchTerm === '') {
                employeeList.style.display = 'none';
            } else {
                employeeList.style.display = 'block';
                
                let hasResults = false;
                employeeData.forEach(emp => {
                    const matchesSearch = (emp.name || '').toLowerCase().includes(searchTerm) || 
                                       (emp.department || '').toLowerCase().includes(searchTerm);
                    
                    emp.element.style.display = matchesSearch ? 'block' : 'none';
                    if (matchesSearch) hasResults = true;
                });
                
                if (!hasResults) {
                    employeeList.style.display = 'none';
                }
            }
        });
    }
    
    // Checkbox change listeners
    document.addEventListener('change', function(e) {
        if (e.target && e.target.matches('.edit-employee-item input[type="checkbox"]')) {
            const checkbox = e.target;
            const employeeItem = checkbox.closest('.edit-employee-item');
            const employeeId = employeeItem.dataset.id;
            const employeeName = employeeItem.dataset.empName;
            
            if (checkbox.checked) {
                window.editSelectedEmployees.set(employeeId, {
                    id: employeeId,
                    name: employeeName
                });

                employeeItem.style.display = 'none';

                if (searchInput) {
                    searchInput.value = '';
                    employeeList.style.display = 'none';
                }
            } else {
                window.editSelectedEmployees.delete(employeeId);
            }

            updateSelectedDisplayEdit();
            updateSelectedCount();
        }
    });
    
    // Initial display
    updateSelectedDisplayEdit();
}

// Remove employee from edit selection
function removeEmployeeEdit(employeeId) {
    const checkbox = document.querySelector(`.edit-employee-item input[value="${employeeId}"]`);
    if (checkbox) {
        checkbox.checked = false;
        checkbox.closest('.edit-employee-item').style.display = 'block';
    }

    // Remove from global store and update display
    window.editSelectedEmployees.delete(employeeId);
    updateSelectedDisplayEdit();
    updateSelectedCount();
}

// Initialize Notifications
function initManagerNotifications() {
    console.log('initManagerNotifications called, dropdown element:', document.getElementById('notificationDropdown'));
    if (document.getElementById('notificationDropdown')) {
        const managerNotificationRoutes = {
            'project': '/project_manager/project',
            'task': '/project_manager/project',
            'default': '/project_manager/dashboard'
        };

        const managerApiEndpoints = {
            list: '/project_manager/notifications/list',
            markAsRead: '/project_manager/notifications/:notification/mark-as-read',
            markAllAsRead: '/project_manager/notifications/mark-all-as-read'
        };

        new NotificationManager({
            badgeId: 'notificationBadge',
            itemsId: 'notificationItems',
            markAllBtnId: 'markAllRead',
            routes: managerNotificationRoutes,
            apiEndpoints: managerApiEndpoints
        });
        console.log('Manager notifications initialized');
    }
}

// ============================================
// TEAM MANAGEMENT FUNCTIONALITY
// ============================================

document.addEventListener('DOMContentLoaded', function() {
    // Initialize team management if on team page
    if (document.getElementById('teamMembersContainer')) {
        initTeamManagement();
    }
});

/**
 * Initialize Team Management Page
 */
function initTeamManagement() {
    const searchInput = document.getElementById('searchInput');
    const projectFilter = document.getElementById('projectFilter');
    const departmentFilter = document.getElementById('departmentFilter');
    const statusFilter = document.getElementById('statusFilter');
    const sortBy = document.getElementById('sortBy');
    const refreshBtn = document.getElementById('refreshBtn');

    if (!searchInput) return; // Not on team page

    // Debounce function for search
    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }

    // Fetch team members with filters
    async function fetchTeamMembers() {
        const params = new URLSearchParams({
            search: searchInput.value,
            project_id: projectFilter.value,
            department: departmentFilter.value,
            status: statusFilter.value,
            sort_by: sortBy.value,
            sort_order: 'desc'
        });

        try {
            const response = await fetch(`/project_manager/team/members?${params}`);
            const data = await response.json();
            
            if (data.success) {
                renderTeamMembers(data.data);
            }
        } catch (error) {
            console.error('Error fetching team members:', error);
        }
    }

    // Fetch statistics
    async function fetchStatistics() {
        try {
            const response = await fetch('/project_manager/team/statistics');
            const data = await response.json();
            
            if (data.success) {
                updateStatistics(data.statistics);
                updateAttendanceOverview(data.attendance_overview);
            }
        } catch (error) {
            console.error('Error fetching statistics:', error);
        }
    }

    // Render team members
    function renderTeamMembers(members) {
        const container = document.getElementById('teamMembersContainer');
        
        if (members.length === 0) {
            container.innerHTML = `
                <tr>
                    <td colspan="6" class="text-center py-5">
                        <i class="fas fa-search fa-2x text-muted mb-3 d-block"></i>
                        <h6 class="text-muted">No members found matching your search</h6>
                    </td>
                </tr>
            `;
            return;
        }

        container.innerHTML = members.map(member => `
            <tr class="team-member-row animate-pro" data-member-id="${member.id}">
                <td>
                    <div class="d-flex align-items-center gap-3">
                        ${member.avatar ? 
                            `<img src="${member.avatar}" alt="${member.name}" class="rounded-circle" style="width: 32px; height: 32px; object-fit: cover;">` :
                            `<div class="rounded-circle bg-light text-primary d-flex align-items-center justify-content-center fw-bold smaller" style="width: 32px; height: 32px;">
                                ${member.name.split(' ').map(n => n[0]).join('').toUpperCase().slice(0, 2)}
                            </div>`
                        }
                        <div>
                            <div class="fw-bold text-dark">${member.name}</div>
                            <div class="pro-text-muted smaller">UID: ${member.employee_id}</div>
                        </div>
                    </div>
                </td>
                <td>
                    <div class="fw-bold text-dark smaller">${member.position}</div>
                    <div class="pro-text-muted smaller">${member.department}</div>
                </td>
                <td>
                    <span class="status-chip ${member.status === 'active' ? 'chip-active' : 'chip-planning'}">
                        ${ucfirst(member.status)}
                    </span>
                </td>
                <td>
                    <div class="fw-bold text-dark smaller">${member.active_projects} Initiatives</div>
                </td>
                <td>
                    <div class="d-flex align-items-center smaller fw-bold">
                        <span class="status-dot ${member.on_leave ? 'dot-late' : (member.attendance_today ? 'dot-active' : 'dot-inactive')} me-2"></span>
                        <span class="text-dark">${member.on_leave ? 'On Leave' : (member.attendance_today ? ucfirst(member.attendance_today.status) : 'Offline')}</span>
                    </div>
                </td>
                <td class="text-end">
                    <div class="d-flex justify-content-end gap-2">
                        <a href="/project_manager/team/${member.id}" class="btn btn-sm btn-outline-secondary" title="View Profile">
                            <i class="fas fa-user-circle"></i>
                        </a>
                        <button class="btn btn-sm btn-outline-secondary" onclick="showMemberDetails(${member.id})" data-bs-toggle="modal" data-bs-target="#memberModal" title="Analytics">
                            <i class="fas fa-chart-bar"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `).join('');
    }

    function getStatusBadge(member) {
        if (member.on_leave) {
            return '<span class="status-badge status-leave">On Leave</span>';
        }
        if (member.attendance_today) {
            if (member.attendance_today.status === 'present') {
                return '<span class="status-badge status-present">Present</span>';
            } else if (member.attendance_today.status === 'late') {
                return '<span class="status-badge status-late">Late</span>';
            }
        }
        return '<span class="status-badge status-absent">Absent</span>';
    }

    
    function updateStatistics(stats) {
        document.getElementById('stat-active-members').textContent = stats.active_members;
    }

    function updateAttendanceOverview(attendance) {
        document.getElementById('attendance-present').textContent = `${attendance.present_today}/${attendance.total_team}`;
        document.getElementById('attendance-avg-hours').textContent = attendance.average_hours + ' hrs';
        document.getElementById('attendance-leave').textContent = attendance.on_leave;
        document.getElementById('attendance-late').textContent = attendance.late_arrivals;
        document.getElementById('attendance-absent').textContent = attendance.absent;
    }

    // Event listeners
    searchInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            fetchTeamMembers();
        }
    });
    
    projectFilter.addEventListener('change', fetchTeamMembers);
    departmentFilter.addEventListener('change', fetchTeamMembers);
    statusFilter.addEventListener('change', fetchTeamMembers);
    sortBy.addEventListener('change', fetchTeamMembers);
    refreshBtn.addEventListener('click', () => {
        fetchTeamMembers();
        fetchStatistics();
    });

    console.log('Team management initialized');
}

/**
 * Show member details in modal
 */
async function showMemberDetails(memberId) {
    const modalBody = document.getElementById('memberModalBody');
    modalBody.innerHTML = `
        <div class="text-center py-4">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="text-muted mt-2">Loading member details...</p>
        </div>
    `;

    try {
        const response = await fetch(`/project_manager/team/${memberId}/details`);
        const data = await response.json();
        
        if (data.success) {
            const member = data.data;
            modalBody.innerHTML = `
                <div class="row">
                    <div class="col-md-4 text-center mb-4">
                        ${member.avatar ? 
                            `<img src="${member.avatar}" class="rounded-circle mb-3" style="width: 100px; height: 100px; object-fit: cover;">` :
                            `<div class="rounded-circle bg-primary d-flex align-items-center justify-content-center text-white mx-auto mb-3" style="width: 100px; height: 100px; font-size: 2rem;">
                                ${member.name.split(' ').map(n => n[0]).join('').toUpperCase().slice(0, 2)}
                            </div>`
                        }
                        <h5 class="fw-bold mb-1">${member.name}</h5>
                        <p class="text-muted mb-0">${member.position}</p>
                        <span class="badge bg-${member.status === 'active' ? 'success' : 'secondary'} mt-2">${member.status}</span>
                    </div>
                    <div class="col-md-8">
                        <div class="row g-3 mb-4">
                            <div class="col-6">
                                <div class="p-3 bg-light rounded">
                                    <p class="text-muted small mb-1">Employee ID</p>
                                    <p class="fw-semibold mb-0">${member.employee_id}</p>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="p-3 bg-light rounded">
                                    <p class="text-muted small mb-1">Department</p>
                                    <p class="fw-semibold mb-0">${member.department}</p>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="p-3 bg-light rounded">
                                    <p class="text-muted small mb-1">Active Projects</p>
                                    <p class="fw-semibold mb-0">${member.active_projects}</p>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="p-3 bg-light rounded">
                                    <p class="text-muted small mb-1">Join Date</p>
                                    <p class="fw-semibold mb-0">${member.join_date || 'N/A'}</p>
                                </div>
                            </div>
                        </div>
                        

                        ${member.detailed_stats?.attendance_30_days ? `
                        <h6 class="fw-bold mb-3">Attendance (Last 30 Days)</h6>
                        <div class="progress mb-2" style="height: 20px;">
                            <div class="progress-bar bg-success" style="width: ${member.detailed_stats.attendance_30_days.attendance_rate}%">
                                ${member.detailed_stats.attendance_30_days.attendance_rate}%
                            </div>
                        </div>
                        <p class="text-muted small">
                            Present: ${member.detailed_stats.attendance_30_days.present_days}/${member.detailed_stats.attendance_30_days.total_days} days
                            (${member.detailed_stats.attendance_30_days.late_days} late)
                        </p>
                        ` : ''}
                    </div>
                </div>
            `;
        }
    } catch (error) {
        modalBody.innerHTML = `
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle me-2"></i>Failed to load member details.
            </div>
        `;
    }
}

/**
 * Project Portfolio Management
 */
function initProjectPortfolio() {
    const searchInput = document.getElementById('projectSearch');
    const statusFilter = document.getElementById('statusFilter');
    const sortOrder = document.getElementById('sortOrder');
    const refreshBtn = document.getElementById('refreshBtn');
    const projectsContainer = document.getElementById('projectsContainer');
    
    if (!searchInput || !statusFilter || !projectsContainer) return;

    function filterAndSort() {
        const searchTerm = searchInput.value.toLowerCase().trim();
        const statusValue = statusFilter.value;
        const sortValue = sortOrder.value;
        const rows = Array.from(projectsContainer.querySelectorAll('tr.project-container'));
        
        // 1. Filtering
        let visibleCount = 0;
        rows.forEach(row => {
            const name = (row.getAttribute('data-name') || '').toLowerCase();
            const status = row.getAttribute('data-status') || '';
            
            const matchesSearch = name.includes(searchTerm);
            const matchesStatus = statusValue === '' || status === statusValue;
            
            if (matchesSearch && matchesStatus) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });

        // 2. Sorting (on visible + hidden rows, then re-append)
        rows.sort((a, b) => {
            const nameA = (a.getAttribute('data-name') || '').toLowerCase();
            const nameB = (b.getAttribute('data-name') || '').toLowerCase();
            return sortValue === 'asc' 
                ? nameA.localeCompare(nameB) 
                : nameB.localeCompare(nameA);
        });

        // Re-append sorted rows
        rows.forEach(row => projectsContainer.appendChild(row));

        // 3. Handle No Results
        let noResultsRow = document.getElementById('noResultsRow');
        if (visibleCount === 0) {
            if (!noResultsRow) {
                noResultsRow = document.createElement('tr');
                noResultsRow.id = 'noResultsRow';
                noResultsRow.innerHTML = `
                    <td colspan="5" class="text-center py-5">
                        <div class="text-muted">
                            <i class="fas fa-search fa-2x mb-3 d-block opacity-25"></i>
                            <h6 class="fw-bold mb-1">No initiatives match your criteria</h6>
                            <p class="smaller mb-0">Try adjusting your filters or search term</p>
                        </div>
                    </td>
                `;
                projectsContainer.appendChild(noResultsRow);
            }
        } else if (noResultsRow) {
            noResultsRow.remove();
        }
    }

    // Event Listeners
    searchInput.addEventListener('input', filterAndSort);
    statusFilter.addEventListener('change', filterAndSort);
    sortOrder.addEventListener('change', filterAndSort);
    
    refreshBtn.addEventListener('click', function() {
        this.classList.add('fa-spin');
        searchInput.value = '';
        statusFilter.value = '';
        sortOrder.value = 'asc';
        filterAndSort();
        setTimeout(() => this.classList.remove('fa-spin'), 600);
    });

    console.log('Project Portfolio intelligence initialized');
}
