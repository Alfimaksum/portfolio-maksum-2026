@props([
    'category' => 'Teknologi',
    'skills' => [],
    'icon' => null,
])

<!-- High-End Frosted Glass Skill Card with Interactive Spotlight Glow (Modern Product Landing Page Style) -->
<div 
    x-data="{
        mouseX: 0,
        mouseY: 0,
        handleSpotlight(e) {
            const rect = e.currentTarget.getBoundingClientRect();
            this.mouseX = e.clientX - rect.left;
            this.mouseY = e.clientY - rect.top;
        }
    }"
    @mousemove="handleSpotlight($event)"
    class="h-full rounded-[2rem] bg-white/75 backdrop-blur-xl border border-white/85 hover:border-blue-400/80 shadow-xl shadow-slate-200/50 hover:shadow-2xl hover:shadow-blue-500/15 p-6 sm:p-7 transition-all duration-300 hover:-translate-y-1.5 group flex flex-col justify-between relative overflow-hidden"
>
    <!-- Dynamic Cursor-Following Radial Spotlight Glow -->
    <div 
        class="pointer-events-none absolute -inset-px rounded-[2rem] opacity-0 transition-opacity duration-300 group-hover:opacity-100 z-0" 
        :style="`background: radial-gradient(280px circle at ${mouseX}px ${mouseY}px, rgba(59, 130, 246, 0.12), transparent 80%);`"
    ></div>

    <!-- Ambient Corner Glow -->
    <div class="absolute -top-20 -right-20 w-48 h-48 bg-blue-100/30 rounded-full blur-2xl pointer-events-none"></div>

    <div class="relative z-10 flex flex-col justify-between h-full space-y-5">
        <div>
            <!-- Card Header with Indicator -->
            <div class="flex items-center justify-between pb-4 mb-4 border-b border-slate-100">
                <div class="flex items-center gap-2.5">
                    @if($icon)
                        <div class="text-blue-600">
                            {!! $icon !!}
                        </div>
                    @else
                        <span class="w-2.5 h-2.5 rounded-full bg-blue-600 group-hover:scale-125 transition duration-200 shadow-sm shadow-blue-500/40"></span>
                    @endif
                    <h3 class="font-display font-extrabold text-lg text-slate-900 group-hover:text-blue-600 transition duration-200">
                        {{ $category }}
                    </h3>
                </div>
                <span class="text-xs font-mono font-bold px-3 py-1 rounded-full bg-white/90 backdrop-blur-md text-blue-700 border border-blue-200/80 shadow-sm">
                    {{ count($skills) }} alat
                </span>
            </div>

            <!-- Skills Grid inside Category (Glass Pills with Hover Interaction) -->
            <div class="grid grid-cols-2 gap-2.5">
                @foreach($skills as $skill)
                    <div class="flex items-center gap-2.5 p-3 rounded-2xl bg-white/70 backdrop-blur-md border border-white/90 hover:bg-blue-50/90 hover:border-blue-300 text-slate-700 hover:text-blue-700 transition duration-200 shadow-sm hover:shadow-md group/item hover:scale-[1.02]">
                        @if(is_object($skill) && !empty($skill->icon_path))
                            <img src="{{ asset('storage/' . $skill->icon_path) }}" alt="{{ $skill->name }}" class="w-4 h-4 object-contain shrink-0">
                        @else
                            <span class="w-1.5 h-1.5 rounded-full bg-blue-500 group-hover/item:scale-125 transition duration-200 shrink-0"></span>
                        @endif
                        <span class="text-xs font-semibold text-slate-700 group-hover/item:text-blue-800 truncate">
                            {{ is_object($skill) ? $skill->name : $skill }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
