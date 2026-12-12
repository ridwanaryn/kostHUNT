{{-- Expects: $photos (collection), $uploadRoute --}}
<section class="kh-card p-6">
    <div class="flex flex-wrap items-center justify-between gap-2 mb-5">
        <div>
            <h3 class="text-base font-bold text-ink">Photos</h3>
            <p class="text-xs text-stone-500 mt-0.5">The cover photo appears first in search results and listings.</p>
        </div>
        <span class="text-xs font-semibold text-stone-500">{{ $photos->count() }} uploaded</span>
    </div>

    @if ($photos->isEmpty())
        <div class="rounded-xl border border-dashed border-stone-300 bg-canvas p-6 text-center mb-5">
            <p class="text-sm text-stone-600">No photos yet. The first uploaded photo becomes the cover automatically.</p>
        </div>
    @else
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4 mb-6">
            @foreach ($photos as $photo)
                <div class="group rounded-xl border border-stone-200 overflow-hidden bg-white shadow-sm">
                    <div class="relative aspect-[4/3] bg-stone-100">
                        <img src="{{ $photo->url() }}" alt="Photo" class="h-full w-full object-cover">
                        @if ($photo->is_cover)
                            <span class="absolute top-2 left-2 rounded-full bg-emerald-600 px-2.5 py-0.5 text-[10px] font-bold text-white shadow-sm">
                                Cover
                            </span>
                        @endif
                    </div>
                    <div class="flex items-center justify-between gap-2 px-3 py-2 bg-white border-t border-stone-100 text-xs">
                        @unless ($photo->is_cover)
                            <form method="POST" action="{{ route('owner.photos.cover', $photo) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="font-semibold text-brand-700 hover:underline">Set cover</button>
                            </form>
                        @else
                            <span class="text-stone-400 font-medium">Primary</span>
                        @endunless
                        <form method="POST" action="{{ route('owner.photos.destroy', $photo) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="font-semibold text-rose-600 hover:underline">Delete</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ $uploadRoute }}" enctype="multipart/form-data"
          x-data="{
              previews: [],
              dragging: false,
              handleFiles(fileList) {
                  this.previews = [];
                  for (const file of fileList) {
                      if (file.type.startsWith('image/')) {
                          this.previews.push({ name: file.name, url: URL.createObjectURL(file) });
                      }
                  }
              },
              handleDrop(e) {
                  this.dragging = false;
                  const dt = new DataTransfer();
                  for (const f of e.dataTransfer.files) dt.items.add(f);
                  this.$refs.fileInput.files = dt.files;
                  this.handleFiles(dt.files);
              }
          }"
          class="space-y-4">
        @csrf

        <label for="photos"
               @dragover.prevent="dragging = true"
               @dragleave.prevent="dragging = false"
               @drop.prevent="handleDrop($event)"
               :class="dragging ? 'border-brand-600 bg-brand-50/60' : 'border-stone-300 bg-canvas hover:border-brand-500'"
               class="flex flex-col items-center justify-center rounded-2xl border-2 border-dashed p-6 text-center cursor-pointer transition">
            <svg class="h-8 w-8 text-stone-400 mb-2" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5" />
            </svg>
            <p class="text-sm font-semibold text-ink">Click to select photos or drag &amp; drop here</p>
            <p class="text-xs text-stone-500 mt-1">JPG, PNG, or WebP images</p>
            <input id="photos" x-ref="fileInput" name="photos[]" type="file" multiple accept="image/*"
                   @change="handleFiles($event.target.files)"
                   class="sr-only">
        </label>

        <template x-if="previews.length > 0">
            <div class="space-y-3">
                <p class="text-xs font-semibold text-stone-600">
                    Ready to upload (<span x-text="previews.length"></span>):
                </p>
                <div class="grid grid-cols-3 sm:grid-cols-5 gap-2.5">
                    <template x-for="(item, idx) in previews" :key="idx">
                        <div class="rounded-xl border border-stone-200 overflow-hidden bg-white">
                            <img :src="item.url" :alt="item.name" class="h-20 w-full object-cover">
                            <p class="px-2 py-1 text-[10px] text-stone-600 truncate" x-text="item.name"></p>
                        </div>
                    </template>
                </div>
            </div>
        </template>

        <div class="flex items-center justify-between gap-3">
            <div>
                @error('photos') <p class="text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
                @error('photos.*') <p class="text-xs font-medium text-rose-600">{{ $message }}</p> @enderror
            </div>
            <button type="submit" class="kh-btn-primary">
                Upload photos
            </button>
        </div>
    </form>
</section>
