@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Chat</h2>

    <div id="messages" style="max-height: 300px; overflow-y: auto; border: 1px solid #ccc; padding: 10px;"></div>

    <form id="chat-form">
        @csrf
        <input type="text" id="message" name="message" placeholder="Type a message..." class="form-control" required>
        <button type="submit" class="btn btn-primary mt-2">Send</button>
    </form>
</div>

<script>
    async function loadMessages() {
        const res = await fetch('/messages');
        const messages = await res.json();
        const container = document.getElementById('messages');
        container.innerHTML = '';
        messages.reverse().forEach(m => {
            container.innerHTML += `<div><strong>${m.user.name}:</strong> ${m.message}</div>`;
        });
    }

    document.getElementById('chat-form').addEventListener('submit', async function(e) {
        e.preventDefault();
        const message = document.getElementById('message').value;

        const res = await fetch('/messages', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ message })
        });

        document.getElementById('message').value = '';
        loadMessages();
    });

    loadMessages();
    setInterval(loadMessages, 3000); // simple polling every 3 seconds
</script>
@endsection
