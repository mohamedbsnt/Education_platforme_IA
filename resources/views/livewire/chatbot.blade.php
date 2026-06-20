<div class="flex flex-col h-full bg-white">
    <!-- En-tête du Chatbot -->
    <div class="p-4 border-b flex justify-between items-center bg-gray-50/50 backdrop-blur-sm sticky top-0 z-10">
        <div class="flex items-center gap-2">
            <div class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></div>
            <h3 class="font-bold text-gray-800 text-sm tracking-tight">Assistant FAD Academy</h3>
        </div>
        <div class="flex items-center gap-1">
            <button wire:click="resetChat" class="p-2 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-xl transition-all active:rotate-180 duration-500" title="Réinitialiser la conversation">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
            </button>
            <!-- Bouton de fermeture/minimisation -->
            <button class="text-gray-400 hover:text-gray-600 hidden lg:block p-2" title="Fermer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
            </button>
        </div>
    </div>

    <!-- Zone de Messages (Scrollable) -->
    <div class="flex-1 overflow-y-auto p-4 space-y-4 custom-scrollbar" id="chat-messages" x-init="$el.scrollTop = $el.scrollHeight" x-effect="$el.scrollTop = $el.scrollHeight">
        @foreach($messages as $message)
            <div class="flex {{ $message['role'] === 'user' ? 'justify-end' : 'justify-start' }}">
                <div class="max-w-[85%] rounded-2xl px-4 py-2.5 text-sm shadow-sm {{ $message['role'] === 'user' ? 'bg-blue-600 text-white rounded-tr-none' : 'bg-gray-100 text-gray-800 rounded-tl-none' }}">
                    {!! nl2br(e($message['content'])) !!}
                </div>
            </div>
        @endforeach

        @if(count($messages) === 1)
            <div class="flex flex-col gap-2 mt-4 animate-in fade-in slide-in-from-bottom-4 duration-700">
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1 px-1">Suggestions :</p>
                @foreach($suggestions as $index => $suggestion)
                    <button wire:click="selectSuggestedQuestion({{ $index }})" 
                            class="text-left bg-white border border-blue-100 hover:border-blue-300 hover:bg-blue-50 text-blue-700 px-4 py-2 rounded-xl text-sm transition-all shadow-sm active:scale-95 w-fit">
                        {{ $suggestion['question'] }}
                    </button>
                @endforeach
            </div>
        @endif
        
        <div wire:loading wire:target="sendMessage" class="flex justify-start items-center gap-2 italic text-xs text-blue-500 font-medium">
            <span class="flex gap-1">
                <span class="w-1 h-1 bg-blue-500 rounded-full animate-bounce"></span>
                <span class="w-1 h-1 bg-blue-500 rounded-full animate-bounce [animation-delay:0.2s]"></span>
                <span class="w-1 h-1 bg-blue-500 rounded-full animate-bounce [animation-delay:0.4s]"></span>
            </span>
            L'assistant réfléchit...
        </div>
    </div>

    <!-- Champ de Saisie de Message -->
    <div class="p-4 border-t bg-white">
        <form wire:submit.prevent="sendMessage" class="relative flex items-center gap-2">
            <div class="relative flex-1">
                <input type="text" 
                       wire:model.defer="userMessage" 
                       placeholder="Posez votre question ici..." 
                       class="w-full pl-4 pr-12 py-3 border border-gray-200 rounded-2xl text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all shadow-sm"
                       {{ $isProcessing ? 'disabled' : '' }}>
                
                <button type="submit" 
                        class="absolute right-2 top-1/2 -translate-y-1/2 p-2 text-blue-600 hover:bg-blue-50 rounded-xl transition-all active:scale-90 {{ $isProcessing ? 'opacity-30 cursor-not-allowed' : '' }}"
                        title="Envoyer">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 12h14M12 5l7 7-7 7"></path>
                    </svg>
                </button>
            </div>
        </form>
        <p class="text-[10px] text-gray-400 text-center mt-3 font-medium">IA Conversationnelle • {{ $currentCourseTitle }}</p>
    </div>
</div>

<style>
    .custom-scrollbar::-webkit-scrollbar { width: 4px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
</style>
