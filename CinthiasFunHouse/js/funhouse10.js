// jQuery enhancements used by the website.
$(document).ready(function() {
    // Change navigation link color while the mouse is hovering over it.
    $(".nav-links a").hover(
        function() {
            $(this).css("color", "#ffe66d");
        },
        function() {
            $(this).css("color", "white");
        }
    );

    // Add a brief pressed effect to the buttons.
    $(".button").on("click", function() {
        $(this).css("transform", "scale(0.96)");
        // setTimeout restores the button after 150 milliseconds.
        setTimeout(() => {
            $(this).css("transform", "scale(1)");
        }, 150);
    });
});
