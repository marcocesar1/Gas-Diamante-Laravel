 <div
    id="detailModal"
    class="px-4 fixed inset-0 z-50 hidden items-center justify-center bg-black/60"
>
    <div class="bg-white rounded-lg shadow-lg w-full p-6 overvlow-y-auto" style="max-height: 100vh; overflow-y: auto;">
        <div id="detail-loader" class="px-10 py-30">
            <div class="flex justify-center">
                <div class="loader"></div>
            </div>
        </div>
        <div id="detail-content" class="hidden">
            <h2 class="text-lg font-semibold mb-4 text-center">
                <span id="provider-name" class="uppercase"></span>
            </h2>

            <h4 class="mb-3 text-md font-semibold tracking-tight text-heading leading-8">
                Ingresos
            </h4>
            <div class="overflow-x-auto">
                <table class="min-w-[500px] w-full border border-gray-200 rounded-xl bg-white">
                    <thead>
                        <tr class="border-b border-gray-200">
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-400">Concepto</th>
                            <th class="px-4 py-3 text-right text-xs font-semibold uppercase text-gray-400 w-[150px]">Monto</th>
                            <th class="px-4 py-3 text-center text-xs font-semibold uppercase text-gray-400 w-[100px]">Fecha</th>
                        </tr>
                    </thead>
                    <tbody id="incomes-table-body"></tbody>
                    <tfoot id="incomes-table-footer" class="bg-gray-50 border-t border-gray-200">
                        <tr>
                            <td class="px-6 py-4 text-sm font-semibold text-gray-700">
                                Total
                            </td>
                            <td class="px-6 py-4 text-sm font-semibold text-gray-700 text-right">
                                <span id="incomes-total">$0.00</span>
                            </td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            
            <h4 class="mb-3 text-md font-semibold tracking-tight text-heading leading-8 mt-10">
                Gastos
            </h4>
            <div class="overflow-x-auto">
                <table class="min-w-[500px] w-full border border-gray-200 rounded-xl bg-white">
                    <thead>
                        <tr class="border-b border-gray-200">
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-gray-400">Concepto</th>
                            <th class="px-4 py-3 text-right text-xs font-semibold uppercase text-gray-400 w-[150px]">Monto</th>
                            <th class="px-4 py-3 text-center text-xs font-semibold uppercase text-gray-400 w-[100px]">Fecha</th>
                        </tr>
                    </thead>
                    <tbody id="expenses-table-body" class="bg-white">
                    </tbody>
                    <tfoot id="expenses-table-footer" class="bg-gray-50 border-t border-gray-200">
                        <tr>
                            <td class="px-6 py-4 text-sm font-semibold text-gray-700">
                                Total
                            </td>
                            <td class="px-6 py-4 text-sm font-semibold text-gray-700 text-right">
                                <span id="expenses-total">$0.00</span>
                            </td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div class="flex justify-end gap-3 mt-10">
                <button
                    id="close-modal-btn"
                    type="button"
                    class="px-4 py-2 text-sm rounded-lg border border-gray-300 hover:bg-gray-100"
                >
                    Cerrar
                </button>
            </div>
        </div>
    </div>
</div>