@extends('layouts.app')

@section('content')
<div class="bg-white rounded-2xl shadow-lg p-8">
    <h1 class="text-3xl font-bold text-green-700 mb-6">➕ Create New Quiz</h1>

    <!-- ✅ Fixed route with team id -->
    <form action="{{ route('quizzes.store', $team->id) }}" method="POST" id="quiz-create-form">
        @csrf
        <div class="mb-6">
            <label class="block text-purple-700 font-bold">Quiz Title</label>
            <input type="text" name="title" required
                   class="w-full px-4 py-2 border-2 border-purple-300 rounded-lg focus:ring-2 focus:ring-purple-400">
        </div>

        <div id="questions-area" class="mb-6">
            <h2 class="text-lg font-bold text-pink-600 mb-2">Add Questions</h2>
        </div>
        <button type="button" id="add-question-btn" class="bg-gradient-to-r from-pink-400 to-purple-400 text-white px-4 py-2 rounded-lg shadow hover:scale-105 transition mb-4">➕ Add Question</button>

        <button type="submit"
                class="bg-gradient-to-r from-green-400 to-green-600 text-white px-6 py-2 rounded-lg shadow hover:scale-105 transition font-bold">
            💾 Save Quiz
        </button>
    </form>

    <script>
    let qIndex = 0;
    document.getElementById('add-question-btn').onclick = function() {
        qIndex++;
        const area = document.getElementById('questions-area');
        const qDiv = document.createElement('div');
        qDiv.className = 'mb-6 p-6 border-2 border-indigo-300 rounded-xl bg-indigo-50';
        let html = `
            <label class='block font-semibold text-indigo-700 mb-2'>Question</label>
            <input type='text' name='questions[__INDEX__][question]' required class='w-full px-4 py-2 border-2 border-indigo-300 rounded mb-4'/>
            <div class='mb-2'>
                <label class='block text-indigo-600 mb-2'>Options (mark correct)</label>
                <div class='grid grid-cols-2 gap-4'>
                    <div><input type='text' name='questions[__INDEX__][options][]' required placeholder='Option 1' class='px-3 py-2 border-2 border-indigo-200 rounded w-full mb-2'/><br/><input type='radio' name='questions[__INDEX__][correct_index]' value='0'/> Correct</div>
                    <div><input type='text' name='questions[__INDEX__][options][]' required placeholder='Option 2' class='px-3 py-2 border-2 border-indigo-200 rounded w-full mb-2'/><br/><input type='radio' name='questions[__INDEX__][correct_index]' value='1'/> Correct</div>
                    <div><input type='text' name='questions[__INDEX__][options][]' required placeholder='Option 3' class='px-3 py-2 border-2 border-indigo-200 rounded w-full mb-2'/><br/><input type='radio' name='questions[__INDEX__][correct_index]' value='2'/> Correct</div>
                    <div><input type='text' name='questions[__INDEX__][options][]' required placeholder='Option 4' class='px-3 py-2 border-2 border-indigo-200 rounded w-full mb-2'/><br/><input type='radio' name='questions[__INDEX__][correct_index]' value='3'/> Correct</div>
                </div>
            </div>
        `;
        qDiv.innerHTML = html.replace(/__INDEX__/g, qIndex);
        area.appendChild(qDiv);
    };
    </script>



