<?php

namespace Tests\Feature;

use Carbon\Carbon;
use Tests\TestCase;

class HotelPagesTest extends TestCase
{
    public function test_homepage_renders_the_burgundy_lodge_sections(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('data-v="e"', false)
            ->assertSee('Ihunde Farm Lodge in Kiruhura')
            ->assertSee('Where you will stay')
            ->assertSee('Dine, unwind, gather')
            ->assertSee('Good to know');
    }

    public function test_homepage_shows_the_confirmed_room_types_and_rates(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Single room')
            ->assertSee('Double room')
            ->assertSee('View room details')
            ->assertSee('Half Board')
            ->assertSee('Full Board')
            ->assertSee('UGX 200,000')
            ->assertSee('UGX 250,000')
            ->assertSee('UGX 300,000')
            ->assertDontSee('Family room')
            ->assertDontSee('UGX 450,000');
    }

    public function test_site_shows_the_current_lodge_contact_details(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('+256 790 000 040')
            ->assertSee('tel:+256790000040')
            ->assertSee('WhatsApp +256 790 000 030')
            ->assertSee('https://wa.me/256790000030')
            ->assertSee('Ihundefarlodge@gmail.com')
            ->assertSee('mailto:Ihundefarlodge@gmail.com');
    }

    public function test_floating_whatsapp_button_uses_the_lodge_contact_on_all_pages(): void
    {
        $paths = [
            '/',
            '/design-system',
            '/cookies',
            '/accommodation',
            '/single-room',
            '/double-room',
            '/rates-and-availability',
            '/booking',
            '/dining',
            '/restaurant',
            '/bar-and-lounge',
            '/room-service',
            '/menus',
            '/about',
            '/contact',
            '/gallery',
            '/privacy',
            '/terms',
            '/sitemap',
        ];

        foreach ($paths as $path) {
            $this->get($path)
                ->assertOk()
                ->assertSee('class="whatsapp-float"', false)
                ->assertSee('https://wa.me/256790000030')
                ->assertSee('aria-label="Chat with Ihunde Farm Lodge on WhatsApp"', false);
        }
    }

    public function test_accommodation_pages_show_confirmed_rates_and_public_listing_details(): void
    {
        $this->get('/accommodation')
            ->assertOk()
            ->assertSee('Stay in Kiruhura')
            ->assertSee('Nyakasharara, Kiruhura, Uganda')
            ->assertSee('Continental breakfast')
            ->assertSee('7:00 AM to 10:00 AM')
            ->assertSee('Complimentary Wi-Fi')
            ->assertSee('current amenities and breakfast inclusion');

        $this->get('/single-room')
            ->assertOk()
            ->assertSee('Single room')
            ->assertSee('UGX 200,000')
            ->assertSee('Per guest per night.')
            ->assertSee('bed arrangement and guest capacity');

        $this->get('/double-room')
            ->assertOk()
            ->assertSee('Double room')
            ->assertSee('UGX 200,000')
            ->assertSee('Per guest per night.')
            ->assertSee('maximum occupancy');

        $this->get('/rates-and-availability')
            ->assertOk()
            ->assertSee('UGX 250,000')
            ->assertSee('UGX 300,000')
            ->assertSee('UGX · per guest per night')
            ->assertSee('exact meals included');
    }

    public function test_restaurant_menu_is_available_from_home_and_shows_categories_and_prices(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('View restaurant menu')
            ->assertSee('href="'.route('pages.menus').'"', false);

        $this->get('/menus')
            ->assertOk()
            ->assertSee('Restaurant menu at Ihunde Farm Lodge')
            ->assertSee('Current menu prices are shown in bold')
            ->assertSee('Full English Breakfast')
            ->assertSee('Full Continental Breakfast')
            ->assertSee('UGX 35,000')
            ->assertSee('UGX 250,000')
            ->assertSee('may be a typo for UGX 25,000')
            ->assertSee('Main Courses')
            ->assertSee('Chicken')
            ->assertSee('Beef')
            ->assertSee('Fish')
            ->assertSee('Vegetarian')
            ->assertSee('Pizza');
    }

    public function test_lodging_structured_data_has_a_valid_schema_context(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('"@context":"https://schema.org"', false);
    }

