document.addEventListener('DOMContentLoaded', function() {
    // Loader example
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function() {
            let loader = document.createElement('div');
            loader.className = 'loader my-3';
            form.appendChild(loader);
        });
    });
    // Smooth transitions
    document.body.style.opacity = 0;
    setTimeout(() => { document.body.style.opacity = 1; }, 100);
});
