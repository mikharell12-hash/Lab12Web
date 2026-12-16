(function () {
    'use strict';

    var root = document.getElementById('api-demo-root');
    if (!root) {
        return;
    }

    var endpoint = root.getAttribute('data-endpoint') || '/Lab10Web/api/artikel.php';
    var csrfToken = root.getAttribute('data-csrf') || '';

    var container = document.getElementById('daftar-artikel');
    var form = document.getElementById('form-artikel');
    var formHeading = document.getElementById('form-api-heading');
    var editIdInput = document.getElementById('edit-id');
    var judulInput = document.getElementById('judul');
    var kategoriInput = document.getElementById('kategori_id');
    var statusInput = document.getElementById('status_artikel');
    var tagInput = document.getElementById('tag_artikel');
    var isiInput = document.getElementById('isi');
    var submitBtn = document.getElementById('btn-submit-api');
    var cancelEditBtn = document.getElementById('btn-cancel-edit');
    var feedbackBox = document.getElementById('pesan-api');

    var searchInput = document.getElementById('api-search');
    var filterBtn = document.getElementById('btn-filter-api');
    var reloadBtn = document.getElementById('btn-reload-api');
    var test405Btn = document.getElementById('btn-test-405');
    var testNetErrBtn = document.getElementById('btn-test-network-err');
    var logTableBody = document.getElementById('api-network-log-body');

    var deleteDialog = document.getElementById('apiDeleteDialog');
    var deleteDesc = document.getElementById('apiDeleteDesc');
    var deleteCancelBtn = document.getElementById('apiDeleteCancel');
    var deleteConfirmBtn = document.getElementById('apiDeleteConfirm');
    var pendingDeleteArticle = null;

    function formatTimeNow() {
        var d = new Date();
        return d.toTimeString().slice(0, 8);
    }

    function truncateText(text, maxLen) {
        var str = String(text || '');
        if (str.length <= maxLen) {
            return str;
        }
        return str.slice(0, maxLen) + '...';
    }

    function showFeedback(type, message) {
        if (!feedbackBox) {
            return;
        }
        feedbackBox.hidden = false;
        feedbackBox.className = 'api-feedback alert ' + (type === 'success' ? 'alert-success' : 'alert-error');
        feedbackBox.setAttribute('role', type === 'success' ? 'status' : 'alert');
        feedbackBox.textContent = message;
    }

    function appendNetworkLog(method, targetUrl, statusCode, reqPayload, resPreview) {
        if (!logTableBody) {
            return;
        }
        var emptyRow = document.getElementById('api-log-empty-row');
        if (emptyRow) {
            emptyRow.remove();
        }

        var tr = document.createElement('tr');

        var tdTime = document.createElement('td');
        tdTime.textContent = formatTimeNow();

        var tdMethod = document.createElement('td');
        var methodCode = document.createElement('code');
        methodCode.textContent = method;
        tdMethod.appendChild(methodCode);

        var tdUrl = document.createElement('td');
        var urlCode = document.createElement('code');
        urlCode.textContent = targetUrl;
        tdUrl.appendChild(urlCode);

        var tdStatus = document.createElement('td');
        var statusSpan = document.createElement('span');
        var isOk = typeof statusCode === 'number' && statusCode >= 200 && statusCode < 300;
        statusSpan.className = 'http-badge ' + (isOk ? 'http-2xx' : 'http-err');
        statusSpan.textContent = String(statusCode);
        tdStatus.appendChild(statusSpan);

        var tdReq = document.createElement('td');
        var reqCode = document.createElement('code');
        reqCode.textContent = reqPayload ? truncateText(reqPayload, 90) : '-';
        tdReq.appendChild(reqCode);

        var tdRes = document.createElement('td');
        var resCode = document.createElement('code');
        resCode.textContent = truncateText(resPreview, 130);
        tdRes.appendChild(resCode);

        tr.append(tdTime, tdMethod, tdUrl, tdStatus, tdReq, tdRes);
        logTableBody.prepend(tr);

        while (logTableBody.children.length > 12) {
            logTableBody.removeChild(logTableBody.lastChild);
        }
    }

    async function parseJsonSafe(response) {
        var rawText = await response.text();
        try {
            return { json: JSON.parse(rawText), raw: rawText };
        } catch (err) {
            return { json: null, raw: rawText || ('HTTP ' + response.status) };
        }
    }

    function resetFormMode() {
        editIdInput.value = '';
        form.reset();
        formHeading.textContent = 'Tambah Artikel via Fetch (POST)';
        submitBtn.textContent = 'Simpan Artikel (POST)';
        cancelEditBtn.hidden = true;
    }

    function enterEditMode(artikel) {
        editIdInput.value = String(artikel.id);
        judulInput.value = artikel.judul || '';
        if (kategoriInput && artikel.kategori_id) {
            kategoriInput.value = String(artikel.kategori_id);
        }
        if (statusInput && artikel.status) {
            statusInput.value = artikel.status;
        }
        tagInput.value = artikel.tag || '';
        isiInput.value = artikel.isi || '';

        formHeading.textContent = 'Ubah Artikel #' + artikel.id + ' via Fetch (PUT)';
        submitBtn.textContent = 'Simpan Perubahan (PUT)';
        cancelEditBtn.hidden = false;
        judulInput.focus();
    }

    function renderLoadingState() {
        container.replaceChildren();
        var box = document.createElement('div');
        box.className = 'api-loading-box';
        box.textContent = 'Memuat daftar artikel dari endpoint API...';
        container.appendChild(box);
    }

    function renderEmptyState(isFiltered) {
        container.replaceChildren();
        var box = document.createElement('div');
        box.className = 'empty-state';

        var heading = document.createElement('h3');
        heading.textContent = isFiltered
            ? 'Tidak ada artikel yang cocok dengan pencarian'
            : 'Belum ada artikel tersimpan';

        var desc = document.createElement('p');
        desc.textContent = isFiltered
            ? 'Endpoint mengembalikan array kosong (data: []). Hapus kata kunci untuk menampilkan seluruh artikel.'
            : 'Endpoint mengembalikan array kosong (data: []). Kirim artikel baru melalui formulir di samping.';

        box.append(heading, desc);

        if (isFiltered) {
            var resetBtn = document.createElement('button');
            resetBtn.type = 'button';
            resetBtn.className = 'btn btn-secondary btn-sm';
            resetBtn.textContent = 'Tampilkan Semua Artikel';
            resetBtn.addEventListener('click', function () {
                searchInput.value = '';
                loadArtikel('');
            });
            box.appendChild(resetBtn);
        }

        container.appendChild(box);
    }

    function renderErrorState(message) {
        container.replaceChildren();
        var box = document.createElement('div');
        box.className = 'alert alert-error';
        box.setAttribute('role', 'alert');

        var title = document.createElement('strong');
        title.textContent = 'Gagal memuat data dari API: ';

        var msgSpan = document.createElement('span');
        msgSpan.textContent = message;

        var actionWrap = document.createElement('div');
        actionWrap.className = 'form-actions';

        var retryBtn = document.createElement('button');
        retryBtn.type = 'button';
        retryBtn.className = 'btn btn-secondary btn-sm';
        retryBtn.textContent = 'Coba Lagi';
        retryBtn.addEventListener('click', function () {
            loadArtikel(searchInput ? searchInput.value.trim() : '');
        });

        actionWrap.appendChild(retryBtn);
        box.append(title, msgSpan, actionWrap);
        container.appendChild(box);
    }

    async function toggleArticleStatus(artikel) {
        var nextStatus = artikel.status === 'Terbit' ? 'Draf' : 'Terbit';
        var targetUrl = endpoint + '?id=' + encodeURIComponent(artikel.id);
        var payloadStr = JSON.stringify({ status: nextStatus });

        showFeedback('success', 'Mengirim pembaruan status via PATCH...');
        try {
            var response = await fetch(targetUrl, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-Token': csrfToken,
                },
                body: payloadStr,
            });
            var parsed = await parseJsonSafe(response);
            appendNetworkLog('PATCH', targetUrl, response.status, payloadStr, parsed.raw);

            if (!response.ok || !parsed.json || !parsed.json.success) {
                var errMsg = (parsed.json && parsed.json.message) || ('HTTP ' + response.status);
                throw new Error('HTTP ' + response.status + ': ' + errMsg);
            }

            showFeedback('success', 'HTTP ' + response.status + ': ' + parsed.json.message + ' (' + nextStatus + ').');
            await loadArtikel(searchInput ? searchInput.value.trim() : '');
        } catch (error) {
            showFeedback('error', 'Gagal PATCH: ' + error.message);
        }
    }

    async function deleteArticleById(artikel) {
        var targetUrl = endpoint + '?id=' + encodeURIComponent(artikel.id);
        showFeedback('success', 'Menghapus artikel via DELETE...');

        try {
            var response = await fetch(targetUrl, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-Token': csrfToken,
                },
            });
            var parsed = await parseJsonSafe(response);
            appendNetworkLog('DELETE', targetUrl, response.status, '', parsed.raw);

            if (!response.ok || !parsed.json || !parsed.json.success) {
                var errMsg = (parsed.json && parsed.json.message) || ('HTTP ' + response.status);
                throw new Error('HTTP ' + response.status + ': ' + errMsg);
            }

            if (editIdInput.value === String(artikel.id)) {
                resetFormMode();
            }
            showFeedback('success', 'HTTP ' + response.status + ': ' + parsed.json.message);
            await loadArtikel(searchInput ? searchInput.value.trim() : '');
        } catch (error) {
            showFeedback('error', 'Gagal DELETE: ' + error.message);
        }
    }

    function openDeleteConfirm(artikel) {
        pendingDeleteArticle = artikel;
        if (deleteDesc) {
            deleteDesc.textContent = 'Hapus artikel #' + artikel.id + ' ("' + artikel.judul + '") melalui endpoint DELETE?';
        }
        if (deleteDialog && typeof deleteDialog.showModal === 'function') {
            deleteDialog.showModal();
        } else if (window.confirm('Hapus artikel "' + artikel.judul + '"?')) {
            deleteArticleById(artikel);
        }
    }

    function renderArticleCard(artikel) {
        var card = document.createElement('article');
        card.className = 'api-article-card';

        var head = document.createElement('div');
        head.className = 'api-card-head';

        var titleEl = document.createElement('h3');
        // Always assign via textContent so HTML tags in API data render as plain text, never executed.
        titleEl.textContent = artikel.judul;

        var statusBadge = document.createElement('span');
        statusBadge.className = 'status-tag ' + (artikel.status === 'Terbit' ? 'status-terbit' : 'status-draf');
        statusBadge.textContent = artikel.status || 'Terbit';

        head.append(titleEl, statusBadge);

        var meta = document.createElement('p');
        meta.className = 'api-card-meta';
        var metaText = 'ID #' + artikel.id + ' | Kategori: ' + (artikel.nama_kategori || 'Umum');
        if (artikel.tag) {
            metaText += ' | Tag: ' + artikel.tag;
        }
        meta.textContent = metaText;

        var bodyP = document.createElement('p');
        bodyP.className = 'api-card-body';
        bodyP.textContent = artikel.isi;

        var actions = document.createElement('div');
        actions.className = 'api-card-actions';

        var editBtn = document.createElement('button');
        editBtn.type = 'button';
        editBtn.className = 'btn btn-secondary btn-sm';
        editBtn.textContent = 'Ubah (PUT)';
        editBtn.addEventListener('click', function () {
            enterEditMode(artikel);
        });

        var patchBtn = document.createElement('button');
        patchBtn.type = 'button';
        patchBtn.className = 'btn btn-secondary btn-sm';
        patchBtn.textContent = artikel.status === 'Terbit' ? 'Jadikan Draf (PATCH)' : 'Terbitkan (PATCH)';
        patchBtn.addEventListener('click', function () {
            toggleArticleStatus(artikel);
        });

        var delBtn = document.createElement('button');
        delBtn.type = 'button';
        delBtn.className = 'btn btn-danger btn-sm';
        delBtn.textContent = 'Hapus (DELETE)';
        delBtn.addEventListener('click', function () {
            openDeleteConfirm(artikel);
        });

        actions.append(editBtn, patchBtn, delBtn);
        card.append(head, meta, bodyP, actions);
        return card;
    }

    async function loadArtikel(keyword, customUrl) {
        var cleanKeyword = typeof keyword === 'string' ? keyword.trim() : '';
        var targetUrl = customUrl || (cleanKeyword !== ''
            ? endpoint + '?q=' + encodeURIComponent(cleanKeyword)
            : endpoint);

        renderLoadingState();
        if (reloadBtn) {
            reloadBtn.disabled = true;
        }

        try {
            var response = await fetch(targetUrl, {
                method: 'GET',
                headers: { Accept: 'application/json' },
            });
            var parsed = await parseJsonSafe(response);
            appendNetworkLog('GET', targetUrl, response.status, '', parsed.raw);

            if (!response.ok) {
                var httpMsg = (parsed.json && parsed.json.message) || ('HTTP ' + response.status);
                throw new Error('HTTP ' + response.status + ' (' + httpMsg + ')');
            }
            if (!parsed.json || !parsed.json.success || !Array.isArray(parsed.json.data)) {
                throw new Error((parsed.json && parsed.json.message) || 'Format respons JSON tidak valid');
            }

            if (parsed.json.data.length === 0) {
                renderEmptyState(cleanKeyword !== '');
                return;
            }

            container.replaceChildren();
            parsed.json.data.forEach(function (artikel) {
                container.appendChild(renderArticleCard(artikel));
            });
        } catch (error) {
            if (!customUrl || String(error.message).indexOf('HTTP') !== 0) {
                appendNetworkLog('GET', targetUrl, 'NETWORK_ERR', '', error.message);
            }
            renderErrorState(error.message);
        } finally {
            if (reloadBtn) {
                reloadBtn.disabled = false;
            }
        }
    }

    form.addEventListener('submit', async function (event) {
        event.preventDefault();

        var editId = editIdInput.value.trim();
        var isUpdate = editId !== '';
        var method = isUpdate ? 'PUT' : 'POST';
        var targetUrl = isUpdate ? endpoint + '?id=' + encodeURIComponent(editId) : endpoint;

        var payload = {
            judul: judulInput.value.trim(),
            kategori_id: kategoriInput ? Number(kategoriInput.value) : 0,
            status: statusInput ? statusInput.value : 'Terbit',
            tag: tagInput ? tagInput.value.trim() : '',
            isi: isiInput.value.trim(),
        };
        var payloadStr = JSON.stringify(payload);

        submitBtn.disabled = true;
        showFeedback('success', 'Mengirim data ke server (' + method + ')...');

        try {
            var response = await fetch(targetUrl, {
                method: method,
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-Token': csrfToken,
                },
                body: payloadStr,
            });
            var parsed = await parseJsonSafe(response);
            appendNetworkLog(method, targetUrl, response.status, payloadStr, parsed.raw);

            if (!response.ok || !parsed.json || !parsed.json.success) {
                var serverMsg = (parsed.json && parsed.json.message) || ('HTTP ' + response.status);
                throw new Error('HTTP ' + response.status + ': ' + serverMsg);
            }

            showFeedback('success', 'HTTP ' + response.status + ': ' + parsed.json.message);
            resetFormMode();
            await loadArtikel(searchInput ? searchInput.value.trim() : '');
        } catch (error) {
            showFeedback('error', 'Gagal: ' + error.message);
        } finally {
            submitBtn.disabled = false;
        }
    });

    if (cancelEditBtn) {
        cancelEditBtn.addEventListener('click', function () {
            resetFormMode();
            showFeedback('success', 'Mode ubah dibatalkan.');
        });
    }

    if (filterBtn) {
        filterBtn.addEventListener('click', function () {
            loadArtikel(searchInput ? searchInput.value.trim() : '');
        });
    }

    if (searchInput) {
        searchInput.addEventListener('keydown', function (event) {
            if (event.key === 'Enter') {
                event.preventDefault();
                loadArtikel(searchInput.value.trim());
            }
        });
    }

    if (reloadBtn) {
        reloadBtn.addEventListener('click', function () {
            loadArtikel(searchInput ? searchInput.value.trim() : '');
        });
    }

    if (test405Btn) {
        test405Btn.addEventListener('click', async function () {
            try {
                var response = await fetch(endpoint, { method: 'OPTIONS' });
                var parsed = await parseJsonSafe(response);
                appendNetworkLog('OPTIONS', endpoint, response.status, '', parsed.raw);
                var msg = (parsed.json && parsed.json.message) || ('HTTP ' + response.status);
                showFeedback('error', 'Uji Method Tidak Didukung -> HTTP ' + response.status + ': ' + msg);
            } catch (error) {
                appendNetworkLog('OPTIONS', endpoint, 'NETWORK_ERR', '', error.message);
                showFeedback('error', 'Gagal menguji method 405: ' + error.message);
            }
        });
    }

    if (testNetErrBtn) {
        testNetErrBtn.addEventListener('click', function () {
            // Request an unreachable path on the same origin to exercise Fetch error state cleanly.
            var brokenUrl = endpoint.replace(/artikel\.php$/, 'endpoint-tidak-tersedia.json');
            loadArtikel('', brokenUrl);
        });
    }

    if (deleteCancelBtn && deleteDialog) {
        deleteCancelBtn.addEventListener('click', function () {
            pendingDeleteArticle = null;
            deleteDialog.close();
        });
    }

    if (deleteConfirmBtn && deleteDialog) {
        deleteConfirmBtn.addEventListener('click', function () {
            if (pendingDeleteArticle) {
                var target = pendingDeleteArticle;
                pendingDeleteArticle = null;
                deleteDialog.close();
                deleteArticleById(target);
            }
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        loadArtikel('');
    });
})();
