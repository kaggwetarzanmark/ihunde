<?php

return [
    'currency' => 'UGX',
    'categories' => [
        [
            'name' => 'Breakfast',
            'groups' => [
                [
                    'items' => [
                        ['name' => 'Full English Breakfast', 'old_price' => 30000, 'new_price' => 35000],
                        [
                            'name' => 'Full Continental Breakfast',
                            'old_price' => 250000,
                            'new_price' => 30000,
                            'note' => 'The supplied menu notes that the old price may be a typo for UGX 25,000.',
                        ],
                        ['name' => 'Vegetable Katogo', 'old_price' => 10000, 'new_price' => 20000],
                        ['name' => 'Chicken Rolex', 'old_price' => 20000, 'new_price' => 25000],
                        ['name' => 'Pair of Samosa (Beef)', 'old_price' => 10000, 'new_price' => 8000],
                        ['name' => 'Pair of Samosa (Vegetable)', 'old_price' => 10000, 'new_price' => 8000],
                        ['name' => 'Pair of Beef Sausages', 'old_price' => 5000, 'new_price' => 10000],
                        ['name' => 'French Omelette', 'old_price' => null, 'new_price' => 10000, 'badge' => 'New item'],
                    ],
                ],
            ],
        ],
        [
            'name' => 'Soups',
            'groups' => [
                [
                    'items' => [
                        ['name' => 'Fruit Platter', 'old_price' => 15000, 'new_price' => 11000],
                    ],
                ],
            ],
        ],
        [
            'name' => 'Salads',
            'groups' => [
                [
                    'items' => [
                        ['name' => 'Chickpea Salad', 'old_price' => 10000, 'new_price' => 15000],
                        ['name' => 'Potato Salad', 'old_price' => 10000, 'new_price' => 15000],
                        ['name' => 'Caesar Salad', 'old_price' => 10000, 'new_price' => 15000],
                    ],
                ],
            ],
        ],
        [
            'name' => 'African Dishes',
            'groups' => [
                [
                    'items' => [
                        ['name' => 'Local Food', 'old_price' => 25000, 'new_price' => 30000],
                        ['name' => 'Fish Katogo', 'old_price' => 25000, 'new_price' => 40000],
                    ],
                ],
            ],
        ],
        [
            'name' => 'Main Courses',
            'groups' => [
                [
                    'name' => 'Goat',
                    'items' => [
                        ['name' => 'Deep Fried Goat', 'old_price' => 25000, 'new_price' => 30000],
                        ['name' => 'Goat Muchomo', 'old_price' => 25000, 'new_price' => 30000],
                        ['name' => 'Goat Stew', 'old_price' => 25000, 'new_price' => 30000],
                        ['name' => 'Goat Brochette', 'old_price' => 25000, 'new_price' => 30000],
                        ['name' => 'Grilled Goat', 'old_price' => 25000, 'new_price' => 30000],
                        ['name' => 'Pan Fried Goat', 'old_price' => 25000, 'new_price' => 30000],
                    ],
                ],
                [
                    'name' => 'Chicken',
                    'items' => [
                        ['name' => 'Chicken Fillet', 'old_price' => 30000, 'new_price' => 35000],
                        ['name' => 'Pan Fried Chicken', 'old_price' => 25000, 'new_price' => 30000],
                        ['name' => 'Boiled Chicken', 'old_price' => 25000, 'new_price' => 30000],
                        ['name' => 'Deep Fried Chicken', 'old_price' => 25000, 'new_price' => 30000],
                        ['name' => 'Chicken Maryland', 'old_price' => 25000, 'new_price' => 30000],
                        ['name' => 'Grilled Chicken', 'old_price' => 25000, 'new_price' => 30000],
                        ['name' => 'Rosemary Chicken', 'old_price' => 25000, 'new_price' => 30000],
                        ['name' => 'Chicken Schnitzel', 'old_price' => 30000, 'new_price' => 35000],
                        ['name' => 'Chicken Curry', 'old_price' => 25000, 'new_price' => 30000],
                        ['name' => 'Whole Chicken', 'old_price' => 100000, 'new_price' => 105000],
                        ['name' => 'Chicken Biryani', 'old_price' => 25000, 'new_price' => 30000],
                        ['name' => 'Chicken Stew', 'old_price' => 25000, 'new_price' => 30000],
                        ['name' => 'Paprika Chicken', 'old_price' => null, 'new_price' => 30000],
                    ],
                ],
                [
                    'name' => 'Beef',
                    'items' => [
                        ['name' => 'Beef Stew', 'old_price' => 25000, 'new_price' => 30000],
                        ['name' => 'Beef Curry', 'old_price' => 25000, 'new_price' => 30000],
                        ['name' => 'Pepper Steak', 'old_price' => 25000, 'new_price' => 30000],
                        ['name' => 'Grilled Fillet Steak', 'old_price' => 25000, 'new_price' => 30000],
                        ['name' => 'Beef Muchomo', 'old_price' => 25000, 'new_price' => 30000],
                        ['name' => 'Beef Burger', 'old_price' => 25000, 'new_price' => 30000],
                        ['name' => 'Sliced Beef', 'old_price' => 25000, 'new_price' => 30000],
                        ['name' => 'Braised Beef', 'old_price' => 25000, 'new_price' => 30000],
                        ['name' => 'Beef Brochette', 'old_price' => 25000, 'new_price' => 30000],
                        ['name' => 'Boiled Beef', 'old_price' => 25000, 'new_price' => 30000],
                        ['name' => 'Beef Stroganoff', 'old_price' => 25000, 'new_price' => 30000],
                        ['name' => 'Deep Fried Beef', 'old_price' => 25000, 'new_price' => 30000],
                    ],
                ],
                [
                    'name' => 'Fish',
                    'items' => [
                        ['name' => 'Whole Fish', 'old_price' => 30000, 'new_price' => 40000],
                        ['name' => 'Fried Fish Stew', 'old_price' => 30000, 'new_price' => 40000],
                        ['name' => 'Boiled Fresh Fish', 'old_price' => 30000, 'new_price' => 40000],
                        ['name' => 'Fish Fillet', 'old_price' => 30000, 'new_price' => 40000],
                        ['name' => 'Fish Fingers', 'old_price' => 30000, 'new_price' => 40000],
                        ['name' => 'Grilled Fish Fillet', 'old_price' => 30000, 'new_price' => 40000],
                        ['name' => "Fish Chef's Style", 'old_price' => 35000, 'new_price' => 40000],
                    ],
                ],
                [
                    'name' => 'Vegetarian',
                    'items' => [
                        ['name' => 'Spaghetti Neapolitana', 'old_price' => 25000, 'new_price' => 30000],
                        ['name' => 'Mixed Vegetable Curry', 'old_price' => 25000, 'new_price' => 30000],
                        ['name' => 'Aloo Mutter', 'old_price' => 25000, 'new_price' => 30000],
                        ['name' => 'Beans Sauce', 'old_price' => 20000, 'new_price' => 25000],
                        ['name' => 'Fresh Peas', 'old_price' => 20000, 'new_price' => 25000],
                    ],
                ],
                [
                    'name' => 'Pizza',
                    'items' => [
                        ['name' => 'Pizza King Size', 'old_price' => null, 'new_price' => 40000],
                        ['name' => 'Pizza Medium', 'old_price' => null, 'new_price' => 35000],
                    ],
                ],
            ],
        ],
    ],
];
