(() => {
    const chat = document.querySelector('#market-chat');
    if (!chat) return;

    const launch = chat.querySelector('.market-chat-launch');
    const close = chat.querySelector('.market-chat-close');
    const panel = chat.querySelector('.market-chat-panel');
    const messages = chat.querySelector('.market-chat-messages');
    const thread = chat.querySelector('.market-chat-thread');
    const form = chat.querySelector('.market-chat-form');
    const input = form.querySelector('input');
    const send = form.querySelector('button');
    const prompts = chat.querySelectorAll('.market-chat-prompts button');

    // sessionStorage giữ cuộc chat khi khách sang trang chi tiết rồi quay lại cùng tab.
    const khoaLuuChat = 'vqc-market-chat:' + chat.dataset.csrf;
    const lichSuChat = [];
    const noiDungChat = [];

    function luuChat() {
        try {
            sessionStorage.setItem(khoaLuuChat, JSON.stringify({
                dangMo: !panel.hidden,
                lichSuChat,
                noiDungChat: noiDungChat.slice(-60)
            }));
        } catch {
            // Nếu trình duyệt chặn lưu, chat vẫn dùng được trên trang hiện tại.
        }
    }

    function setOpen(open, focus = true) {
        panel.hidden = !open;
        launch.setAttribute('aria-expanded', String(open));
        if (focus) (open ? input : launch).focus();
        if (open && noiDungChat.length) messages.scrollTop = messages.scrollHeight;
        luuChat();
    }

    function addMessage(className, text, luu = true) {
        const message = document.createElement('p');
        message.className = className;
        message.textContent = text;
        thread.append(message);
        messages.scrollTop = messages.scrollHeight;
        if (luu) {
            noiDungChat.push({ className, text });
            luuChat();
        }
        return message;
    }

    function khoiPhucChat() {
        let daLuu;
        try {
            daLuu = JSON.parse(sessionStorage.getItem(khoaLuuChat));
        } catch {
            return;
        }
        if (!Array.isArray(daLuu?.noiDungChat) || !Array.isArray(daLuu.lichSuChat)) return;

        lichSuChat.push(...daLuu.lichSuChat.slice(-3));
        for (const muc of daLuu.noiDungChat.slice(-60)) {
            if (muc.xemThemThitHeo) {
                hienNutXemThemThitHeo(false);
            } else if (Array.isArray(muc.products)) {
                showProducts(muc.products, false);
            } else {
                addMessage(muc.className, muc.text, false);
            }
            noiDungChat.push(muc);
        }
        setOpen(daLuu.dangMo === true, false);
    }

    function productKeyword(message) {
        const request = message
            .replace(/^(?:(?:xin chào|chào bạn|bạn ơi|cho (?:mình|tôi) hỏi|(?:mình|tôi|em) muốn|(?:mình|tôi|em) cần|tìm giúp (?:mình|tôi)|tìm|mua|có bán|có)(?:[\s,!.:]+|$))+/iu, '')
            .replace(/[?!.,]+$/u, '')
            .replace(/(?:(?: có không| không| được không| ạ| vậy| nhé))+$/iu, '')
            .replace(/[?!.,]+$/u, '')
            .trim();

        const [name, purpose = ''] = request.split(/\s+(?:(?:về\s+)?(?:để\s+)?làm|(?:về\s+)?để)\s+/iu, 2);
        const isSmokingMeat = /^thịt(?:\s+heo)?$/iu.test(name)
            && /^(?:thịt\s+)?hun\s+khói(?=\s|$)/iu.test(purpose);
        if (/^xem thêm thịt heo$/iu.test(request)) {
            return {
                keyword: 'thịt heo',
                danhMuc: 'DM01_1',
                reply: 'Danh mục có các loại thịt heo sau:'
            };
        }
        if (isSmokingMeat) {
            return {
                keyword: 'ba chỉ heo',
                reply: 'Bạn có thể tham khảo ba chỉ heo để hun khói.'
            };
        }

        return { keyword: name, reply: 'Bạn có thể bấm vào sản phẩm để xem chi tiết.' };
    }

    function showProducts(products, luu = true) {
        const list = document.createElement('ul');
        list.className = 'market-chat-products';

        for (const product of products) {
            const detail = new URL(chat.dataset.catalog, location.href);
            detail.search = new URLSearchParams({ action: 'chi_tiet', id: product.id });

            const item = document.createElement('li');
            const link = document.createElement('a');
            link.href = detail.href;

            const image = document.createElement('img');
            image.src = product.image;
            image.alt = '';
            image.loading = 'lazy';

            const info = document.createElement('span');
            const name = document.createElement('strong');
            name.textContent = product.name;
            const price = document.createElement('span');
            price.textContent = product.unit ? product.price + ' / ' + product.unit : product.price;
            info.append(name, price);
            if (Number.isInteger(product.stock)) {
                const stock = document.createElement('span');
                stock.textContent = product.stock > 0
                    ? 'Tổng tồn: ' + product.stock + (product.unit ? ' ' + product.unit : '')
                    : 'Hết hàng';
                info.append(document.createElement('br'), stock);
            }
            link.append(image, info);
            item.append(link);
            list.append(item);
        }

        if (luu) {
            noiDungChat.push({ products });
            luuChat();
        }
        thread.append(list);
        messages.scrollTop = messages.scrollHeight;
    }

    function hienNutXemThemThitHeo(luu = true) {
        const container = document.createElement('div');
        container.className = 'market-chat-prompts';
        const button = document.createElement('button');
        button.type = 'button';
        button.textContent = 'Xem thêm thịt heo';
        button.addEventListener('click', () => search(button.textContent));
        container.append(button);
        thread.append(container);
        messages.scrollTop = messages.scrollHeight;
        if (luu) {
            noiDungChat.push({ xemThemThitHeo: true });
            luuChat();
        }
    }

    function luuLuotTim(message, products) {
        if (!products.length) return;
        const tenSanPham = products.slice(0, 8).map(sanPham => sanPham.name);
        lichSuChat.push('Khách hỏi: ' + message + '\nSản phẩm đã gợi ý: ' + tenSanPham.join(', '));
        if (lichSuChat.length > 3) lichSuChat.shift();
        luuChat();
    }

    async function search(message, category = '') {
        if (!message || send.disabled) return;
        addMessage('market-chat-user', message);
        input.value = '';

        send.disabled = true;
        prompts.forEach(button => { button.disabled = true; });
        const pending = addMessage('market-chat-reply', 'Đang tìm sản phẩm…', false);

        try {
            if (category) {
                const endpoint = new URL(chat.dataset.catalog, location.href);
                endpoint.search = new URLSearchParams({ ajax: 'product_suggestions', danhMucChat: category, chat: '1' });
                const response = await fetch(endpoint, { headers: { Accept: 'application/json' } });
                if (!response.ok) throw new Error('Không thể tra cứu danh mục');
                const products = await response.json();
                if (!Array.isArray(products)) throw new Error('Kết quả không hợp lệ');
                pending.remove();
                if (!products.length) {
                    addMessage('market-chat-reply', 'Danh mục này hiện chưa có sản phẩm đang bán.');
                    return;
                }
                addMessage('market-chat-reply', 'Bạn có thể tham khảo các sản phẩm trong danh mục ' + message + '.');
                showProducts(products);
                luuLuotTim(message, products);
                return;
            }

            const aiEndpoint = new URL(chat.dataset.catalog, location.href);
            aiEndpoint.searchParams.set('ajax', 'product_chat');
            const aiResponse = await fetch(aiEndpoint, {
                method: 'POST',
                headers: { Accept: 'application/json' },
                body: new URLSearchParams({
                    message,
                    csrf_token: chat.dataset.csrf
                })
            });
            if (aiResponse.ok) {
                const answer = await aiResponse.json();
                pending.remove();
                addMessage('market-chat-reply', answer.reply, !answer.private);
                if (answer.products.length) {
                    showProducts(answer.products);

                    luuLuotTim(answer.cau_hoi_da_hieu || message, answer.products);
                }
                return;
            }
            if (aiResponse.status === 429) {
                pending.remove();
                addMessage('market-chat-reply', 'Bạn đợi vài giây rồi gửi lại nhé.');
                return;
            }
            if (aiResponse.status !== 503) throw new Error('Không thể gửi câu hỏi');

            const { keyword, reply, danhMuc } = productKeyword(message);
            if (keyword.length < 2) {
                pending.remove();
                addMessage('market-chat-reply', 'AI đang không khả dụng. Bạn có thể nhập tên sản phẩm để tra cứu.');
                return;
            }
            const endpoint = new URL(chat.dataset.catalog, location.href);
            endpoint.search = new URLSearchParams({ ajax: 'product_suggestions', keyword, chat: '1' });
            if (danhMuc) endpoint.searchParams.set('danhmuc', danhMuc);
            addMessage('market-chat-reply', 'AI đang không khả dụng. Mình sẽ tra cứu trong danh mục.');
            const response = await fetch(endpoint, { headers: { Accept: 'application/json' } });
            if (!response.ok) throw new Error('Không thể tra cứu sản phẩm');
            const products = await response.json();
            if (!Array.isArray(products)) throw new Error('Kết quả không hợp lệ');
            pending.remove();

            if (products.length === 0) {
                addMessage('market-chat-reply', 'Mình chưa tìm thấy sản phẩm phù hợp. Bạn thử nhập tên mặt hàng ngắn hơn nhé.');
                return;
            }

            addMessage('market-chat-reply', reply);
            const goiY = products.slice(0, danhMuc ? 8 : 4);
            showProducts(goiY);
            luuLuotTim(message, goiY);
        } catch {
            pending.remove();
            addMessage('market-chat-reply', 'Tạm thời chưa tra cứu được. Bạn thử gửi lại sau nhé.');
        } finally {
            send.disabled = false;
            prompts.forEach(button => { button.disabled = false; });
        }
    }

    khoiPhucChat();

    launch.addEventListener('click', () => setOpen(panel.hidden));
    close.addEventListener('click', () => setOpen(false));
    panel.addEventListener('keydown', event => {
        if (event.key === 'Escape') setOpen(false);
    });
    form.addEventListener('submit', event => {
        event.preventDefault();
        search(input.value.trim());
    });
    prompts.forEach(button => {
        button.addEventListener('click', () => search(button.textContent.trim(), button.dataset.category));
    });
})();
