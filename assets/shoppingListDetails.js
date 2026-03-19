import './styles/shoppingListDetails.css';

document.addEventListener('DOMContentLoaded', () => {
    const openBtn = document.getElementById('openModal');
    const cancelBtn = document.getElementById('btn-cancel-item');
    const modal = document.getElementById('modalAddItem');

    function openModal() {
        modal.style.display = 'flex';
    }

    function closeModal() {
        modal.style.display = 'none';
    }

    if (openBtn && modal) {
        openBtn.addEventListener('click', () => {
            openModal();
        });
    }

    if (modal) {
        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                closeModal();
            }
        });

        if (cancelBtn) {
            cancelBtn.addEventListener('click', (e) => {
                closeModal();
            });
        }
    }

    // Gestion des quantités

    const input = document.getElementById('quantity');
    const btnMinus = document.getElementById('qty-minus');
    const btnPlus = document.getElementById('qty-plus');

    btnMinus.addEventListener('click', () => {
        let value = parseInt(input.value) || 1;
        if (value > 1) {
            input.value = value - 1;
        }
    });

    btnPlus.addEventListener('click', () => {
        let value = parseInt(input.value) || 1;
        input.value = value + 1;
    });
});