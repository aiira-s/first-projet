<div 
    x-data="{ show: false, image: '' }"
    x-on:open-image-modal.window="
        show = true;
        image = $event.detail.image;
    "
    x-show="show"
    style="display: none"
    class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-70 z-50"
>
    <div class="relative max-w-3xl max-h-[80vh]">
        <img :src="image" class="max-w-full max-h-[80vh] rounded-lg shadow-lg">
        <button 
            class="absolute top-2 right-2 text-white bg-black/50 rounded-full p-2"
            @click="show = false"
        >
            ✕
        </button>
    </div>
</div>
