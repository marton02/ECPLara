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
})