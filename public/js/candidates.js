(function () {
  const C = {
    dataUrl: null,
    detailUrl: null,
    filtersUrl: null,
    searchInput: null,
    provinceSelect: null,
    grid: null,
    pagination: null,
    loading: null,
    empty: null,
    emptyAction: null,
    columns: [],
    detailModal: null,
    detailBackdrop: null,
    detailClose: null,
    firstLoad: true,
    lastFocusedElement: null
  };

  const DEBOUNCE_MS = 400;
  const DETAIL_SKIP_KEYS = ['id', 'image_url', 'name'];
  const SKELETON_COUNT = 8;

  function getType() {
    const m = window.location.pathname.match(/dashboard\/(hdnd-tinh|quoc-hoi|xa)/);
    return m ? m[1] : null;
  }

  function init() {
    const type = getType();
    if (!type) return;

    C.dataUrl = `/dashboard/${type}/data`;
    C.detailUrl = `/dashboard/${type}/detail`;
    C.filtersUrl = `/dashboard/${type}/filters`;
    C.searchInput = document.getElementById('candidate-search');
    C.provinceSelect = document.getElementById('filter-province');
    C.perPageSelect = document.getElementById('filter-per-page');
    C.grid = document.getElementById('candidates-grid');
    C.pagination = document.getElementById('candidates-pagination');
    C.loading = document.getElementById('candidates-loading');
    C.empty = document.getElementById('candidates-empty');
    C.emptyAction = document.getElementById('empty-action');
    C.detailModal = document.getElementById('detail-modal');
    C.detailBackdrop = document.getElementById('detail-modal-backdrop');
    C.detailClose = document.getElementById('detail-modal-close');

    if (!C.grid) return;

    bindEvents();
    loadFilters();
    loadData();
  }

  function bindEvents() {
    let searchTimer;
    if (C.searchInput) {
      C.searchInput.addEventListener('input', function () {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => loadData(), DEBOUNCE_MS);
      });
    }
    if (C.provinceSelect) C.provinceSelect.addEventListener('change', loadData);
    if (C.perPageSelect) C.perPageSelect.addEventListener('change', () => loadData());

    document.getElementById('btn-reset-filters')?.addEventListener('click', function () {
      if (C.searchInput) C.searchInput.value = '';
      if (C.provinceSelect) C.provinceSelect.value = '';
      if (C.perPageSelect) C.perPageSelect.value = '20';
      loadData();
    });

    C.pagination?.addEventListener('click', function (e) {
      const a = e.target.closest('a.pagination-btn');
      if (a && !a.hasAttribute('disabled')) {
        e.preventDefault();
        const href = a.getAttribute('href');
        if (href && href !== '#') loadData(href);
      }
    });

    C.detailBackdrop?.addEventListener('click', closeDetail);
    C.detailClose?.addEventListener('click', closeDetail);
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && C.detailModal?.classList.contains('active')) closeDetail();
    });
  }

  function getParams() {
    const p = new URLSearchParams();
    if (C.searchInput?.value?.trim()) p.set('search', C.searchInput.value.trim());
    if (C.provinceSelect?.value) p.set('province', C.provinceSelect.value);
    if (C.perPageSelect?.value) p.set('per_page', C.perPageSelect.value);
    return p.toString();
  }

  function hasActiveFilters() {
    return (C.searchInput?.value?.trim() || C.provinceSelect?.value) || false;
  }

  function toast(message, type) {
    const container = document.getElementById('toast-container');
    if (!container) return;
    const toastEl = document.createElement('div');
    toastEl.className = `toast toast-${type || 'info'}`;
    toastEl.textContent = message;
    container.appendChild(toastEl);
    setTimeout(() => toastEl.classList.add('toast-show'), 10);
    setTimeout(() => {
      toastEl.classList.remove('toast-show');
      setTimeout(() => toastEl.remove(), 300);
    }, 4000);
  }

  function loadFilters() {
    fetch(C.filtersUrl, { credentials: 'same-origin', headers: { Accept: 'application/json' } })
      .then(r => r.json())
      .then(data => {
        if (C.provinceSelect && data.provinces) {
          C.provinceSelect.innerHTML = '<option value="">-- Tất cả tỉnh --</option>';
          data.provinces.forEach(v => {
            const o = document.createElement('option');
            o.value = v;
            o.textContent = v;
            C.provinceSelect.appendChild(o);
          });
        }
      })
      .catch(() => {});
  }

  function renderSkeleton() {
    if (!C.grid) return;
    C.grid.innerHTML = '';
    for (let i = 0; i < SKELETON_COUNT; i++) {
      const card = document.createElement('div');
      card.className = 'candidate-card skeleton-card';
      card.innerHTML = `
        <div class="card-avatar-wrap skeleton-avatar"></div>
        <div class="card-body">
          <div class="skeleton-line skeleton-title"></div>
          <div class="skeleton-line skeleton-meta"></div>
          <div class="skeleton-line skeleton-position"></div>
          <div class="skeleton-line skeleton-btn"></div>
        </div>
      `;
      C.grid.appendChild(card);
    }
  }

  function setLoading(show, useSkeleton) {
    if (C.loading) C.loading.classList.toggle('active', !!show && !useSkeleton);
    if (C.grid) {
      if (useSkeleton && show) {
        renderSkeleton();
        C.grid.classList.add('skeleton-mode');
      } else if (!show) {
        C.grid.classList.remove('skeleton-mode');
        C.grid.style.opacity = '1';
      } else {
        C.grid.style.opacity = '0.5';
      }
    }
  }

  function renderCards(data) {
    C.columns = data.columns || C.columns;

    C.grid.innerHTML = '';
    if (!data.data || data.data.length === 0) {
      if (C.empty) {
        const hasFilters = hasActiveFilters();
        const textEl = C.empty.querySelector('.empty-text');
        if (textEl) textEl.textContent = hasFilters ? 'Không tìm thấy kết quả với bộ lọc hiện tại.' : 'Chưa có dữ liệu.';
        C.empty.classList.remove('hidden');
        if (C.emptyAction) {
          C.emptyAction.classList.toggle('hidden', !hasFilters);
          C.emptyAction.onclick = () => {
            if (C.searchInput) C.searchInput.value = '';
            if (C.provinceSelect) C.provinceSelect.value = '';
            loadData();
          };
        }
      }
      C.pagination?.classList.add('hidden');
      return;
    }

    if (C.empty) C.empty.classList.add('hidden');
    if (C.emptyAction) C.emptyAction.classList.add('hidden');
    C.pagination?.classList.remove('hidden');

    data.data.forEach((row, idx) => {
      const card = document.createElement('div');
      card.className = 'candidate-card';
      card.style.animationDelay = `${idx * 0.04}s`;
      const name = row.name || '—';
      const province = row.province || '';
      const position = row.position || '';

      let avatarHtml = '';
      if (row.image_url) {
        avatarHtml = `<img src="${escapeHtml(row.image_url)}" alt="" class="card-avatar" loading="lazy" onerror="this.style.display='none'">`;
      } else {
        avatarHtml = `<div class="card-avatar-placeholder">${escapeHtml((name[0] || '?').toUpperCase())}</div>`;
      }

      card.innerHTML = `
        <div class="card-avatar-wrap">${avatarHtml}</div>
        <div class="card-body">
          <h3 class="card-name">${escapeHtml(name)}</h3>
          ${province ? `<p class="card-meta">${escapeHtml(province)}</p>` : ''}
          ${position ? `<p class="card-position">${escapeHtml(position)}</p>` : ''}
          <button type="button" class="btn-view-detail" data-id="${row.id}">Xem chi tiết</button>
        </div>
      `;

      card.querySelector('.btn-view-detail').addEventListener('click', () => openDetail(row.id));
      C.grid.appendChild(card);
    });

    renderPagination(data);
  }

  function focusTrap(e) {
    if (!C.detailModal?.classList.contains('active')) return;
    const focusables = C.detailModal.querySelectorAll(
      'button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])'
    );
    const first = focusables[0];
    const last = focusables[focusables.length - 1];
    if (e.key === 'Tab') {
      if (e.shiftKey) {
        if (document.activeElement === first) {
          e.preventDefault();
          last?.focus();
        }
      } else {
        if (document.activeElement === last) {
          e.preventDefault();
          first?.focus();
        }
      }
    }
  }

  function openDetail(id) {
    if (!C.detailModal || !C.detailUrl) return;

    C.lastFocusedElement = document.activeElement;
    C.detailModal.classList.add('loading');
    C.detailModal.classList.add('active');
    document.body.style.overflow = 'hidden';

    C.detailModal.addEventListener('keydown', focusTrap);

    fetch(`${C.detailUrl}/${id}`, {
      credentials: 'same-origin',
      headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
    })
      .then(r => {
        if (r.status === 429) {
          toast('Quá nhiều thao tác. Vui lòng đợi một chút.', 'warning');
          throw new Error('Rate limited');
        }
        return r.json();
      })
      .then((res) => {
        const data = res.data;
        if (!data) return;

        const img = document.getElementById('detail-avatar');
        const placeholder = document.getElementById('detail-avatar-placeholder');
        const nameEl = document.getElementById('detail-modal-title');
        const subtitleEl = document.getElementById('detail-subtitle');
        const infoEl = document.getElementById('detail-info');

        if (data.image_url) {
          img.src = data.image_url;
          img.alt = '';
          img.style.display = '';
          placeholder.style.display = 'none';
          img.onerror = () => {
            img.style.display = 'none';
            placeholder.textContent = (data.name || '?')[0].toUpperCase();
            placeholder.style.display = '';
          };
        } else {
          img.style.display = 'none';
          placeholder.textContent = (data.name || '?')[0].toUpperCase();
          placeholder.style.display = '';
        }

        nameEl.textContent = data.name || '—';
        const parts = [data.position, data.province].filter(Boolean);
        subtitleEl.textContent = parts.length ? parts.join(' · ') : '';
        subtitleEl.style.display = parts.length ? '' : 'none';

        infoEl.innerHTML = '';
        Object.keys(C.columns).forEach((key) => {
          if (DETAIL_SKIP_KEYS.includes(key)) return;
          const label = C.columns[key];
          let val = data[key];
          if (val == null || val === '') val = '—';
          const row = document.createElement('div');
          row.className = 'detail-info-row';
          if (key === 'detail_url' && typeof val === 'string') {
            const safeUrl = /^https?:\/\//i.test(val) ? val : '#';
            const displayVal = val.length > 60 ? val.slice(0, 60) + '…' : val;
            row.innerHTML = `
              <span class="detail-label">${escapeHtml(label)}</span>
              <a href="${escapeHtml(safeUrl)}" target="_blank" rel="noopener noreferrer" class="detail-value detail-link">${escapeHtml(displayVal)}</a>
            `;
          } else {
            row.innerHTML = `
              <span class="detail-label">${escapeHtml(label)}</span>
              <span class="detail-value">${escapeHtml(String(val))}</span>
            `;
          }
          infoEl.appendChild(row);
        });

        C.detailModal.classList.remove('loading');
        C.detailClose?.focus();
      })
      .catch(() => {
        C.detailModal.classList.remove('loading');
        document.getElementById('detail-modal-title').textContent = 'Lỗi tải dữ liệu';
        toast('Không thể tải chi tiết. Vui lòng thử lại.', 'error');
      });
  }

  function closeDetail() {
    C.detailModal?.removeEventListener('keydown', focusTrap);
    if (C.detailModal) {
      C.detailModal.classList.remove('active');
      document.body.style.overflow = '';
    }
    if (C.lastFocusedElement && typeof C.lastFocusedElement.focus === 'function') {
      C.lastFocusedElement.focus();
      C.lastFocusedElement = null;
    }
  }

  function escapeHtml(s) {
    if (s == null) return '';
    const div = document.createElement('div');
    div.textContent = s;
    return div.innerHTML;
  }

  function renderPagination(data) {
    if (!C.pagination) return;
    const prev = data.prev_page_url;
    const next = data.next_page_url;
    const count = data.count || 0;
    const hasPrev = !!prev;
    const hasNext = !!next;

    const prevLink = prev || '#';
    const nextLink = next || '#';
    C.pagination.innerHTML = `
      <div class="pagination-inner">
        <a href="${prevLink}" class="pagination-btn" ${!hasPrev ? 'disabled aria-disabled="true"' : ''} ${!hasPrev ? 'tabindex="-1"' : ''}>← Trước</a>
        <span class="pagination-info">${count} bản ghi</span>
        <a href="${nextLink}" class="pagination-btn" ${!hasNext ? 'disabled aria-disabled="true"' : ''} ${!hasNext ? 'tabindex="-1"' : ''}>Sau →</a>
      </div>
    `;
  }

  function loadData(pageUrl) {
    const useSkeleton = C.firstLoad;
    C.firstLoad = false;

    setLoading(true, useSkeleton);
    const isPageNav = pageUrl && pageUrl !== '#' && !pageUrl.includes('javascript');
    const url = isPageNav ? pageUrl : (C.dataUrl + (getParams() ? '?' + getParams() : ''));
    fetch(url, {
      credentials: 'same-origin',
      headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
    })
      .then(r => {
        if (r.status === 429) {
          toast('Quá nhiều thao tác. Vui lòng đợi một chút.', 'warning');
          throw new Error('Rate limited');
        }
        return r.json().catch(() => {
          throw new Error('Invalid response');
        });
      })
      .then(data => {
        if (data.error) throw new Error(data.error);
        renderCards(data);
      })
      .catch(() => {
        if (C.empty) {
          C.empty.innerHTML = '<span class="empty-text">Lỗi tải dữ liệu.</span><button type="button" id="retry-btn" class="empty-retry">Thử lại</button>';
          C.empty.classList.remove('hidden');
          C.grid.innerHTML = '';
          document.getElementById('retry-btn')?.addEventListener('click', () => loadData());
        }
        toast('Không thể tải dữ liệu. Vui lòng thử lại.', 'error');
      })
      .finally(() => setLoading(false, false));
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
