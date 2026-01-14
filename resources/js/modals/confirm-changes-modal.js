(() => {
    const formEle = document.getElementById("data-form");
    const modalEle = document.getElementById("confirmModal");

    const saveBtnEle = document.getElementById("save-btn");
    const cancelBtnEle = document.getElementById("cancel-btn");
    const confirmBtnEle = document.getElementById("confirm-btn");

    if (formEle) {
        formEle.addEventListener("keydown", (e) => {
            if (e.key === "Enter") {
                e.preventDefault();
                openConfirmModal();
            }
        });
    }

    if (saveBtnEle) {
        saveBtnEle.addEventListener("click", () => {
            openConfirmModal();
        });
    }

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

    function openConfirmModal() {
        modalEle.classList.remove("hidden");
        modalEle.classList.add("flex");
    }

    function closeConfirmModal() {
        modalEle.classList.add("hidden");
        modalEle.classList.remove("flex");
    }

    function submitForm() {
        formEle.requestSubmit();
        closeConfirmModal();
    }
})();
