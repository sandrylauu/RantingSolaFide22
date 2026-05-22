<div class="bg-white rounded-2xl shadow-lg overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100">
        <h2 class="text-lg font-bold text-gray-800">{{ $title }}</h2>
        <p class="text-sm text-gray-500 mt-1">{{ $subtitle }}</p>
    </div>
    <div class="divide-y divide-gray-100">
        @forelse($items as $arc)
            <div class="px-6 py-4 flex flex-col md:flex-row md:items-center md:justify-between gap-4 hover:bg-gray-50">
                <div class="min-w-0 flex-1">
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="font-semibold text-gray-800 truncate">{{ $arc->original_name }}</span>
                        @if($arc->year)
                            <span class="text-xs bg-gray-100 text-gray-600 px-2 py-0.5 rounded-full">{{ $arc->year }}</span>
                        @endif
                    </div>
                    @if($arc->description)
                        <p class="text-sm text-gray-500 mt-1">{{ $arc->description }}</p>
                    @endif
                    <div class="flex flex-wrap gap-x-4 gap-y-1 mt-2 text-sm text-gray-500">
                        <span><i class="far fa-user mr-1"></i>{{ $arc->user->name ?? '-' }}</span>
                        <span><i class="far fa-clock mr-1"></i>{{ $arc->created_at->format('d M Y H:i') }}</span>
                        @if($arc->verified_at)
                            <span class="text-blue-600"><i class="fas fa-check-circle mr-1"></i>Diverifikasi {{ $arc->verified_at->format('d M Y') }}</span>
                        @endif
                        @if($arc->approved_at)
                            <span class="text-green-600"><i class="fas fa-check-double mr-1"></i>Disetujui {{ $arc->approved_at->format('d M Y') }}</span>
                        @endif
                    </div>
                </div>
                <div class="flex items-center gap-2 shrink-0 flex-wrap">
                    <a href="{{ route('superadmin.arsip.laporan.download', $arc) }}"
                       class="px-3 py-2 text-sm font-semibold border border-gray-200 rounded-lg hover:bg-gray-50 text-gray-700 transition">
                        <i class="fas fa-download mr-1"></i> Unduh
                    </a>
                    @if($actions === 'verify')
                        <form method="POST" action="{{ route('superadmin.arsip.laporan.verify', $arc) }}">
                            @csrf
                            <button type="submit" class="px-4 py-2 bg-blue-600 text-white text-sm font-semibold rounded-lg hover:bg-blue-700 transition shadow-md">
                                Verifikasi
                            </button>
                        </form>
                        <form method="POST" action="{{ route('superadmin.arsip.laporan.reject', $arc) }}" onsubmit="return confirm('Tolak arsip ini?')">
                            @csrf
                            <button type="submit" class="px-4 py-2 bg-white border border-red-200 text-red-600 text-sm font-semibold rounded-lg hover:bg-red-50 transition">
                                Tolak
                            </button>
                        </form>
                    @elseif($actions === 'approve')
                        <form method="POST" action="{{ route('superadmin.arsip.laporan.approve', $arc) }}">
                            @csrf
                            <button type="submit" class="px-4 py-2 bg-green-600 text-white text-sm font-semibold rounded-lg hover:bg-green-700 transition shadow-md">
                                Setujui
                            </button>
                        </form>
                        <form method="POST" action="{{ route('superadmin.arsip.laporan.reject', $arc) }}" onsubmit="return confirm('Tolak arsip ini?')">
                            @csrf
                            <button type="submit" class="px-4 py-2 bg-white border border-red-200 text-red-600 text-sm font-semibold rounded-lg hover:bg-red-50 transition">
                                Tolak
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            @if($empty)
                <div class="px-6 py-10 text-center text-gray-500 text-sm">
                    <i class="fas fa-inbox text-2xl mb-2 block text-gray-300"></i>
                    {{ $empty }}
                </div>
            @endif
        @endforelse
    </div>
</div>