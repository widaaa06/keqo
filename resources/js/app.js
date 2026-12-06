const MAX_SPREADSHEET_ROWS = 500;
const MAX_SPREADSHEET_COLUMNS = 40;

document.querySelectorAll('[data-office-preview]').forEach((preview) => {
    renderOfficePreview(preview);
});

async function renderOfficePreview(preview) {
    const status = preview.querySelector('[data-preview-status]');
    const documentContainer = preview.querySelector('[data-preview-document]');
    const format = preview.dataset.format;

    try {
        const response = await fetch(preview.dataset.fileUrl, {
            credentials: 'same-origin',
            headers: { Accept: 'application/octet-stream' },
        });

        if (!response.ok) {
            throw new Error(`Berkas gagal dimuat (HTTP ${response.status}).`);
        }

        const fileBytes = await response.arrayBuffer();

        if (format === 'docx') {
            const { renderAsync } = await import('docx-preview');

            await renderAsync(fileBytes, documentContainer);
        } else if (['xls', 'xlsx', 'csv'].includes(format)) {
            const spreadsheet = await import('@e965/xlsx');

            renderSpreadsheet(spreadsheet, fileBytes, documentContainer);
        } else if (format === 'pptx') {
            await renderPresentation(fileBytes, preview);
        } else {
            throw new Error(`Format ${format} belum didukung untuk preview.`);
        }

        status.textContent = 'Preview siap.';
    } catch (error) {
        status.setAttribute('role', 'alert');
        status.textContent = error instanceof Error
            ? `Preview gagal: ${error.message}`
            : 'Preview gagal. Silakan unduh berkas aslinya.';
        console.error('Office template preview failed.', error);
    }
}

function renderSpreadsheet(spreadsheet, fileBytes, documentContainer) {
    const workbook = spreadsheet.read(fileBytes, { type: 'array', cellDates: true });

    if (workbook.SheetNames.length === 0) {
        throw new Error('Berkas tidak memiliki lembar kerja.');
    }

    workbook.SheetNames.forEach((sheetName) => {
        const worksheet = workbook.Sheets[sheetName];
        const heading = document.createElement('h3');
        heading.textContent = sheetName;
        documentContainer.append(heading);

        if (!worksheet['!ref']) {
            const emptyMessage = document.createElement('p');
            emptyMessage.textContent = 'Lembar kerja ini kosong.';
            documentContainer.append(emptyMessage);

            return;
        }

        const originalRange = spreadsheet.utils.decode_range(worksheet['!ref']);
        const rows = spreadsheet.utils.sheet_to_json(worksheet, {
            header: 1,
            raw: false,
            defval: '',
            range: {
                s: {
                    r: originalRange.s.r,
                    c: originalRange.s.c,
                },
                e: {
                    r: Math.min(originalRange.e.r, originalRange.s.r + MAX_SPREADSHEET_ROWS - 1),
                    c: Math.min(originalRange.e.c, originalRange.s.c + MAX_SPREADSHEET_COLUMNS - 1),
                },
            },
        });
        const table = document.createElement('table');
        table.className = 'office-sheet';
        const body = document.createElement('tbody');

        rows.forEach((row) => {
            const tableRow = document.createElement('tr');

            row.forEach((value) => {
                const cell = document.createElement('td');
                cell.textContent = value === null || value === undefined ? '' : String(value);
                tableRow.append(cell);
            });

            body.append(tableRow);
        });

        table.append(body);
        documentContainer.append(table);

        if (originalRange.e.r - originalRange.s.r + 1 > MAX_SPREADSHEET_ROWS
            || originalRange.e.c - originalRange.s.c + 1 > MAX_SPREADSHEET_COLUMNS) {
            const limitNotice = document.createElement('p');
            limitNotice.className = 'office-preview-note';
            limitNotice.textContent = `Preview dibatasi ke ${MAX_SPREADSHEET_ROWS} baris dan ${MAX_SPREADSHEET_COLUMNS} kolom per lembar. Unduh berkas asli untuk melihat seluruh isi.`;
            documentContainer.append(limitNotice);
        }
    });
}

async function renderPresentation(fileBytes, preview) {
    const [{ getSlides, loadPresentation }, { defaultMeasurer, renderSlideToSvg }] = await Promise.all([
        import('@office-kit/pptx'),
        import('@office-kit/pptx-preview'),
    ]);
    const presentation = await loadPresentation(fileBytes);
    const slides = getSlides(presentation);

    if (slides.length === 0) {
        throw new Error('Presentasi tidak memiliki slide.');
    }

    const slideContainer = preview.querySelector('[data-pptx-slide]');
    const slideControls = preview.querySelector('[data-pptx-controls]');
    const previousButton = preview.querySelector('[data-pptx-previous]');
    const nextButton = preview.querySelector('[data-pptx-next]');
    const slideCount = preview.querySelector('[data-pptx-count]');
    let activeSlide = 0;

    const displaySlide = () => {
        slideContainer.innerHTML = renderSlideToSvg(presentation, slides[activeSlide], {
            textLayout: 'svg',
            measureText: defaultMeasurer,
        });
        slideCount.textContent = `${activeSlide + 1} / ${slides.length}`;
        previousButton.disabled = activeSlide === 0;
        nextButton.disabled = activeSlide === slides.length - 1;
    };

    previousButton.addEventListener('click', () => {
        if (activeSlide > 0) {
            activeSlide -= 1;
            displaySlide();
        }
    });

    nextButton.addEventListener('click', () => {
        if (activeSlide < slides.length - 1) {
            activeSlide += 1;
            displaySlide();
        }
    });

    slideControls.hidden = false;
    displaySlide();
}
