<div class="max-w-6xl mx-auto py-10 px-4">
    <div class="mb-10">
        <div class="flex items-center gap-4">
            {{-- <svg class="w-12 h-12 text-indigo-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
            </svg> --}}
            {{-- <h2 class="text-4xl font-extrabold text-gray-900 tracking-tight">รายการโปรเจกต์</h2> --}}
        </div>
        <div class="mt-2 text-gray-500 text-lg">รวมโปรเจกต์ทั้งหมดที่มีในระบบ</div>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse ($projects as $project)
            <div
                class="bg-white border border-gray-200 rounded-2xl shadow-sm hover:shadow-lg transition flex flex-col p-6">
                <div class="flex items-center gap-2 mb-2">
                    <span
                        class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700">
                        <svg class="w-4 h-4 mr-1 text-indigo-400" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                        </svg>
                        {{ $project->slug }}
                    </span>
                </div>
                <h3 class="text-xl font-bold text-indigo-700 mb-2 truncate">{{ $project->name }}</h3>
                <p class="text-gray-600 mb-4 line-clamp-2">{{ $project->description }}</p>
                <div class="flex items-center justify-between mt-auto pt-4 border-t border-gray-100">
                    <span
                        class="px-3 py-1 rounded-full text-xs font-bold {{ $project->status === 'draft'
                            ? 'bg-gray-200 text-gray-700'
                            : ($project->status === 'developing'
                                ? 'bg-blue-100 text-blue-700'
                                : 'bg-green-100 text-green-700') }}">
                        {{ $project->status === 'draft' ? 'ฉบับร่าง' : ($project->status === 'developing' ? 'กำลังพัฒนา' : 'เสร็จสมบูรณ์') }}
                    </span>
                    @if ($project->repository_link)
                        <a href="{{ $project->repository_link }}" target="_blank"
                            class="text-indigo-500 hover:underline flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M14 3v4a1 1 0 001 1h4m-5 5l7-7m0 0v4a1 1 0 001 1h4m-5 5l7-7" />
                            </svg>
                            Repository
                        </a>
                    @endif
                </div>
                <div class="mt-2 text-xs text-gray-400 flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10m-10 4h10m-7 4h4" />
                    </svg>
                    {{ $project->created_at->format('d M Y H:i') }}
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-20 text-gray-400">
                <svg class="mx-auto mb-4 w-14 h-14 text-gray-300" fill="none" stroke="currentColor" stroke-width="2"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9 17v-6a2 2 0 012-2h2a2 2 0 012 2v6m-6 0h6" />
                </svg>
                <div class="text-xl">ยังไม่มีโปรเจกต์ในระบบ</div>
            </div>
        @endforelse
    </div>
</div>
