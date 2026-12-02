(function () {
    'use strict';

    function escapeHtml(value) {
        const div = document.createElement('div');
        div.textContent = value == null ? '' : String(value);
        return div.innerHTML;
    }

    function showAlert(el, isSuccess, message) {
        if (!el) return;
        el.className = 'alert ' + (isSuccess ? 'alert-success' : 'alert-error') + ' form-alert';
        el.textContent = message;
    }

    // 1. Navigasi mobile topbar
    const navToggle = document.querySelector('[data-nav-toggle]');
    const topNav = document.getElementById('topNav');

    function closeNav() {
        if (topNav) topNav.classList.remove('is-open');
        if (navToggle) navToggle.setAttribute('aria-expanded', 'false');
    }

    if (navToggle && topNav) {
        navToggle.addEventListener('click', function () {
            const isOpen = topNav.classList.toggle('is-open');
            navToggle.setAttribute('aria-expanded', String(isOpen));
        });

        topNav.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', closeNav);
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') closeNav();
        });

        document.addEventListener('click', function (event) {
            if (!topNav.contains(event.target) && !navToggle.contains(event.target)) {
                closeNav();
            }
        });
    }

    // 2. Toggle lihat/sembunyikan password (halaman buat_user)
    document.querySelectorAll('[data-toggle-password]').forEach(function (button) {
        button.addEventListener('click', function () {
            const input = document.getElementById(button.getAttribute('data-toggle-password'));
            if (!input) return;
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            button.textContent = show ? 'Sembunyikan' : 'Lihat';
            button.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
        });
    });

    // 3. Dashboard: Sinkronisasi total mahasiswa via JSON API (fetch + response.json())
    const dashTotal = document.getElementById('dashboardTotalMahasiswa');
    const dashApiFoot = document.getElementById('dashboardApiFoot');
    if (dashTotal) {
        fetch('api/mahasiswa/read.php')
            .then(function (response) {
                if (!response.ok) throw new Error('HTTP ' + response.status);
                return response.json();
            })
            .then(function (json) {
                if (json && json.success && Array.isArray(json.data)) {
                    dashTotal.textContent = new Intl.NumberFormat('id-ID').format(json.data.length);
                    if (dashApiFoot) {
                        dashApiFoot.textContent = 'Tersinkron via JSON API (' + json.data.length + ' data)';
                    }
                }
            })
            .catch(function (err) {
                console.warn('API dashboard sync skipped:', err);
            });
    }

    // 4. Data Mahasiswa: AJAX Live Search (Modul 11A: fetch + response.text() + HTML fragment)
    const searchInput = document.getElementById('searchInput');
    const studentResult = document.getElementById('studentResult');
    const statusText = document.getElementById('ajaxStatus');
    const visibleCountAjax = document.getElementById('visibleRows');
    const totalBadgeAjax = document.getElementById('totalBadge');

    if (searchInput && studentResult) {
        const mode = studentResult.getAttribute('data-ajax-mode') || 'view';
        const colspan = mode === 'crud' ? 6 : 5;
        const autoLoad = studentResult.getAttribute('data-autoload') === 'true';

        async function loadStudents(keyword = '') {
            if (statusText) {
                statusText.textContent = 'Loading data...';
                statusText.classList.remove('status-error');
            }
            studentResult.innerHTML = '<tr><td colspan="' + colspan + '" class="ajax-loading-cell">Loading...</td></tr>';

            try {
                const response = await fetch(
                    'search_mahasiswa.php?q=' + encodeURIComponent(keyword) + '&mode=' + encodeURIComponent(mode)
                );

                if (!response.ok) {
                    throw new Error('HTTP Error: ' + response.status);
                }

                const html = await response.text();
                studentResult.innerHTML = html;

                const rowCount = studentResult.querySelectorAll('tr[data-row="1"]').length;
                if (visibleCountAjax) visibleCountAjax.textContent = String(rowCount);
                if (totalBadgeAjax && keyword.trim() === '') totalBadgeAjax.textContent = String(rowCount);

                if (statusText) {
                    if (keyword.trim() === '') {
                        statusText.textContent = 'Menampilkan semua mahasiswa (' + rowCount + ' data).';
                    } else {
                        statusText.textContent = 'Hasil pencarian: "' + keyword + '" (' + rowCount + ' data).';
                    }
                }
            } catch (error) {
                console.error(error);
                if (statusText) {
                    statusText.textContent = 'Request gagal.';
                    statusText.classList.add('status-error');
                }
                studentResult.innerHTML = '<tr><td colspan="' + colspan + '" class="ajax-empty-cell">Gagal mengambil data dari server.</td></tr>';
            }
        }

        searchInput.addEventListener('input', function () {
            loadStudents(searchInput.value);
        });

        if (autoLoad) {
            loadStudents();
        }
    }

    // 5. CRUD Mahasiswa: AJAX + JSON API (api/mahasiswa/read.php & api/mahasiswa/delete.php)
    const crudSearchInput = document.getElementById('crudSearchInput');
    const crudResult = document.getElementById('crudStudentResult');
    const crudAlert = document.getElementById('crudAjaxAlert');

    if (crudResult) {
        const csrfToken = crudResult.getAttribute('data-csrf') || '';

        function renderCrudRows(rows) {
            if (!rows || rows.length === 0) {
                crudResult.innerHTML = '<tr><td colspan="6" class="ajax-empty-cell">Data mahasiswa tidak ditemukan.</td></tr>';
                return;
            }

            crudResult.innerHTML = rows.map(function (row, index) {
                const id = Number(row.id);
                const nama = String(row.nama || '');
                const initial = nama.trim() ? nama.trim().charAt(0).toUpperCase() : '?';

                return '<tr data-row="1" data-id="' + id + '">' +
                    '<td class="row-number">' + (index + 1) + '</td>' +
                    '<td><span class="nim-value">' + escapeHtml(row.nim) + '</span></td>' +
                    '<td><div class="student-cell"><span class="student-avatar">' + escapeHtml(initial) + '</span><strong>' + escapeHtml(nama) + '</strong></div></td>' +
                    '<td>' + escapeHtml(row.program_studi) + '</td>' +
                    '<td><a class="table-email" href="mailto:' + escapeHtml(row.email) + '">' + escapeHtml(row.email) + '</a></td>' +
                    '<td class="table-action-cell"><div class="action-buttons">' +
                        '<a href="edit_mahasiswa.php?id=' + id + '&ref=crud" class="btn-action btn-edit" title="Edit Mahasiswa" aria-label="Edit ' + escapeHtml(nama) + '">' +
                            '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m14 4 6 6-9 9H5v-6l9-9z"/><path d="M5 21h14"/></svg>' +
                        '</a>' +
                        '<form method="POST" action="hapus_mahasiswa.php" class="delete-form js-api-delete-form" data-id="' + id + '" data-nama="' + escapeHtml(nama) + '">' +
                            '<input type="hidden" name="id" value="' + id + '">' +
                            '<input type="hidden" name="csrf_token" value="' + escapeHtml(csrfToken) + '">' +
                            '<input type="hidden" name="ref" value="crud">' +
                            '<button type="submit" class="btn-action btn-delete" title="Hapus Mahasiswa" aria-label="Hapus ' + escapeHtml(nama) + '">' +
                                '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16"/><path d="M9 7V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v3"/><path d="M6 7l1 13a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2l1-13"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>' +
                            '</button>' +
                        '</form>' +
                    '</div></td>' +
                '</tr>';
            }).join('');
        }

        async function loadCrudFromApi(keyword = '') {
            if (statusText) {
                statusText.textContent = 'Loading data...';
                statusText.classList.remove('status-error');
            }

            try {
                const url = keyword.trim() === ''
                    ? 'api/mahasiswa/read.php'
                    : 'api/mahasiswa/read.php?q=' + encodeURIComponent(keyword.trim());
                const response = await fetch(url);
                const json = await response.json();

                if (!response.ok || !json.success) {
                    throw new Error(json.message || 'HTTP ' + response.status);
                }

                const rows = Array.isArray(json.data) ? json.data : [];
                renderCrudRows(rows);

                if (visibleCountAjax) visibleCountAjax.textContent = String(rows.length);
                if (totalBadgeAjax && keyword.trim() === '') totalBadgeAjax.textContent = String(rows.length);
                if (statusText) {
                    statusText.textContent = keyword.trim() === ''
                        ? 'Menampilkan semua mahasiswa (' + rows.length + ' data).'
                        : 'Hasil API: "' + keyword + '" (' + rows.length + ' data).';
                }
            } catch (error) {
                console.error(error);
                if (statusText) {
                    statusText.textContent = 'Request API gagal.';
                    statusText.classList.add('status-error');
                }
            }
        }

        if (crudSearchInput) {
            crudSearchInput.addEventListener('input', function () {
                loadCrudFromApi(crudSearchInput.value);
            });
        }

        // Delegasi submit form hapus agar memakai API delete via AJAX tanpa reload
        crudResult.addEventListener('submit', async function (event) {
            const form = event.target.closest('.js-api-delete-form');
            if (!form) return;

            event.preventDefault();
            const id = form.getAttribute('data-id');
            const nama = form.getAttribute('data-nama') || 'mahasiswa ini';
            if (!confirm('Apakah Anda yakin ingin menghapus data mahasiswa ' + nama + '?')) {
                return;
            }

            try {
                const body = new URLSearchParams({ id: String(id) });
                const response = await fetch('api/mahasiswa/delete.php', {
                    method: 'POST',
                    body: body
                });
                const json = await response.json();

                if (!response.ok || !json.success) {
                    showAlert(crudAlert, false, json.message || 'Gagal menghapus data.');
                    return;
                }

                showAlert(crudAlert, true, json.message || 'Data mahasiswa berhasil dihapus.');
                await loadCrudFromApi(crudSearchInput ? crudSearchInput.value : '');
            } catch (error) {
                console.error(error);
                showAlert(crudAlert, false, 'Gagal terhubung ke server API.');
            }
        });
    }

    // 6. Form Tambah & Edit Mahasiswa: Submit via JSON API (fetch + response.json())
    function attachAjaxFormHandler(formId, endpointUrl, redirectQuery) {
        const form = document.getElementById(formId);
        if (!form) return;

        const alertBox = document.getElementById('ajaxFormAlert');
        const submitBtn = document.getElementById('btnSubmitForm');
        const redirectBase = form.getAttribute('data-redirect') || 'crud_mahasiswa.php';

        form.addEventListener('submit', async function (event) {
            event.preventDefault();
            if (alertBox) alertBox.classList.add('hidden');
            if (submitBtn) submitBtn.disabled = true;

            try {
                const formData = new FormData(form);
                const response = await fetch(endpointUrl, {
                    method: 'POST',
                    body: formData
                });
                const json = await response.json();

                if (!response.ok || !json.success) {
                    showAlert(alertBox, false, json.message || 'Permintaan ditolak oleh API.');
                    if (submitBtn) submitBtn.disabled = false;
                    return;
                }

                window.location.href = redirectBase + '?' + redirectQuery + '=1';
            } catch (error) {
                console.error(error);
                showAlert(alertBox, false, 'Gagal menghubungi server API.');
                if (submitBtn) submitBtn.disabled = false;
            }
        });
    }

    attachAjaxFormHandler('ajaxCreateMahasiswaForm', 'api/mahasiswa/create.php', 'created');
    attachAjaxFormHandler('ajaxEditMahasiswaForm', 'api/mahasiswa/update.php', 'updated');

    // 7. Filter tabel lokal (untuk crud_media.php yang memiliki pemutar audio & preview gambar)
    const tableSearch = document.getElementById('tableSearch');
    const table = document.getElementById('studentTable');
    if (tableSearch && table) {
        const rows = Array.from(table.querySelectorAll('tbody tr'));
        const empty = document.getElementById('tableEmpty');
        const noResults = document.getElementById('noSearchResults');
        const visibleCount = document.getElementById('visibleRows');

        tableSearch.addEventListener('input', function () {
            const query = tableSearch.value.trim().toLocaleLowerCase('id');
            let shown = 0;
            rows.forEach(function (row) {
                const match = row.textContent.toLocaleLowerCase('id').includes(query);
                row.classList.toggle('hidden', !match);
                if (match) shown += 1;
            });
            if (visibleCount) visibleCount.textContent = String(shown);
            if (empty && rows.length > 0) empty.classList.add('hidden');
            if (noResults) noResults.classList.toggle('hidden', shown > 0 || rows.length === 0);
            if (empty && rows.length === 0) empty.classList.remove('hidden');
        });
    }
})();
