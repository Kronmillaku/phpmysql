
document.addEventListener("click", function(event) {

    const button = event.target.closest("[data-confirm]");

    if (button) {

        const answer = confirm(button.dataset.confirm);

        if (!answer) {
            event.preventDefault();
        }

    }

});
