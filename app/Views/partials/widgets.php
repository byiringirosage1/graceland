<a href="https://wa.me/<?= e(ltrim(env('WHATSAPP_NUMBER', '250788000000'), '+')) ?>?text=Hello%20Graceland%20Tourism" class="whatsapp-float" target="_blank" rel="noopener" aria-label="Chat on WhatsApp">
  <i class="fab fa-whatsapp"></i>
</a>

<button type="button" class="ai-chat-toggle" id="aiChatToggle" aria-label="Open AI assistant">
  <i class="fas fa-robot"></i>
</button>

<div class="ai-chat-panel" id="aiChatPanel" role="dialog" aria-label="AI Travel Assistant">
  <div class="ai-chat-header">
    <span><i class="fas fa-robot"></i> Travel Assistant</span>
    <button type="button" onclick="document.getElementById('aiChatPanel').classList.remove('open')" style="background:none;border:none;color:#fff;cursor:pointer;font-size:1.2rem;" aria-label="Close">&times;</button>
  </div>
  <div class="ai-chat-messages" id="aiChatMessages">
    <div class="ai-msg bot">Muraho! I'm your Graceland travel assistant. Ask me about gorilla trekking, safaris, visas, or trip planning.</div>
  </div>
  <form class="ai-chat-input" id="aiChatForm">
    <input type="text" id="aiChatInput" placeholder="Ask anything..." autocomplete="off" required aria-label="Message">
    <button type="submit" class="btn btn-primary" style="padding:0.6rem 1rem;border-radius:50%;"><i class="fas fa-paper-plane"></i></button>
  </form>
</div>
