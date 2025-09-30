<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Chatbot TikTok Scraper</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 h-screen flex flex-col">

  <!-- Header -->
  <header class="bg-white shadow-md py-4 px-6 flex items-center justify-between">
    <h1 class="text-2xl font-bold text-gray-800">TikTok Scraper Chatbot</h1>
    <div class="flex items-center space-x-3">
      <span class="text-sm text-gray-500">Beta</span>
      <button class="rounded-full w-8 h-8 bg-gray-200 flex items-center justify-center">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 15c2.21 0 4.305.534 6.121 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0z"/>
        </svg>
      </button>
    </div>
  </header>

  <!-- Chat Container -->
  <main class="flex-1 overflow-y-auto p-6 bg-gray-50" id="chat-container">
    <!-- Chat messages will be appended here -->
  </main>

  <!-- Input Box -->
  <footer class="bg-white border-t p-4">
    <form id="chat-form" action="{{ route('chat.send') }}" method="POST" class="flex items-center space-x-2">
        @csrf
        <input 
            id="message" 
            name="message" 
            type="text" 
            placeholder="Ketik pesan atau keyword..." 
            class="flex-1 border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
        >
        <button 
            type="submit" 
            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg"
        >
            Kirim
        </button>
    </form>
  </footer>

  <!-- Script untuk menampilkan balasan -->
  <script>
    const chatForm = document.getElementById('chat-form');
    const chatContainer = document.getElementById('chat-container');
    const messageInput = document.getElementById('message');

    chatForm.addEventListener('submit', async function (e) {
      e.preventDefault();

      const userMessage = messageInput.value.trim();
      if (!userMessage) return;

      // tampilkan pesan user
      appendMessage('user', userMessage);

      // kirim ke backend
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
      const wrapper = document.createElement('div');
      wrapper.className = 'flex mb-4 ' + (sender === 'user' ? '' : 'justify-end');

      if (sender === 'user') {
        wrapper.innerHTML = `
          <div class="flex-shrink-0">
            <div class="w-8 h-8 bg-blue-500 text-white rounded-full flex items-center justify-center font-bold">U</div>
          </div>
          <div class="ml-3 bg-blue-500 text-white px-4 py-2 rounded-lg max-w-lg whitespace-pre-line">
            ${text}
          </div>
        `;
      } else {
        wrapper.innerHTML = `
          <div class="mr-3 bg-gray-200 text-gray-900 px-4 py-2 rounded-lg max-w-lg whitespace-pre-line">
            ${text}
          </div>
          <div class="flex-shrink-0">
            <div class="w-8 h-8 bg-gray-400 text-white rounded-full flex items-center justify-center font-bold">B</div>
          </div>
        `;
      }

      chatContainer.appendChild(wrapper);
      chatContainer.scrollTop = chatContainer.scrollHeight;
    }
  </script>

</body>
</html>
