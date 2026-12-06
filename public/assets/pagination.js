(() => {
  const pageSize = 10;

  window.renderPaginated = (items, renderItem, target, controls, pageSizeOverride) => {
    const currentPageSize = pageSizeOverride || pageSize;
    let page = 1;
    const totalPages = Math.max(1, Math.ceil(items.length / currentPageSize));

    const render = () => {
      const start = (page - 1) * currentPageSize;
      target.innerHTML = items.slice(start, start + currentPageSize).map(renderItem).join('');
      if (!items.length) target.innerHTML = target.tagName === 'TBODY' ? '<tr><td colspan="20" class="empty-state">Belum ada data.</td></tr>' : '<p class="empty-state">Belum ada data.</p>';
      const maxVisiblePages = 10;
      const pageNumbers = [];
      if (totalPages <= maxVisiblePages) {
        for (let pageNumber = 1; pageNumber <= totalPages; pageNumber += 1) pageNumbers.push(pageNumber);
      } else {
        const edgeWindow = Math.ceil((maxVisiblePages - 1) / 2);
        if (page <= edgeWindow) {
          for (let pageNumber = 1; pageNumber < maxVisiblePages; pageNumber += 1) pageNumbers.push(pageNumber);
          pageNumbers.push('...', totalPages);
        } else if (page >= totalPages - edgeWindow) {
          pageNumbers.push(1, '...');
          for (let pageNumber = totalPages - maxVisiblePages + 2; pageNumber <= totalPages; pageNumber += 1) pageNumbers.push(pageNumber);
        } else {
          pageNumbers.push(1, '...');
          const innerPageCount = maxVisiblePages - 2;
          const firstInnerPage = page - Math.floor((innerPageCount - 1) / 2);
          for (let pageNumber = firstInnerPage; pageNumber < firstInnerPage + innerPageCount; pageNumber += 1) pageNumbers.push(pageNumber);
          pageNumbers.push('...', totalPages);
        }
      }
      const pageButtons = pageNumbers.map(pageNumber => pageNumber === '...'
        ? '<i class="pagination-ellipsis" aria-hidden="true">...</i>'
        : `<button type="button" data-page="${pageNumber}" class="${page === pageNumber ? 'active' : ''}" aria-label="Halaman ${pageNumber}" aria-current="${page === pageNumber ? 'page' : 'false'}">${pageNumber}</button>`).join('');
      controls.innerHTML = `<button class="pagination-arrow" type="button" data-page="prev" aria-label="Halaman sebelumnya" ${page === 1 ? 'disabled' : ''}>‹</button><div class="pagination-pages">${pageButtons}</div><button class="pagination-arrow" type="button" data-page="next" aria-label="Halaman berikutnya" ${page === totalPages ? 'disabled' : ''}>›</button>`;
      controls.querySelector('[data-page="prev"]').addEventListener('click', () => { page -= 1; render(); });
      controls.querySelector('[data-page="next"]').addEventListener('click', () => { page += 1; render(); });
      controls.querySelectorAll('.pagination-pages button').forEach(button => button.addEventListener('click', () => { page = Number(button.dataset.page); render(); }));
    };

    render();
  };
})();
