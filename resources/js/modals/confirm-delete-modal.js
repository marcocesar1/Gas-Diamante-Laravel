(() => {
    const deleteBtnEle = document.querySelectorAll(".delete-btn");
    const modalEle = document.getElementById("confirmDeleteModal");

    const cancelBtnEle = document.getElementById("cancel-delete-btn");
    const confirmBtnEle = document.getElementById("confirm-delete-btn");

    let itemId = null;
    let formEle = null;

    if (cancelBtnEle) {
        cancelBtnEle.addEventListener("click", () => {
            closeConfirmModal();
        });
    }

    if (confirmBtnEle) {
        confirmBtnEle.addEventListener("click", () => {
            submitForm();
        });
    }

    deleteBtnEle.forEach((btnEle) => {
        btnEle.addEventListener("click", (e) => {
            const button = e.target.closest(".delete-btn");
            itemId = button.dataset.id;

            formEle = document.getElementById(`delete-form-${itemId}`);

            openConfirmModal();
        });
    });

    function openConfirmModal() {
        modalEle.classList.remove("hidden");
        modalEle.classList.add("flex");
    }

    function closeConfirmModal() {
        modalEle.classList.add("hidden");
        modalEle.classList.remove("flex");
    }

    function submitForm() {
        if (formEle) {
            formEle.requestSubmit();
        }
        closeConfirmModal();
    }
})();
