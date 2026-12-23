<script>
    /**
     * Renders page navigation for lists loaded from the internal API.
     *
     * The API paginates on the server but only returns the page numbers in
     * `meta.pagination`, so the row range is calculated here. The container is
     * emptied when there is only one page.
     *
     * @param {HTMLElement} container Element that holds the navigation.
     * @param {Object} meta The `meta.pagination` object of the API response.
     * @param {Function} onPageChange Called with the page number that was clicked.
     */
    window.renderApiPagination = function (container, meta, onPageChange) {
        const total = Number(meta?.total ?? 0);
        const totalPages = Number(meta?.total_pages ?? 0);
        const currentPage = Number(meta?.current_page ?? 1);
        const perPage = Number(meta?.per_page ?? 0);

        if (totalPages <= 1) {
            container.innerHTML = '';
            return;
        }

        const from = (currentPage - 1) * perPage + 1;
        const to = Math.min(currentPage * perPage, total);

        const baseClass = 'relative inline-flex items-center px-4 py-2 -ml-px text-sm font-medium border leading-5';
        const linkClass = `${baseClass} transition ease-in-out duration-150 bg-white dark:bg-gray-700 border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-600`;
        const disabledClass = `${baseClass} cursor-default bg-gray-100 dark:bg-gray-800 border-gray-300 dark:border-gray-700 text-gray-400 dark:text-gray-500`;
        const activeClass = `${baseClass} cursor-default text-white bg-gradient-to-r from-green-500 to-teal-500 border-transparent`;

        const button = (page, label) => `<button type="button" data-page="${page}" class="${linkClass}">${label}</button>`;
        const disabled = (label) => `<span aria-disabled="true" class="${disabledClass}">${label}</span>`;

        let pages = '';
        for (let page = 1; page <= totalPages; page++) {
            const distance = Math.abs(page - currentPage);

            if (distance === 0) {
                pages += `<span aria-current="page" class="${activeClass}">${page}</span>`;
            } else if (page === 1 || page === totalPages || distance === 1) {
                pages += button(page, page);
            } else if (distance === 2) {
                pages += disabled('...');
            }
        }

        container.innerHTML = `
            <nav role="navigation" aria-label="Navigasi halaman" class="flex flex-wrap items-center justify-between gap-4">
                <p class="text-sm text-gray-700 dark:text-gray-400 leading-5">
                    Menampilkan <span class="font-medium">${from}</span> sampai <span class="font-medium">${to}</span> dari <span class="font-medium">${total}</span> hasil
                </p>
                <div class="flex flex-wrap">
                    ${currentPage > 1 ? button(currentPage - 1, 'Sebelumnya') : disabled('Sebelumnya')}
                    ${pages}
                    ${currentPage < totalPages ? button(currentPage + 1, 'Berikutnya') : disabled('Berikutnya')}
                </div>
            </nav>`;

        container.querySelectorAll('button[data-page]').forEach((element) => {
            element.addEventListener('click', () => onPageChange(Number(element.dataset.page)));
        });
    };
</script>
