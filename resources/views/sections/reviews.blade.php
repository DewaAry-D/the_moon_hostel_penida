<section id="reviews" class="bg-bg-primary py-12 md:py-16 lg:py-[88px]">
    <div class="container-hostel">
        <x-reveal :delay="0">
            <x-review-slider
                :reviews="$reviews"
                :eyebrow="__('reviews.eyebrow')"
                :title="__('reviews.title')"
                :platforms="$platformRatings"
            />
        </x-reveal>
    </div>
</section>
