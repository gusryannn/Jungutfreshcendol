<?= $this->extend('layout/kurir') ?>

<?= $this->section('styles') ?>
<style>
/* ====== KURIR DASHBOARD CHAT STYLES ====== */
.order-row-active { cursor: pointer; }

/* Chat Drawer (slide-in from right) */
.chat-drawer {
    position: fixed;
    top: 0; right: -420px;
    width: 400px;
    height: 100vh;
    background: #fff;
    box-shadow: -6px 0 40px rgba(0,0,0,.16);
    z-index: 1055;
    display: flex;
    flex-direction: column;
    transition: right .32s cubic-bezier(.4,0,.2,1);
    border-radius: 1.2rem 0 0 1.2rem;
}
.chat-drawer.open { right: 0; }

.chat-drawer-overlay {
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,.35);
    z-index: 1054;
    opacity: 0;
    pointer-events: none;
    transition: opacity .3s;
}
.chat-drawer-overlay.open { opacity: 1; pointer-events: auto; }

/* Chat header */
.chat-drawer-header {
    background: linear-gradient(135deg, #1565c0, #0d47a1);
    color: #fff;
    padding: 1rem 1.25rem;
    display: flex;
    align-items: center;
    gap: .75rem;
    flex-shrink: 0;
    border-radius: 1.2rem 0 0 0;
}
.chat-drawer-header .ch-icon {
    width: 40px; height: 40px;
    border-radius: 50%;
    background: rgba(255,255,255,.18);
    display: flex; align-items: center; justify-content: center;
    font-size: 1.2rem;
    flex-shrink: 0;
}
.chat-drawer-header .ch-title { font-weight: 700; font-size: .97rem; }
.chat-drawer-header .ch-sub   { font-size: .75rem; opacity: .8; }
.chat-drawer-close {
    margin-left: auto;
    background: transparent;
    border: none;
    color: #fff;
    font-size: 1.4rem;
    line-height: 1;
    cursor: pointer;
    opacity: .75;
    transition: opacity .2s;
    padding: 0 .2rem;
}
.chat-drawer-close:hover { opacity: 1; }

/* Chat body */
.chat-drawer-body {
    flex: 1;
    overflow-y: auto;
    padding: 1rem;
    background: #f0f4ff;
    display: flex;
    flex-direction: column;
    gap: .6rem;
    scroll-behavior: smooth;
}
.chat-drawer-body::-webkit-scrollbar { width: 4px; }
.chat-drawer-body::-webkit-scrollbar-thumb { background: #90caf9; border-radius: 4px; }

/* Bubbles */
.bubble-wrap { display: flex; align-items: flex-end; gap: .4rem; }
.bubble-wrap.me-k  { flex-direction: row-reverse; }
.bubble-avatar {
    width: 28px; height: 28px; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: .7rem; font-weight: 700; color: #fff; flex-shrink: 0;
}
.av-c { background: #2fa855; }
.av-k { background: #1565c0; }
.bubble-container {
    max-width: 75%;
    display: flex;
    flex-direction: column;
}
.bubble-wrap.me-k .bubble-container {
    align-items: flex-end;
}
.bubble-wrap.other-k .bubble-container {
    align-items: flex-start;
}
.bubble {
    padding: .5rem .85rem;
    border-radius: 1.1rem;
    font-size: .87rem;
    line-height: 1.5;
    word-break: break-word;
}
.bubble-wrap.me-k .bubble {
    background: linear-gradient(135deg, #1976d2, #0d47a1);
    color: #fff;
    border-bottom-right-radius: .2rem;
}
.bubble-wrap.other-k .bubble {
    background: #fff;
    color: #333;
    border-bottom-left-radius: .2rem;
    box-shadow: 0 1px 4px rgba(0,0,0,.07);
}
.bubble-wrap.sys-wrap { justify-content: center; }
.bubble-wrap.sys-wrap .bubble {
    background: linear-gradient(135deg, #ffe082, #ffd54f);
    color: #5d4037;
    font-size: .8rem;
    border-radius: 2rem;
    padding: .32rem 1rem;
    max-width: 92%;
    text-align: center;
}
.bubble-time { font-size: .67rem; opacity: .5; margin-top: .18rem; text-align: right; }
.bubble-wrap.other-k .bubble-time { text-align: left; }
.bubble-name { font-size: .7rem; font-weight: 600; opacity: .6; margin-bottom: .12rem; }

/* Chat footer */
.chat-drawer-footer {
    padding: .75rem 1rem;
    border-top: 1px solid #e3f2fd;
    display: flex;
    gap: .5rem;
    align-items: center;
    background: #fff;
    flex-shrink: 0;
    border-radius: 0 0 0 1.2rem;
}
.chat-drawer-footer input {
    flex: 1;
    border: 1.5px solid #90caf9;
    border-radius: 2rem;
    padding: .48rem 1rem;
    font-size: .88rem;
    outline: none;
    background: #f0f8ff;
    transition: border .2s;
}
.chat-drawer-footer input:focus { border-color: #1565c0; background: #fff; }
.chat-send-k {
    width: 40px; height: 40px;
    border-radius: 50%;
    background: linear-gradient(135deg, #1976d2, #0d47a1);
    color: #fff;
    border: none;
    display: flex; align-items: center; justify-content: center;
    cursor: pointer;
    transition: transform .15s;
    flex-shrink: 0;
}
.chat-send-k:hover { transform: scale(1.08); }
.chat-send-k:disabled { opacity: .5; cursor: default; transform: none; }
.chat-img-btn {
    width: 40px; height: 40px;
    border-radius: 50%;
    background: #e3f2fd;
    color: #1976d2;
    border: none;
    display: flex; align-items: center; justify-content: center;
    cursor: pointer;
    transition: background .15s;
    flex-shrink: 0;
}
.chat-img-btn:hover { background: #bbdefb; }

.chat-empty-state {
    flex: 1;
    display: flex; flex-direction: column;
    align-items: center; justify-content: center;
    color: #b0bec5; gap: .5rem; font-size: .9rem;
}
.chat-empty-state i { font-size: 2.2rem; }

/* Unread badge on table row */
.chat-unread {
    display: inline-flex;
    align-items: center; justify-content: center;
    background: #e53935; color: #fff;
    border-radius: 50%;
    width: 18px; height: 18px;
    font-size: .68rem;
    font-weight: 700;
    margin-left: .4rem;
    vertical-align: middle;
    animation: pulse-badge .8s infinite alternate;
}
@keyframes pulse-badge {
    from { transform: scale(1); }
    to   { transform: scale(1.15); }
}
.chat-open-btn {
    border-radius: 2rem;
    font-size: .8rem;
    transition: all .18s;
    gap: .3rem;
}
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container mt-5 pt-5 pb-5">
    <div class="row mb-4 align-items-center">
        <div class="col">
            <h2 class="mb-0"><i class="bi bi-bicycle me-2"></i> Kurir Dashboard</h2>
            <p class="text-muted">Daftar pesanan yang perlu dikirim dan diupdate statusnya</p>
        </div>
        <div class="col-auto text-end">
            <span class="me-3 fw-bold"><i class="bi bi-person-circle"></i> <?= session()->get('username') ?></span>
            <a href="<?= base_url('auth/logout') ?>" class="btn btn-outline-danger btn-sm rounded-pill"><i class="bi bi-box-arrow-right"></i> Logout</a>
        </div>
    </div>

    <div class="card shadow border-0 rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="px-4 py-3">Waktu</th>
                            <th class="py-3">Invoice</th>
                            <th class="py-3">Pelanggan</th>
                            <th class="py-3">Status</th>
                            <th class="px-4 py-3 text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($orders)): ?>
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">
                                    <i class="bi bi-check2-circle fs-1 d-block mb-3 text-success"></i>
                                    Tidak ada antrean pesanan
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach($orders as $order): ?>
                                <tr>
                                    <td class="px-4 py-3"><?= date('H:i - d M', strtotime($order['created_at'])) ?></td>
                                    <td class="py-3"><strong><?= esc($order['invoice_number']) ?></strong></td>
                                    <td class="py-3">
                                        <?= esc($order['customer_name']) ?><br>
                                        <a href="https://wa.me/<?= preg_replace('/^0/', '62', esc($order['customer_phone'])) ?>" class="text-decoration-none" target="_blank">
                                            <i class="bi bi-whatsapp text-success"></i> <?= esc($order['customer_phone']) ?>
                                        </a>
                                    </td>
                                    <td class="py-3">
                                        <?php
                                        $badgeClass = 'bg-secondary';
                                        switch($order['status']) {
                                            case 'DIPROSES':       $badgeClass = 'bg-warning text-dark'; break;
                                            case 'SEDANG_DIKIRIM': $badgeClass = 'bg-info text-dark'; break;
                                            case 'DIAMBIL':        $badgeClass = 'bg-primary'; break;
                                            case 'SELESAI':        $badgeClass = 'bg-success'; break;
                                        }
                                        ?>
                                        <span class="badge <?= $badgeClass ?> px-3 py-2"><?= esc($order['status']) ?></span>
                                    </td>
                                    <td class="px-4 py-3 text-end">
                                        <div class="d-flex gap-2 justify-content-end">
                                            <!-- Chat Button -->
                                            <button class="btn btn-outline-primary btn-sm chat-open-btn"
                                                    onclick="openChat('<?= esc($order['invoice_number']) ?>', '<?= esc($order['customer_name']) ?>')"
                                                    id="chat-btn-<?= md5($order['invoice_number']) ?>">
                                                <i class="bi bi-chat-dots-fill"></i> Chat
                                                <span class="chat-unread d-none" id="unread-<?= md5($order['invoice_number']) ?>"></span>
                                            </button>
                                            <!-- Update Button -->
                                            <a href="<?= base_url('order/courierUpdate/'.$order['invoice_number']) ?>" class="btn btn-primary rounded-pill btn-sm shadow-sm">
                                                <i class="bi bi-truck me-1"></i> Update
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- ====== CHAT DRAWER ====== -->
<div class="chat-drawer-overlay" id="chatOverlay" onclick="closeChat()"></div>
<div class="chat-drawer" id="chatDrawer">
    <div class="chat-drawer-header">
        <div class="ch-icon"><i class="bi bi-chat-dots-fill"></i></div>
        <div>
            <div class="ch-title" id="drawerCustomerName">Customer</div>
            <div class="ch-sub" id="drawerInvoice">—</div>
        </div>
        <button class="chat-drawer-close" onclick="closeChat()" aria-label="Tutup">&times;</button>
    </div>
    <div class="chat-drawer-body" id="chatDrawerBody">
        <div class="chat-empty-state">
            <i class="bi bi-chat-dots"></i>
            <p>Pilih pesanan untuk membuka chat</p>
        </div>
    </div>
    <div class="chat-drawer-footer">
        <input type="file" id="drawerChatImage" accept="image/*" style="display:none;" onchange="updateDrawerImageLabel()">
        <button class="chat-img-btn" onclick="document.getElementById('drawerChatImage').click()" title="Kirim Gambar">
            <i class="bi bi-image"></i>
        </button>
        <div style="flex:1; position:relative; display:flex;">
            <input type="text" id="drawerChatInput"
                   placeholder="Ketik pesan..."
                   maxlength="500" autocomplete="off"
                   onkeydown="if(event.key==='Enter') sendDrawerMsg()" style="flex:1;">
            <div id="drawerImageLabel" style="position:absolute; top:-25px; left:10px; font-size:11px; background:#fff; padding:2px 6px; border-radius:4px; box-shadow:0 1px 3px rgba(0,0,0,.1); display:none; color:#1565c0; font-weight:bold;"></div>
        </div>
        <button class="chat-send-k" id="drawerSendBtn" onclick="sendDrawerMsg()">
            <i class="bi bi-send-fill"></i>
        </button>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
const BASE_URL = '<?= base_url() ?>';
let activeInvoice   = null;
let chatLastId      = 0;
let chatPollTimer   = null;

// ========== OPEN / CLOSE DRAWER ==========
function openChat(invoice, customerName) {
    activeInvoice = invoice;
    chatLastId    = 0;

    document.getElementById('drawerCustomerName').textContent = customerName || 'Customer';
    document.getElementById('drawerInvoice').textContent      = invoice;
    document.getElementById('chatDrawerBody').innerHTML =
        '<div class="chat-empty-state"><i class="bi bi-arrow-repeat"></i><p>Memuat pesan...</p></div>';
    document.getElementById('drawerChatInput').value = '';

    document.getElementById('chatDrawer').classList.add('open');
    document.getElementById('chatOverlay').classList.add('open');
    document.body.style.overflow = 'hidden';

    loadDrawerChat(true);
    if (chatPollTimer) clearInterval(chatPollTimer);
    chatPollTimer = setInterval(() => loadDrawerChat(false), 4000);
}

function closeChat() {
    document.getElementById('chatDrawer').classList.remove('open');
    document.getElementById('chatOverlay').classList.remove('open');
    document.body.style.overflow = '';
    if (chatPollTimer) { clearInterval(chatPollTimer); chatPollTimer = null; }
    activeInvoice = null;
}

// ========== LOAD MESSAGES ==========
function loadDrawerChat(isFirst) {
    if (!activeInvoice) return;

    fetch(`${BASE_URL}chat/getMessages/${activeInvoice}?after_id=${chatLastId}`)
    .then(r => r.json())
    .then(data => {
        if (data.status !== 'success') return;
        const msgs = data.messages;
        const body = document.getElementById('chatDrawerBody');
        if (!body) return;

        if (isFirst) {
            body.innerHTML = '';
            if (!msgs || msgs.length === 0) {
                body.innerHTML = '<div class="chat-empty-state"><i class="bi bi-chat-dots"></i><p>Belum ada pesan. Mulai sapaan pertama!</p></div>';
                return;
            }
            msgs.forEach(m => appendDrawerBubble(body, m, false));
            body.scrollTop = body.scrollHeight;
        } else {
            if (!msgs || msgs.length === 0) return;
            const empty = body.querySelector('.chat-empty-state');
            if (empty) empty.remove();
            msgs.forEach(m => appendDrawerBubble(body, m, true));
            body.scrollTop = body.scrollHeight;
        }

        if (msgs && msgs.length > 0) {
            chatLastId = msgs[msgs.length - 1].id;
        }
    })
    .catch(() => {});
}

// ========== RENDER BUBBLE ==========
function appendDrawerBubble(body, msg, animate) {
    const isMe     = msg.sender_type === 'kurir';
    const isSystem = msg.sender_type === 'system';
    const timeStr  = new Date(msg.created_at.replace(' ', 'T'))
                        .toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
    const wrap = document.createElement('div');

    if (isSystem) {
        wrap.className = 'bubble-wrap sys-wrap';
        wrap.innerHTML = `<div class="bubble">🔔 ${escHtml(msg.message)}<div class="bubble-time">${timeStr}</div></div>`;
    } else {
        wrap.className = `bubble-wrap ${isMe ? 'me-k' : 'other-k'}`;
        const avClass  = isMe ? 'av-k' : 'av-c';
        const avLabel  = isMe ? '🚴' : (msg.sender_name ? msg.sender_name[0].toUpperCase() : 'C');
        let imgHtml = '';
        if (msg.image) {
            imgHtml = `<div style="margin-bottom:5px;"><a href="${BASE_URL}uploads/chat/${msg.image}" target="_blank"><img src="${BASE_URL}uploads/chat/${msg.image}" style="max-width:200px; max-height:200px; border-radius:8px; display:block;"></a></div>`;
        }
        wrap.innerHTML = `
            <div class="bubble-avatar ${avClass}">${avLabel}</div>
            <div class="bubble-container">
                <div class="bubble-name">${isMe ? 'Anda' : escHtml(msg.sender_name)}</div>
                <div class="bubble">${imgHtml}${msg.message ? escHtml(msg.message) : ''}<div class="bubble-time">${timeStr}</div></div>
            </div>`;
    }

    if (animate) {
        wrap.style.opacity = '0';
        wrap.style.transform = 'translateY(8px)';
        body.appendChild(wrap);
        requestAnimationFrame(() => {
            wrap.style.transition = 'opacity .3s, transform .3s';
            wrap.style.opacity    = '1';
            wrap.style.transform  = 'translateY(0)';
        });
    } else {
        body.appendChild(wrap);
    }
}

// ========== SEND MESSAGE ==========
function updateDrawerImageLabel() {
    const fileInput = document.getElementById('drawerChatImage');
    const label = document.getElementById('drawerImageLabel');
    if (fileInput.files && fileInput.files[0]) {
        label.textContent = '📷 ' + fileInput.files[0].name;
        label.style.display = 'block';
    } else {
        label.style.display = 'none';
    }
}

function sendDrawerMsg() {
    const input = document.getElementById('drawerChatInput');
    const fileInput = document.getElementById('drawerChatImage');
    const btn   = document.getElementById('drawerSendBtn');
    const text  = input.value.trim();
    const file  = fileInput.files ? fileInput.files[0] : null;

    if (!activeInvoice) return;
    if (!text && !file) return;

    input.value  = '';
    fileInput.value = '';
    updateDrawerImageLabel();
    btn.disabled = true;

    const formData = new FormData();
    formData.append('invoice', activeInvoice);
    if (text) formData.append('message', text);
    if (file) formData.append('image', file);

    fetch(`${BASE_URL}chat/sendMessage`, {
        method:  'POST',
        body:    formData
    })
    .then(r => r.json())
    .then(data => {
        btn.disabled = false;
        if (data.status === 'success') loadDrawerChat(false);
    })
    .catch(() => { btn.disabled = false; });
}

// ========== HELPER ==========
function escHtml(s) {
    const d = document.createElement('div');
    d.textContent = s;
    return d.innerHTML;
}

// Close drawer on ESC
document.addEventListener('keydown', e => {
    if (e.key === 'Escape' && activeInvoice) closeChat();
});
</script>
<?= $this->endSection() ?>
