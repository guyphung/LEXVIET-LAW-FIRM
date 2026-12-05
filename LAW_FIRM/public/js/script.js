/* public/js/main.js */

// 1. Instant Dark/Light Theme Toggle (No Page Reload)
function toggleThemeInstant() {
    const htmlEl = document.documentElement;
    const currentTheme = htmlEl.getAttribute('data-theme') || 'light';
    const nextTheme = (currentTheme === 'light') ? 'dark' : 'light';

    htmlEl.setAttribute('data-theme', nextTheme);

    const btn = document.getElementById('themeToggleBtn');
    if (btn) {
        btn.innerHTML = (nextTheme === 'dark') ? '☀️ Light' : '🌙 Dark';
    }

    // Save preference cookie in background
    fetch(`../public/set_preference.php?theme=${nextTheme}`);
}

// 2. AJAX Feature 1: Live Service Search & Practice Area Filtering (services.php)
function filterServices() {
    const keywordInput = document.getElementById('searchKeyword');
    const areaSelect = document.getElementById('filterArea');
    const listContainer = document.getElementById('servicesList');

    if (!keywordInput || !areaSelect || !listContainer) return;

    const keyword = keywordInput.value;
    const areaId = areaSelect.value;

    fetch(`ajax_filter_services.php?keyword=${encodeURIComponent(keyword)}&area_id=${encodeURIComponent(areaId)}`)
        .then(response => response.text())
        .then(html => {
            listContainer.innerHTML = html;
        });
}

// 3. AJAX Feature 2A: Dynamic Consultation Status Update (manage_requests.php)
function updateRequestStatus(requestId, newStatus) {
    const formData = new FormData();
    formData.append('ajax_update_status', '1');
    formData.append('request_id', requestId);
    formData.append('status', newStatus);

    fetch('manage_requests.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        const msg = document.getElementById('ajaxFeedback');
        if (!msg) return;
        if (data.success) {
            msg.style.color = '#10b981';
            msg.textContent = `✓ Case #${requestId} status updated to "${data.status}" without reloading!`;
        } else {
            msg.style.color = '#ef4444';
            msg.textContent = 'Error updating status.';
        }
    });
}

// 4. AJAX Feature 2B: Delete Case Request Without Reloading (manage_requests.php)
function deleteCaseRequest(requestId, confirmMessage) {
    const promptText = confirmMessage ? `${confirmMessage}${requestId}?` : `Are you sure you want to delete Case #${requestId}?`;
    if (!confirm(promptText)) {
        return;
    }

    const formData = new FormData();
    formData.append('ajax_delete_request', '1');
    formData.append('request_id', requestId);

    fetch('manage_requests.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        const msg = document.getElementById('ajaxFeedback');
        if (data.success) {
            const row = document.getElementById('case-row-' + requestId);
            if (row) row.remove();
            if (msg) {
                msg.style.color = '#ef4444';
                msg.textContent = `✓ Case #${requestId} has been permanently deleted.`;
            }
        } else {
            alert('Error deleting case request.');
        }
    });
}

// 5. Client-Side Consultation Form Validation (request_consultation.php)
function validateConsultationForm() {
    const descField = document.getElementById('issue_desc');
    if (descField && descField.value.trim().length < 15) {
        alert("Please provide at least 15 characters describing your legal issue.");
        return false;
    }
    return true;
}