<div
    id="confirmDeleteModal"
    class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 px-4"
>
    <div class="w-full max-w-md rounded-lg bg-white p-6 shadow-lg">
        <h2 class="mb-2 text-lg font-semibold text-gray-900">
            Eliminar registro
        </h2>

        <p class="mb-6 text-sm text-gray-600">
            ¿Estás seguro de que deseas eliminar este registro? Esta acción no se puede deshacer.
        </p>

        <div class="flex justify-end gap-3">
            <button
                id="cancel-delete-btn"
                type="button"
                class="rounded-lg border border-gray-300 px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"
            >
                Cancelar
            </button>

            <button
                id="confirm-delete-btn"
                type="button"
                class="rounded-lg bg-red-600 px-4 py-2 text-sm text-white hover:bg-red-700"
            >
                Sí, eliminar
            </button>
        </div>
    </div>
</div>
