 <div
    id="confirmModal"
    class="px-4 fixed inset-0 z-50 hidden items-center justify-center bg-black/60"
>
    <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6">
        <h2 class="text-lg font-semibold mb-4">
            Confirmar cambios
        </h2>
        <p class="text-sm text-gray-600 mb-6">
            ¿Estás seguro de que deseas guardar los cambios realizados?
        </p>
        <div class="flex justify-end gap-3">
            <button
                id="cancel-btn"
                type="button"
                class="px-4 py-2 text-sm rounded-lg border border-gray-300 hover:bg-gray-100"
            >
                Cancelar
            </button>
            <button
                id="confirm-btn"
                type="button"
                class="px-4 py-2 text-sm rounded-lg bg-teal-500 text-white hover:bg-teal-600"
            >
                Sí, guardar
            </button>
        </div>
    </div>
</div>