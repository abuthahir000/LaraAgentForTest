<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>EduHelperAgent</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>
    <h1>EduHelperAgent</h1>

    <div id="chat-box"></div>

    <form id="chat-form">
        <input type="text" id="message"
               placeholder="Ask about Solar System, Fractions, or Water Cycle"
               required>
        <button type="submit">Send</button>
    </form>

    <script>
        const form = document.getElementById('chat-form');
        const box  = document.getElementById('chat-box');

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const msg = document.getElementById('message').value;

            box.innerHTML += `<p><strong>You:</strong> ${msg}</p>`;

            const res = await fetch("{{ route('chat.send') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({ message: msg }),
            });

            const data = await res.json();
            box.innerHTML += `<p><strong>EduHelperAgent:</strong> ${data.reply}</p>`;
            form.reset();
        });
    </script>
</body>
</html>
