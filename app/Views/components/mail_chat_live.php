<?php
// Live chat for mail conversations (poll + send without reload + typing indicator).
if (!isset($mail, $village, $mode, $other_username)) {
    return;
}
$liveCsrf = $_SESSION['csrf_token'] ?? '';
$typingText = __('screens.mail.typing_indicator', 'está a escrever...');
?>
<script type="text/javascript">
(function () {
    var cfg = {
        villageId: <?= (int) $village['id'] ?>,
        viewId: <?= (int) $mail['id'] ?>,
        mode: <?= json_encode((string) $mode) ?>,
        other: <?= json_encode((string) $other_username) ?>,
        csrf: <?= json_encode((string) $liveCsrf) ?>,
        typingText: <?= json_encode((string) $typingText) ?>
    };
    cfg.endpoint = 'game.php?village=' + cfg.villageId + '&screen=mail&ajax_action=';

    // Poll so enquanto o chat esta a ser usado (pagina visivel + atividade recente)
    var POLL_INTERVAL = 3000;
    var IDLE_AFTER = 45000;
    var TYPING_RESEND = 2000;
    var TYPING_STOP_DELAY = 1800;

    var form = document.getElementById('chatReplyForm');
    var textarea = document.getElementById('reply_message');
    var chatWindow = document.getElementById('chatWindow');
    var list = chatWindow ? chatWindow.querySelector('.mail-chat-messages') : null;
    var typingEl = document.getElementById('chatTyping');
    if (!list) {
        return;
    }

    var lastActivity = Date.now();
    var pollTimer = null;
    var polling = false;
    var typingActive = false;
    var lastTypingSent = 0;
    var typingStopTimer = null;

    function knownKeys() {
        var set = {};
        var nodes = list.querySelectorAll('.chat-bubble-wrapper');
        for (var i = 0; i < nodes.length; i++) {
            var k = nodes[i].getAttribute('data-key');
            if (k) { set[k] = true; }
        }
        return set;
    }

    function appendText(parent, text) {
        var parts = String(text).split(/\r?\n/);
        for (var i = 0; i < parts.length; i++) {
            if (i > 0) { parent.appendChild(document.createElement('br')); }
            if (parts[i] !== '') { parent.appendChild(document.createTextNode(parts[i])); }
        }
    }

    // Interpretacao minima de BBCode na bolha imediata (antes da confirmacao do servidor)
    function renderBbcode(parent, text) {
        var re = /\[(\/?)([a-z_*]+)(?:=([^\]]*))?\]/gi;
        var stack = [{ el: parent, tag: '' }];
        var last = 0;
        var m;
        while ((m = re.exec(text)) !== null) {
            if (m.index > last) {
                appendText(stack[stack.length - 1].el, text.slice(last, m.index));
            }
            last = re.lastIndex;
            var closing = m[1] === '/';
            var tag = m[2].toLowerCase();
            var val = m[3] || '';
            if (closing) {
                for (var i = stack.length - 1; i > 0; i--) {
                    if (stack[i].tag === tag) { stack.length = i; break; }
                }
                continue;
            }
            var el = null;
            if (tag === 'b' || tag === 'i' || tag === 'u' || tag === 's') {
                el = document.createElement(tag);
            } else if (tag === 'color' && /^[#a-zA-Z0-9(),.%\s-]+$/.test(val)) {
                el = document.createElement('span');
                el.style.color = val;
            } else if (tag === 'size' && !isNaN(parseInt(val, 10))) {
                el = document.createElement('span');
                el.style.fontSize = Math.max(5, Math.min(500, parseInt(val, 10))) + 'px';
            } else if (tag === 'quote') {
                el = document.createElement('div');
                el.style.borderLeft = '3px solid currentColor';
                el.style.paddingLeft = '6px';
                el.style.opacity = '0.85';
                if (val) {
                    var qa = document.createElement('div');
                    qa.style.fontStyle = 'italic';
                    qa.style.fontSize = '0.85em';
                    qa.textContent = val + ':';
                    el.appendChild(qa);
                }
            }
            // Outros tags (url, spoiler, player, ally, coord, img, table, unit...) mostram so o conteudo
            if (el) {
                stack[stack.length - 1].el.appendChild(el);
                stack.push({ el: el, tag: tag });
            }
        }
        if (last < text.length) {
            appendText(stack[stack.length - 1].el, text.slice(last));
        }
    }

    function buildBubble(msg) {
        var wrap = document.createElement('div');
        wrap.className = 'chat-bubble-wrapper ' + (msg.type === 'sent' ? 'sent' : 'received');
        wrap.setAttribute('data-key', String(msg.key || ''));
        if (msg.type !== 'sent') {
            var sender = document.createElement('span');
            sender.className = 'chat-bubble-sender';
            sender.textContent = msg.username || '';
            wrap.appendChild(sender);
        }
        var bubble = document.createElement('div');
        bubble.className = 'chat-bubble ' + (msg.type === 'sent' ? 'sent' : 'received');
        var text = document.createElement('div');
        text.className = 'chat-text';
        if (msg.plain !== undefined) {
            renderBbcode(text, msg.plain);
        } else {
            text.innerHTML = msg.html || '';
        }
        var time = document.createElement('div');
        time.className = 'chat-time';
        time.textContent = msg.time || '';
        bubble.appendChild(text);
        bubble.appendChild(time);
        wrap.appendChild(bubble);
        return wrap;
    }

    function scrollToBottom() {
        if (chatWindow) {
            chatWindow.scrollTop = chatWindow.scrollHeight;
        }
    }

    function renderMessages(messages, forceScroll) {
        if (!messages || !messages.length) {
            return;
        }
        var keys = knownKeys();
        var added = false;
        for (var i = 0; i < messages.length; i++) {
            var m = messages[i];
            if (!m || !m.key || keys[m.key]) {
                continue;
            }
            list.appendChild(buildBubble(m));
            keys[m.key] = true;
            added = true;
        }
        if (added || forceScroll) {
            scrollToBottom();
        }
    }

    function removeTemp(key) {
        var nodes = list.querySelectorAll('.chat-bubble-wrapper');
        for (var i = 0; i < nodes.length; i++) {
            var k = nodes[i].getAttribute('data-key') || '';
            if (k === key || (key === null && k.indexOf('tmp_') === 0)) {
                nodes[i].parentNode.removeChild(nodes[i]);
            }
        }
    }

    function setTyping(username) {
        if (!typingEl) {
            return;
        }
        if (username) {
            typingEl.textContent = username + ' ' + cfg.typingText;
            typingEl.style.display = 'block';
        } else {
            typingEl.style.display = 'none';
            typingEl.textContent = '';
        }
    }

    function showError(msg) {
        if (typeof UI !== 'undefined' && UI.ErrorMessage) {
            UI.ErrorMessage(msg);
        } else {
            alert(msg);
        }
    }

    function postAction(action, extra) {
        var body = new URLSearchParams();
        body.append('csrf_token', cfg.csrf);
        body.append('view', String(cfg.viewId));
        body.append('mode', cfg.mode);
        if (extra) {
            for (var k in extra) {
                if (Object.prototype.hasOwnProperty.call(extra, k)) {
                    body.append(k, extra[k]);
                }
            }
        }
        return fetch(cfg.endpoint + action, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
                'X-CSRF-Token': cfg.csrf,
                'X-Requested-With': 'XMLHttpRequest'
            },
            credentials: 'same-origin',
            body: body.toString()
        }).then(function (r) {
            return r.text().then(function (t) {
                try {
                    return JSON.parse(t);
                } catch (e) {
                    // Core antigo/sem acao AJAX: devolve HTML -> usar o POST normal
                    throw { notJson: true };
                }
            });
        });
    }

    function isActive() {
        return !document.hidden && (Date.now() - lastActivity < IDLE_AFTER);
    }

    function schedulePoll(delay) {
        if (pollTimer || polling || !isActive()) {
            return;
        }
        pollTimer = setTimeout(function () {
            pollTimer = null;
            poll();
        }, delay);
    }

    function wake() {
        lastActivity = Date.now();
        schedulePoll(POLL_INTERVAL);
    }

    function poll() {
        if (polling || !isActive()) {
            return;
        }
        polling = true;
        fetch(cfg.endpoint + 'chat_poll&view=' + cfg.viewId + '&mode=' + encodeURIComponent(cfg.mode), {
            credentials: 'same-origin',
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
            .then(function (r) { return r.json(); })
            .then(function (data) {
                if (!data || !data.success) {
                    return;
                }
                renderMessages(data.messages, false);
                setTyping(data.typing || '');
            })
            .catch(function () {})
            .then(function () {
                polling = false;
                if (isActive()) {
                    schedulePoll(POLL_INTERVAL);
                }
            });
    }

    function sendTyping(state) {
        postAction('chat_typing', { state: state }).catch(function () {});
    }

    function stopTyping() {
        clearTimeout(typingStopTimer);
        typingStopTimer = null;
        if (typingActive) {
            typingActive = false;
            sendTyping('stop');
        }
    }

    if (form && textarea) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            var text = textarea.value.trim();
            if (!text) {
                return;
            }
            wake();
            stopTyping();

            // Mostrar a mensagem logo; o envio segue em segundo plano
            textarea.value = '';
            var now = new Date();
            var hh = ('0' + now.getHours()).slice(-2);
            var mm = ('0' + now.getMinutes()).slice(-2);
            var tempKey = 'tmp_' + Date.now() + '_' + Math.random().toString(36).slice(2);
            list.appendChild(buildBubble({
                key: tempKey,
                type: 'sent',
                plain: text,
                time: hh + ':' + mm
            }));
            scrollToBottom();

            postAction('chat_send', { text: text })
                .then(function (data) {
                    if (data && data.success) {
                        removeTemp(null);
                        renderMessages(data.messages, true);
                        setTyping('');
                    } else {
                        removeTemp(tempKey);
                        if (!textarea.value.trim()) { textarea.value = text; }
                        showError((data && data.error) ? data.error : 'Erro ao enviar mensagem.');
                    }
                })
                .catch(function (err) {
                    removeTemp(tempKey);
                    if (err && err.notJson) {
                        // Fallback para o envio classico por formulario
                        if (!textarea.value.trim()) { textarea.value = text; }
                        form.submit();
                        return;
                    }
                    if (!textarea.value.trim()) { textarea.value = text; }
                    showError('Erro ao enviar mensagem.');
                });
        });

        textarea.addEventListener('input', function () {
            wake();
            if (textarea.value.trim() === '') {
                stopTyping();
                return;
            }
            var now = Date.now();
            if (!typingActive || now - lastTypingSent > TYPING_RESEND) {
                typingActive = true;
                lastTypingSent = now;
                sendTyping('start');
            }
            clearTimeout(typingStopTimer);
            typingStopTimer = setTimeout(stopTyping, TYPING_STOP_DELAY);
        });

        // Enter envia; Shift+Enter ou Ctrl+Enter fazem nova linha
        textarea.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' && !e.shiftKey && !e.ctrlKey && !e.altKey && !e.metaKey && !e.isComposing) {
                e.preventDefault();
                if (typeof form.requestSubmit === 'function') {
                    form.requestSubmit();
                } else if (typeof form.dispatchEvent === 'function') {
                    form.dispatchEvent(new Event('submit', { cancelable: true, bubbles: true }));
                }
            }
        });

        textarea.addEventListener('blur', stopTyping);
        window.addEventListener('beforeunload', function () {
            if (typingActive) {
                typingActive = false;
                sendTyping('stop');
            }
        });
    }

    // Retomar o poll quando o utilizador volta a mexer na pagina
    var activityEvents = ['mousemove', 'mousedown', 'keydown', 'touchstart', 'scroll', 'focus'];
    for (var i = 0; i < activityEvents.length; i++) {
        window.addEventListener(activityEvents[i], wake, { passive: true });
    }
    document.addEventListener('visibilitychange', function () {
        if (!document.hidden) {
            wake();
            schedulePoll(300);
        }
    });

    scrollToBottom();
    if (form && textarea) {
        schedulePoll(600);
    }
})();
</script>
