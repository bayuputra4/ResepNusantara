const config = document.getElementById('recipe-api');
const loginForm = document.getElementById('login-form');
const apiManagement = document.getElementById('api-management');
const recipeForm = document.getElementById('recipe-form');
const recipeList = document.getElementById('recipe-list');
const apiStatus = document.getElementById('api-status');
const recipeCount = document.getElementById('recipe-count');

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

    function createRecipeCard(recipe) {
        const article = document.createElement('article');
        article.className = 'recipe-card';
        article.dataset.recipeId = recipe.id;

        if (recipe.image_url) {
            const image = document.createElement('img');
            image.src = recipe.image_url;
            image.alt = `Foto ${recipe.judul}`;
            image.width = 640;
            image.height = 360;
            image.loading = 'lazy';
            image.decoding = 'async';
            article.append(image);
        } else {
            article.append(makeElement('div', 'recipe-image-placeholder', `Foto ${recipe.judul} belum tersedia`));
        }

        const content = makeElement('div', 'recipe-card-content', '');
        content.append(makeElement('p', 'recipe-category', recipe.kategori));

        const heading = document.createElement('h3');
        const detailLink = makeElement('a', 'recipe-card-title', recipe.judul);
        detailLink.href = showUrlTemplate.replace('__slug__', encodeURIComponent(recipe.slug));
        heading.append(detailLink);
        content.append(heading);
        content.append(makeElement('p', '', recipe.bahan));

        const actions = makeElement('div', 'recipe-actions', '');
        const showLink = makeElement('a', 'button', 'Lihat resep');
        showLink.href = detailLink.href;
        actions.append(showLink);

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
            recipeList.append(makeElement('p', 'panel', 'Belum ada resep. Tambahkan resep pertama.'));
        } else {
            reseps.forEach((resep) => recipeList.append(createRecipeCard(resep)));
        }

        if (recipeCount) {
            recipeCount.textContent = `${reseps.length} resep`;
        }
    }

    async function loadRecipes() {
        const response = await request();
        renderRecipes(response.data || []);
        setStatus(`${response.data.length} resep dimuat dari API.`, 'success');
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
        apiManagement.hidden = true;
        loginForm.hidden = false;
        resetRecipeForm();
        setStatus('Token dihapus dari memori halaman. Login kembali untuk memakai API.');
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
