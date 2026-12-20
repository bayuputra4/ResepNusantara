const config = document.getElementById('recipe-api');
const loginForm = document.getElementById('login-form');
const apiManagement = document.getElementById('api-management');
const recipeForm = document.getElementById('recipe-form');
const recipeList = document.getElementById('recipe-list');
const apiStatus = document.getElementById('api-status');
const recipeCount = document.getElementById('recipe-count');
const searchForm = document.getElementById('search-form');
const searchInput = document.getElementById('search-input');
const menuToggle = document.getElementById('menu-toggle');
const navbar = document.getElementById('navbar');
const categoryButtons = document.querySelectorAll('.kategori-card');
let activeCategory = 'semua';

function applyRecipeFilters() {
    if (!recipeList) {
        return;
    }

    const cards = [...recipeList.querySelectorAll('.kartu-resep')];
    const keyword = searchInput ? searchInput.value.trim().toLocaleLowerCase('id') : '';
    let visibleCount = 0;

    cards.forEach((card) => {
        const matchesCategory = activeCategory === 'semua' || card.dataset.category === activeCategory;
        const matchesKeyword = keyword === '' || (card.dataset.search || '').includes(keyword);
        card.hidden = !matchesCategory || !matchesKeyword;

        if (!card.hidden) {
            visibleCount += 1;
        }
    });

    const noMatch = document.getElementById('no-recipe-match');

    if (noMatch) {
        noMatch.hidden = visibleCount !== 0 || cards.length === 0;
    }

    if (recipeCount) {
        recipeCount.textContent = `${visibleCount} resep`;
    }
}

