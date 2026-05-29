const API_BASE = 'http://localhost/joemark/api/items';

const form = document.getElementById('item-form');
const formTitle = document.getElementById('form-title');
const itemIdInput = document.getElementById('item-id');
const nameInput = document.getElementById('name');
const descriptionInput = document.getElementById('description');
const priceInput = document.getElementById('price');
const submitBtn = document.getElementById('submit-btn');
const cancelBtn = document.getElementById('cancel-btn');
const itemsContainer = document.getElementById('items-container');
const loading = document.getElementById('loading');

async function fetchItems() {
    loading.style.display = 'block';
    itemsContainer.innerHTML = '';

    try {
        const res = await fetch(API_BASE + '/read.php');
        const data = await res.json();

        if (data.data && data.data.length > 0) {
            renderTable(data.data);
        } else {
            itemsContainer.innerHTML = '<div class="empty-state">No items found. Create one above!</div>';
        }
    } catch (err) {
        showMessage('Failed to load items: ' + err.message, 'error');
    } finally {
        loading.style.display = 'none';
    }
}

function renderTable(items) {
    const table = document.createElement('table');
    table.innerHTML = `
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Description</th>
                <th>Price</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            ${items.map(item => `
                <tr>
                    <td data-label="ID">${item.id}</td>
                    <td data-label="Name">${escapeHtml(item.name)}</td>
                    <td data-label="Description">${escapeHtml(item.description || '-')}</td>
                    <td data-label="Price">$${parseFloat(item.price).toFixed(2)}</td>
                    <td data-label="Actions">
                        <div class="actions">
                            <button class="btn btn-edit" onclick="editItem(${item.id})">Edit</button>
                            <button class="btn btn-delete" onclick="deleteItem(${item.id})">Delete</button>
                        </div>
                    </td>
                </tr>
            `).join('')}
        </tbody>
    `;
    itemsContainer.appendChild(table);
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

form.addEventListener('submit', async function (e) {
    e.preventDefault();

    const name = nameInput.value.trim();
    const description = descriptionInput.value.trim();
    const price = priceInput.value.trim();
    const id = itemIdInput.value;

    if (!name) {
        showMessage('Name is required.', 'error');
        return;
    }

    const payload = {
        name,
        description,
        price: price ? parseFloat(price) : 0
    };

    if (id) {
        payload.id = parseInt(id);
    }

    try {
        const endpoint = id ? API_BASE + '/update.php' : API_BASE + '/create.php';
        const method = id ? 'PUT' : 'POST';

        const res = await fetch(endpoint, {
            method,
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        });

        const result = await res.json();

        if (res.ok) {
            showMessage(result.message, 'success');
            resetForm();
            fetchItems();
        } else {
            showMessage(result.message || 'Something went wrong.', 'error');
        }
    } catch (err) {
        showMessage('Request failed: ' + err.message, 'error');
    }
});

cancelBtn.addEventListener('click', resetForm);

async function editItem(id) {
    try {
        const res = await fetch(API_BASE + '/read_one.php?id=' + id);
        const data = await res.json();

        if (data.data) {
            formTitle.textContent = 'Edit Item';
            itemIdInput.value = data.data.id;
            nameInput.value = data.data.name;
            descriptionInput.value = data.data.description || '';
            priceInput.value = data.data.price;
            submitBtn.textContent = 'Update Item';
            cancelBtn.style.display = 'inline-block';
            nameInput.focus();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    } catch (err) {
        showMessage('Failed to fetch item details.', 'error');
    }
}

async function deleteItem(id) {
    if (!confirm('Are you sure you want to delete this item?')) return;

    try {
        const res = await fetch(API_BASE + '/delete.php', {
            method: 'DELETE',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id })
        });

        const result = await res.json();

        if (res.ok) {
            showMessage(result.message, 'success');
            fetchItems();
        } else {
            showMessage(result.message || 'Failed to delete item.', 'error');
        }
    } catch (err) {
        showMessage('Request failed: ' + err.message, 'error');
    }
}

function resetForm() {
    formTitle.textContent = 'Add New Item';
    itemIdInput.value = '';
    nameInput.value = '';
    descriptionInput.value = '';
    priceInput.value = '';
    submitBtn.textContent = 'Add Item';
    cancelBtn.style.display = 'none';
}

function showMessage(text, type) {
    const existing = document.querySelector('.message');
    if (existing) existing.remove();

    const div = document.createElement('div');
    div.className = 'message ' + type;
    div.textContent = text;
    form.prepend(div);

    setTimeout(() => {
        if (div.parentNode) div.remove();
    }, 4000);
}

fetchItems();
