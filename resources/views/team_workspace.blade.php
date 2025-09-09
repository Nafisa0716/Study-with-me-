@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-indigo-100 via-pink-100 to-purple-200 p-10">
    <div class="max-w-6xl mx-auto space-y-8">

        {{-- Team Info --}}
        <div class="bg-white shadow-xl rounded-2xl p-6 border-2 border-purple-300">
            <h2 class="text-2xl font-bold text-purple-700 mb-4">Team Workspace</h2>
            <p class="text-gray-600">Team Members:</p>
            <div class="grid grid-cols-2 gap-4 mt-4">
                <div class="bg-gradient-to-r from-indigo-200 to-purple-200 rounded-xl p-4 shadow">
                    <p class="font-semibold">Alice</p>
                    <p class="text-sm text-gray-600">Joined: Jan 2025</p>
                </div>
                <div class="bg-gradient-to-r from-pink-200 to-yellow-200 rounded-xl p-4 shadow">
                    <p class="font-semibold">Bob</p>
                    <p class="text-sm text-gray-600">Joined: Jan 2025</p>
                </div>
            </div>
        </div>

        {{-- Workspace area --}}
        <div class="grid grid-cols-3 gap-6">

            {{-- Chat Box --}}
            <div class="col-span-1 bg-white shadow-xl rounded-2xl flex flex-col border-2 border-indigo-300">
                <div class="p-4 border-b text-lg font-semibold text-indigo-600">Chat</div>
                <div id="chat-box" class="flex-1 p-4 overflow-y-auto"></div>
                <div class="p-4 flex gap-2 border-t">
                    <input id="chat-input" type="text" class="flex-1 border rounded-lg px-3 py-2"
                           placeholder="Type a message...">
                    <button id="send-btn"
                        class="bg-indigo-500 text-white px-4 py-2 rounded-lg hover:bg-indigo-600">
                        Send
                    </button>
                </div>
            </div>

            {{-- Whiteboard --}}
            <div class="col-span-2 bg-white shadow-xl rounded-2xl border-2 border-pink-300">
                <div class="p-4 border-b text-lg font-semibold text-pink-600">Whiteboard</div>
                <canvas id="whiteboard" class="w-full h-[400px] rounded-b-2xl"></canvas>
            </div>
        </div>

        {{-- Playlist --}}
        <div class="bg-white shadow-xl rounded-2xl p-6 border-2 border-green-300">
            <h3 class="text-xl font-semibold text-green-600 mb-4">Study Playlist</h3>
            <form id="playlist-form" class="flex gap-2 mb-4">
                <input id="song-url" type="url" placeholder="Paste YouTube or Spotify link"
                       class="flex-1 border rounded-lg px-3 py-2">
                <button type="submit"
                        class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600">
                    Add
                </button>
            </form>
            <ul id="playlist" class="space-y-2"></ul>
        </div>
    </div>
</div>

{{-- Scripts --}}
<script src="https://js.pusher.com/8.4.0/pusher.min.js"></script>
<script src="{{ mix('js/app.js') }}"></script>
<script>
    // ===== Chat =====
    const chatBox = document.getElementById("chat-box");
    const chatInput = document.getElementById("chat-input");
    const sendBtn = document.getElementById("send-btn");

    sendBtn.addEventListener("click", () => {
        if (chatInput.value.trim() !== "") {
            fetch("{{ route('chat.send') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({ message: chatInput.value })
            });
            chatInput.value = "";
        }
    });

    window.Echo.channel('team-chat')
        .listen('ChatMessageSent', (e) => {
            const msg = document.createElement("div");
            msg.className = "p-2 bg-indigo-100 rounded mb-2";
            msg.textContent = `${e.user}: ${e.message}`;
            chatBox.appendChild(msg);
            chatBox.scrollTop = chatBox.scrollHeight;
        });

    // ===== Whiteboard =====
    const canvas = document.getElementById("whiteboard");
    const ctx = canvas.getContext("2d");
    canvas.width = canvas.offsetWidth;
    canvas.height = canvas.offsetHeight;

    let drawing = false;
    canvas.addEventListener("mousedown", () => drawing = true);
    canvas.addEventListener("mouseup", () => drawing = false);
    canvas.addEventListener("mousemove", (event) => {
        if (!drawing) return;
        fetch("{{ route('whiteboard.draw') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({ x: event.offsetX, y: event.offsetY })
        });
    });

    window.Echo.channel('team-whiteboard')
        .listen('WhiteboardDrawn', (e) => {
            ctx.fillStyle = "#ec4899"; // pink
            ctx.beginPath();
            ctx.arc(e.x, e.y, 3, 0, Math.PI * 2);
            ctx.fill();
        });

    // ===== Playlist =====
    const playlistForm = document.getElementById("playlist-form");
    const songUrlInput = document.getElementById("song-url");
    const playlist = document.getElementById("playlist");

    playlistForm.addEventListener("submit", (e) => {
        e.preventDefault();
        const url = songUrlInput.value.trim();
        if (!url) return;

        let embed = "";
        if (url.includes("youtube.com") || url.includes("youtu.be")) {
            const videoId = url.split("v=")[1] || url.split("/").pop();
            embed = `<iframe class="w-full h-48 rounded-lg" src="https://www.youtube.com/embed/${videoId}" allowfullscreen></iframe>`;
        } else if (url.includes("spotify.com")) {
            embed = `<iframe class="w-full h-20" src="${url}" frameborder="0" allow="encrypted-media"></iframe>`;
        }

        if (embed) {
            const li = document.createElement("li");
            li.innerHTML = embed;
            playlist.appendChild(li);
        }

        songUrlInput.value = "";
    });
</script>
@endsection

