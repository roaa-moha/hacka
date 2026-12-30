document.addEventListener('DOMContentLoaded', () => {

    const selectAll = document.querySelector('#select-all-permissions');

    const groups = document.querySelectorAll('.permission-group');

    const permissions = document.querySelectorAll('.permission-checkbox');

    if (!selectAll) return;

    function updateCheckbox(checkbox, items) {

        const checked = [...items].filter(item => item.checked).length;

        checkbox.checked =
            items.length > 0 && checked === items.length;

        checkbox.indeterminate =
            checked > 0 && checked < items.length;
    }

    function updateAll() {

        groups.forEach(group => {

            const groupCheckbox = group.querySelector('.group-checkbox');

            const items = group.querySelectorAll('.permission-checkbox');

            updateCheckbox(groupCheckbox, items);

        });

        updateCheckbox(selectAll, permissions);
    }

    // Select all permissions
    selectAll.addEventListener('change', () => {

        permissions.forEach(permission => {

            permission.checked = selectAll.checked;

        });

        updateAll();

    });

    // Select permissions by group
    groups.forEach(group => {

        const groupCheckbox = group.querySelector('.group-checkbox');

        const items = group.querySelectorAll('.permission-checkbox');

        groupCheckbox.addEventListener('change', () => {

            items.forEach(item => {

                item.checked = groupCheckbox.checked;

            });

            updateAll();

        });

    });

    // Individual permission
    permissions.forEach(permission => {

        permission.addEventListener('change', updateAll);

    });

    updateAll();

});