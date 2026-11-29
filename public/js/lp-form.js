(function () {
    const form = document.getElementById('design_fm');
    const design = document.getElementById('design_fmDesignKbn');
    const category = document.getElementById('meishi_kbn');
    const panels = form.querySelectorAll('[data-design-panel]');
    const templates = form.querySelectorAll('[data-template-group]');
    const selectedTemplate = document.getElementById('selected-template');
    const imageDialog = document.getElementById('lp-image-dialog');
    const enlargedImage = imageDialog.querySelector('img');

    Object.entries(window.lpOldInput || {}).forEach(function ([model, values]) {
        if (!values || typeof values !== 'object') return;
        Object.entries(values).forEach(function ([name, value]) {
            form.querySelectorAll('[name="data[' + model + '][' + name + ']"]').forEach(function (input) {
                if (input.type === 'checkbox' || input.type === 'radio') {
                    input.checked = String(input.value) === String(value);
                } else if (input.type !== 'file' && input.type !== 'hidden') {
                    input.value = value == null ? '' : value;
                }
            });
        });
    });

    function updateTemplates() {
        templates.forEach(function (template) {
            const visible = template.dataset.templateGroup === category.value;
            template.hidden = !visible;
            template.querySelector('input').disabled = design.value !== '1' || !visible;
        });
        const selected = form.querySelector('[name="data[Meishi][design_template_id]"]:checked');
        selectedTemplate.textContent = selected ? selected.value : '';
    }

    function updateDesign() {
        form.querySelector('[data-design-empty]').hidden = design.value !== '';
        panels.forEach(function (panel) {
            const visible = panel.dataset.designPanel.split(',').includes(design.value);
            panel.hidden = !visible;
            panel.querySelectorAll('input, select, textarea').forEach(function (input) {
                input.disabled = !visible;
            });
        });
        updateTemplates();
    }

    design.addEventListener('change', updateDesign);
    category.addEventListener('change', updateTemplates);
    form.querySelectorAll('.lp-enlarge').forEach(function (link) {
        link.addEventListener('click', function (event) {
            if (typeof imageDialog.showModal !== 'function') return;
            event.preventDefault();
            enlargedImage.src = link.href;
            enlargedImage.alt = link.dataset.templateCode + ' の拡大画像';
            imageDialog.showModal();
        });
    });
    imageDialog.querySelector('.lp-image-close').addEventListener('click', function () {
        imageDialog.close();
    });
    imageDialog.addEventListener('click', function (event) {
        if (event.target === imageDialog) imageDialog.close();
    });
    templates.forEach(function (template) {
        template.querySelector('button').addEventListener('click', function () {
            template.querySelector('input').checked = true;
            updateTemplates();
        });
    });
    updateDesign();
})();