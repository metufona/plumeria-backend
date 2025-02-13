document.addEventListener('DOMContentLoaded', function() {
    addListenersToFilterInputs();
    addListenersToFilterResetButtons();
    addListenerToModalFilterInputs();
    //addListenersToShowMoreButton();
});

function addListenersToFilterInputs() {
    document.querySelectorAll('.js-filter-input').forEach(function (input) {
        input.addEventListener('change', function () {
            if (this.type === 'checkbox') {
                processCheckboxChanges(this);
            } else if (['price_from', 'price_to'].includes(this.name)) {
                processPriceChanges(this);
            }
        })
    });
}

function addListenersToFilterResetButtons() {
    document.querySelectorAll('[data-filter-reset]').forEach(function (button) {
        button.addEventListener('click', function () {
            const isResetAll = ('filterResetAll' in this.dataset);

            let currentUri = new URL(window.location.href);
            if ('filterPriceReset' in this.dataset) {
                currentUri.searchParams.delete('price_from');
                currentUri.searchParams.delete('price_to');
            }
            else if (isResetAll) {
                if (currentUri.search) {
                    let newHref = currentUri.href;
                    newHref = newHref.replace(currentUri.search, '');
                    currentUri.href = newHref;
                }
            }
            else {
                currentUri.searchParams.delete(this.dataset.propertyCode);
            }

            currentUri.searchParams.delete('page');

            history.pushState({}, '', currentUri.href);
            updateCatalogWrapper();

            if (isResetAll) {
                updateModalFiltersObjectsCount();
            }
        });
    });
}

function addListenerToModalFilterInputs() {
    document.querySelectorAll('.js-modal-filter-input').forEach(function (input) {
        input.addEventListener('change', function () {
            const form = document.querySelector('#modal-filter form');
            const categoryID = form.dataset.categoryId;
            const lang = form.dataset.lang;
            const formData = new FormData(form);
            const query = new URLSearchParams(formData).toString();
            oc.ajax(
                'CatalogFiltration::onModalInputChanges',
                {
                    data: { categoryID: categoryID, lang: lang, query: query },
                    success: function (data) {
                        document.querySelector('.modal-filter__count').textContent = data.countText;
                    }
                }
            );
        });
    });
}

function addListenersToShowMoreButton() {
    document.querySelector('.js-show-more-btn').addEventListener('click', function () {
        const nextPage = parseInt(this.dataset.nextPage);
        let currentUri = new URL(window.location.href);
        currentUri.searchParams.set('page', nextPage.toString());
        history.pushState({}, '', currentUri.href);
    });
}

function processCheckboxChanges(checkbox) {
    let currentUri = new URL(window.location.href);
    let paramValue = currentUri.searchParams.get(checkbox.name);
    const paramExists = (paramValue !== null);

    if (paramExists) {
        let paramValues = paramValue.split('-or-');

        if (checkbox.checked) {
            if (!paramValues.includes(checkbox.value)) {
                paramValues.push(checkbox.value);
                currentUri.searchParams.set(checkbox.name, paramValues.join('-or-'));
            }
        } else {
            if (paramValues.includes(checkbox.value)) {
                paramValues = removeValueFromList(paramValues, checkbox.value);
                if (paramValues.length === 0) {
                    currentUri.searchParams.delete(checkbox.name);
                } else {
                    currentUri.searchParams.set(checkbox.name, paramValues.join('-or-'));
                }
            }
        }
    } else {
        if (checkbox.checked) {
            currentUri.searchParams.set(checkbox.name, checkbox.value);
        }
    }

    currentUri.searchParams.delete('page');

    history.pushState({}, '', currentUri.href);
    updateCatalogWrapper();
}

function processPriceChanges(input) {
    let currentUri = new URL(window.location.href);
    currentUri.searchParams.set(input.name, input.value);
    currentUri.searchParams.delete('page');
    history.pushState({}, '', currentUri.href);
    updateCatalogWrapper();
}

function removeValueFromList(list, value) {
    const index = list.indexOf(value);

    if (index > -1) {
        list.splice(index, 1);
    }

    return list;
}

function updateCatalogWrapper(uri) {
    oc.ajax('CatalogFiltration::onInputChanges');
}

function updateModalFiltersObjectsCount() {
    const currentCountText = document.querySelector('.js-catalog-items-count').textContent;
    document.querySelector('.modal-filter__count').textContent = currentCountText;
}
