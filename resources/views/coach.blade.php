@extends('layouts.app')

@section('content')
<div class="bg-white rounded-2xl shadow-lg p-8">
    <h1 class="text-3xl font-bold text-blue-700 mb-6">🤖 AI-Powered Personalized Study Coach</h1>
    <div class="mb-8">
        <h2 class="text-xl font-semibold text-green-700 mb-2">Your Study Insights</h2>
        <div id="ai-feedback" class="p-4 bg-green-50 border-l-4 border-green-400 rounded mb-4 text-lg">
            <!-- AI feedback will appear here -->
            Loading your personalized feedback...
        </div>
        <h2 class="text-xl font-semibold text-purple-700 mb-2">Recommended Study Plan</h2>
        <div id="ai-plan" class="p-4 bg-purple-50 border-l-4 border-purple-400 rounded mb-4 text-lg">
            <!-- AI study plan will appear here -->
            Loading your study plan...
        </div>
        <h2 class="text-xl font-semibold text-pink-700 mb-2">Practice Questions</h2>
        <div id="ai-questions" class="p-4 bg-pink-50 border-l-4 border-pink-400 rounded mb-4 text-lg">
            <!-- AI practice questions will appear here -->
            Loading practice questions...
        </div>
    </div>
    <!-- AI chat feature removed -->
@endsection
