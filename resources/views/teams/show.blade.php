@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-indigo-200 via-purple-200 to-pink-100">
    <div class="w-full max-w-4xl bg-white bg-opacity-80 rounded-2xl shadow-2xl p-10 backdrop-blur-lg space-y-8">
        <!-- Team Info Frame -->
        <div class="rounded-2xl bg-white bg-opacity-60 border border-indigo-200 shadow p-6 mb-6">
            <h2 class="text-3xl font-extrabold text-indigo-700 mb-2 flex items-center gap-2">👥 {{ $team->name }}</h2>
            <div class="text-gray-600 mb-2">Owner: {{ $team->owner->name }}</div>
            <div class="text-gray-600 mb-2">Members: {{ $team->members->count() }} / {{ $team->max_members }}</div>
            <div class="text-gray-500">Courses: {{ $team->courses->pluck('code')->join(', ') }}</div>
        </div>
        <!-- Chat Box -->
        <div class="rounded-2xl bg-white bg-opacity-60 border border-indigo-200 shadow p-6 mb-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold text-indigo-700">💬 Team Chat</h3>
                <select id="chatTheme" class="rounded bg-indigo-100 px-2 py-1 font-semibold text-indigo-700" onchange="changeChatTheme()">
                    <option value="default">Default</option>
                    <option value="dark">Dark Mode</option>
                    <option value="retro">Retro</option>
                    <option value="bubble">Bubble</option>
                    <option value="party">Party</option>
                    <option value="study">Study</option>
                </select>
            </div>
            <div id="chatMessages" class="h-48 overflow-y-auto rounded-xl p-4 bg-indigo-50 mb-4"></div>
            <form id="chatForm" class="flex gap-2">
                <input id="chatInput" class="flex-1 rounded-xl border px-3 py-2" placeholder="Type a message..." />
                <button type="submit" class="rounded-xl bg-indigo-500 px-4 py-2 text-white font-bold shadow hover:bg-indigo-700 transition">Send</button>
            </form>
            <div class="flex gap-4 mt-4">
                <button type="button" onclick="openWhiteboard()" class="rounded-xl bg-purple-400 px-4 py-2 text-white font-bold shadow hover:bg-purple-600 transition flex items-center gap-2">
                    <span>📝</span> <span>Whiteboard</span>
                </button>
                <button type="button" onclick="openGroupCall()" class="rounded-xl bg-pink-400 px-4 py-2 text-white font-bold shadow hover:bg-pink-600 transition flex items-center gap-2">
                    <span>📞</span> <span>Group Call</span>
                </button>
            </div>
        </div>
        <!-- Real-Time Whiteboard Modal -->
        <div id="whiteboardModal" class="fixed inset-0 bg-black bg-opacity-60 flex items-center justify-center z-50 hidden">
            <div class="bg-white rounded-2xl p-8 shadow-2xl w-full max-w-2xl">
                <h3 class="text-xl font-bold text-indigo-700 mb-4 flex items-center gap-2">📝 Whiteboard</h3>
                <div class="flex gap-4 mb-2">
                    <button onclick="setTool('pen')" class="rounded bg-indigo-200 px-3 py-1 font-bold text-indigo-700">Pen</button>
                    <button onclick="setTool('eraser')" class="rounded bg-red-200 px-3 py-1 font-bold text-red-700">Eraser</button>
                    <button onclick="setTool('rect')" class="rounded bg-green-200 px-3 py-1 font-bold text-green-700">Rectangle</button>
                    <button onclick="setTool('circle')" class="rounded bg-yellow-200 px-3 py-1 font-bold text-yellow-700">Circle</button>
                    <button onclick="setTool('text')" class="rounded bg-pink-200 px-3 py-1 font-bold text-pink-700">Text</button>
                    <button onclick="clearWhiteboard()" class="rounded bg-gray-200 px-3 py-1 font-bold text-gray-700">Clear</button>
                </div>
                <canvas id="whiteboardCanvas" width="700" height="400" class="border rounded-xl bg-indigo-50 shadow-lg"></canvas>
                <div class="mt-4 flex justify-end">
                    <button type="button" onclick="closeWhiteboard()" class="rounded-xl bg-indigo-500 px-4 py-2 text-white font-bold shadow hover:bg-indigo-700 transition">Close</button>
                </div>
            </div>
        </div>
        <!-- Group Call Modal (hidden by default) -->
        <div id="groupCallModal" class="fixed inset-0 bg-black bg-opacity-60 flex items-center justify-center z-50 hidden">
            <div class="bg-white rounded-2xl p-8 shadow-2xl w-full max-w-xl text-center">
                <h3 class="text-xl font-bold text-pink-700 mb-4">Group Call</h3>
                <div id="callArea" class="flex flex-col items-center gap-4 mb-4">
                    <video id="localVideo" autoplay muted playsinline class="rounded-xl border w-64 h-40 bg-black"></video>
                    <div id="remoteVideos" class="flex gap-2"></div>
                </div>
                <div class="flex gap-4 justify-center">
                    <button type="button" onclick="startCall()" class="rounded-xl bg-green-500 px-4 py-2 text-white font-bold shadow hover:bg-green-700 transition">Start Call</button>
                    <button type="button" onclick="closeGroupCall()" class="rounded-xl bg-pink-500 px-4 py-2 text-white font-bold shadow hover:bg-pink-700 transition">Close</button>
                </div>
            </div>
        </div>
        <!-- Pomodoro Timer Section -->
        <div class="rounded-2xl bg-white bg-opacity-60 border border-red-200 shadow p-6 mb-6 flex flex-col items-center">
            <h3 class="text-xl font-bold text-red-500 mb-2 flex items-center gap-2">🍅 Pomodoro Timer</h3>
            <div class="flex gap-4 items-center mb-2">
                <span id="pomodoroTime" class="text-3xl font-extrabold text-red-600 font-mono">25:00</span>
                <button onclick="startPomodoro()" class="bg-red-500 text-white px-4 py-2 rounded-xl font-bold shadow hover:bg-red-700 transition">Start</button>
                <button onclick="resetPomodoro()" class="bg-gray-300 text-gray-700 px-4 py-2 rounded-xl font-bold shadow hover:bg-gray-400 transition">Reset</button>
            </div>
            <div id="pomodoroStatus" class="text-red-400 font-semibold mt-2">Ready to focus!</div>
        </div>
        <!-- Shared Notes Section -->
        <div class="rounded-2xl bg-white bg-opacity-60 border border-indigo-200 shadow p-6 mb-6">
            <h3 class="text-xl font-bold text-indigo-700 mb-4 flex items-center gap-2">📝 Shared Notes</h3>
            <form id="notesForm" class="flex gap-2 mb-4" enctype="multipart/form-data">
                <input id="noteInput" class="flex-1 rounded-xl border px-3 py-2" placeholder="Write a note..." />
                <input type="file" id="noteFile" accept="image/*,.pdf" class="rounded-xl border px-2 py-1" />
                <button type="submit" class="rounded-xl bg-indigo-500 px-4 py-2 text-white font-bold shadow hover:bg-indigo-700 transition">Upload</button>
            </form>
            <div id="notesList" class="space-y-2"></div>
        </div>
        <!-- Study Music Playlist -->
        <div class="rounded-2xl bg-white bg-opacity-60 border border-indigo-200 shadow p-6 mb-6">
            <h3 class="text-xl font-bold text-indigo-700 mb-4 flex items-center gap-2">🎶 Study Music Playlist</h3>
            <form id="playlistForm" class="flex gap-2 mb-4">
                <input id="playlistInput" class="flex-1 rounded-xl border px-3 py-2" placeholder="Add Spotify/YouTube link..." />
                <button type="submit" class="rounded-xl bg-green-500 px-4 py-2 text-white font-bold shadow hover:bg-green-700 transition">Add</button>
            </form>
            <div id="playlistLinks" class="space-y-2"></div>
        </div>
    </div>
