import './styles/shoppingListDetails.css';

document.addEventListener('DOMContentLoaded', () => {
    const openBtn = document.getElementById('openModal');
    const cancelBtn = document.getElementById('btn-cancel-item');
    const modal = document.getElementById('modalAddItem');

    function openModal(modal) {
        modal.style.display = 'flex';
    }

    function closeModal(modal) {
        modal.style.display = 'none';
    }

    if (openBtn && modal) {
        openBtn.addEventListener('click', () => {
            openModal(modal);
        });
    }

    if (modal) {
        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                closeModal(modal);
            }
        });

        if (cancelBtn) {
            cancelBtn.addEventListener('click', (e) => {
                closeModal(modal);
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

    // Gestion des filtres
    const filterType = document.getElementById('filter-type');
    const filterShop = document.getElementById('filter-shop');
    const items = document.querySelectorAll('#items-list .item-card');

    function applyFilters() {
        const selectedType = filterType.value;
        const selectedShop = filterShop.value;

        items.forEach(item => {
            const typeId = item.dataset.typeId;
            const shopIds = item.dataset.shopIds ? item.dataset.shopIds.split(',') : [];

            const matchType = selectedType === 'all' || typeId === selectedType;
            const matchShop = selectedShop === 'all' || shopIds.includes(selectedShop);

            item.style.display = (matchType && matchShop) ? 'block' : 'none';
        });
    }

    filterType.addEventListener('change', applyFilters);
    filterShop.addEventListener('change', applyFilters);

    // Gestion du partage de liste
    const shareBtn = document.querySelector("#share-btn");
    const shareModal = document.querySelector("#share-modal");

    shareBtn.addEventListener("click", () => {
        openModal(shareModal);
    });

    shareModal.addEventListener('click', (e) => {
        if (e.target === shareModal) {
            closeModal(shareModal);
        }
    });

    const usernameInput = document.querySelector("#username-input");
    const suggestionsBox = document.querySelector("#suggestions");

    // Création du spinner
    const spinnerWrapper = document.createElement("div");
    spinnerWrapper.classList.add("suggestion-loading");
    const spinner = document.createElement("div");
    spinner.classList.add("suggestion-spinner");
    spinnerWrapper.appendChild(spinner);

    let timeout = null;

    usernameInput.addEventListener("input", () => {
        clearTimeout(timeout);

        const query = usernameInput.value.trim();

        timeout = setTimeout(() => {
            suggestionsBox.innerHTML = "";
            suggestionsBox.appendChild(spinnerWrapper);
            suggestionsBox.style.display = 'block';

            fetch(`/user/search?q=${encodeURIComponent(query)}`)
                .then(res => res.json())
                .then(users => {
                    spinnerWrapper.remove();
                    suggestionsBox.innerHTML = "";

                    if (users.length === 0) {
                        suggestionsBox.style.display = 'none';
                        return;
                    }

                    users.forEach(user => {
                        const div = document.createElement("div");
                        div.classList.add("suggestion-item");
                        div.textContent = user.username ?? user.email;

                        div.addEventListener("click", () => {
                            usernameInput.value = user.username ?? user.email;
                            suggestionsBox.innerHTML = "";
                            suggestionsBox.style.display = 'none';
                        });

                        suggestionsBox.appendChild(div);
                    });
                });
        }, 300);
    });
});