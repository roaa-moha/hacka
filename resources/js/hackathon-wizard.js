const form = document.getElementById('hackathon-wizard');

if (form) {
    const titles = [
        'المعلومات الأساسية', 'مسارات الهاكاثون', 'المراحل والجدول الزمني',
        'الجوائز', 'شروط المشاركة', 'إعداد استمارة التسجيل',
    ];
    const descriptions = [
        'أدخلي المعلومات الرئيسية للهاكاثون.',
        'أضيفي مسارات يمكن للفرق اختيار أحدها.',
        'حددي مواعيد المراحل الست.',
        'حددي المراكز والجوائز المخصصة لها.',
        'حددي من يمكنه المشاركة وعدد أعضاء الفريق.',
        'الحقول الثابتة والأسئلة الإضافية للمشاركين.',
    ];
    let step = 0;
    const panels = [...form.querySelectorAll('[data-panel-step]')];
    const nav = [...document.querySelectorAll('[data-go-step]')];
    const previous = document.getElementById('wizard-prev');
    const next = document.getElementById('wizard-next');
    const publish = document.getElementById('wizard-publish');

    function text(id, value) {
        const el = document.getElementById(id);
        if (el) el.textContent = value;
    }

    function updateSummary() {
        text('summary-name', form.elements.namedItem('name')?.value || 'لم يتم تحديد الاسم');
        text('summary-type', form.elements.namedItem('type')?.value || 'لم يتم تحديد النوع');
        text('summary-tracks', document.querySelectorAll('#tracks-list .repeat-card').length);
        text('summary-prizes', document.querySelectorAll('#prizes-list .repeat-card').length);
        const start = form.elements.namedItem('start_date')?.value;
        const end = form.elements.namedItem('end_date')?.value;
        let duration = 'تُحسب تلقائيًا';
        if (start && end) {
            const days = Math.round((Date.parse(end) - Date.parse(start)) / 86400000) + 1;
            duration = days > 0 ? `${days} يوم` : 'راجعي تاريخ النهاية';
        }
        text('wizard-duration', duration);
        text('summary-duration', duration);
    }

    function move(index) {
        step = Math.max(0, Math.min(5, index));
        panels.forEach((panel, i) => { panel.hidden = i !== step; });
        nav.forEach((button, i) => {
            button.classList.toggle('border-primary', i === step);
            button.classList.toggle('bg-primary/10', i === step);
            button.classList.toggle('text-primary', i === step);
        });
        document.getElementById('wizard-progress').style.width = `${(step + 1) / 6 * 100}%`;
        text('wizard-progress-label', `${step + 1} من 6`);
        text('wizard-title', titles[step]);
        text('wizard-subtitle', descriptions[step]);
        text('summary-step', `${step + 1} / 6`);
        previous.disabled = step === 0;
        previous.classList.toggle('opacity-40', step === 0);
        next.style.display = step === 5 ? 'none' : '';
        if (publish) publish.style.display = step !== 5 ? 'none' : '';
        updateSummary();
    }

    nav.forEach(button => button.addEventListener('click', () => move(Number(button.dataset.goStep))));
    previous.addEventListener('click', () => move(step - 1));
    next.addEventListener('click', () => move(step + 1));

    document.querySelectorAll('[data-add-row]').forEach(button => {
        button.addEventListener('click', () => {
            const type = button.dataset.addRow;
            const list = document.getElementById(`${type}-list`);
            const template = document.getElementById(`${type}-template`);
            const index = Number(list.dataset.nextIndex || 0);
            list.dataset.nextIndex = String(index + 1);
            const content = template.innerHTML.replaceAll('__INDEX__', String(index));
            list.insertAdjacentHTML('beforeend', content);
            updateSummary();
        });
    });

    form.addEventListener('click', event => {
        const button = event.target.closest('[data-remove-row]');
        if (button) {
            button.closest('.repeat-card')?.remove();
            updateSummary();
        }
        const save = event.target.closest('[data-save-intent]');
        if (save) document.getElementById('hackathon-intent').value = save.dataset.saveIntent;
    });
    form.addEventListener('input', updateSummary);
    form.addEventListener('change', updateSummary);
    move(0);
}
