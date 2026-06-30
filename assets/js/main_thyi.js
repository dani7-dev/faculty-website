/* ============================================================
   assets/js/main.js — FUUAST Faculty Management System
   ============================================================ */

$(document).ready(function () {

    /* ── Teacher Search (AJAX) ── */
    let searchTimer;
    $('#teacher-search').on('input', function () {
        clearTimeout(searchTimer);
        const q    = $(this).val().trim();
        const dept = $('#dept-filter').val();
        searchTimer = setTimeout(() => doSearch(q, dept), 300);
    });

    $('#dept-filter').on('change', function () {
        const q    = $('#teacher-search').val().trim();
        const dept = $(this).val();
        doSearch(q, dept);
    });

    function doSearch(q, dept) {
        $('#teacher-results').html('<div style="text-align:center;padding:40px;"><div class="spinner"></div></div>');
        $.ajax({
            url: 'ajax/search_teachers.php',
            type: 'GET',
            data: { q: q, dept: dept },
            success: function (res) {
                $('#teacher-results').html(res.html);
                $('#search-results-count').text(res.count + ' teacher(s) found');
            },
            error: function () {
                $('#teacher-results').html('<div class="empty-state"><div class="empty-icon">⚠️</div><p>Search failed. Please try again.</p></div>');
            }
        });
    }

    /* ── Admin Faculty Search (AJAX) ── */
    let adminTimer;
    $('#admin-search').on('input', function () {
        clearTimeout(adminTimer);
        const q = $(this).val().trim();
        adminTimer = setTimeout(() => adminSearch(q), 350);
    });

    function adminSearch(q) {
        $.ajax({
            url: '../ajax/admin_search.php',
            type: 'GET',
            data: { q: q },
            success: function (res) {
                $('#faculty-table-body').html(res);
            }
        });
    }

    /* ── Delete confirmation ── */
    $(document).on('click', '.confirm-del', function (e) {
        const name = $(this).data('name') || 'this record';
        if (!confirm('Are you sure you want to delete "' + name + '"? This cannot be undone.')) {
            e.preventDefault();
        }
    });

    /* ── Auto-dismiss alerts ── */
    setTimeout(function () {
        $('.alert').fadeOut(400, function () { $(this).remove(); });
    }, 4000);

    /* ── Form: live validation helpers ── */
    $('input[required], select[required]').on('blur', function () {
        const val = $(this).val().trim();
        if (!val) {
            $(this).addClass('error');
            if (!$(this).next('.field-error').length) {
                $(this).after('<span class="field-error">This field is required.</span>');
            }
        } else {
            $(this).removeClass('error');
            $(this).next('.field-error').remove();
        }
    });

    /* Email validation */
    $('input[type=email]').on('blur', function () {
        const v = $(this).val().trim();
        const ok = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v);
        if (v && !ok) {
            $(this).addClass('error');
            if (!$(this).next('.field-error').length)
                $(this).after('<span class="field-error">Enter a valid email address.</span>');
        }
    });

    /* ── Sidebar active link ── */
    const cur = window.location.pathname.split('/').pop();
    $('.sidebar-item').each(function () {
        const href = $(this).attr('href') || '';
        if (href && href.includes(cur)) {
            $(this).addClass('active');
        }
    });

    /* ── Mobile nav toggle ── */
    $('#nav-toggle').on('click', function () {
        $('#nav-menu').toggleClass('open');
    });

    /* ── Password strength meter ── */
    $('#password').on('input', function () {
        const v = $(this).val();
        let strength = 0;
        if (v.length >= 8) strength++;
        if (/[A-Z]/.test(v)) strength++;
        if (/[0-9]/.test(v)) strength++;
        if (/[^A-Za-z0-9]/.test(v)) strength++;
        const labels = ['', 'Weak', 'Fair', 'Good', 'Strong'];
        const colors = ['', '#ef4444', '#f59e0b', '#3b82f6', '#10b981'];
        $('#pwd-strength').text(labels[strength] || '').css('color', colors[strength] || '');
    });

});
