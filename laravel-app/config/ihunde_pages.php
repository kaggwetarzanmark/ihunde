<?php

return [
    'dining' => [
        'eyebrow' => 'Food and drink',
        'title' => 'Dining at Ihunde Farm Lodge in Kiruhura',
        'meta_title' => 'Dining in Kiruhura | Ihunde Farm Lodge',
        'meta_description' => 'Explore dining at Ihunde Farm Lodge in Kiruhura. Contact the lodge for current restaurant, bar, room-service and meal-plan details.',
        'intro' => 'Find out about dining options at Ihunde Farm Lodge in Nyakasharara, Kiruhura. Contact the lodge for current menus, service times and availability before you visit.',
        'sections' => [
            [
                'title' => 'Restaurant, bar and in-room enquiries',
                'paragraphs' => [
                    'The lodge lists a restaurant and bar among its facilities. Whether you are staying overnight or asking about a visit, contact the team to check what is open and what is being served on your preferred date.',
                    'Room-service availability, current menus and prices can change. Ask directly rather than relying on an old menu or a third-party listing.',
                ],
                'links' => [
                    ['label' => 'Restaurant details', 'href' => '/restaurant'],
                    ['label' => 'View meal-plan rates', 'href' => '/rates-and-availability'],
                ],
            ],
            [
                'title' => 'Ask about dietary requirements',
                'paragraphs' => [
                    'If you have allergies, dietary restrictions or a special occasion, share the details with the lodge before travelling. The team can confirm which options can be accommodated for your visit.',
                ],
            ],
        ],
        'cta_title' => 'Ask about dining before you visit',
        'cta_text' => 'Contact Ihunde Farm Lodge for current food, drink and service information.',
    ],
    'restaurant' => [
        'eyebrow' => 'Restaurant',
        'title' => 'Restaurant in Kiruhura',
        'meta_title' => 'Restaurant in Kiruhura | Ihunde Farm Lodge',
        'meta_description' => 'Ask Ihunde Farm Lodge in Kiruhura about restaurant availability, current dishes, prices, dietary requests and dining times.',
        'intro' => 'Ihunde Farm Lodge lists an on-site restaurant in Nyakasharara, Kiruhura. Check current availability and menu details with the lodge before setting out.',
        'sections' => [
            [
                'title' => "Get today's menu and prices",
                'paragraphs' => [
                    'Menus and prices may be updated, so the lodge does not publish an unverified menu on this page. Contact the team to ask what is available, whether advance notice is needed and what payment options are accepted.',
                    "The restaurant's stated hours are 6:30 AM to 11:00 PM; confirm current service times directly, especially on public holidays or for group visits.",
                ],
            ],
            [
                'title' => 'Meal plans for overnight guests',
                'paragraphs' => [
                    'Half-board and full-board rates are available for guests booking a room. The meals included are not specified here; confirm the exact inclusions, serving times and any dietary options before choosing a plan.',
                ],
                'links' => [
                    ['label' => 'Compare room and meal-plan rates', 'href' => '/rates-and-availability'],
                    ['label' => 'Contact the lodge about menus', 'href' => '/contact'],
                ],
            ],
        ],
        'cta_title' => 'Check restaurant details directly',
        'cta_text' => "Ask about today's menu, service times and any dietary requirements.",
    ],
    'bar-and-lounge' => [
        'eyebrow' => 'Bar and lounge',
        'title' => 'Bar and lounge at Ihunde Farm Lodge',
        'meta_title' => 'Bar and Lounge | Ihunde Farm Lodge, Kiruhura',
        'meta_description' => 'Contact Ihunde Farm Lodge in Kiruhura to confirm bar and lounge availability, current drinks, opening hours and group arrangements.',
        'intro' => 'The lodge lists a bar and lobby lounge among its facilities. Contact the team to confirm current opening times, what is available and whether the space can host your group.',
        'sections' => [
            [
                'title' => 'Plan a relaxed visit',
                'paragraphs' => [
                    "If you are visiting for a drink or meeting someone at the lodge, check availability before making the trip. The bar's current selection and service hours are not published here and may change.",
                ],
            ],
            [
                'title' => 'Staying overnight?',
                'paragraphs' => [
                    'Guests can ask the lodge about dining and lounge options during their stay. If you have accessibility needs, a dietary request or a group booking, mention it when you contact the team.',
                ],
                'links' => [
                    ['label' => 'Explore dining information', 'href' => '/dining'],
                    ['label' => 'See accommodation rates', 'href' => '/rates-and-availability'],
                ],
            ],
        ],
        'cta_title' => 'Confirm bar availability',
        'cta_text' => 'Message or call the lodge for up-to-date information before visiting.',
    ],
    'room-service' => [
        'eyebrow' => 'Dining during your stay',
        'title' => 'Room service at Ihunde Farm Lodge',
        'meta_title' => 'Room Service | Ihunde Farm Lodge, Kiruhura',
        'meta_description' => 'Ask Ihunde Farm Lodge in Kiruhura whether room service is available for your dates, including current hours, menu and ordering details.',
        'intro' => "Room service is listed among the lodge's guest amenities. Contact the team to confirm whether it is available for your room and dates, and ask about ordering times and current options.",
        'sections' => [
            [
                'title' => 'Confirm service before booking',
                'paragraphs' => [
                    'Availability, hours, menu items and any service charges are not published here. Check these details directly with reception before relying on room service during your stay.',
                ],
            ],
            [
                'title' => 'Tell us what you need',
                'paragraphs' => [
                    'Share any dietary requirements or accessibility needs when you make your enquiry. The lodge can tell you what can be accommodated and whether advance notice is needed.',
                ],
                'links' => [
                    ['label' => 'Ask about the restaurant', 'href' => '/restaurant'],
                    ['label' => 'View meal-plan information', 'href' => '/rates-and-availability'],
                ],
            ],
        ],
        'cta_title' => 'Ask about room service',
        'cta_text' => 'Get current ordering, menu and service-hour information from the lodge.',
    ],
    'menus' => [
        'eyebrow' => 'Menus and meal plans',
        'title' => 'Restaurant menu at Ihunde Farm Lodge',
        'meta_title' => 'Restaurant Menus | Ihunde Farm Lodge, Kiruhura',
        'meta_description' => 'Browse the restaurant menu at Ihunde Farm Lodge in Kiruhura, including breakfast, salads, African dishes and main courses with prices in UGX.',
        'intro' => 'Browse the lodge menu by category. Prices are shown in Ugandan shillings (UGX); please confirm dish availability and current prices with the lodge.',
        'sections' => [
            [
                'title' => 'View the restaurant menu',
                'paragraphs' => [
                    'Current menu prices are shown in bold. Previous prices are shown crossed out where supplied. Please contact the lodge to confirm availability and prices before ordering.',
                ],
                'menu_items' => true,
            ],
            [
                'title' => 'Meal plans for room bookings',
                'paragraphs' => [
                    'Half board includes breakfast and dinner. Full board includes breakfast, lunch and dinner. Confirm serving times, dietary options and the total price for your dates directly with the lodge.',
                ],
                'links' => [
                    ['label' => 'See current published rates', 'href' => '/rates-and-availability'],
                    ['label' => 'Contact the restaurant', 'href' => '/restaurant'],
                ],
            ],
        ],
        'cta_title' => 'Request the current menu',
        'cta_text' => 'Contact the lodge for up-to-date dishes, prices and meal-plan details.',
    ],
    'about' => [
        'eyebrow' => 'About the lodge',
        'title' => 'About Ihunde Farm Lodge',
        'meta_title' => 'About Ihunde Farm Lodge | Kiruhura, Uganda',
        'meta_description' => 'Learn about Ihunde Farm Lodge in Nyakasharara, Kiruhura, Uganda, including room options, published rates and how to contact the lodge directly.',
        'intro' => 'Ihunde Farm Lodge is located in Nyakasharara, Kiruhura, Uganda. This website shares accommodation, dining and rate information, with direct contact details for questions.',
        'sections' => [
            [
                'title' => 'A straightforward stay in Kiruhura',
                'paragraphs' => [
                    'The lodge lists single and double rooms, a restaurant and bar, and a lobby lounge. Contact the lodge to verify which services are available on your dates.',
                    'The published room rate is UGX 200,000 per guest per night for either a single or double room. Half-board and full-board rates are also listed; confirm what each plan includes before booking.',
                ],
                'links' => [
                    ['label' => 'Explore accommodation', 'href' => '/accommodation'],
                    ['label' => 'View rates and availability', 'href' => '/rates-and-availability'],
                ],
            ],
            [
                'title' => 'First-hand information and updates',
                'paragraphs' => [
                    "This is the lodge's own website. We do not publish invented guest testimonials, unverified room capacities or meal-plan descriptions. For current availability, service details or accessibility questions, contact the lodge directly.",
                ],
            ],
        ],
        'cta_title' => 'Speak with Ihunde Farm Lodge',
        'cta_text' => 'Call or message the lodge for current accommodation and dining information.',
    ],
    'contact' => [
        'eyebrow' => 'Contact and directions',
        'title' => 'Contact Ihunde Farm Lodge',
        'meta_title' => 'Contact Ihunde Farm Lodge | Kiruhura, Uganda',
        'meta_description' => 'Contact Ihunde Farm Lodge in Nyakasharara, Kiruhura. Call +256 790 000 040, WhatsApp +256 790 000 030 or email Ihundefarlodge@gmail.com.',
        'intro' => 'Contact the lodge directly to confirm room availability, current rates, meal-plan details and restaurant hours.',
        'sections' => [
            [
                'title' => 'Reach the lodge',
                'contact' => true,
                'paragraphs' => [
                    'For the fastest response, include your dates, number of guests and the service you are asking about. Please confirm current availability and pricing directly with the lodge.',
                ],
            ],
            [
                'title' => 'Find the location',
                'paragraphs' => [
                    'Ihunde Farm Lodge is listed at Nyakasharara, Kiruhura, Uganda. Contact the lodge for route guidance and to confirm the best approach for your journey.',
                ],
                'links' => [
                    ['label' => 'Open a map search', 'href' => 'https://www.google.com/maps/search/?api=1&query=Ihunde+Farm+Lodge+Nyakasharara+Kiruhura+Uganda'],
                ],
            ],
        ],
        'cta_title' => 'Have a question?',
        'cta_text' => 'Call, email or message Ihunde Farm Lodge directly.',
    ],
    'gallery' => [
        'eyebrow' => 'A look around',
        'title' => 'Ihunde Farm Lodge gallery',
        'meta_title' => 'Photo Gallery | Ihunde Farm Lodge, Kiruhura',
        'meta_description' => 'View photos of Ihunde Farm Lodge in Kiruhura, including lodge accommodation and grounds. Contact the lodge to confirm current room details.',
        'intro' => 'Browse a small selection of lodge photographs. Room layouts and décor may change; contact the lodge to confirm what is currently available.',
        'sections' => [
            [
                'title' => 'Lodge photographs',
                'gallery' => true,
                'paragraphs' => [
                    'For current photographs of a specific room, ask the lodge before you book.',
                ],
            ],
            [
                'title' => 'Explore accommodation and dining',
                'paragraphs' => [
                    'Use the accommodation and dining pages for current details, then contact the lodge directly with any questions about your visit.',
                ],
                'links' => [
                    ['label' => 'Accommodation in Kiruhura', 'href' => '/accommodation'],
                    ['label' => 'Dining at the lodge', 'href' => '/dining'],
                ],
            ],
        ],
        'cta_title' => 'Need a specific photo or room detail?',
        'cta_text' => 'Ask the lodge to share current information before you make a booking decision.',
    ],
    'privacy' => [
        'eyebrow' => 'Website information',
        'title' => 'Privacy information',
        'meta_title' => 'Privacy Information | Ihunde Farm Lodge',
        'meta_description' => 'Read how the Ihunde Farm Lodge website handles essential cookies and form submissions, and how to contact the lodge with privacy questions.',
        'intro' => 'This page explains the limited data-handling behavior currently implemented on the Ihunde Farm Lodge website.',
        'sections' => [
            [
                'title' => 'Forms and enquiries',
                'paragraphs' => [
                    'The booking enquiry form calculates an estimate in your browser and opens a prefilled WhatsApp message; the website does not store or send booking details itself. The website does not currently offer an active newsletter signup. The lodge must confirm availability and the reservation directly.',
                    'When you contact the lodge using an external email, phone or messaging service, that communication is handled by the relevant service provider as well as the lodge.',
                ],
            ],
            [
                'title' => 'Essential cookie',
                'paragraphs' => [
                    'The site uses a first-party cookie to remember that you dismissed the cookie notice. It is set for up to one year and is not used for advertising or analytics. The site may also use framework cookies needed to support form security and sessions.',
                ],
                'links' => [
                    ['label' => 'Read the cookie information', 'href' => '/cookies'],
                    ['label' => 'Contact the lodge', 'href' => '/contact'],
                ],
            ],
            [
                'title' => 'Questions or changes',
                'paragraphs' => [
                    'This notice describes the website behavior currently present in the application and may change if new services or integrations are added. Contact Ihunde Farm Lodge with questions about information you have sent directly to the lodge.',
                ],
            ],
        ],
        'cta_title' => 'Privacy questions?',
        'cta_text' => 'Contact Ihunde Farm Lodge using the details on the contact page.',
    ],
    'terms' => [
        'eyebrow' => 'Website information',
        'title' => 'Website terms',
        'meta_title' => 'Website Terms | Ihunde Farm Lodge',
        'meta_description' => 'Read the terms for using the Ihunde Farm Lodge website, including how to verify published rates, availability and service details.',
        'intro' => 'These terms explain how to use the information on this website. They are not a booking confirmation or a substitute for a direct quote from the lodge.',
        'sections' => [
            [
                'title' => 'Rates, availability and service details',
                'paragraphs' => [
                    'Room rates and service information are provided for guidance and may change. The published rates are per guest per night; confirm availability, meal-plan inclusions, taxes, additional charges and current service arrangements directly with the lodge before making travel plans.',
                    'The booking enquiry form calculates an estimate in your browser and opens a prefilled WhatsApp message. It does not store booking details or confirm a reservation. A booking is confirmed only when the lodge confirms it directly.',
                ],
            ],
            [
                'title' => 'External links and website use',
                'paragraphs' => [
                    'Links to third-party services, including maps and messaging, are provided for convenience. Their content, availability and privacy practices are controlled by those providers.',
                    'The lodge aims to keep website information useful and accurate but does not guarantee that every detail is complete or current. Contact the lodge if you need confirmation before relying on a detail.',
                ],
                'links' => [
                    ['label' => 'Contact Ihunde Farm Lodge', 'href' => '/contact'],
                    ['label' => 'View current rates', 'href' => '/rates-and-availability'],
                ],
            ],
        ],
        'cta_title' => 'Confirm before you travel',
        'cta_text' => 'Contact the lodge for the latest rates, availability and service information.',
    ],
    'sitemap' => [
        'eyebrow' => 'Explore the website',
        'title' => 'Site map',
        'meta_title' => 'Site Map | Ihunde Farm Lodge',
        'meta_description' => 'Browse the Ihunde Farm Lodge website pages for accommodation, rates, dining, booking, contact and visitor information.',
        'intro' => 'Use this page to find information about accommodation, dining, rates and contacting Ihunde Farm Lodge.',
        'sections' => [
            [
                'title' => 'Website pages',
                'sitemap' => true,
                'paragraphs' => [
                    'Use the booking enquiry page to estimate a stay and prepare a WhatsApp message. It does not check live availability or confirm a reservation; the lodge must confirm dates directly.',
                ],
            ],
        ],
        'cta_title' => 'Looking for something specific?',
        'cta_text' => 'Contact the lodge and we will help point you to the right information.',
    ],
];
