@if (session()->has('message'))
    <div id="message-container" class="hidden fixed top-0 left-0 right-0 flex items-center justify-center h-16 z-100">
        <div class="p-4 text-white rounded-lg" style="background-color: rgb(44, 62, 80);">
            {{ session('message') }}
        </div>
    </div>
    <script>
        const messageContainer = document.getElementById('message-container');
        messageContainer.classList.remove('hidden');

        setTimeout(() => {
            messageContainer.style.display = 'none';
        }, 3000); // 3 seconds
    </script>
@endif
