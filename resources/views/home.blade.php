<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Chatbot TikTok Scraper</title>
  <script src="https://cdn.tailwindcss.com"></script>

  <style>
    /* === Perbaikan ukuran, warna, dan layout bubble === */

    .chat-row {
      display: flex;
      align-items: flex-end;
      margin-bottom: 1.25rem;
    }

    .chat-bubble {
      display: inline-block;
      width: fit-content;          /* menyesuaikan panjang teks */
      max-width: 65%;              /* batasi agar teks panjang tetap rapi */
      word-wrap: break-word;
      white-space: pre-wrap;
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.15);
      border-radius: 16px;
      padding: 0.75rem 1rem;
      font-size: 0.9rem;
      line-height: 1.4rem;
    }

    .user-bubble {
      background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
      border-bottom-right-radius: 4px;
      color: white;
    }

    .bot-bubble {
      background: #4b5563;
      border: 1px solid #6b7280;
      border-bottom-left-radius: 4px;
      color: #f9fafb;
    }

    .avatar {
      font-size: 0.875rem;
      font-weight: 600;
      width: 2.25rem;
      height: 2.25rem;
      border-radius: 9999px;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }

    .user-avatar {
      background-color: #3b82f6;
      color: white;
    }

    .bot-avatar {
      background-color: #4b5563;
      color: #e5e7eb;
    }
  </style>
</head>

<body class="bg-gradient-to-br from-gray-800 via-gray-700 to-gray-800 h-screen flex flex-col text-gray-100">

  <!-- Header -->
  <header class="bg-gray-700/80 backdrop-blur-md shadow-lg py-4 px-6 flex items-center justify-between border-b border-gray-600">
    <h1 class="text-2xl font-bold text-white">TikTok Scraper Chatbot</h1>
    <div class="flex items-center space-x-3">
      <span class="text-sm text-gray-200 bg-gray-600/50 px-2 py-1 rounded-full font-medium">Beta</span>
      <button class="rounded-full w-9 h-9 bg-gray-600 hover:bg-gray-500 flex items-center justify-center transition-colors duration-200">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 15c2.21 0 4.305.534 6.121 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0z"/>
        </svg>
      </button>
    </div>
  </header>

  <!-- Chat Container -->
  <main class="flex-1 overflow-y-auto p-6 bg-gray-800" id="chat-container">
    <div class="flex mb-6 justify-center">
      <div class="bg-gray-700/60 backdrop-blur-sm px-6 py-2 rounded-full text-gray-200 text-sm font-medium">
        Selamat datang! Ketik keyword TikTok untuk memulai scraping.
      </div>
    </div>
  </main>

  <!-- Input Box -->
  <footer class="bg-gray-800/80 backdrop-blur-md border-t border-gray-700 p-4 px-6">
    <form id="chat-form" action="{{ route('chat.send') }}" method="POST" class="flex items-center space-x-3">
      @csrf
      <input 
        id="message" 
        name="message" 
        type="text" 
        placeholder="Ketik pesan atau keyword..." 
        class="flex-1 border border-gray-600 bg-gray-700 text-gray-100 rounded-full px-5 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm transition-all duration-200 placeholder-gray-400"
      >
      <button 
        type="submit" 
        class="bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white px-6 py-3 rounded-full font-medium shadow-md hover:shadow-lg transition-all duration-200"
      >
        Kirim
      </button>
    </form>
  </footer>

  <!-- Script -->
  <script>
    const chatForm = document.getElementById('chat-form');
    const chatContainer = document.getElementById('chat-container');
    const messageInput = document.getElementById('message');

    chatForm.addEventListener('submit', async function (e) {
      e.preventDefault();

      const userMessage = messageInput.value.trim();
      if (!userMessage) return;

      appendMessage('user', userMessage);

      const formData = new FormData(chatForm);
      try {
        const response = await fetch(chatForm.action, {
          method: 'POST',
          headers: {
            'X-CSRF-TOKEN': formData.get('_token'),
            'Accept': 'application/json',
          },
          body: formData
        });

        const data = await response.json();
        appendMessage('bot', data.reply || "Tidak ada balasan.");
      } catch (error) {
        appendMessage('bot', "Terjadi error: " + error.message);
      }

      messageInput.value = '';
    });

    function appendMessage(sender, text) {
      const row = document.createElement('div');
      row.className = `chat-row ${sender === 'user' ? 'justify-end' : 'justify-start'}`;

      if (sender === 'user') {
        row.innerHTML = `
          <div class="chat-bubble user-bubble">${text}</div>
          <div class="avatar user-avatar ml-3">U</div>
        `;
      } else {
        row.innerHTML = `
          <div class="avatar bot-avatar mr-3">B</div>
          <div class="chat-bubble bot-bubble">${text}</div>
        `;
      }

      chatContainer.appendChild(row);
      chatContainer.scrollTop = chatContainer.scrollHeight;
    }
  </script>

</body>
</html>
