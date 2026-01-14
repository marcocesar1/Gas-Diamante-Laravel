(() => {
    const modalEle = document.getElementById("detailModal");
    const closeModalBtnEle = document.getElementById("close-modal-btn");

    const daterangeEle = document.getElementById("daterange");

    const incomesTableBody = document.getElementById("incomes-table-body");
    const expensesTableBody = document.getElementById("expenses-table-body");

    const incomesTotalEle = document.getElementById("incomes-total");
    const expensesTotalEle = document.getElementById("expenses-total");

    const providerDetailBtnEle = document.querySelectorAll(
        ".provider-detail-btn"
    );

    const detailLoaderEle = document.getElementById("detail-loader");
    const detailContentEle = document.getElementById("detail-content");

    if (closeModalBtnEle) {
        closeModalBtnEle.addEventListener("click", () => {
            closeModal();
        });
    }

    providerDetailBtnEle.forEach((btnEle) => {
        btnEle.addEventListener("click", (e) => {
            const daterange = daterangeEle.value;

            const button = e.target.closest(".provider-detail-btn");
            const id = button.dataset.id;

            openModal();
            showLoader();

            fetch(`/providers/detail/${id}?daterange=${daterange}`)
                .then((response) => response.json())
                .then((data) => {
                    hideLoader();

                    const {
                        name,
                        incomes = [],
                        expenses = [],
                        incomes_sum_amount = 0,
                        expenses_sum_amount = 0,
                    } = data;

                    renderIncomes(incomes);
                    renderExpenses(expenses);

                    renderName(name);
                    renderTotals(incomes_sum_amount, expenses_sum_amount);
                });
        });
    });

    function renderIncomes(incomes) {
        incomesTableBody.innerHTML = "";

        if (incomes.length === 0) {
            incomesTableBody.innerHTML = `
                <tr>
                    <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                        No hay registros
                    </td>
                </tr>
            `;
            return;
        }

        incomes.forEach((income) => {
            incomesTableBody.innerHTML += `
                <tr class="hover:bg-gray-50 transition-colors border-b border-gray-200">
                    <td class="px-6 py-4 text-sm font-medium text-gray-700">
                        ${income.concept}
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500 whitespace-nowrap text-right">
                        ${formatAmount(income.amount)}
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500 whitespace-nowrap text-center">
                        ${income.date}
                    </td>
                </tr>
            `;
        });
    }

    function renderExpenses(expenses) {
        expensesTableBody.innerHTML = "";

        if (expenses.length === 0) {
            expensesTableBody.innerHTML = `
                <tr>
                    <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                        No hay registros
                    </td>
                </tr>
            `;
            return;
        }

        expenses.forEach((income) => {
            expensesTableBody.innerHTML += `
                <tr class="hover:bg-gray-50 transition-colors border-b border-gray-200">
                    <td class="px-6 py-4 text-sm font-medium text-gray-700">
                        ${income.concept}
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500 whitespace-nowrap text-right">
                        ${formatAmount(income.amount)}
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500 whitespace-nowrap text-center">
                        ${income.date}
                    </td>
                </tr>
            `;
        });
    }

    function renderTotals(incomesTotal, expensesTotal) {
        incomesTotalEle.textContent = formatAmount(incomesTotal);
        expensesTotalEle.textContent = formatAmount(expensesTotal);
    }

    function renderName(name) {
        const providerNameEle = document.getElementById("provider-name");
        providerNameEle.textContent = name;
    }

    function formatAmount(amount) {
        const formatter = new Intl.NumberFormat("es-MX", {
            style: "currency",
            currency: "MXN",
        });

        return formatter.format(amount);
    }

    function openModal() {
        modalEle.classList.remove("hidden");
        modalEle.classList.add("flex");
    }

    function closeModal() {
        modalEle.classList.add("hidden");
        modalEle.classList.remove("flex");
    }

    function showLoader() {
        detailLoaderEle.classList.remove("hidden");
        detailContentEle.classList.add("hidden");
    }

    function hideLoader() {
        detailLoaderEle.classList.add("hidden");
        detailContentEle.classList.remove("hidden");
    }
})();