if (config && loginForm && apiManagement && recipeForm && recipeList && apiStatus) {
    const apiUrl = config.dataset.apiUrl.replace(/\/$/, '');
    const loginUrl = config.dataset.loginUrl;
    const showUrlTemplate = config.dataset.showUrl;
    const imageInput = recipeForm.elements.namedItem('image');
    let token = null;
    let editingId = null;
    function setStatus(message, type = '') {
        apiStatus.textContent = message;
        apiStatus.className = `api-status ${type}`.trim();
    }

    async function readResponse(response) {
        const text = await response.text();
        let payload = {};

        if (text !== '') {
            try {
                payload = JSON.parse(text);
            } catch (error) {
                if (!(error instanceof SyntaxError)) {
                    throw error;
                }

                payload = { message: text };
            }
        }

        if (!response.ok) {
            const validationMessages = Object.values(payload.errors || {}).flat();
            throw new Error(validationMessages[0] || payload.message || `Request gagal (${response.status}).`);
        }

        return payload;
    }

    async function request(path = '', options = {}) {
        const headers = { Accept: 'application/json', Authorization: `Bearer ${token}` };
        const requestOptions = { method: options.method || 'GET', headers };

        if (options.body instanceof FormData) {
            requestOptions.body = options.body;
        } else if (options.body !== undefined) {
            headers['Content-Type'] = 'application/json';
            requestOptions.body = JSON.stringify(options.body);
        }

        const response = await fetch(`${apiUrl}${path}`, requestOptions);

        return readResponse(response);
    }

    function makeElement(tag, className, text) {
        const element = document.createElement(tag);
        element.className = className;
        element.textContent = text;

        return element;
    }

    function normalizedCategory(category) {
        return String(category || '').trim().toLocaleLowerCase('id').replace(/[\s_]+/g, '-');
    }

    function displayCategory(category) {
        return String(category || '')
            .replace(/-/g, ' ')
            .replace(/(^|\s)\S/g, (letter) => letter.toLocaleUpperCase('id'));
    }

    function createRecipeCard(recipe) {
        const article = document.createElement('article');
        const category = normalizedCategory(recipe.kategori);
        const searchText = [
            recipe.judul,
            recipe.deskripsi,
            recipe.bahan,
            recipe.kategori,
        ].filter(Boolean).join(' ').toLocaleLowerCase('id');

        article.className = 'kartu-resep';
        article.dataset.recipeId = recipe.id;
        article.dataset.category = category;
        article.dataset.search = searchText;

        if (recipe.image_url) {
            const imageWrap = makeElement('div', 'kartu-gambar', '');
            const image = document.createElement('img');
            image.src = recipe.image_url;
            image.alt = `Foto ${recipe.judul}`;
            image.width = 640;
            image.height = 360;
            image.loading = 'lazy';
            image.decoding = 'async';
            imageWrap.append(image);
            imageWrap.append(makeElement('span', 'badge-kategori', displayCategory(recipe.kategori)));
            article.append(imageWrap);
        } else {
            article.append(makeElement('div', 'kartu-emoji', `🍲 ${recipe.judul}`));
        }

        const content = makeElement('div', 'kartu-body', '');
        content.append(makeElement('h3', '', recipe.judul));
        content.append(makeElement('p', 'kartu-bahan', recipe.deskripsi || recipe.bahan || 'Resep rumahan Nusantara.'));

        const metadata = makeElement('div', 'recipe-meta', '');

        if (recipe.estimasi) {
            metadata.append(makeElement('span', '', `⏱ ${recipe.estimasi}`));
        }

        if (recipe.tingkat) {
            metadata.append(makeElement('span', '', `◈ ${recipe.tingkat}`));
        }

        if (recipe.porsi) {
            metadata.append(makeElement('span', '', `🍽 ${recipe.porsi}`));
        }

        content.append(metadata);

        const detailLink = makeElement('a', 'btn-detail', 'Lihat resep →');
        detailLink.href = showUrlTemplate.replace('__slug__', encodeURIComponent(recipe.slug));
        content.append(detailLink);

        const actions = makeElement('div', 'recipe-api-actions', '');
        const editButton = makeElement('button', '', 'Edit');
        editButton.type = 'button';
        editButton.addEventListener('click', () => editRecipe(recipe));
        actions.append(editButton);

        const deleteButton = makeElement('button', 'danger', 'Hapus');
        deleteButton.type = 'button';
        deleteButton.addEventListener('click', () => deleteRecipe(recipe.id, recipe.judul));
        actions.append(deleteButton);
        content.append(actions);
        article.append(content);

        return article;
    }

    function renderRecipes(reseps) {
        recipeList.replaceChildren();

        if (reseps.length === 0) {
            recipeList.append(makeElement('p', 'no-result', 'Belum ada resep di database. Tambahkan resep melalui pengelolaan resep.'));
        } else {
            reseps.forEach((resep) => recipeList.append(createRecipeCard(resep)));
            recipeList.append(makeElement('p', 'no-result', 'Resep tidak ditemukan. Coba kata kunci atau kategori lain.'));
            recipeList.lastElementChild.id = 'no-recipe-match';
            recipeList.lastElementChild.hidden = true;
        }

        applyRecipeFilters();
    }

    async function loadRecipes() {
        const response = await request();
        const reseps = response.data || [];
        renderRecipes(reseps);
        setStatus(`${reseps.length} resep dimuat dari API.`, 'success');
    }

    function resetRecipeForm() {
        recipeForm.reset();
        editingId = null;
        imageInput.required = true;
        document.getElementById('recipe-form-title').textContent = 'Tambah resep';
        recipeForm.hidden = true;
    }

    function editRecipe(recipe) {
        editingId = recipe.id;
        recipeForm.elements.namedItem('judul').value = recipe.judul;
        recipeForm.elements.namedItem('kategori').value = recipe.kategori;
        recipeForm.elements.namedItem('deskripsi').value = recipe.deskripsi || '';
        recipeForm.elements.namedItem('estimasi').value = recipe.estimasi || '';
        recipeForm.elements.namedItem('tingkat').value = recipe.tingkat || '';
        recipeForm.elements.namedItem('porsi').value = recipe.porsi || '';
        recipeForm.elements.namedItem('bahan').value = recipe.bahan;
        recipeForm.elements.namedItem('langkah').value = recipe.langkah;
        imageInput.required = false;
        document.getElementById('recipe-form-title').textContent = `Edit resep: ${recipe.judul}`;
        recipeForm.hidden = false;
        recipeForm.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    async function deleteRecipe(id, title) {
        if (!window.confirm(`Hapus resep "${title}"?`)) {
            return;
        }

        try {
            await request(`/${id}`, { method: 'DELETE' });
            await loadRecipes();
        } catch (error) {
            setStatus(error.message, 'error');
        }
    }

    loginForm.addEventListener('submit', async (event) => {
        event.preventDefault();
        const formData = new FormData(loginForm);

        try {
            const response = await readResponse(await fetch(loginUrl, {
                method: 'POST',
                headers: { Accept: 'application/json', 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    email: formData.get('email'),
                    password: formData.get('password'),
                }),
            }));

            token = response.access_token;
            loginForm.hidden = true;
            apiManagement.hidden = false;
            await loadRecipes();
        } catch (error) {
            setStatus(error.message, 'error');
        }
    });

    document.getElementById('new-recipe').addEventListener('click', () => {
        resetRecipeForm();
        imageInput.required = true;
        recipeForm.hidden = false;
        recipeForm.scrollIntoView({ behavior: 'smooth', block: 'center' });
    });

    document.getElementById('refresh-recipes').addEventListener('click', async () => {
        try {
            await loadRecipes();
        } catch (error) {
            setStatus(error.message, 'error');
        }
    });

    document.getElementById('logout').addEventListener('click', () => {
        token = null;
        window.location.reload();
    });

    document.getElementById('cancel-edit').addEventListener('click', resetRecipeForm);

    recipeForm.addEventListener('submit', async (event) => {
        event.preventDefault();
        const formData = new FormData(recipeForm);
        let path = '';

        if (editingId !== null) {
            path = `/${editingId}`;
            formData.append('_method', 'PUT');
        }

        try {
            await request(path, { method: 'POST', body: formData });
            resetRecipeForm();
            await loadRecipes();
        } catch (error) {
            setStatus(error.message, 'error');
        }
    });
}

if (searchForm && searchInput) {
    searchForm.addEventListener('submit', (event) => {
        event.preventDefault();

        applyRecipeFilters();
    });

    searchInput.addEventListener('input', () => {
        applyRecipeFilters();
    });
}

if (categoryButtons.length > 0) {
    categoryButtons.forEach((button) => {
        button.addEventListener('click', () => {
            categoryButtons.forEach((categoryButton) => {
                categoryButton.classList.remove('active');
                categoryButton.setAttribute('aria-pressed', 'false');
            });

            button.classList.add('active');
            button.setAttribute('aria-pressed', 'true');

            activeCategory = button.dataset.kategori;
            applyRecipeFilters();
        });
    });
}

if (menuToggle && navbar) {
    menuToggle.addEventListener('click', () => {
        const isOpen = navbar.classList.toggle('active');
        menuToggle.setAttribute('aria-expanded', String(isOpen));
    });

    navbar.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => {
            navbar.classList.remove('active');
            menuToggle.setAttribute('aria-expanded', 'false');
        });
    });
}
