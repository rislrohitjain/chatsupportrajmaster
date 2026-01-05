<?php
// 1. DATABASE CONFIGURATION
$host = 'localhost'; $db = 'airajmaster'; $user = 'root'; $pass = '';
try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (\PDOException $e) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') die(json_encode(['type' => 'error', 'content' => "DB Error"]));
}

// 2. HELPER FUNCTIONS
function callOllama($endpoint, $data) {
    $ch = curl_init("http://localhost:11434" . $endpoint);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    $res = curl_exec($ch); curl_close($ch);
    return json_decode($res, true);
}

function renderDataTable($json) {
    $html = "<table class='data-table'>";
    foreach ($json as $v) {
        $value = $v['Value'] ?? 'N/A';
        $label = ucwords(strtolower(str_replace('_',' ',$v["Key"] ?? 'Info')));
        $html .= "<tr><th>$label</th><td>" . htmlspecialchars($value) . "</td></tr>";
    }
    return $html . "</table>";
}

// 3. LOGIC FOR AJAX POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['query'])) {
    header('Content-Type: application/json');
    $query = trim($_POST['query']);
    $start = microtime(true);

    // Step A: Get Embeddings
    $emb = callOllama('/api/embeddings', ['model' => 'nomic-embed-text', 'prompt' => $query]);
    if (!isset($emb['embedding'])) {
        echo json_encode(['type' => 'error', 'content' => 'Ollama is offline.']); exit;
    }
    $qVec = $emb['embedding'];

    // Step B: Fetch Candidates (Hybrid Search: Text Match + Vector Scan)
    $kwd = '+' . str_replace(' ', ' +', preg_replace('/[^a-zA-Z0-9 ]/', '', $query));
    $stmt = $pdo->prepare("SELECT e.master_id, e.embedding FROM data_embeddings e 
                           JOIN master_data m ON e.master_id = m.id 
                           WHERE MATCH(m.content_text) AGAINST(:k IN BOOLEAN MODE) LIMIT 50");
    $stmt->execute(['k' => $kwd]);
    $rows = $stmt->fetchAll();
    
    if (count($rows) < 5) {
        $rows = $pdo->query("SELECT master_id, embedding FROM data_embeddings LIMIT 500")->fetchAll();
    }

    // Step C: Cosine Similarity Math
    $res = [];
    $nA = 0; foreach ($qVec as $v) $nA += $v * $v;
    $sA = sqrt($nA);

    foreach ($rows as $r) {
        $dB = @unserialize($r['embedding']);
        if (!is_array($dB)) continue;
        $dot = 0; $nB = 0;
        foreach ($qVec as $i => $v) {
            $valB = $dB[$i] ?? 0;
            $dot += $v * $valB;
            $nB += $valB * $valB;
        }
        if ($nB > 0) {
            $sim = $dot / ($sA * sqrt($nB));
            if ($sim > 0.40) $res[$r['master_id']] = $sim;
        }
    }
    arsort($res);
    $topHits = array_slice($res, 0, 5, true);

    // Step D: Generate Response
    if (empty($topHits)) {
        echo json_encode(['type' => 'ai', 'content' => "I couldn't find specific data for that. Try asking about a different district."]); exit;
    }

    $ids = implode(',', array_keys($topHits));
    $dataRows = $pdo->query("SELECT raw_json FROM master_data WHERE id IN ($ids) ORDER BY FIELD(id, $ids)")->fetchAll();
    
    // Logic: High confidence = Table, Low confidence = AI Synthesis
    if (reset($topHits) > 0.80) {
        $json = json_decode($dataRows[0]['raw_json'], true);
        $resp = ['type' => 'direct', 'content' => renderDataTable($json), 'next_question' => "Need more details on this?"];
    } else {
        $ctx = json_encode(array_column($dataRows, 'raw_json'));
        $prompt = "Context: $ctx\nQ: $query\nRule: Answer in 1 sentence. End with '###' and 1 follow-up question.";
        
        $ai = callOllama('/api/generate', ['model' => 'llama3.2:1b', 'prompt' => $prompt, 'stream' => false, 'options' => ['temperature' => 0.2]]);
        $parts = explode('###', ($ai['response'] ?? 'I found some data but cannot summarize it.'));
        
        $resp = [
            'type' => 'ai',
            'content' => trim($parts[0]),
            'next_question' => trim($parts[1] ?? 'What else would you like to know?')
        ];
    }

    $resp['time'] = round(microtime(true) - $start, 3);
    echo json_encode($resp); exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/icon?family=Material+Symbols+Outlined" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root { --bg: #131314; --panel: #1e1f20; --txt: #e3e3e3; --accent: #a8c7fa; --user-bg: #3c4043; }
        body { margin: 0; font-family: 'Outfit', sans-serif; background: var(--bg); color: var(--txt); height: 100vh; display: flex; flex-direction: column; }
        
        .header { padding: 15px 20px; background: var(--panel); display: flex; align-items: center; gap: 12px; border-bottom: 1px solid #444746; }
        .chat-container { flex: 1; overflow-y: auto; padding: 20px; display: flex; flex-direction: column; gap: 20px; scroll-behavior: smooth; }
        
        .message { display: flex; gap: 12px; max-width: 85%; animation: fadeIn 0.3s ease; }
        .user-msg { align-self: flex-end; flex-direction: row-reverse; }
        .msg-content { background: #282932; padding: 12px 16px; border-radius: 18px; font-size: 0.95rem; line-height: 1.5; }
        .user-msg .msg-content { background: var(--user-bg); border-bottom-right-radius: 4px; }
        .ai-msg .msg-content { border-bottom-left-radius: 4px; }

        .data-table { border-collapse: collapse; width: 100%; margin-top: 10px; font-size: 0.85rem; }
        .data-table th { text-align: left; padding: 6px; color: var(--accent); border-bottom: 1px solid #444; }
        .data-table td { padding: 6px; border-bottom: 1px solid #444; }

        .suggestion-btn { background: transparent; border: 1px solid var(--accent); color: var(--accent); padding: 6px 12px; border-radius: 15px; cursor: pointer; font-size: 0.8rem; margin-top: 8px; display: inline-block; }
        .suggestion-btn:hover { background: rgba(168, 199, 250, 0.1); }

        .input-area { padding: 20px; background: var(--bg); }
        .input-wrapper { display: flex; align-items: center; background: var(--panel); border-radius: 28px; padding: 8px 18px; border: 1px solid transparent; }
        .input-wrapper:focus-within { border-color: #555; }
        input { flex: 1; background: transparent; border: none; color: white; padding: 10px; outline: none; font-size: 1rem; }
        
        .loader { display: none; font-style: italic; color: #888; font-size: 0.8rem; margin-left: 55px; margin-bottom: 10px; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(5px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body>

<div class="header">
    <span class="material-symbols-outlined" style="color:var(--accent)">hub</span>
    <strong>AIRajMaster</strong>
</div>

<div class="chat-container" id="chatBox">
    <div class="message ai-msg">
        <div class="msg-content">Welcome! I have access to Rajasthan's master data. How can I assist you today?</div>
    </div>
</div>

<div id="loading" class="loader">Thinking...</div>

<div class="input-area">
    <div class="input-wrapper">
        <input type="text" id="userInput" placeholder="Ask about districts, stats..." onkeypress="if(event.key==='Enter') send()">
        <button onclick="send()" style="background:none; border:none; color:var(--accent); cursor:pointer;">
            <span class="material-symbols-outlined">send</span>
        </button>
    </div>
</div>

<script>
async function send(text = null) {
    const input = document.getElementById('userInput');
    const query = text || input.value.trim();
    if(!query) return;

    addMsg(query, 'user');
    input.value = '';
    document.getElementById('loading').style.display = 'block';

    try {
        const fd = new FormData();
        fd.append('query', query);
        
        const res = await fetch('', { method: 'POST', body: fd });
        const data = await res.json();
        
        addMsg(data.content, 'ai', data.next_question);
    } catch (e) {
        addMsg("Error connecting to server.", 'ai');
    } finally {
        document.getElementById('loading').style.display = 'none';
    }
}

function addMsg(content, sender, suggestion = null) {
    const chatBox = document.getElementById('chatBox');
    const div = document.createElement('div');
    div.className = `message ${sender}-msg`;
    
    let html = `<div class="msg-content">${content}`;
    if(suggestion) {
        html += `<br><button class="suggestion-btn" onclick="send('${suggestion}')">${suggestion}</button>`;
    }
    html += `</div>`;
    
    div.innerHTML = html;
    chatBox.appendChild(div);
    chatBox.scrollTop = chatBox.scrollHeight;
}
</script>
</body>
</html>