</div>
<script>
    // Chat theme switcher
    function changeChatTheme() {
        renderChat();
    }
    // Chat AJAX
    const chatForm = document.getElementById('chatForm');
    const chatInput = document.getElementById('chatInput');
    const chatMessages = document.getElementById('chatMessages');
    let chatHistory = [];
    const teamId = "{{ $team->id }}";

    function fetchChatHistory() {
        fetch(`/chat/history/${teamId}`)
            .then(res => res.json())
            .then(data => {
                chatHistory = data;
                renderChat();
                chatMessages.scrollTop = chatMessages.scrollHeight;
            });
    }

    chatForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const message = chatInput.value.trim();
        if (!message) return;
        fetch('/chat/send', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                user: '{{ auth()->user()->name ?? "User" }}',
                message: message
            })
        })
        .then(res => res.json())
        .then(data => {
            chatInput.value = '';
            fetchChatHistory();
        });
    });

    function renderChat() {
        const theme = document.getElementById('chatTheme').value;
        chatMessages.innerHTML = '';
        chatHistory.forEach(msg => {
            let msgClass = '';
            let emoji = '';
            if (theme === 'dark') {
                msgClass = 'bg-gray-900 text-white border border-gray-700';
                emoji = '🌙';
            } else if (theme === 'retro') {
                msgClass = 'bg-yellow-200 text-pink-700 font-mono border border-pink-400';
                emoji = '🕹️';
            } else if (theme === 'bubble') {
                msgClass = 'bg-blue-200 text-blue-700 rounded-full px-3 py-1 border border-blue-400';
                emoji = '💬';
            } else if (theme === 'party') {
                msgClass = 'bg-gradient-to-r from-pink-400 via-yellow-300 to-green-300 text-white font-bold border border-pink-400';
                emoji = '🎉';
            } else if (theme === 'study') {
                msgClass = 'bg-indigo-100 text-indigo-700 border border-indigo-300';
                emoji = '📚';
            } else {
                msgClass = 'bg-indigo-50 text-indigo-700 border border-indigo-200';
                emoji = '💡';
            }
            chatMessages.innerHTML += `<div class='mb-2 ${msgClass}'><span class='font-bold'>${msg.user}:</span> ${msg.message} <span>${emoji}</span></div>`;
        });
    }

    document.getElementById('chatTheme').addEventListener('change', renderChat);

    // Fetch chat history on page load
    fetchChatHistory();
    // Real-time whiteboard (using AJAX polling for demo, can upgrade to Echo/Pusher)
    // Whiteboard tools
    let tool = 'pen';
    function setTool(t) { tool = t; }
    const canvas = document.getElementById('whiteboardCanvas');
    if (canvas) {
        const ctx = canvas.getContext('2d');
        let drawing = false, startX, startY;
        let savedImageData;
        canvas.addEventListener('mousedown', function(e) {
            drawing = true;
            startX = e.offsetX;
            startY = e.offsetY;
            if (tool === 'rect' || tool === 'circle') {
                savedImageData = ctx.getImageData(0, 0, canvas.width, canvas.height);
            }
        });
        canvas.addEventListener('mouseup', function(e) {
            if (!drawing) return;
            if (tool === 'rect') {
                ctx.putImageData(savedImageData, 0, 0);
                ctx.strokeStyle = '#6366f1';
                ctx.lineWidth = 3;
                ctx.strokeRect(startX, startY, e.offsetX - startX, e.offsetY - startY);
            } else if (tool === 'circle') {
                ctx.putImageData(savedImageData, 0, 0);
                ctx.strokeStyle = '#6366f1';
                ctx.lineWidth = 3;
                let radius = Math.sqrt(Math.pow(e.offsetX - startX, 2) + Math.pow(e.offsetY - startY, 2));
                ctx.beginPath();
                ctx.arc(startX, startY, radius, 0, 2 * Math.PI);
                ctx.stroke();
            }
            drawing = false;
        });
        canvas.addEventListener('mousemove', function(e) {
            if (!drawing) return;
            if (tool === 'pen') {
                ctx.strokeStyle = '#6366f1';
                ctx.lineWidth = 3;
                ctx.lineCap = 'round';
                ctx.beginPath();
                ctx.moveTo(startX, startY);
                ctx.lineTo(e.offsetX, e.offsetY);
                ctx.stroke();
                startX = e.offsetX;
                startY = e.offsetY;
            } else if (tool === 'eraser') {
                ctx.strokeStyle = '#fff';
                ctx.lineWidth = 20;
                ctx.lineCap = 'round';
                ctx.beginPath();
                ctx.moveTo(startX, startY);
                ctx.lineTo(e.offsetX, e.offsetY);
                ctx.stroke();
                startX = e.offsetX;
                startY = e.offsetY;
            }
        });
        canvas.addEventListener('dblclick', function(e) {
            if (tool === 'text') {
                const text = prompt('Enter text:');
                if (text) {
                    ctx.font = '20px Arial';
                    ctx.fillStyle = '#6366f1';
                    ctx.fillText(text, e.offsetX, e.offsetY);
                }
            }
        });
        // Poll for updates every second
        setInterval(() => {
            fetch('/whiteboard/get')
                .then(res => res.json())
                .then(data => {
                    // Redraw from server data (implement as needed)
                    // For demo, skip
                });
        }, 1000);
    }
    function clearWhiteboard() {
        if (canvas) ctx.clearRect(0, 0, canvas.width, canvas.height);
    }
    function openWhiteboard() { document.getElementById('whiteboardModal').style.display = 'flex'; }
    function closeWhiteboard() { document.getElementById('whiteboardModal').style.display = 'none'; }
    // Group call modal
    function openGroupCall() { document.getElementById('groupCallModal').style.display = 'flex'; }
    function closeGroupCall() { document.getElementById('groupCallModal').style.display = 'none'; }
    // Simple WebRTC group call (no signaling server, for demo only)
    let localStream;
    let peerConnections = {};
    function startCall() {
        navigator.mediaDevices.getUserMedia({ video: true, audio: true })
            .then(stream => {
                localStream = stream;
                document.getElementById('localVideo').srcObject = stream;
                // For demo: show local video only
                // For real group call, integrate signaling (Laravel Echo, Pusher, etc.)
                // and create/join rooms, exchange ICE candidates and SDP
                // This is a placeholder for demo purposes
                document.getElementById('remoteVideos').innerHTML = '<div class="text-gray-500">Remote video will appear here in real implementation.</div>';
            })
            .catch(err => {
                alert('Could not access camera/microphone: ' + err);
            });
    }
    // Pomodoro Timer Logic
    let pomodoroInterval;
    let pomodoroSeconds = 1500;
    function updatePomodoroDisplay() {
        const min = String(Math.floor(pomodoroSeconds / 60)).padStart(2, '0');
        const sec = String(pomodoroSeconds % 60).padStart(2, '0');
        document.getElementById('pomodoroTime').textContent = `${min}:${sec}`;
    }
    function startPomodoro() {
        document.getElementById('pomodoroStatus').textContent = 'Focus time!';
        clearInterval(pomodoroInterval);
        pomodoroInterval = setInterval(() => {
            if (pomodoroSeconds > 0) {
                pomodoroSeconds--;
                updatePomodoroDisplay();
            } else {
                clearInterval(pomodoroInterval);
                document.getElementById('pomodoroStatus').textContent = 'Break time! 🎉';
            }
        }, 1000);
    }
    function resetPomodoro() {
        clearInterval(pomodoroInterval);
        pomodoroSeconds = 1500;
        updatePomodoroDisplay();
        document.getElementById('pomodoroStatus').textContent = 'Ready to focus!';
    }
    document.addEventListener('DOMContentLoaded', updatePomodoroDisplay);
    // Shared Notes Logic
    let notes = [];
    const notesForm = document.getElementById('notesForm');
    const noteInput = document.getElementById('noteInput');
    const noteFile = document.getElementById('noteFile');
    const notesList = document.getElementById('notesList');
    notesForm.addEventListener('submit', function(e) {
        e.preventDefault();
        let noteText = noteInput.value.trim();
        let file = noteFile.files[0];
        let note = { text: noteText };
        if (file) {
            let reader = new FileReader();
            reader.onload = function(evt) {
                note.file = { name: file.name, url: evt.target.result };
                notes.push(note);
                renderNotes();
            };
            reader.readAsDataURL(file);
        } else {
            notes.push(note);
            renderNotes();
        }
        noteInput.value = '';
        noteFile.value = '';
    });
    function renderNotes() {
        notesList.innerHTML = '';
        notes.forEach(note => {
            let fileHtml = '';
            if (note.file) {
                if (note.file.name.endsWith('.pdf')) {
                    fileHtml = `<a href='${note.file.url}' target='_blank' class='text-indigo-600 underline'>📄 ${note.file.name}</a>`;
                } else {
                    fileHtml = `<img src='${note.file.url}' alt='${note.file.name}' class='h-20 rounded shadow' />`;
                }
            }
            notesList.innerHTML += `<div class='p-2 bg-indigo-50 rounded-xl shadow animate-fade-in-up mb-2'><div>${note.text}</div>${fileHtml}</div>`;
        });
    }
    // Study Music Playlist
    let playlist = [];
    const playlistForm = document.getElementById('playlistForm');
    const playlistInput = document.getElementById('playlistInput');
    const playlistLinks = document.getElementById('playlistLinks');
    playlistForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const link = playlistInput.value.trim();
        if (!link) return;
        playlist.push(link);
        renderPlaylist();
        playlistInput.value = '';
    });
    function renderPlaylist() {
        playlistLinks.innerHTML = '';
        playlist.forEach((link, idx) => {
            let embed = '';
            if (link.includes('youtube.com') || link.includes('youtu.be')) {
                // YouTube embed
                let videoId = link.split('v=')[1] || link.split('/').pop();
                if (videoId && videoId.includes('&')) videoId = videoId.split('&')[0];
                embed = `<iframe width='320' height='180' src='https://www.youtube.com/embed/${videoId}' frameborder='0' allow='autoplay; encrypted-media' allowfullscreen class='rounded-xl shadow'></iframe>`;
            } else if (link.includes('spotify.com')) {
                // Spotify embed
                let trackId = link.split('/track/')[1];
                if (trackId && trackId.includes('?')) trackId = trackId.split('?')[0];
                embed = `<iframe src='https://open.spotify.com/embed/track/${trackId}' width='320' height='80' frameborder='0' allowtransparency='true' allow='encrypted-media' class='rounded-xl shadow'></iframe>`;
            } else {
                embed = `<a href='${link}' target='_blank' class='text-indigo-600 underline'>${link}</a>`;
            }
            playlistLinks.innerHTML += `<div class='flex items-center gap-2 p-2 bg-indigo-50 rounded-xl shadow animate-slide-in'>${embed}<button onclick='removeSong(${idx})' class='ml-2 text-red-500 hover:text-red-700 font-bold'>✖</button></div>`;
        });
    }
    function removeSong(idx) {
        playlist.splice(idx, 1);
        renderPlaylist();
    }
</script>
<style>
    @keyframes slide-in {
        from { transform: translateY(40px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }
    .animate-slide-in {
        animation: slide-in 0.7s cubic-bezier(.68,-0.55,.27,1.55) both;
    }
    @keyframes fade-in-up {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in-up {
        animation: fade-in-up 0.7s ease-out both;
    }
</style>
@endsection








