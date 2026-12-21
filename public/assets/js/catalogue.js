const form = document.querySelector('#filters');
const cards = document.querySelector('#cards');
const pages = document.querySelector('#pages');
const status = document.querySelector('#result');
let controller;

function add(parent, tag, value) {
    const node = document.createElement(tag);
    if (value !== undefined) node.textContent = value;
    parent.append(node);
    return node;
}

function render(product) {
    const card = add(cards, 'article');
    const imageButton = add(card, 'button');
    imageButton.type = 'button';
    imageButton.className = 'image-button';
    const image = add(imageButton, 'img');
    const fallback = 'images/heritage-hero.png';
    image.src = /^images\/[a-z0-9_-]+\.(jpg|jpeg|png|webp)$/i.test(product.image_path) ? product.image_path : fallback;
    image.alt = product.image_path ? product.name : 'Craft collection illustrative photograph';
    imageButton.dataset.zoom = image.src;
    imageButton.dataset.alt = product.name;
    imageButton.setAttribute('aria-label', 'Enlarge image of ' + product.name);
    image.addEventListener('error', () => { image.src = fallback; image.alt = 'Craft collection illustrative photograph'; }, { once: true });
    add(card, 'small', product.category);
    const link = add(add(card, 'h2'), 'a', product.name);
    link.href = '?page=product&id=' + encodeURIComponent(product.id);
    add(card, 'p', product.description);
    add(card, 'strong', 'RM ' + Number(product.price).toFixed(2));

    const stockNum = Number(product.stock);
    if (stockNum <= 0) {
        const badge = add(card, 'span', 'Sold Out');
        badge.className = 'badge badge-out';
    } else if (stockNum <= 3) {
        const badge = add(card, 'span', 'Only ' + stockNum + ' left');
        badge.className = 'badge badge-low';
    } else {
        add(card, 'p', stockNum + ' in stock');
    }

    if (stockNum > 0) {
        const cart = add(card, 'form');
        cart.method = 'post';
        cart.action = '?page=cart';
        for (const [name, value] of Object.entries({ csrf: cards.dataset.csrf, action: 'cart', id: product.id, qty: 1 })) {
            const input = add(cart, 'input');
            input.type = 'hidden';
            input.name = name;
            input.value = value;
        }
        const button = add(cart, 'button', ' Add to cart');
        button.prepend(document.querySelector('#bag-icon').content.cloneNode(true));
    }
}

function pagination(page, count) {
    pages.replaceChildren();
    if (count <= 1) return;
    const previous = add(pages, 'button', '‹');
    previous.type = 'button';
    previous.className = 'pagination-arrow';
    previous.setAttribute('aria-label', 'Previous page');
    previous.disabled = page <= 1;
    previous.onclick = () => loadPage(page - 1);
    add(pages, 'span', ' Page ' + page + ' of ' + count + ' ');
    const next = add(pages, 'button', '›');
    next.type = 'button';
    next.className = 'pagination-arrow';
    next.setAttribute('aria-label', 'Next page');
    next.disabled = page >= count;
    next.onclick = () => loadPage(page + 1);
}

async function loadPage(page) {
    controller?.abort();
    const current = new AbortController();
    controller = current;
    const params = new URLSearchParams(new FormData(form));
    params.set('page', 'api');
    params.set('n', page);
    status.textContent = 'Loading products…';
    cards.style.opacity = '0.5';
    cards.style.pointerEvents = 'none';
    try {
        const response = await fetch('?' + params, { signal: current.signal });
        if (!response.ok) throw new Error('Request failed');
        const result = await response.json();
        if (current.signal.aborted) return;
        cards.replaceChildren();
        result.items.forEach(render);
        status.textContent = result.items.length ? '' : 'No matching products.';
        pagination(result.page, result.pages);
    } catch (error) {
        if (error.name !== 'AbortError') status.textContent = 'Could not load products. Select Apply filters to try again.';
    } finally {
        if (!current.signal.aborted) {
            cards.style.opacity = '1';
            cards.style.pointerEvents = 'auto';
        }
    }
}

form.addEventListener('submit', event => { event.preventDefault(); loadPage(1); });
document.querySelectorAll('[data-collection-link]').forEach(link => {
    link.addEventListener('click', event => {
        if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
        event.preventDefault();
        const filters = new URL(link.href).searchParams;
        form.elements.q.value = filters.get('q') || '';
        form.elements.category.value = filters.get('category') || '0';
        form.elements.range.value = filters.get('range') || '';
        form.elements.sort.value = '';
        document.querySelector('#collection').focus();
        document.querySelector('#collection').scrollIntoView();
        loadPage(1);
    });
});
pagination(Number(pages.dataset.page), Number(pages.dataset.pages));