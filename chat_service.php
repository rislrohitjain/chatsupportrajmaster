<style>
    /* ... Your existing #chat-launcher styles ... */
    #chat-launcher {
        position: fixed; bottom: 20px; right: 20px;
        width: 60px; height: 60px; border-radius: 50%;
        background: linear-gradient(135deg, #4285f4, #d96570);
        color: white; border: none; cursor: pointer;
        box-shadow: 0 4px 15px rgba(0,0,0,0.3);
        z-index: 9999; display: flex; align-items: center; justify-content: center;
        transition: transform 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    #chat-window {
        position: fixed; bottom: 90px; right: 20px;
        width: 400px; height: 600px; max-height: 80vh;
        background: #131314; border-radius: 16px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.5);
        display: none; flex-direction: column;
        z-index: 9999; overflow: hidden;
        border: 1px solid #444746;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    /* New Title Bar Styles */
    #chat-header {
        background: #1e1e1f;
        padding: 10px 15px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid #444746;
        color: white;
    }

    .header-controls button {
        background: none; border: none; color: #c4c7c5;
        cursor: pointer; padding: 4px; border-radius: 4px;
        transition: background 0.2s; margin-left: 4px;
    }

    .header-controls button:hover { background: #333537; color: white; }

    /* Maximized State */
    #chat-window.maximized {
        width: 100% !important; height: 100% !important;
        bottom: 0 !important; right: 0 !important;
        max-height: 100vh !important; border-radius: 0;
    }

    /* Minimized State (Small bar only) */
    #chat-window.minimized { height: 45px !important; overflow: hidden; }
</style>

<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />

<button id="chat-launcher" onclick="toggleChat()">
    <span class="material-symbols-outlined" id="chat-icon">smart_toy</span>
</button>

<div id="chat-window">
    <div id="chat-header">
        <span style="font-size: 14px; font-weight: 500; font-family: sans-serif;">AI Assistant</span>
        <div class="header-controls">
            <button onclick="minimizeChat()" title="Minimize">
                <span class="material-symbols-outlined" style="font-size: 18px;">remove</span>
            </button>
            <button onclick="maximizeChat()" title="Toggle Fullscreen">
                <span class="material-symbols-outlined" style="font-size: 18px;" id="max-icon">fullscreen</span>
            </button>
            <button onclick="toggleChat()" title="Close">
                <span class="material-symbols-outlined" style="font-size: 18px;">close</span>
            </button>
        </div>
    </div>
    <iframe src="chat_widget.php" style="width:100%; flex-grow: 1; border:none;"></iframe>
</div>

<script>
    const win = document.getElementById('chat-window');
    const icon = document.getElementById('chat-icon');
    const maxIcon = document.getElementById('max-icon');

    function toggleChat() {
        if (win.style.display === 'none' || win.style.display === '') {
            win.style.display = 'flex';
            win.classList.remove('minimized'); // Ensure it's not minimized when opening
            icon.innerText = 'close';
        } else {
            win.style.display = 'none';
            icon.innerText = 'smart_toy';
        }
    }

    function minimizeChat() {
        win.classList.toggle('minimized');
    }

    function maximizeChat() {
        win.classList.toggle('maximized');
        maxIcon.innerText = win.classList.contains('maximized') ? 'fullscreen_exit' : 'fullscreen';
    }
</script>