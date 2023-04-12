export default function alertManager(headingText, contentText, bottomText, type) {
    document.querySelector('[data-alert="notice"]')?.remove();

    const alert = `
        <div 
            class="alert bg-${type} ff-text w-25 w-xl-50 w-sm-100 position-fixed bottom-0 end-0 mb-0 fade show" 
            data-alert="notice"
            role="alert"
        >
            <div class="d-flex">
                <h4 class="alert-heading d-inline-block ff-heading">${headingText}</h4>
                <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="alert" aria-label="Закрыть"></button>
            </div>
            <p>${contentText}</p>
            <hr>
            <p class="mb-0">${bottomText}</p>
        </div>
    `;

    document.body.insertAdjacentHTML('beforeend', alert);
}