    public function test_homepage_does_not_render_the_booking_form(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Ihunde Farm Lodge in Kiruhura')
            ->assertDontSee('id="book"', false)
            ->assertDontSee('booking-request-form', false);
    }

    public function test_booking_page_has_capacity_inventory_pricing_and_inline_validation_fields(): void
    {
        $this->get('/booking')
            ->assertOk()
            ->assertSee('Booking preview')
            ->assertDontSee('<meta name="robots" content="noindex,follow">', false)
            ->assertSee('name="check_in"', false)
            ->assertSee('name="check_out"', false)
            ->assertSee('name="room_type"', false)
            ->assertSee('name="guests"', false)
            ->assertSee('name="board"', false)
            ->assertSee('name="full_name"', false)
            ->assertSee('name="email"', false)
            ->assertSee('name="phone"', false)
            ->assertSee('name="special_requests"', false)
            ->assertDontSee('method="post"', false)
            ->assertDontSee('name="_token"', false)
            ->assertSee('type="button" disabled', false)
            ->assertSee('data-capacity="1"', false)
            ->assertSee('data-capacity="2"', false)
            ->assertSee('data-inventory="10"', false)
            ->assertSee('data-base-price="200000"', false)
            ->assertSee('value="room_only"', false)
            ->assertSee('data-extra-min="0"', false)
            ->assertSee('No meals included')
            ->assertSee('Breakfast and dinner')
            ->assertSee('Breakfast, lunch and dinner')
            ->assertSee('booking-summary-total')
            ->assertSee('Generate preview')
            ->assertSee('nothing is submitted and no room is reserved');
    }

    public function test_booking_preview_has_no_post_submission_route(): void
    {
        $this->post('/booking', ['full_name' => 'Preview Guest'])
            ->assertStatus(405);
    }

    public function test_booking_confirmation_and_payment_placeholder_routes_render(): void
    {
        $this->get('/booking/confirmation')
            ->assertOk()
            ->assertSee('Booking preview')
            ->assertSee('Preview only - not submitted')
            ->assertSee('no confirmation email will be sent')
            ->assertSee('Preview pay-later option')
            ->assertSee('Preview PesaPal option');

        $this->get('/booking/payment/later')
            ->assertOk()
            ->assertSee('Pay-later option preview')
            ->assertSee('Payment is not available')
            ->assertSee('No payment is attempted or collected');

        $this->get('/booking/payment/pesapal')
            ->assertOk()
            ->assertSee('PesaPal payment preview')
            ->assertSee('Payment is not available')
            ->assertSee('No payment is attempted or collected');
    }

    public function test_design_system_preview_renders(): void
    {
        $this->get('/design-system')
            ->assertOk()
            ->assertSee('Design system')
            ->assertSee('--pri')
            ->assertSee('Room cards');
    }

    public function test_cookie_notice_and_policy_explain_essential_cookies(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('cookie-notice', false)
            ->assertSee('essential cookies')
            ->assertSee('/cookies');

        $this->get('/cookies')
            ->assertOk()
            ->assertSee('Cookie information')
            ->assertSee('does not currently use analytics or advertising cookies');
    }

    public function test_navigation_links_are_flat_and_point_to_pages(): void
    {
        foreach (['navigation', 'mobile_navigation'] as $menuName) {
            $menu = config("ihunde.{$menuName}");
            $labels = array_column($menu, 'label');

            $this->assertContains('Accommodation', $labels);

            foreach ($menu as $item) {
                $this->assertSame([], $item['children']);
                $this->assertStringStartsWith('/', $item['href']);
            }
        }
    }

