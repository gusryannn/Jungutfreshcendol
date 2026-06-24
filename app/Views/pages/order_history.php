<?= $this->extend('layout/main') ?>

<?= $this->section('styles') ?>
<style>
/* ============ CHAT PANEL STYLES ============ */
.chat-panel {
    border-radius: 1.2rem;
    overflow: hidden;
    box-shadow: 0 8px 40px rgba(0,0,0,0.10);
    background: #fff;
    display: flex;
    flex-direction: column;
    height: 440px;
    border: none;
}
.chat-header {
    background: linear-gradient(135deg, #2fa855, #1a6e39);
    color: #fff;
    padding: 1rem 1.25rem;
    display: flex;
    align-items: center;
    gap: .7rem;
    flex-shrink: 0;
}
.chat-header .chat-avatar {
    width: 38px; height: 38px;
    border-radius: 50%;
    background: rgba(255,255,255,0.25);
    display: flex; align-items: center; justify-content: center;
    font-size: 1.2rem;
    flex-shrink: 0;
}
.chat-header .chat-title { font-weight: 700; font-size: .97rem; }
.chat-header .chat-invoice { font-size: .78rem; opacity: .8; }
.chat-body {
    flex: 1;
    overflow-y: auto;
    padding: 1rem;
    background: #f6f9f7;
    display: flex;
    flex-direction: column;
    gap: .6rem;
    scroll-behavior: smooth;
}
.chat-body::-webkit-scrollbar { width: 4px; }
.chat-body::-webkit-scrollbar-thumb { background: #c8e6c9; border-radius: 4px; }

/* Bubbles */
.bubble-wrap { display: flex; align-items: flex-end; gap: .45rem; }
.bubble-wrap.me { flex-direction: row-reverse; }
.bubble-avatar {
    width: 28px; height: 28px; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: .7rem; font-weight: 700; color: #fff;
    flex-shrink: 0;
}
.bubble-avatar.av-customer { background: #2fa855; }
.bubble-avatar.av-kurir    { background: #0d6efd; }
.bubble-avatar.av-system   { background: #6c757d; }

.bubble-container {
    max-width: 75%;
    display: flex;
    flex-direction: column;
}
.bubble-wrap.me .bubble-container {
    align-items: flex-end;
}
.bubble-wrap.other .bubble-container {
    align-items: flex-start;
}
.bubble {
    padding: .55rem .85rem;
    border-radius: 1.1rem;
    font-size: .88rem;
    line-height: 1.5;
    position: relative;
    word-break: break-word;
}
.bubble-wrap.me .bubble {
    background: linear-gradient(135deg, #2fa855, #1a6e39);
    color: #fff;
    border-bottom-right-radius: .2rem;
}
.bubble-wrap.other .bubble {
    background: #fff;
    color: #333;
    border-bottom-left-radius: .2rem;
    box-shadow: 0 1px 4px rgba(0,0,0,0.07);
}
.bubble-wrap.system-wrap {
    justify-content: center;
}
.bubble-wrap.system-wrap .bubble {
    background: linear-gradient(135deg, #ffe082, #ffd54f);
    color: #5d4037;
    font-size: .82rem;
    border-radius: 2rem;
    padding: .35rem 1rem;
    max-width: 90%;
    text-align: center;
    box-shadow: 0 1px 6px rgba(0,0,0,0.08);
}
.bubble-time {
    font-size: .68rem;
    opacity: .55;
    margin-top: .2rem;
    text-align: right;
}
.bubble-wrap.other .bubble-time { text-align: left; }
.bubble-sender-name {
    font-size: .72rem;
    font-weight: 600;
    opacity: .65;
    margin-bottom: .15rem;
}

.chat-footer {
    padding: .75rem 1rem;
    border-top: 1px solid #e8f5e9;
    display: flex;
    gap: .5rem;
    align-items: center;
    background: #fff;
    flex-shrink: 0;
}
.chat-footer input {
    flex: 1;
    border: 1.5px solid #c8e6c9;
    border-radius: 2rem;
    padding: .5rem 1rem;
    font-size: .9rem;
    outline: none;
    transition: border .2s;
    background: #f6fff8;
}
.chat-footer input:focus { border-color: #2fa855; background: #fff; }
.chat-send-btn {
    width: 40px; height: 40px;
    border-radius: 50%;
    background: linear-gradient(135deg, #2fa855, #1a6e39);
    color: #fff;
    border: none;
    display: flex; align-items: center; justify-content: center;
    cursor: pointer;
    transition: transform .15s, box-shadow .15s;
    flex-shrink: 0;
    font-size: 1rem;
}
.chat-send-btn:hover { transform: scale(1.08); box-shadow: 0 4px 12px rgba(47,168,85,.35); }
.chat-send-btn:active { transform: scale(.95); }
.chat-send-btn:disabled { opacity: .5; cursor: default; transform: none; }

.chat-img-btn {
    width: 40px; height: 40px;
    border-radius: 50%;
    background: #e8f5e9;
    color: #2fa855;
    border: none;
    display: flex; align-items: center; justify-content: center;
    cursor: pointer;
    transition: background .15s;
    flex-shrink: 0;
}
.chat-img-btn:hover { background: #c8e6c9; }

/* Order Card with Chat */
.order-card-wrap { cursor: default; }
.order-card-wrap .order-card {
    border: 1.5px solid #e8f5e9;
    border-radius: 1rem;
    transition: border-color .2s, box-shadow .2s;
    overflow: hidden;
}
.order-card-wrap .order-card:hover { border-color: #2fa855; box-shadow: 0 4px 20px rgba(47,168,85,.12); }
.order-card-header {
    padding: .9rem 1.1rem;
    display: flex; justify-content: space-between; align-items: center;
}
.open-chat-btn {
    border-radius: 2rem;
    font-size: .8rem;
    padding: .3rem .9rem;
    transition: all .2s;
}

/* Unread badge */
.chat-unread-badge {
    background: #e53935;
    color: #fff;
    border-radius: 50%;
    width: 18px; height: 18px;
    font-size: .68rem;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    margin-left: .4rem;
    vertical-align: middle;
}

/* Chat panel collapse */
.chat-collapse-area {
    background: #f6f9f7;
    border-top: 1px solid #e8f5e9;
}

/* No chat placeholder */
.chat-empty {
    flex: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    color: #b0bec5;
    gap: .5rem;
    font-size: .9rem;
}
.chat-empty i { font-size: 2.5rem; }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="container mt-5 pt-5 pb-5">
    <div class="row justify-content-center">
        <div class="col-md-10">

            <?php if (!session()->get('customer_logged_in')): ?>
                <!-- Not logged in -->
                <div class="card shadow-lg border-0 rounded-4 text-center p-5">
                    <i class="bi bi-person-lock fs-1 text-muted mb-3"></i>
                    <h5 class="fw-bold">Silakan masuk terlebih dahulu</h5>
                    <p class="text-muted mb-4">Anda perlu login untuk melihat pesanan dan chat dengan kurir.</p>
                    <a href="<?= base_url('customer/auth') ?>" class="btn btn-success rounded-pill px-4">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Masuk / Daftar
                    </a>
                </div>
            <?php else: ?>

            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-success text-white rounded-top-4 py-3 d-flex justify-content-between align-items-center">
                    <h4 class="mb-0"><i class="bi bi-clock-history me-2"></i> Pesanan Saya</h4>
                    <span class="badge bg-white text-success" id="order-count-badge" style="font-size:.82rem;"></span>
                </div>
                <div class="card-body p-4">
                    <!-- Manual Track -->
                    <div class="mb-4 p-3 bg-light rounded-3 border">
                        <label class="form-label fw-bold">Lacak Manual dengan Nomor Invoice</label>
                        <div class="input-group">
                            <input type="text" id="manual-invoice" class="form-control" placeholder="Contoh: CENDOL-123456-789">
                            <button class="btn btn-success" type="button" onclick="trackManual()">Lacak</button>
                        </div>
                    </div>

                    <hr class="mb-4">
                    <h5 class="fw-bold mb-3">Riwayat Pesanan & Chat Kurir</h5>

                    <div id="order-history-container" class="d-flex flex-column gap-4">
                        <div class="text-center text-muted py-4" id="loading-text">
                            <div class="spinner-border text-success" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <p class="mt-2">Memuat pesanan Anda...</p>
                        </div>
                    </div>
                </div>
            </div>

            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Chat Panel Modal (for mobile/small screens overlay) -->
<div class="modal fade" id="chatModal" tabindex="-1" aria-labelledby="chatModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 overflow-hidden" style="height:520px; display:flex; flex-direction:column;">
            <div class="modal-header py-2" id="chatModalHeader" style="background:linear-gradient(135deg,#2fa855,#1a6e39); color:#fff; border:none; flex-shrink:0;">
                <div class="d-flex align-items-center gap-2">
                    <div style="width:36px;height:36px;border-radius:50%;background:rgba(255,255,255,.2);display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-chat-dots-fill"></i>
                    </div>
                    <div>
                        <div id="chatModalTitle" style="font-weight:700; font-size:.95rem;"></div>
                        <div id="chatModalInvoice" style="font-size:.75rem; opacity:.8;"></div>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0" style="flex:1; overflow:hidden; display:flex; flex-direction:column;">
                <div id="chatModalBody" class="chat-body" style="flex:1; overflow-y:auto; padding:1rem; background:#f6f9f7; display:flex; flex-direction:column; gap:.6rem;">
                    <div class="chat-empty">
                        <i class="bi bi-chat-dots"></i>
                        <p>Belum ada pesan</p>
                    </div>
                </div>
            </div>
            <div class="modal-footer p-0 border-0" style="flex-shrink:0;">
                <div class="chat-footer w-100">
                    <input type="file" id="chatModalImage" accept="image/*" style="display:none;" onchange="updateModalImageLabel()">
                    <button class="chat-img-btn" onclick="document.getElementById('chatModalImage').click()" title="Kirim Gambar">
                        <i class="bi bi-image"></i>
                    </button>
                    <div style="flex:1; position:relative; display:flex;">
                        <input type="text" id="chatModalInput" placeholder="Ketik pesan..." maxlength="500" autocomplete="off" style="flex:1;">
                        <div id="chatModalImgLabel" style="position:absolute; top:-25px; left:10px; font-size:11px; background:#fff; padding:2px 6px; border-radius:4px; box-shadow:0 1px 3px rgba(0,0,0,.1); display:none; color:#2fa855; font-weight:bold;"></div>
                    </div>
                    <button class="chat-send-btn" id="chatModalSendBtn" onclick="sendChatModalMsg()">
                        <i class="bi bi-send-fill"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
const BASE_URL = '<?= base_url() ?>';
const CUSTOMER_NAME = '<?= esc(session()->get('customer_name')) ?>';

// Current active chat state (for modal)
let activeChatInvoice = null;
let activeChatLastId  = 0;
let chatPollInterval  = null;

// Per-order inline chat state: { invoice: { lastId, interval } }
const inlineChats = {};

document.addEventListener('DOMContentLoaded', function () {
    <?php if (session()->get('customer_logged_in')): ?>
    loadOrders();
    <?php endif; ?>
});

// ============ LOAD ORDERS ============
function loadOrders() {
    const container = document.getElementById('order-history-container');
    fetch(BASE_URL + 'order/getHistory', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({})
    })
    .then(r => r.json())
    .then(data => {
        if (data.status === 'success' && data.data && data.data.length > 0) {
            container.innerHTML = '';
            document.getElementById('order-count-badge').textContent = data.data.length + ' pesanan';
            data.data.forEach(order => buildOrderCard(order, container));
        } else if (data.status === 'success') {
            container.innerHTML = `
                <div class="text-center text-muted py-5">
                    <i class="bi bi-bag-x fs-1"></i>
                    <p class="mt-2">Belum ada riwayat pesanan.</p>
                    <a href="${BASE_URL}menu" class="btn btn-outline-success rounded-pill mt-2">Mulai Pesan</a>
                </div>`;
        } else {
            container.innerHTML = `<div class="text-center text-danger py-4"><i class="bi bi-exclamation-triangle fs-1"></i><p class="mt-2">Gagal memuat pesanan.</p></div>`;
        }
    })
    .catch(() => {
        container.innerHTML = `<div class="text-center text-danger py-4"><i class="bi bi-exclamation-triangle fs-1"></i><p class="mt-2">Terjadi kesalahan koneksi.</p></div>`;
    });
}

// ============ BUILD ORDER CARD ============
function buildOrderCard(order, container) {
    let badgeColor = 'bg-secondary';
    if (order.status === 'PENDING')        badgeColor = 'bg-warning text-dark';
    if (order.status === 'DIBAYAR')        badgeColor = 'bg-info text-dark';
    if (order.status === 'SEDANG_DIKIRIM') badgeColor = 'bg-primary';
    if (order.status === 'DIAMBIL')        badgeColor = 'bg-success';
    if (order.status === 'SELESAI')        badgeColor = 'bg-success';

    const dateObj = new Date(order.created_at);
    const formattedDate = dateObj.toLocaleDateString('id-ID', {
        day: 'numeric', month: 'long', year: 'numeric', hour: '2-digit', minute: '2-digit'
    });

    const chatId      = 'chat-' + order.invoice_number.replace(/[^a-z0-9]/gi, '_');
    const chatBodyId  = chatId + '-body';
    const chatInputId = chatId + '-input';
    const chatBtnId   = chatId + '-btn';

    const wrap = document.createElement('div');
    wrap.className = 'order-card-wrap';
    wrap.innerHTML = `
        <div class="order-card">
            <div class="order-card-header">
                <div>
                    <span class="fw-bold text-success" style="font-size:.97rem;">${order.invoice_number}</span>
                    <span class="badge ${badgeColor} ms-2">${order.status}</span>
                    <span class="chat-unread-badge d-none" id="${chatId}-unread">0</span>
                </div>
                <div class="d-flex gap-2">
                    <a href="${BASE_URL}order/track/${order.invoice_number}" class="btn btn-outline-success open-chat-btn">
                        <i class="bi bi-map me-1"></i>Lacak
                    </a>
                </div>
            </div>
            <div class="px-3 pb-2 text-muted" style="font-size:.85rem;">
                <i class="bi bi-calendar me-1"></i>${formattedDate}
                &nbsp;·&nbsp; Atas Nama: <strong>${order.customer_name}</strong>
            </div>

            <!-- INLINE CHAT -->
            <div class="chat-collapse-area p-3">
                <div class="chat-panel" id="${chatId}-panel">
                    <div class="chat-header">
                        <div class="chat-avatar"><i class="bi bi-chat-dots-fill"></i></div>
                        <div>
                            <div class="chat-title">Chat dengan Kurir</div>
                            <div class="chat-invoice">${order.invoice_number}</div>
                        </div>
                        <div class="ms-auto">
                            <span class="badge bg-white text-success" style="font-size:.72rem;">🟢 Live</span>
                        </div>
                    </div>
                    <div class="chat-body" id="${chatBodyId}">
                        <div class="chat-empty">
                            <i class="bi bi-chat-dots"></i>
                            <p>Memuat pesan...</p>
                        </div>
                    </div>
                    <div class="chat-footer">
                        <input type="file" id="${chatId}-image" accept="image/*" style="display:none;" onchange="updateInlineImageLabel('${chatId}')">
                        <button class="chat-img-btn" onclick="document.getElementById('${chatId}-image').click()" title="Kirim Gambar">
                            <i class="bi bi-image"></i>
                        </button>
                        <div style="flex:1; position:relative; display:flex;">
                            <input type="text" id="${chatInputId}" placeholder="Ketik pesan untuk kurir..." maxlength="500" autocomplete="off"
                                   onkeydown="if(event.key==='Enter'){sendInlineMsg('${order.invoice_number}', '${chatInputId}', '${chatId}-image', '${chatBodyId}', '${chatBtnId}', '${chatId}-img-label')}" style="flex:1;">
                            <div id="${chatId}-img-label" style="position:absolute; top:-25px; left:10px; font-size:11px; background:#fff; padding:2px 6px; border-radius:4px; box-shadow:0 1px 3px rgba(0,0,0,.1); display:none; color:#2fa855; font-weight:bold;"></div>
                        </div>
                        <button class="chat-send-btn" id="${chatBtnId}"
                                onclick="sendInlineMsg('${order.invoice_number}', '${chatInputId}', '${chatId}-image', '${chatBodyId}', '${chatBtnId}', '${chatId}-img-label')">
                            <i class="bi bi-send-fill"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    `;
    container.appendChild(wrap);

    // Init inline chat polling
    inlineChats[order.invoice_number] = { lastId: 0 };
    loadInlineChat(order.invoice_number, chatBodyId, true);

    // Poll every 4 seconds
    const iv = setInterval(() => {
        loadInlineChat(order.invoice_number, chatBodyId, false);
    }, 4000);
    inlineChats[order.invoice_number].interval = iv;
}

// ============ INLINE CHAT: LOAD MESSAGES ============
function loadInlineChat(invoice, bodyId, isFirst) {
    const state  = inlineChats[invoice];
    const lastId = state ? state.lastId : 0;

    fetch(`${BASE_URL}chat/getMessages/${invoice}?after_id=${lastId}`)
    .then(r => r.json())
    .then(data => {
        if (data.status !== 'success') return;
        const msgs = data.messages;
        const body = document.getElementById(bodyId);
        if (!body) return;

        if (isFirst) {
            // Initial load — render all
            body.innerHTML = '';
            if (!msgs || msgs.length === 0) {
                body.innerHTML = `<div class="chat-empty"><i class="bi bi-chat-dots"></i><p>Belum ada pesan. Mulai chat dengan kurir!</p></div>`;
                return;
            }
            msgs.forEach(m => appendBubble(body, m, false));
            body.scrollTop = body.scrollHeight;
        } else {
            if (!msgs || msgs.length === 0) return;
            // Remove empty placeholder if present
            const empty = body.querySelector('.chat-empty');
            if (empty) empty.remove();
            msgs.forEach(m => appendBubble(body, m, true));
            body.scrollTop = body.scrollHeight;
        }

        if (msgs && msgs.length > 0) {
            inlineChats[invoice].lastId = msgs[msgs.length - 1].id;
        }
    })
    .catch(() => {});
}

// ============ APPEND BUBBLE ============
function appendBubble(body, msg, animate) {
    const isMe     = msg.sender_type === 'customer';
    const isSystem = msg.sender_type === 'system';

    const timeStr = new Date(msg.created_at.replace(' ', 'T')).toLocaleTimeString('id-ID', {
        hour: '2-digit', minute: '2-digit'
    });

    const wrap = document.createElement('div');

    if (isSystem) {
        wrap.className = 'bubble-wrap system-wrap';
        wrap.innerHTML = `<div class="bubble">🔔 ${escHtml(msg.message)}<div class="bubble-time">${timeStr}</div></div>`;
    } else {
        wrap.className = `bubble-wrap ${isMe ? 'me' : 'other'}`;
        const avClass  = isMe ? 'av-customer' : 'av-kurir';
        const avLetter = isMe ? (CUSTOMER_NAME ? CUSTOMER_NAME[0].toUpperCase() : 'C') : '🚴';
        let imgHtml = '';
        if (msg.image) {
            imgHtml = `<div style="margin-bottom:5px;"><a href="${BASE_URL}uploads/chat/${msg.image}" target="_blank"><img src="${BASE_URL}uploads/chat/${msg.image}" style="max-width:200px; max-height:200px; border-radius:8px; display:block;"></a></div>`;
        }
        wrap.innerHTML = `
            <div class="bubble-avatar ${avClass}">${avLetter}</div>
            <div class="bubble-container">
                <div class="bubble-sender-name">${isMe ? 'Anda' : escHtml(msg.sender_name)}</div>
                <div class="bubble">${imgHtml}${msg.message ? escHtml(msg.message) : ''}<div class="bubble-time">${timeStr}</div></div>
            </div>
        `;
    }

    if (animate) {
        wrap.style.opacity = '0';
        wrap.style.transform = 'translateY(8px)';
        body.appendChild(wrap);
        requestAnimationFrame(() => {
            wrap.style.transition = 'opacity .3s, transform .3s';
            wrap.style.opacity = '1';
            wrap.style.transform = 'translateY(0)';
        });
    } else {
        body.appendChild(wrap);
    }
}

// ============ SEND INLINE MESSAGE ============
function updateInlineImageLabel(chatId) {
    const fileInput = document.getElementById(chatId + '-image');
    const label = document.getElementById(chatId + '-img-label');
    if (fileInput.files && fileInput.files[0]) {
        label.textContent = '📷 ' + fileInput.files[0].name;
        label.style.display = 'block';
    } else {
        label.style.display = 'none';
    }
}

function updateModalImageLabel() {
    const fileInput = document.getElementById('chatModalImage');
    const label = document.getElementById('chatModalImgLabel');
    if (fileInput.files && fileInput.files[0]) {
        label.textContent = '📷 ' + fileInput.files[0].name;
        label.style.display = 'block';
    } else {
        label.style.display = 'none';
    }
}

function sendInlineMsg(invoice, inputId, fileId, bodyId, btnId, labelId) {
    const input = document.getElementById(inputId);
    const fileInput = document.getElementById(fileId);
    const btn   = document.getElementById(btnId);
    const text  = input.value.trim();
    const file  = fileInput.files ? fileInput.files[0] : null;

    if (!text && !file) return;

    input.value = '';
    fileInput.value = '';
    document.getElementById(labelId).style.display = 'none';
    btn.disabled = true;

    const formData = new FormData();
    formData.append('invoice', invoice);
    if (text) formData.append('message', text);
    if (file) formData.append('image', file);

    fetch(`${BASE_URL}chat/sendMessage`, {
        method: 'POST',
        body: formData
    })
    .then(r => r.json())
    .then(data => {
        btn.disabled = false;
        if (data.status === 'success') {
            loadInlineChat(invoice, bodyId, false);
        }
    })
    .catch(() => { btn.disabled = false; });
}

function sendChatModalMsg() {
    const input = document.getElementById('chatModalInput');
    const fileInput = document.getElementById('chatModalImage');
    const btn   = document.getElementById('chatModalSendBtn');
    const text  = input.value.trim();
    const file  = fileInput.files ? fileInput.files[0] : null;

    if (!activeChatInvoice || (!text && !file)) return;

    input.value = '';
    fileInput.value = '';
    document.getElementById('chatModalImgLabel').style.display = 'none';
    btn.disabled = true;

    const formData = new FormData();
    formData.append('invoice', activeChatInvoice);
    if (text) formData.append('message', text);
    if (file) formData.append('image', file);

    fetch(`${BASE_URL}chat/sendMessage`, {
        method: 'POST',
        body: formData
    })
    .then(r => r.json())
    .then(data => {
        btn.disabled = false;
        // Optionally load modal chat if there was a function for it
    })
    .catch(() => { btn.disabled = false; });
}

// ============ HELPERS ============
function escHtml(s) {
    const d = document.createElement('div');
    d.textContent = s;
    return d.innerHTML;
}

function trackManual() {
    const invoice = document.getElementById('manual-invoice').value.trim();
    if (invoice) {
        window.location.href = BASE_URL + 'order/track/' + encodeURIComponent(invoice);
    } else {
        alert('Silakan masukkan nomor invoice!');
    }
}
</script>
<?= $this->endSection() ?>
