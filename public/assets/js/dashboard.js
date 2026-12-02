document.addEventListener('DOMContentLoaded', () => {
    const selectAll = document.getElementById('select-all');
    const rowCheckboxes = () => Array.from(document.querySelectorAll('.js-row-select'));
    const massDestroyBtn = document.getElementById('js-mass-destroy');

    const updateMassButtonState = () => {
        if (!massDestroyBtn) return;
        const selectedCount = rowCheckboxes().filter((cb) => cb.checked).length;
        massDestroyBtn.classList.toggle('d-none', selectedCount === 0);
        const countBadge = massDestroyBtn.querySelector('.js-selected-count');
        if (countBadge) {
            countBadge.textContent = String(selectedCount);
        }
    };

    if (selectAll) {
        selectAll.addEventListener('change', () => {
            rowCheckboxes().forEach((cb) => {
                cb.checked = selectAll.checked;
            });
            updateMassButtonState();
        });
    }

    document.addEventListener('change', (event) => {
        if (!event.target.classList.contains('js-row-select')) {
            return;
        }
        const boxes = rowCheckboxes();
        if (selectAll) {
            selectAll.checked = boxes.length > 0 && boxes.every((cb) => cb.checked);
        }
        updateMassButtonState();
    });

    if (massDestroyBtn) {
        massDestroyBtn.addEventListener('click', async () => {
            const ids = rowCheckboxes()
                .filter((cb) => cb.checked)
                .map((cb) => Number(cb.value));

            if (ids.length === 0) {
                return;
            }

            const confirmMessage = massDestroyBtn.dataset.confirm || 'Are you sure you want to delete the selected items?';
            if (!window.confirm(confirmMessage)) {
                return;
            }

            const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            massDestroyBtn.disabled = true;

            try {
                const response = await fetch(massDestroyBtn.dataset.url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': token,
                    },
                    body: JSON.stringify({ ids }),
                });

                if (response.ok) {
                    window.location.reload();
                } else {
                    window.alert('Could not complete the bulk delete request.');
                    massDestroyBtn.disabled = false;
                }
            } catch {
                window.alert('Network error occurred while deleting.');
                massDestroyBtn.disabled = false;
            }
        });
    }
});
