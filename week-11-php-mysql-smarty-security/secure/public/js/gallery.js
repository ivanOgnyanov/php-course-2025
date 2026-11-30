// jQuery код за list_pics2.php.
// В отделен файл, а не в <script> в шаблона: Content-Security-Policy (default-src 'self')
// забранява вградените скриптове, но позволява файлове от същия сайт.
$(function () {
    $("#selected-photo").hide();

    // клик върху снимка - показва я в голям размер
    $(".photo-thumb").draggable().on("click", function () {
        $("#photo-tiles").fadeOut();
        $("#selected-photo")
            .empty()
            .append($("<img>", { src: $(this).attr("src"), id: "selected-photo-img" }))
            .slideDown(1000);
    });

    // клик върху голямата снимка - „експлозия“ и парчета, които могат да се местят с мишката
    $("#selected-photo").on("click", function () {
        const photoSrc = $("#selected-photo-img").attr("src");

        $(this).effect("explode", 1000, function () {
            $("#photo-tiles").load("explode.php?src=" + encodeURIComponent(photoSrc), function () {
                $("#photo-tiles").fadeIn(2000);
                $(".photo-tile").draggable();
            });
        });
    });
});