    public function test_retired_pages_are_removed_and_homepage_lists_lodge_services(): void
    {
        $removedPages = [
            'wellness',
            'offers',
            'events',
            'weddings',
            'conferences-and-retreats',
            'party-gardens',
            'camp-fire-evenings',
        ];

        foreach ($removedPages as $slug) {
            $this->get("/{$slug}")->assertNotFound();
            $this->assertArrayNotHasKey($slug, config('ihunde_pages'));
        }

        foreach (['navigation', 'mobile_navigation', 'footer_links.explore', 'footer_links.pages'] as $menu) {
            $items = config("ihunde.{$menu}");
            $hrefs = array_column($items, 'href');

            foreach ($removedPages as $slug) {
                $this->assertNotContains("/{$slug}", $hrefs);
            }
        }

        $this->assertSame(
            [
                '/single-room',
                '/double-room',
                '/rates-and-availability',
                '/about',
                '/contact',
            ],
            array_column(config('ihunde.footer_links.pages'), 'href'),
        );

        $this->assertSame(
            ['/privacy', '/terms', '/cookies'],
            array_column(config('ihunde.footer_links.legal'), 'href'),
        );

        $this->get('/')
            ->assertOk()
            ->assertSee('<h4>Legal</h4>', false)
            ->assertSee('Privacy information')
            ->assertSee('Website terms')
            ->assertSee('Cookie information')
            ->assertSee('href="/sitemap"', false);

        $this->get('/')
            ->assertOk()
            ->assertDontSee('Celebrate with us')
            ->assertDontSee('Plan an event')
            ->assertDontSee('team retreat')
            ->assertDontSee('href="/offers"', false)
            ->assertDontSee('href="/events"', false)
            ->assertSee('Sauna and steam')
            ->assertSee('Conference room')
            ->assertSee('Party gardens')
            ->assertSee('Camp fire evenings')
            ->assertSee('What is included in each meal plan?')
            ->assertSee('Half board includes breakfast and dinner.');

        $this->get('/sitemap')
            ->assertOk()
            ->assertDontSee('Events and gatherings')
            ->assertDontSee('Wellness facilities')
            ->assertDontSee('Lodge Offers and Rates');
    }

    public function test_non_home_pages_use_the_solid_header_by_default(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('<header id="hd" class="hd">', false)
            ->assertSee('data-homepage="true"', false);

        $this->get('/accommodation')
            ->assertOk()
            ->assertSee('<header id="hd" class="hd solid">', false)
            ->assertSee('data-homepage="false"', false);
    }

    public function test_service_and_information_pages_render_distinct_content(): void
    {
        foreach (config('ihunde_pages') as $slug => $page) {
            $this->get("/{$slug}")
                ->assertOk()
                ->assertSee('<main id="main" class="stay-page content-page">', false)
                ->assertSee($page['title'])
                ->assertSee($page['intro'])
                ->assertSee($page['meta_title'])
                ->assertSee($page['meta_description'])
                ->assertSee('Information on this page is provided by Ihunde Farm Lodge')
                ->assertSee('application/ld+json')
                ->assertSee('canonical');
        }
    }

    public function test_homepage_uses_local_search_content_without_sample_testimonials(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Ihunde Farm Lodge in Kiruhura')
            ->assertSee('name="description"', false)
            ->assertSee('Nyakasharara, Kiruhura, Uganda')
            ->assertDontSee('Amina K., Kampala')
            ->assertDontSee('airport shuttle')
            ->assertDontSee('A quiet, beautiful place');
    }

    public function test_booking_form_validates_dates_and_does_not_claim_to_book(): void
    {
        $checkIn = Carbon::today()->addDays(2);
        $checkOut = $checkIn->copy()->addDay();

        $this->from('/')
            ->post('/booking/availability', [
                'check_in' => $checkIn->toDateString(),
                'check_out' => $checkOut->toDateString(),
                'guests' => '2',
            ])
            ->assertRedirect('/')
            ->assertSessionHas(
                'booking_status',
                'Availability checks are not connected yet. No booking request was sent; please contact the lodge to confirm.'
            );
    }

    public function test_booking_form_rejects_checkout_before_checkin(): void
    {
        $checkIn = Carbon::today()->addDays(2);

        $this->from('/')
            ->post('/booking/availability', [
                'check_in' => $checkIn->toDateString(),
                'check_out' => $checkIn->toDateString(),
                'guests' => '2',
            ])
            ->assertRedirect('/')
            ->assertSessionHasErrorsIn('booking', ['check_out']);
    }

    public function test_newsletter_form_does_not_claim_to_subscribe(): void
    {
        $this->from('/')
            ->post('/newsletter', ['email' => 'guest@example.com'])
            ->assertRedirect('/')
            ->assertSessionHas(
                'newsletter_status',
                'Newsletter sign-up is not connected yet. No subscription was created.'
            );
    }
}
