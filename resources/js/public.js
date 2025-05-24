/**
 * picmodal
 */

// Get the modal
var modal = document.getElementById("imgModal");

// Get the image and insert it inside the modal - use its "alt" text as a caption
var modalImg = document.getElementById("img01");
var captionText = document.getElementById("caption");
$('.imgCont img').click(function() {
    modal.style.display = "block";
    modalImg.src = this.src.replace(".jpg", "-full.jpg");
    if (!modalImg.src.includes("-full")) {
        modalImg.src = this.src.replace(".png", "-full.png");
    }
    modalImg.alt = this.alt + "-full";
});
try {
    // Get the <span> element that closes the modal
    var span = document.getElementsByClassName("close")[0];

    // When the user clicks on <span> (x), close the modal
    span.onclick = function() {
        modal.style.display = "none";
    }
} catch (error) {
    
}

$(document).ready(function() {
    $(".imgCont .img").each(function() {
        $(this).attr("style", "background-image: url('" + $(this).attr("data-src") + "')")
    })


    $('.imgCont .img').click(function() {
        modal.style.display = "block";
        modalImg.src = $(this).attr("data-src")
        modalImg.alt = this.alt + "-full";
    });

    $("figure.image > img").each(function() {
        $(this).addClass("img-fluid");
    });

    $("figure.image").each(function() {
        // Remove style attribute from the figure element
        var style = $(this).attr("style");
        $(this).removeAttr("style");

        // Apply the same style to the child img element
        $(this).find("img").attr("style", style);

        if ($(this).hasClass("image-style-align-center")) {
            $(this).addClass("text-center");
            $(this).children("img").addClass("mx-auto");
            $(this).removeClass("image-style-align-center");
        } else if ($(this).hasClass("image-style-align-left")) {
            $(this).addClass("text-start");
            $(this).children("img").addClass("me-auto");
            $(this).removeClass("image-style-align-left");
        } else if ($(this).hasClass("image-style-align-right")) {
            $(this).addClass("text-end");
            $(this).children("img").addClass("ms-auto");
            $(this).removeClass("image-style-align-right");
        }
    });
})