$(function () {
    const input = $('input[name="daterange"]');

    input.daterangepicker({
        opens: "left",
        autoApply: true,
        autoUpdateInput: false,
        locale: {
            daysOfWeek: ["Do", "Lu", "Ma", "Mi", "Ju", "Vi", "Sa"],
            monthNames: [
                "Enero",
                "Febrero",
                "Marzo",
                "Abril",
                "Mayo",
                "Junio",
                "Julio",
                "Agosto",
                "Septiembre",
                "Octubre",
                "Noviembre",
                "Diciembre",
            ],
        },
    });

    input.on("apply.daterangepicker", function (ev, picker) {
        $(this).val(
            picker.startDate.format("YYYY-MM-DD") +
                " a " +
                picker.endDate.format("YYYY-MM-DD")
        );
    });

    input.on("cancel.daterangepicker", function (ev, picker) {
        $(this).val("");
    });
});
