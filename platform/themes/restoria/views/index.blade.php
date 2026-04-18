<section>
    <div class="container pt-5 pb-5">
        <h4 class="text-danger mb-3">{{ __('You need to setup your homepage first!') }}</h4>

        <p>1. {{ __('Go to') }} <strong>{{ __('Admin') }}</strong> -> <strong>{{ __('Plugins') }}</strong> {{ __('then activate all plugins.') }}</p>
        <p>2. {{ __('Go to') }} <strong>{{ __('Admin') }}</strong> -> <strong>{{ __('Pages') }}</strong> {{ __('and create a page:') }}</p>

        <div class="mt-2">
            <div class="mb-3">- {{ __('Content:') }}</div>
            <div>
                <code><pre class="border rounded p-3 text-white text-wrap">[hero-banner title="Delightful Experience" subtitle="A taste of perfection in every dish" description="Fine dining with a modern twist" booking_phone="+88-123-123456" social_links="Facebook,Instagram,Youtube" slider_images="main-slider/slider-1.jpg,main-slider/slider-2.jpg,main-slider/slider-3.jpg" restaurant_address="Restaurant St, Delicious City, London 9578, UK" opening_hours="Daily - 8.00 am to 10.00 pm"][/hero-banner]
[about-section subtitle="our story" title="Enjoy Every Moment with Tasty Breakfast, Hearty Mains & Drinks" description="Lorem Ipsum is simply dummy text of the printing and typesetting industry lorem Ipsum has been the industrys standard dummy text ever since the when an unknown printer took." button_label="About us" button_url="/about" image_1="resource/about1.jpg" image_2="resource/about2.jpg" image_3="resource/about3.jpg"][/about-section]
[restaurant-menu title="Our Menu" featured_categories="1,2,3,4"][/restaurant-menu]</pre></code>
            </div>
            <br>
            <div class="mb-3">- {{ __('Template:') }} <strong>{{ __('Default') }}</strong>.</div>
        </div>
        <p>3. {{ __('Then go to') }} <strong>{{ __('Admin') }}</strong> -> <strong>{{ __('Appearance') }}</strong> -> <strong>{{ __('Theme options') }}</strong> -> <strong>{{ __('Page') }}</strong> {{ __('to set your homepage.') }}</p>
    </div>
</section>
