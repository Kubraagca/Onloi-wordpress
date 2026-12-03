(() => {
  const initCatalog = (root) => {
    const cards = [...root.querySelectorAll('[data-product-card]')];
    const search = root.querySelector('[data-catalog-search]');
    const count = root.querySelector('[data-catalog-count]');
    const grid = root.querySelector('[data-catalog-grid]');
    let category = 'all';
    let specialOnly = false;

    const apply = () => {
      const term = (search?.value || '').trim().toLocaleLowerCase('tr-TR');
      let visible = 0;
      cards.forEach((card) => {
        const haystack = (card.dataset.productSearch || '').toLocaleLowerCase('tr-TR');
        const categories = (card.dataset.productCategories || '').split('|');
        const matches = (!term || haystack.includes(term)) && (category === 'all' || categories.includes(category)) && (!specialOnly || card.dataset.productSpecial === '1');
        card.hidden = !matches;
        if (matches) visible += 1;
      });
      if (count) count.textContent = String(visible);
      const label = root.querySelector('[data-catalog-count]')?.nextSibling;
      if (label && label.nodeType === Node.TEXT_NODE) label.textContent = visible === 1 ? ' ürün gösteriliyor' : ' ürünün tümü gösteriliyor';
    };

    root.querySelectorAll('[data-filter-category]').forEach((button) => button.addEventListener('click', () => {
      category = button.dataset.filterCategory || 'all';
      root.querySelectorAll('[data-filter-category]').forEach((item) => item.classList.toggle('is-active', item === button));
      apply();
    }));
    root.querySelector('[data-filter-special]')?.addEventListener('click', (event) => {
      specialOnly = !specialOnly;
      event.currentTarget.classList.toggle('is-active', specialOnly);
      apply();
    });

    cards.forEach((card) => {
      const action = card.querySelector('.onloi-b2b-product-action');
      const input = action?.querySelector('input[type="number"]');
      if (!action || !input || action.querySelector('.onloi-b2b-quantity-stepper')) return;
      const stepper = document.createElement('div');
      stepper.className = 'onloi-b2b-quantity-stepper';
      const code = card.querySelector('.onloi-b2b-product-code');
      const categoryLabel = card.dataset.productCategoryLabel || '';
      if (code && categoryLabel && !code.dataset.categoryApplied) {
        code.textContent = `${code.textContent.trim()} · ${categoryLabel}`;
        code.dataset.categoryApplied = '1';
      }
      const minus = document.createElement('button');
      minus.type = 'button';
      minus.setAttribute('aria-label', 'Adedi azalt');
      minus.textContent = '−';
      const plus = document.createElement('button');
      plus.type = 'button';
      plus.setAttribute('aria-label', 'Adedi artır');
      plus.textContent = '+';
      input.parentNode.insertBefore(stepper, input);
      stepper.append(minus, input, plus);
      minus.addEventListener('click', () => {
        input.value = String(Math.max(1, (parseInt(input.value, 10) || 1) - 1));
        input.dispatchEvent(new Event('change', { bubbles: true }));
      });
      plus.addEventListener('click', () => {
        input.value = String((parseInt(input.value, 10) || 1) + 1);
        input.dispatchEvent(new Event('change', { bubbles: true }));
      });
    });
    search?.addEventListener('input', apply);
    root.querySelectorAll('[data-catalog-view]').forEach((button) => button.addEventListener('click', () => {
      const view = button.dataset.catalogView || 'grid';
      grid?.classList.toggle('is-list', view === 'list');
      root.querySelectorAll('[data-catalog-view]').forEach((item) => item.classList.toggle('is-active', item === button));
    }));
    apply();
  };

  const initRequestList = (root) => {
    const rows = [...root.querySelectorAll('[data-product-row]')];
    const cardItems = [...root.querySelectorAll('.onloi-b2b-card-item')];
    const cartStorageKey = `onloi-b2b-request-cart:${root.dataset.requestCartKey || window.location.pathname}`;
    const readCart = () => {
      try {
        const value = JSON.parse(window.localStorage.getItem(cartStorageKey) || '[]');
        return Array.isArray(value) ? value.filter((item) => item && item.id) : [];
      } catch (error) {
        return [];
      }
    };
    const cartSelections = new Map(readCart().map((item) => [String(item.id), {
      id: String(item.id),
      name: String(item.name || ''),
      reference: String(item.reference || ''),
      discount: Number.parseFloat(item.discount) || 0,
      quantity: Math.max(1, parseInt(item.quantity, 10) || 1),
    }]));
    const saveCart = () => {
      try {
        if (cartSelections.size) window.localStorage.setItem(cartStorageKey, JSON.stringify([...cartSelections.values()]));
        else window.localStorage.removeItem(cartStorageKey);
      } catch (error) {
        // Storage may be disabled; the in-memory cart still works for this visit.
      }
    };
    const discountMap = (() => {
      try {
        return JSON.parse(root.querySelector('[data-product-discounts]')?.textContent || '{}');
      } catch (error) {
        return {};
      }
    })();
    const getDiscount = (productId) => Number.parseFloat(discountMap[String(productId)] ?? '0') || 0;
    cartSelections.forEach((item, id) => {
      if (Object.prototype.hasOwnProperty.call(discountMap, id)) item.discount = getDiscount(id);
    });
    saveCart();
    const search = root.querySelector('[data-catalog-search]');
    const count = root.querySelector('[data-catalog-count]');
    const categorySelect = root.querySelector('[data-category-select]');
    const specialSelect = root.querySelector('[data-special-select]');
    const summaryItems = root.querySelector('[data-summary-items]');
    const summaryCount = root.querySelector('[data-summary-count]');
    const summaryTypes = root.querySelector('[data-summary-types]');
    const summaryQuantity = root.querySelector('[data-summary-quantity]');
    const submit = root.querySelector('.onloi-b2b-summary-submit');
    const cardPagination = root.querySelector('[data-card-pagination]');
    const elementorWidget = root.closest('[data-elementor-request-widget]');
    if (elementorWidget?.dataset.summaryTitle) root.querySelectorAll('.onloi-b2b-request-summary-title strong').forEach((item) => { item.textContent = elementorWidget.dataset.summaryTitle; });
    if (elementorWidget?.dataset.summarySubmit) root.querySelectorAll('.onloi-b2b-summary-submit').forEach((item) => { item.childNodes[0].textContent = elementorWidget.dataset.summarySubmit + ' '; });

    const selectedRows = () => rows.filter((row) => row.querySelector('[data-product-check]')?.checked);
    const rowToCartItem = (row) => ({
      id: String(row.dataset.productId || ''),
      name: row.dataset.productName || '',
      reference: row.dataset.productReference || '',
      discount: getDiscount(row.dataset.productId),
      quantity: Math.max(1, parseInt(row.querySelector('input[type="number"]')?.value, 10) || 1),
    });
    const cardSelections = cartSelections;
    const mobilePageSize = 3;
    let cardPage = 1;
    const isMobileCatalog = () => window.matchMedia('(max-width: 780px)').matches;
    const renderCardPagination = (matchedCards) => {
      const shouldPaginate = isMobileCatalog() && matchedCards.length > mobilePageSize;
      const pageCount = shouldPaginate ? Math.ceil(matchedCards.length / mobilePageSize) : 1;
      cardPage = Math.min(cardPage, pageCount);
      const start = shouldPaginate ? (cardPage - 1) * mobilePageSize : 0;
      const end = shouldPaginate ? start + mobilePageSize : matchedCards.length;
      const visibleCards = new Set(matchedCards.slice(start, end));
      cardItems.forEach((card) => { card.hidden = !visibleCards.has(card); });

      if (!cardPagination) return;
      cardPagination.hidden = !shouldPaginate;
      cardPagination.innerHTML = '';
      if (!shouldPaginate) return;

      const visiblePageCount = Math.min(5, pageCount);
      const firstPage = Math.min(
        Math.max(1, cardPage - Math.floor(visiblePageCount / 2)),
        Math.max(1, pageCount - visiblePageCount + 1),
      );
      const lastPage = Math.min(pageCount, firstPage + visiblePageCount - 1);
      const goToPage = (page) => {
        cardPage = page;
        renderCardPagination(matchedCards);
        cardPagination.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
      };
      const addButton = (label, page, ariaLabel, disabled = false, active = false) => {
        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'onloi-b2b-card-pagination-button';
        button.textContent = label;
        button.setAttribute('aria-label', ariaLabel);
        button.setAttribute('aria-current', active ? 'page' : 'false');
        button.disabled = disabled;
        button.classList.toggle('is-active', active);
        button.addEventListener('click', () => goToPage(page));
        cardPagination.appendChild(button);
      };

      addButton(String.fromCharCode(8249), Math.max(1, cardPage - 1), 'Previous product page', cardPage === 1);
      for (let page = firstPage; page <= lastPage; page += 1) {
        addButton(String(page), page, `Product page ${page}`, false, page === cardPage);
      }
      addButton(String.fromCharCode(8250), Math.min(pageCount, cardPage + 1), 'Next product page', cardPage === pageCount);
      return;

      for (let page = 1; page <= pageCount; page += 1) {
        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'onloi-b2b-card-pagination-button';
        button.textContent = String(page);
        button.setAttribute('aria-label', `Ürün sayfası ${page}`);
        button.setAttribute('aria-current', page === cardPage ? 'page' : 'false');
        button.classList.toggle('is-active', page === cardPage);
        button.addEventListener('click', () => {
          cardPage = page;
          renderCardPagination(matchedCards);
          cardPagination.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        });
        cardPagination.appendChild(button);
      }
    };
    const apply = () => {
      const term = (search?.value || '').trim().toLocaleLowerCase('tr-TR');
      const category = categorySelect?.value || 'all';
      const special = specialSelect?.value || 'all';
      let visible = 0;
      rows.forEach((row) => {
        const haystack = (row.dataset.productSearch || '').toLocaleLowerCase('tr-TR');
        const categories = (row.dataset.productCategories || '').split('|');
        const matches = (!term || haystack.includes(term)) && (category === 'all' || categories.includes(category)) && (special !== 'special' || row.dataset.productSpecial === '1');
        row.hidden = !matches;
        if (matches) visible += 1;
      });
      const matchedCards = cardItems.filter((card) => {
        const haystack = (card.dataset.productSearch || card.textContent || '').toLocaleLowerCase('tr-TR');
        const categories = (card.dataset.productCategories || '').split('|');
        const matches = (!term || haystack.includes(term)) && (category === 'all' || categories.includes(category)) && (special !== 'special' || card.dataset.productSpecial === '1');
        return matches;
      });
      renderCardPagination(matchedCards);
      if (count) count.textContent = String(visible);
    };
    const updateSummary = () => {
      const selected = selectedRows();
      const total = selected.reduce((sum, row) => sum + (parseInt(row.querySelector('input[type="number"]')?.value, 10) || 1), 0);
      if (summaryCount) summaryCount.textContent = String(selected.length);
      if (summaryTypes) summaryTypes.textContent = String(selected.length);
      if (summaryQuantity) summaryQuantity.textContent = String(total);
      if (submit) submit.disabled = selected.length === 0;
      if (!summaryItems) return;
      summaryItems.innerHTML = '';
      if (!selected.length) {
        summaryItems.innerHTML = '<p>Talep listenize ürün ekleyin.</p>';
        return;
      }
      selected.forEach((row) => {
        const item = document.createElement('div');
        item.className = 'onloi-b2b-summary-item';
        const name = document.createElement('strong');
        name.textContent = row.dataset.productName || '';
        const detail = document.createElement('small');
        detail.textContent = `${row.dataset.productReference || ''} · ${row.querySelector('input[type="number"]')?.value || 1} adet`;
        detail.textContent += ` · Talep edilebilir indirim: %${getDiscount(row.dataset.productId).toLocaleString('tr-TR', { maximumFractionDigits: 2 })}`;
        item.append(name, detail);
        const remove = document.createElement('button');
        remove.type = 'button';
        remove.className = 'onloi-b2b-summary-remove';
        remove.textContent = '×';
        remove.setAttribute('aria-label', 'Ürünü kaldır');
        remove.addEventListener('click', () => {
          const check = row.querySelector('[data-product-check]');
          if (check) check.checked = false;
          row.classList.remove('is-selected');
          cardSelections.delete(String(row.dataset.productId || ''));
          saveCart();
          updateSummary();
        });
        item.appendChild(remove);
        summaryItems.appendChild(item);
      });
    };

    rows.forEach((row) => {
      const check = row.querySelector('[data-product-check]');
      const add = row.querySelector('[data-request-add]');
      const input = row.querySelector('input[type="number"]');
      const minus = row.querySelector('[data-quantity-minus]');
      const plus = row.querySelector('[data-quantity-plus]');
      const saved = cartSelections.get(String(row.dataset.productId || ''));
      if (saved) {
        if (check) check.checked = true;
        if (input) input.value = String(saved.quantity);
        row.classList.add('is-selected');
      }
      const sync = () => {
        const active = Boolean(check?.checked);
        row.classList.toggle('is-selected', active);
        if (add) add.textContent = active ? '✓ Eklendi' : '+ Ekle';
        const id = String(row.dataset.productId || '');
        if (active && id) cardSelections.set(id, rowToCartItem(row));
        else cardSelections.delete(id);
        saveCart();
        updateSummary();
      };
      add?.addEventListener('click', () => { if (check) check.checked = !check.checked; sync(); });
      check?.addEventListener('change', sync);
      input?.addEventListener('input', () => { if (check?.checked) { cardSelections.set(String(row.dataset.productId || ''), rowToCartItem(row)); saveCart(); } updateSummary(); });
      minus?.addEventListener('click', () => { if (input) input.value = String(Math.max(1, (parseInt(input.value, 10) || 1) - 1)); if (check?.checked) { cardSelections.set(String(row.dataset.productId || ''), rowToCartItem(row)); saveCart(); } updateSummary(); });
      plus?.addEventListener('click', () => { if (input) input.value = String((parseInt(input.value, 10) || 1) + 1); if (check?.checked) { cardSelections.set(String(row.dataset.productId || ''), rowToCartItem(row)); saveCart(); } updateSummary(); });
    });
    cardItems.forEach((card) => {
      const meta = card.querySelector('.onloi-b2b-card-meta');
      if (meta) meta.textContent = meta.textContent.split('·')[0].trim();
      const input = card.querySelector('input[type="number"]');
      const id = card.querySelector('input[name="product_ids[]"]')?.value;
      const saved = cardSelections.get(String(id || ''));
      if (saved && input) input.value = String(saved.quantity);
      card.querySelector('[data-card-minus]')?.addEventListener('click', () => {
        if (input) input.value = String(Math.max(1, (parseInt(input.value, 10) || 1) - 1));
        if (id && cardSelections.has(String(id))) { cardSelections.get(String(id)).quantity = parseInt(input?.value, 10) || 1; saveCart(); renderCardSummary(); }
      });
      card.querySelector('[data-card-plus]')?.addEventListener('click', () => {
        if (input) input.value = String((parseInt(input.value, 10) || 1) + 1);
        if (id && cardSelections.has(String(id))) { cardSelections.get(String(id)).quantity = parseInt(input?.value, 10) || 1; saveCart(); renderCardSummary(); }
      });
      input?.addEventListener('input', () => {
        if (id && cardSelections.has(String(id))) { cardSelections.get(String(id)).quantity = Math.max(1, parseInt(input.value, 10) || 1); saveCart(); renderCardSummary(); }
      });
    });
    const cardSummaryForm = root.querySelector('[data-card-summary-form]');
    const cardSummaryInputs = root.querySelector('[data-card-summary-inputs]');
    const cardSummaryItems = root.querySelector('[data-card-summary-items]');
    const cardSummaryCount = root.querySelector('[data-card-summary-count]');
    const cardSummaryTypes = root.querySelector('[data-card-summary-types]');
    const cardSummaryQuantity = root.querySelector('[data-card-summary-quantity]');
    const cardSummarySubmit = root.querySelector('[data-card-summary-submit], .onloi-b2b-card-summary-submit');
    const cardSummaryAside = root.querySelector('.onloi-b2b-card-request-summary');
    if (cardSummaryAside && cardSummarySubmit && !cardSummaryAside.querySelector('[data-card-summary-note]')) {
      const noteLabel = document.createElement('label');
      noteLabel.className = 'onloi-b2b-card-summary-note';
      noteLabel.dataset.cardSummaryNote = '1';
      noteLabel.textContent = 'Talep notu (isteğe bağlı)';
      const note = document.createElement('textarea');
      note.name = 'notes';
      note.rows = 3;
      note.placeholder = 'Notunuzu yazın...';
      noteLabel.appendChild(note);
      cardSummaryAside.insertBefore(noteLabel, cardSummarySubmit);
    }
    const renderCardSummary = () => {
      const selected = [...cardSelections.values()];
      const total = selected.reduce((sum, item) => sum + item.quantity, 0);
      if (cardSummaryCount) cardSummaryCount.textContent = String(selected.length);
      if (cardSummaryTypes) cardSummaryTypes.textContent = String(selected.length);
      if (cardSummaryQuantity) cardSummaryQuantity.textContent = String(total);
      if (cardSummarySubmit) cardSummarySubmit.disabled = selected.length === 0;
      if (cardSummaryInputs) {
        cardSummaryInputs.innerHTML = '';
        selected.forEach((item) => {
          const product = document.createElement('input');
          product.type = 'hidden';
          product.name = 'product_ids[]';
          product.value = item.id;
          const quantity = document.createElement('input');
          quantity.type = 'hidden';
          quantity.name = 'quantities[' + item.id + ']';
          quantity.value = String(item.quantity);
          cardSummaryInputs.append(product, quantity);
        });
      }
      if (!cardSummaryItems) return;
      cardSummaryItems.innerHTML = '';
      if (!selected.length) {
        cardSummaryItems.innerHTML = '<p>Talep listenize ürün ekleyin.</p>';
        return;
      }
      selected.forEach((item) => {
        const row = document.createElement('div');
        row.className = 'onloi-b2b-summary-item';
        const name = document.createElement('strong');
        name.textContent = item.name;
        const detail = document.createElement('small');
        detail.textContent = item.reference + ' · ' + item.quantity + ' adet';
        detail.textContent += ' · Talep edilebilir indirim: %' + item.discount.toLocaleString('tr-TR', { maximumFractionDigits: 2 });
        row.append(name, detail);
        const remove = document.createElement('button');
        remove.type = 'button';
        remove.className = 'onloi-b2b-summary-remove';
        remove.textContent = '×';
        remove.setAttribute('aria-label', 'Ürünü kaldır');
        remove.addEventListener('click', () => {
          cardSelections.delete(item.id);
          saveCart();
          renderCardSummary();
        });
        row.appendChild(remove);
        cardSummaryItems.appendChild(row);
      });
    };
    cardItems.forEach((card) => {
      card.addEventListener('submit', (event) => {
        event.preventDefault();
        const id = card.querySelector('input[name="product_ids[]"]')?.value;
        const input = card.querySelector('input[type="number"]');
        if (!id) return;
        cardSelections.set(id, {
          id,
          name: card.querySelector('h3')?.textContent.trim() || '',
          reference: card.dataset.productReference || card.querySelector('.onloi-b2b-card-meta')?.textContent.trim() || '',
          discount: getDiscount(id),
          quantity: Math.max(1, parseInt(input?.value, 10) || 1),
        });
        saveCart();
        renderCardSummary();
      });
    });
    renderCardSummary();
    const cardView = root.querySelector('[data-request-card-view]');
    const listView = root.querySelector('[data-request-list-view]');
    const viewButtons = [...root.querySelectorAll('.onloi-b2b-view-toggle')];
    const setView = (view) => {
      if (cardView) cardView.hidden = view !== 'card';
      if (listView) listView.hidden = view !== 'list';
      viewButtons.forEach((button, index) => button.classList.toggle('is-active', (view === 'list' && index === 0) || (view === 'card' && index === 1)));
    };
    viewButtons.forEach((button, index) => {
      button.disabled = false;
      button.addEventListener('click', () => setView(index === 0 ? 'list' : 'card'));
    });
    if (cardView && listView) setView(root.dataset.defaultView === 'list' ? 'list' : 'card');
    search?.addEventListener('input', () => { cardPage = 1; apply(); });
    categorySelect?.addEventListener('change', () => { cardPage = 1; apply(); });
    specialSelect?.addEventListener('change', () => { cardPage = 1; apply(); });
    let resizeFrame = 0;
    window.addEventListener('resize', () => {
      if (resizeFrame) return;
      resizeFrame = window.requestAnimationFrame(() => {
        resizeFrame = 0;
        apply();
      });
    }, { passive: true });
    apply();
    updateSummary();
    if (elementorWidget?.dataset.summaryEmpty) root.querySelectorAll('[data-summary-items] p, [data-card-summary-items] p').forEach((item) => { item.textContent = elementorWidget.dataset.summaryEmpty; });
  };

  const initNavigationIcons = () => {
    const icons = [
      '<path d="M3.5 10.5 12 3l8.5 7.5"/><path d="M5.5 9.5V21h13V9.5"/><path d="M9.5 21v-6h5v6"/>',
      '<path d="M12 5v14M5 12h14"/>',
      '<path d="M5 6.5h14M5 12h14M5 17.5h9"/><circle cx="3.5" cy="6.5" r=".8" fill="currentColor" stroke="none"/><circle cx="3.5" cy="12" r=".8" fill="currentColor" stroke="none"/><circle cx="3.5" cy="17.5" r=".8" fill="currentColor" stroke="none"/>',
      '<path d="M6 5h12v15H6z"/><path d="M9 3v4M15 3v4M9 11h6M9 15h4"/>',
      '<path d="M4 5.5h16v13H4z"/><path d="M8 9h8M8 13h5"/>',
      '<path d="m12 3 1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8z"/><path d="m18 16 .7 2.1L21 19l-2.3.9L18 22l-.7-2.1L15 19l2.3-.9z"/>',
      '<path d="M5 5.5h14v13H5z"/><path d="M8 9h8M8 12.5h8M8 16h5"/>',
      '<path d="M5 13v-1a7 7 0 0 1 14 0v1"/><path d="M5 13H3.5v4H7v-4M19 13h1.5v4H17v-4"/><path d="M17 17c-.7 2-2.3 3-5 3"/>',
      '<circle cx="12" cy="8" r="3"/><path d="M5 21a7 7 0 0 1 14 0"/>',
    ];
    document.querySelectorAll('.onloi-b2b-navigation').forEach((navigation) => navigation.classList.add('onloi-b2b-navigation--refined'));
    document.querySelectorAll('.onloi-b2b-navigation a').forEach((link, index) => {
      if (link.querySelector('.onloi-b2b-nav-icon')) return;
      const icon = document.createElement('span');
      icon.className = 'onloi-b2b-nav-icon';
      icon.setAttribute('aria-hidden', 'true');
      const svg = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
      svg.setAttribute('viewBox', '0 0 24 24');
      svg.setAttribute('focusable', 'false');
      svg.innerHTML = icons[index] || icons[0];
      icon.appendChild(svg);
      link.prepend(icon);
    });
  };

  const initMobileDrawer = () => {
    const portal = document.querySelector('.onloi-b2b-portal') || document.querySelector('body.onloi-b2b-page .onloi-b2b-document');
    const sidebar = portal?.querySelector('.onloi-b2b-sidebar, [data-id^="b2bside"]');
    const main = portal?.querySelector('.onloi-b2b-main, [data-id^="b2bmain"]');
    if (!portal || !sidebar || !main || portal.dataset.onloiMobileDrawer === '1') return;

    portal.dataset.onloiMobileDrawer = '1';
    sidebar.id = sidebar.id || 'onloi-b2b-mobile-navigation';

    const toggle = document.createElement('button');
    toggle.type = 'button';
    toggle.className = 'onloi-b2b-menu-toggle';
    toggle.setAttribute('aria-controls', sidebar.id);
    toggle.setAttribute('aria-expanded', 'false');
    toggle.setAttribute('aria-label', 'Menüyü aç');
    toggle.innerHTML = '<span class="onloi-b2b-menu-toggle-icon" aria-hidden="true"><i></i><i></i><i></i></span>';

    const backdrop = document.createElement('button');
    backdrop.type = 'button';
    backdrop.className = 'onloi-b2b-drawer-backdrop';
    backdrop.setAttribute('aria-label', 'Menüyü kapat');
    backdrop.setAttribute('tabindex', '-1');

    const toolbar = document.createElement('div');
    toolbar.className = 'onloi-b2b-mobile-toolbar';
    toolbar.appendChild(toggle);
    const topbar = main.querySelector('.onloi-b2b-portal-topbar');
    if (topbar) topbar.insertBefore(toolbar, topbar.firstChild);
    else main.insertBefore(toolbar, main.firstChild);

    const close = document.createElement('button');
    close.type = 'button';
    close.className = 'onloi-b2b-drawer-close';
    close.setAttribute('aria-label', 'Menüyü kapat');
    close.innerHTML = '<span aria-hidden="true">×</span>';
    sidebar.insertBefore(close, sidebar.firstChild);

    portal.appendChild(backdrop);

    const setOpen = (open) => {
      sidebar.classList.toggle('is-mobile-open', open);
      portal.classList.toggle('has-mobile-drawer-open', open);
      document.body.classList.toggle('has-onloi-b2b-mobile-drawer-open', open);
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
      toggle.setAttribute('aria-label', open ? 'Menüyü kapat' : 'Menüyü aç');
      toggle.classList.toggle('is-open', open);
    };

    toggle.addEventListener('click', () => setOpen(!sidebar.classList.contains('is-mobile-open')));
    close.addEventListener('click', () => setOpen(false));
    backdrop.addEventListener('click', () => setOpen(false));
    sidebar.querySelectorAll('a').forEach((link) => link.addEventListener('click', () => setOpen(false)));
    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape') setOpen(false);
    });
    window.addEventListener('resize', () => {
      if (window.matchMedia('(min-width: 781px)').matches) setOpen(false);
    });
  };

  const dockLogout = () => {
    // Keep logout inside the sidebar's flex flow so it follows the sidebar
    // layout consistently on every portal page.
    document.querySelectorAll('.onloi-b2b-logout-dock').forEach((dock) => {
      const logout = dock.querySelector('.onloi-b2b-logout');
      const sidebar = document.querySelector('.onloi-b2b-sidebar');
      if (logout && sidebar) sidebar.appendChild(logout);
      dock.remove();
    });
    // Elementor places the navigation shortcode inside its own widget. Move
    // the logout link out of that widget so its bottom position belongs to
    // the sidebar itself, not to the last menu item.
    const sidebar = document.querySelector('body.onloi-b2b-page .onloi-b2b-sidebar, .onloi-b2b-portal .onloi-b2b-sidebar, body.onloi-b2b-page [data-id^="b2bside"], .onloi-b2b-portal [data-id^="b2bside"]');
    if (sidebar) {
      document.querySelectorAll('.onloi-b2b-logout').forEach((logout) => {
        if (logout.parentElement !== sidebar) sidebar.appendChild(logout);
      });
    }
  };

  const lockDesktopSidebar = () => {
    const portal = document.querySelector('.onloi-b2b-portal') || document.querySelector('body.onloi-b2b-page .onloi-b2b-document');
    const app = portal?.querySelector('.onloi-b2b-app, [data-id^="b2bapp"]');
    const sidebars = document.querySelectorAll('body.onloi-b2b-page .onloi-b2b-sidebar, .onloi-b2b-portal .onloi-b2b-sidebar, body.onloi-b2b-page [data-id^="b2bside"], .onloi-b2b-portal [data-id^="b2bside"]');
    const mains = document.querySelectorAll('body.onloi-b2b-page .onloi-b2b-main, .onloi-b2b-portal .onloi-b2b-main, body.onloi-b2b-page [data-id^="b2bmain"], .onloi-b2b-portal [data-id^="b2bmain"]');
    if (!portal || !app || !sidebars.length) return;

    // Image loading fires the window `load` handler after the first paint.
    // Keep that late pass in the mobile branch as well; otherwise the
    // desktop sidebar lock can reintroduce a wide fixed main column after
    // the product images arrive.
    const isMobileViewport = window.matchMedia('(max-width: 780px)').matches
      || window.innerWidth <= 780
      || document.documentElement.clientWidth <= 780
      || Boolean(window.visualViewport && window.visualViewport.width <= 780);
    if (isMobileViewport) {
      ['position', 'inset', 'top', 'right', 'bottom', 'left', 'width', 'height', 'min-height', 'padding', 'padding-bottom', 'overflow', 'overflow-x', 'overflow-y'].forEach((property) => {
        portal.style.removeProperty(property);
        app.style.removeProperty(property);
        sidebars.forEach((sidebar) => sidebar.style.removeProperty(property));
        mains.forEach((main) => main.style.removeProperty(property));
      });
      [portal, app, ...sidebars, ...mains].forEach((element) => {
        element.style.setProperty('width', '100%', 'important');
        element.style.setProperty('max-width', '100vw', 'important');
        element.style.setProperty('min-width', '0', 'important');
        element.style.setProperty('box-sizing', 'border-box', 'important');
      });
      document.body.style.removeProperty('overflow');
      return;
    }

    const set = (element, property, value) => element.style.setProperty(property, value, 'important');
    ['position:fixed', 'inset:0', 'width:100%', 'height:100%', 'min-height:0', 'padding:0', 'overflow:hidden']
      .forEach((rule) => {
        const [property, value] = rule.split(':');
        set(portal, property, value);
      });
    ['position:relative', 'height:100%', 'min-height:0', 'overflow:hidden']
      .forEach((rule) => {
        const [property, value] = rule.split(':');
        set(app, property, value);
      });
    document.documentElement.style.removeProperty('height');
    document.body.style.removeProperty('height');
    document.body.style.setProperty('overflow', 'hidden', 'important');
    const sidebarWidth = `${Math.round(sidebars[0].getBoundingClientRect().width || 280)}px`;
    set(app, '--onloi-sidebar-width', sidebarWidth);

    sidebars.forEach((sidebar) => {
      ['position:fixed', 'top:0', 'bottom:0', 'left:0', `width:${sidebarWidth}`, 'height:100vh', 'height:100dvh', 'max-height:100dvh', 'min-height:0', 'padding-bottom:22px', 'overflow-x:hidden', 'overflow-y:auto']
        .forEach((rule) => {
          const [property, value] = rule.split(':');
          set(sidebar, property, value);
        });
      const logout = sidebar.querySelector('.onloi-b2b-logout');
      if (logout) {
        ['position:static', 'left:auto', 'right:auto', 'bottom:auto', 'width:auto', 'margin:auto 0 0', 'padding:18px 11px 0', 'z-index:auto']
          .forEach((rule) => {
            const [property, value] = rule.split(':');
            set(logout, property, value);
          });
      }
    });
    mains.forEach((main) => {
      ['position:fixed', 'top:0', 'right:0', 'bottom:0', `left:${sidebarWidth}`, 'height:auto', 'min-height:0', 'overflow-x:auto', 'overflow-y:auto']
        .forEach((rule) => {
          const [property, value] = rule.split(':');
          set(main, property, value);
        });
      set(main, 'width', `calc(100% - ${sidebarWidth})`);
    });
  };

  const observePortalLayout = () => {
    if (!document.body || document.body.dataset.onloiPortalObserver === '1') return;
    document.body.dataset.onloiPortalObserver = '1';
    const observer = new MutationObserver(() => {
      dockLogout();
      lockDesktopSidebar();
    });
    observer.observe(document.body, { childList: true, subtree: true });
  };

  const initProfilePasswordToggle = () => {
    document.querySelectorAll('[data-password-toggle]').forEach((toggle) => {
      if (toggle.dataset.initialized === '1') return;
      toggle.dataset.initialized = '1';
      const form = toggle.closest('.onloi-b2b-security-card')?.querySelector('[data-password-form]');
      if (!form) return;
      toggle.addEventListener('click', () => {
        const open = toggle.getAttribute('aria-expanded') === 'true';
        toggle.setAttribute('aria-expanded', open ? 'false' : 'true');
        form.hidden = open;
        if (!open) form.querySelector('input')?.focus();
      });
    });
  };

  const initProductDetailLinks = () => {
    const selector = [
      '.onloi-b2b-home-product a',
      'a.onloi-b2b-card-image',
      '.onloi-b2b-card-body h3 a',
      'a.onloi-b2b-card-detail',
      'a.onloi-b2b-request-thumb',
      '.onloi-b2b-product-card a[href*="b2b_product"]',
    ].join(',');
    document.querySelectorAll(selector).forEach((link) => {
      link.target = '_blank';
      link.rel = 'noopener';
    });
  };

  const boot = () => {
    initNavigationIcons();
    initMobileDrawer();
    dockLogout();
    lockDesktopSidebar();
    initProfilePasswordToggle();
    initProductDetailLinks();
    observePortalLayout();
    document.querySelectorAll('[data-onloi-product-catalog]').forEach((root) => root.hasAttribute('data-request-list') ? initRequestList(root) : initCatalog(root));
  };
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', boot); else boot();
  window.addEventListener('load', () => { dockLogout(); lockDesktopSidebar(); }, { once: true });
})();
