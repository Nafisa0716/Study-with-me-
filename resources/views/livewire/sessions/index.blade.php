<x-layouts.app :title="__('Sessions - '.$team->name)">
    <div class="mx-auto max-w-4xl space-y-6">
        @if (session('status'))
            <div class="rounded bg-green-100 px-4 py-2 text-green-900">{{ session('status') }}</div>
        @endif

        <div class="rounded border p-4">
            <div class="mb-2 text-lg font-semibold">Create session</div>
            <form method="post" action="{{ route('teams.sessions.store', $team) }}" class="grid gap-3 md:grid-cols-3">
                @csrf
                <input name="topic" placeholder="Topic (optional)" class="rounded border px-3 py-2 md:col-span-3" />
                <div>
                    <label class="block text-sm font-medium">Starts at</label>
                    <input type="datetime-local" name="starts_at" class="w-full rounded border px-3 py-2" />
                </div>
                <div>
                    <label class="block text-sm font-medium">Ends at</label>
                    <input type="datetime-local" name="ends_at" class="w-full rounded border px-3 py-2" />
                </div>
                <div class="flex items-end">
                    <button class="rounded bg-indigo-600 px-4 py-2 text-white">Create</button>
                </div>
            </form>
        </div>

        <div class="grid gap-4">
            @foreach ($sessions as $session)
                <div class="rounded border p-4">
                    <div class="font-semibold">{{ $session->topic ?: 'Untitled session' }}</div>
                    <div class="text-sm text-gray-600">Participants: {{ $session->participants->count() }}</div>
                    <div class="text-sm">Points leaderboard:
                        @php $leaders = \App\Models\SessionPoint::where('study_session_id',$session->id)->with('user')->orderByDesc('points')->limit(5)->get(); @endphp
                        <ul class="ml-4 list-disc">
                            @foreach ($leaders as $row)
                                <li>{{ optional($row->user)->name }} - {{ $row->points }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="text-sm">{{ optional($session->starts_at)->toDayDateTimeString() }} - {{ optional($session->ends_at)->toDayDateTimeString() }}</div>
                    <details class="mt-3">
                        <summary class="cursor-pointer text-indigo-700">Collaborative whiteboard</summary>
                        <div class="mt-2 space-y-2">
                            <div class="flex items-center gap-2">
                                <label class="text-sm">Tool:</label>
                                <select id="wb-tool-{{ $session->id }}" class="rounded border px-2 py-1">
                                    <option value="draw">Pen</option>
                                    <option value="erase">Eraser</option>
                                    <option value="shape">Rectangle</option>
                                    <option value="text">Text</option>
                                    <option value="undo">Undo</option>
                                    <option value="clear">Clear</option>
                                </select>
                                <label class="text-sm">Color:</label>
                                <input type="color" id="wb-color-{{ $session->id }}" value="#1f2937" />
                                <label class="text-sm">Size:</label>
                                <input type="range" id="wb-size-{{ $session->id }}" min="2" max="20" value="4" />
                                <button type="button" class="rounded bg-red-600 px-3 py-1 text-white" onclick="window.whiteboardClear{{ $session->id }}()">Clear</button>
                            </div>
                            <canvas id="wb-{{ $session->id }}" width="800" height="400" class="w-full rounded border bg-white"></canvas>
                        </div>
                    </details>
                    <details class="mt-3">
                        <summary class="cursor-pointer text-indigo-700">Open chat</summary>
                        <div class="mt-2 space-y-2">
                            <form method="post" action="{{ route('sessions.messages.store', $session) }}" class="flex gap-2" onsubmit="return ajaxPost(event,this,()=>{ this.reset(); })">
                                @csrf
                                <input name="message" placeholder="Type a message" class="flex-1 rounded border px-3 py-2" required />
                                <select name="theme" class="rounded border px-2 py-2">
                                    <option value="classic">Classic</option>
                                    <option value="space">Space</option>
                                    <option value="candy">Candy</option>
                                </select>
                                <button class="rounded bg-indigo-600 px-3 py-2 text-white">Send</button>
                            </form>
                            <div id="chat-{{ $session->id }}" class="max-h-64 overflow-auto rounded border p-2 text-sm"></div>
                        </div>
                    </details>
                    <details class="mt-3">
                        <summary class="cursor-pointer text-indigo-700">Session music</summary>
                        <div class="mt-2 space-y-2">
                            <form method="post" action="{{ route('sessions.playlist.store', $session) }}" class="grid gap-2 md:grid-cols-3" onsubmit="return ajaxPost(event,this,()=>{ this.reset(); })">
                                @csrf
                                <input name="title" placeholder="Title" class="rounded border px-3 py-2" required />
                                <input name="artist" placeholder="Artist (optional)" class="rounded border px-3 py-2" />
                                <input name="url" placeholder="Audio URL" class="rounded border px-3 py-2 md:col-span-2" required />
                                <button class="rounded bg-indigo-600 px-3 py-2 text-white">Add</button>
                            </form>
                            <div class="space-y-2">
                                @foreach ($session->playlistSongs as $song)
                                    <div class="rounded border p-2">
                                        <div class="text-sm font-medium">{{ $song->title }} <span class="text-gray-500">{{ $song->artist }}</span></div>
                                        <audio src="{{ $song->url }}" controls class="mt-1 w-full"></audio>
                                        <form method="post" action="{{ route('sessions.playlist.destroy', [$session, $song]) }}" onsubmit="return ajaxPost(event,this,()=>{ this.closest('.rounded').remove(); })">
                                            @csrf
                                            @method('DELETE')
                                            <button class="mt-1 rounded bg-red-600 px-2 py-1 text-xs text-white">Remove</button>
                                        </form>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </details>

                    <details class="mt-3">
                        <summary class="cursor-pointer text-indigo-700">Shared notes</summary>
                        <div class="mt-2 space-y-2">
                            <form method="post" action="{{ route('sessions.notes.store', $session) }}" enctype="multipart/form-data" class="grid gap-2 md:grid-cols-3" onsubmit="return ajaxPost(event,this,()=>{ this.reset(); })">
                                @csrf
                                <select name="type" class="rounded border px-2 py-2">
                                    <option value="link">Link</option>
                                    <option value="text">Text</option>
                                    <option value="upload">Upload</option>
                                </select>
                                <input name="content" placeholder="Paste YouTube/Google link or text" class="rounded border px-3 py-2 md:col-span-2" />
                                <input type="file" name="file" class="md:col-span-2" />
                                <button class="rounded bg-indigo-600 px-3 py-2 text-white">Add</button>
                            </form>
                            <div class="space-y-2">
                                @foreach ($session->notes as $note)
                                    <div class="rounded border p-2">
                                        @if ($note->type === 'link')
                                            <a class="text-indigo-700" href="{{ $note->content }}" target="_blank">{{ $note->content }}</a>
                                        @elseif ($note->type === 'upload')
                                            <a class="text-indigo-700" href="{{ Storage::disk('public')->url($note->file_path) }}" target="_blank">Download file</a>
                                        @else
                                            <div>{{ $note->content }}</div>
                                        @endif
                                        <form method="post" action="{{ route('sessions.notes.destroy', [$session, $note]) }}" onsubmit="return ajaxPost(event,this,()=>{ this.closest('.rounded').remove(); })">
                                            @csrf
                                            @method('DELETE')
                                            <button class="mt-1 rounded bg-red-600 px-2 py-1 text-xs text-white">Remove</button>
                                        </form>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </details>

                    <details class="mt-3">
                        <summary class="cursor-pointer text-indigo-700">Pomodoro</summary>
                        <div class="mt-2 space-y-2">
                            <form method="post" action="{{ route('sessions.pomodoro.start', $session) }}" class="flex flex-wrap items-end gap-2" onsubmit="return ajaxPost(event,this)">
                                @csrf
                                <label class="text-sm">Work</label>
                                <input type="number" name="work_minutes" min="5" max="120" class="w-20 rounded border px-2 py-1" placeholder="25" />
                                <label class="text-sm">Break</label>
                                <input type="number" name="break_minutes" min="1" max="60" class="w-20 rounded border px-2 py-1" placeholder="5" />
                                <button class="rounded bg-green-600 px-3 py-2 text-white">Start</button>
                            </form>
                            <div id="pomodoro-{{ $session->id }}" class="rounded border p-3">
                                <div class="font-semibold">Shared timer</div>
                                <div class="text-2xl" data-remaining>--:--</div>
                                <div class="mt-2 flex gap-2" data-controls hidden>
                                    <form method="post" data-action="pause" action="#">@csrf<button class="rounded bg-yellow-500 px-3 py-1 text-white">Pause</button></form>
                                    <form method="post" data-action="resume" action="#">@csrf<button class="rounded bg-blue-600 px-3 py-1 text-white">Resume</button></form>
                                    <form method="post" data-action="cancel" action="#">@csrf<button class="rounded bg-red-600 px-3 py-1 text-white">Cancel</button></form>
                                </div>
                                <div class="mt-2" data-cat hidden>🐱🎉 Great job!</div>
                            </div>
                        </div>
                    </details>
                    <script>
                        window.initEcho && window.initEcho();
                        (function(){
                            const box = document.getElementById('chat-{{ $session->id }}');
                            if (!box) return;
                            if (!window.Echo) return;
                            window.Echo.private('sessions.{{ $session->id }}')
                                .listen('ChatMessageSent', (e) => {
                                    const wrap = document.createElement('div');
                                    wrap.className = 'rounded px-2 py-1 mt-1 ' + (e.theme === 'candy' ? 'bg-pink-100' : (e.theme === 'space' ? 'bg-indigo-100' : 'bg-gray-100'));
                                    wrap.textContent = e.user.name + ': ' + e.message;
                                    box.appendChild(wrap);
                                    box.scrollTop = box.scrollHeight;
                                });
                            // Whiteboard setup
                            const canvas = document.getElementById('wb-{{ $session->id }}');
                            const toolSel = document.getElementById('wb-tool-{{ $session->id }}');
                            const colorSel = document.getElementById('wb-color-{{ $session->id }}');
                            const sizeSel = document.getElementById('wb-size-{{ $session->id }}');
                            if (!canvas) return;
                            const ctx = canvas.getContext('2d');
                            // Load existing events to reconstruct
                            fetch('{{ route('sessions.whiteboard.index', $session) }}').then(r=>r.json()).then(list=>{
                                for (const e of list){
                                    if (e.type==='draw') drawSegment(e.payload.from,e.payload.to,e.payload.color,e.payload.size);
                                    if (e.type==='erase') eraseAt(e.payload.at,e.payload.size);
                                    if (e.type==='shape') drawRect(e.payload.a,e.payload.b,e.payload.color,e.payload.size);
                                    if (e.type==='text') drawText(e.payload.at,e.payload.text,e.payload.color,e.payload.size);
                                }
                            });
                            let drawing = false; let last = null;
                            async function emit(type, payload){
                                await fetch('{{ route('sessions.whiteboard.store', $session) }}', {
                                    method: 'POST',
                                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                                    body: JSON.stringify({ type, payload })
                                });
                            }
                            const history = [];
                            function pushHistory(entry){ history.push(entry); }
                            function drawSegment(from, to, color, size){
                                ctx.strokeStyle = color; ctx.lineWidth = size; ctx.lineCap = 'round';
                                ctx.beginPath(); ctx.moveTo(from.x, from.y); ctx.lineTo(to.x, to.y); ctx.stroke();
                                pushHistory({type:'segment', from, to, color, size});
                            }
                            function eraseAt(point, size){
                                ctx.clearRect(point.x - size/2, point.y - size/2, size, size);
                                pushHistory({type:'erase', at: point, size});
                            }
                            function drawRect(a, b, color, size){
                                const x = Math.min(a.x,b.x), y = Math.min(a.y,b.y);
                                const w = Math.abs(a.x-b.x), h = Math.abs(a.y-b.y);
                                ctx.strokeStyle = color; ctx.lineWidth = size; ctx.strokeRect(x,y,w,h);
                                pushHistory({type:'rect', a, b, color, size});
                            }
                            function drawText(at, text, color, size){
                                ctx.fillStyle = color; ctx.font = (size*4)+'px sans-serif'; ctx.fillText(text, at.x, at.y);
                                pushHistory({type:'text', at, text, color, size});
                            }
                            function clearAll(){ ctx.clearRect(0,0,canvas.width,canvas.height); history.length=0; }
                            function redrawAll(){
                                ctx.clearRect(0,0,canvas.width,canvas.height);
                                for (const e of history){
                                    if (e.type==='segment') drawSegment(e.from,e.to,e.color,e.size);
                                    if (e.type==='erase') eraseAt(e.at,e.size);
                                    if (e.type==='rect') drawRect(e.a,e.b,e.color,e.size);
                                    if (e.type==='text') drawText(e.at,e.text,e.color,e.size);
                                }
                            }
                            function getPos(evt){ const r = canvas.getBoundingClientRect(); return { x: evt.clientX - r.left, y: evt.clientY - r.top }; }

                            canvas.addEventListener('mousedown', (e)=>{ drawing = true; last = getPos(e); });
                            canvas.addEventListener('mousemove', (e)=>{
                                if(!drawing) return; const now = getPos(e);
                                const tool = toolSel.value; const color = colorSel.value; const size = parseInt(sizeSel.value, 10);
                                if (tool === 'draw') { drawSegment(last, now, color, size); emit('draw', { from:last, to:now, color, size }); }
                                if (tool === 'erase') { eraseAt(now, size*2); emit('erase', { at: now, size: size*2 }); }
                                last = now;
                            });
                            canvas.addEventListener('click', (e)=>{
                                const tool = toolSel.value; const color = colorSel.value; const size = parseInt(sizeSel.value, 10);
                                const at = getPos(e);
                                if (tool==='text'){
                                    const text = prompt('Enter text');
                                    if (text){ drawText(at, text, color, size); emit('text', { at, text, color, size }); }
                                } else if (tool==='shape'){
                                    if (!last){ last = at; } else { drawRect(last, at, color, size); emit('shape', { a:last, b:at, color, size }); last = null; }
                                } else if (tool==='undo'){
                                    history.pop(); redrawAll(); emit('undo', {});
                                }
                            });
                            window.addEventListener('mouseup', ()=>{ drawing = false; last = null; });
                            window.whiteboardClear{{ $session->id }} = function(){ clearAll(); emit('clear', {}); };

                            window.Echo.private('sessions.{{ $session->id }}')
                                .listen('WhiteboardUpdated', (e) => {
                                    if (e.type === 'draw') drawSegment(e.payload.from, e.payload.to, e.payload.color, e.payload.size);
                                    if (e.type === 'erase') eraseAt(e.payload.at, e.payload.size);
                                    if (e.type === 'shape') drawRect(e.payload.a, e.payload.b, e.payload.color, e.payload.size);
                                    if (e.type === 'text') drawText(e.payload.at, e.payload.text, e.payload.color, e.payload.size);
                                    if (e.type === 'undo') { history.pop(); redrawAll(); }
                                    if (e.type === 'clear') clearAll();
                                });
                            // Pomodoro updates
                            const pod = document.getElementById('pomodoro-{{ $session->id }}');
                            const rem = pod?.querySelector('[data-remaining]');
                            const controls = pod?.querySelector('[data-controls]');
                            const cat = pod?.querySelector('[data-cat]');
                            let endTime = null; let paused = false;
                            function update(){
                                if (!rem || !endTime || paused) return;
                                const leftMs = Math.max(0, endTime - Date.now());
                                const m = Math.floor(leftMs/60000), s = Math.floor((leftMs%60000)/1000);
                                rem.textContent = String(m).padStart(2,'0')+':'+String(s).padStart(2,'0');
                                if (leftMs <= 0) { cat.hidden = false; }
                                requestAnimationFrame(update);
                            }
                            window.Echo.private('sessions.{{ $session->id }}')
                                .listen('PomodoroUpdated', (e)=>{
                                    controls.hidden = false;
                                    cat.hidden = true;
                                    paused = e.status === 'paused';
                                    if (e.status === 'running' && e.started_at) {
                                        const workMs = (e.work_minutes||25) * 60000;
                                        const startedAt = new Date(e.started_at).getTime();
                                        endTime = startedAt + workMs;
                                        update();
                                    }
                                    if (e.status === 'cancelled') { endTime = null; rem.textContent = '--:--'; }
                                    // Wire control form actions dynamically
                                    const pauseForm = pod.querySelector('form[data-action="pause"]');
                                    const resumeForm = pod.querySelector('form[data-action="resume"]');
                                    const cancelForm = pod.querySelector('form[data-action="cancel"]');
                                    if (pauseForm) pauseForm.action = '{{ url('sessions/'.$session->id.'/pomodoro') }}/'+e.id+'/pause';
                                    if (resumeForm) resumeForm.action = '{{ url('sessions/'.$session->id.'/pomodoro') }}/'+e.id+'/resume';
                                    if (cancelForm) cancelForm.action = '{{ url('sessions/'.$session->id.'/pomodoro') }}/'+e.id+'/cancel';
                                    if (pauseForm) pauseForm.onsubmit = (ev)=>ajaxPost(ev,pauseForm);
                                    if (resumeForm) resumeForm.onsubmit = (ev)=>ajaxPost(ev,resumeForm);
                                    if (cancelForm) cancelForm.onsubmit = (ev)=>ajaxPost(ev,cancelForm);
                                });
                            window.ajaxPost = async (ev, form, done)=>{
                                ev.preventDefault();
                                const fd = new FormData(form);
                                const res = await fetch(form.action, { method: form.method || 'POST', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }, body: fd });
                                if (res.ok && done) done();
                                return false;
                            };
                        })();
                    </script>
                </div>
            @endforeach
        </div>

        {{ $sessions->links() }}
    </div>
</x-layouts.app>


