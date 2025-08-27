<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Letter;
use App\Models\Number;
use App\Models\Shape;
use App\Models\Color;

class ContentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $this->seedLetters();
        $this->seedNumbers();
        $this->seedShapes();
        $this->seedColors();

        $this->command->info('Learning content seeded successfully!');
    }

    /**
     * Seed letters data.
     */
    private function seedLetters()
    {
        $letters = [
            ['letter' => 'A', 'phonetic' => '/eɪ/', 'type' => 'vowel', 'examples' => ['Apple', 'Ant', 'Airplane'], 'order_index' => 1],
            ['letter' => 'B', 'phonetic' => '/biː/', 'type' => 'consonant', 'examples' => ['Ball', 'Bear', 'Banana'], 'order_index' => 2],
            ['letter' => 'C', 'phonetic' => '/siː/', 'type' => 'consonant', 'examples' => ['Cat', 'Car', 'Cookie'], 'order_index' => 3],
            ['letter' => 'D', 'phonetic' => '/diː/', 'type' => 'consonant', 'examples' => ['Dog', 'Duck', 'Door'], 'order_index' => 4],
            ['letter' => 'E', 'phonetic' => '/iː/', 'type' => 'vowel', 'examples' => ['Elephant', 'Egg', 'Eye'], 'order_index' => 5],
            ['letter' => 'F', 'phonetic' => '/ɛf/', 'type' => 'consonant', 'examples' => ['Fish', 'Frog', 'Fire'], 'order_index' => 6],
            ['letter' => 'G', 'phonetic' => '/dʒiː/', 'type' => 'consonant', 'examples' => ['Goat', 'Grapes', 'Guitar'], 'order_index' => 7],
            ['letter' => 'H', 'phonetic' => '/eɪtʃ/', 'type' => 'consonant', 'examples' => ['Hat', 'Horse', 'House'], 'order_index' => 8],
            ['letter' => 'I', 'phonetic' => '/aɪ/', 'type' => 'vowel', 'examples' => ['Ice', 'Igloo', 'Island'], 'order_index' => 9],
            ['letter' => 'J', 'phonetic' => '/dʒeɪ/', 'type' => 'consonant', 'examples' => ['Jar', 'Jump', 'Juice'], 'order_index' => 10],
            ['letter' => 'K', 'phonetic' => '/keɪ/', 'type' => 'consonant', 'examples' => ['Kite', 'King', 'Key'], 'order_index' => 11],
            ['letter' => 'L', 'phonetic' => '/ɛl/', 'type' => 'consonant', 'examples' => ['Lion', 'Leaf', 'Lamp'], 'order_index' => 12],
            ['letter' => 'M', 'phonetic' => '/ɛm/', 'type' => 'consonant', 'examples' => ['Mouse', 'Moon', 'Milk'], 'order_index' => 13],
            ['letter' => 'N', 'phonetic' => '/ɛn/', 'type' => 'consonant', 'examples' => ['Nest', 'Net', 'Nose'], 'order_index' => 14],
            ['letter' => 'O', 'phonetic' => '/oʊ/', 'type' => 'vowel', 'examples' => ['Orange', 'Owl', 'Ocean'], 'order_index' => 15],
            ['letter' => 'P', 'phonetic' => '/piː/', 'type' => 'consonant', 'examples' => ['Pig', 'Pizza', 'Pencil'], 'order_index' => 16],
            ['letter' => 'Q', 'phonetic' => '/kjuː/', 'type' => 'consonant', 'examples' => ['Queen', 'Quilt', 'Question'], 'order_index' => 17],
            ['letter' => 'R', 'phonetic' => '/ɑːr/', 'type' => 'consonant', 'examples' => ['Rabbit', 'Rain', 'Robot'], 'order_index' => 18],
            ['letter' => 'S', 'phonetic' => '/ɛs/', 'type' => 'consonant', 'examples' => ['Sun', 'Snake', 'Star'], 'order_index' => 19],
            ['letter' => 'T', 'phonetic' => '/tiː/', 'type' => 'consonant', 'examples' => ['Tree', 'Tiger', 'Toy'], 'order_index' => 20],
            ['letter' => 'U', 'phonetic' => '/juː/', 'type' => 'vowel', 'examples' => ['Umbrella', 'Up', 'Under'], 'order_index' => 21],
            ['letter' => 'V', 'phonetic' => '/viː/', 'type' => 'consonant', 'examples' => ['Van', 'Violin', 'Volcano'], 'order_index' => 22],
            ['letter' => 'W', 'phonetic' => '/ˈdʌbəl.juː/', 'type' => 'consonant', 'examples' => ['Water', 'Whale', 'Window'], 'order_index' => 23],
            ['letter' => 'X', 'phonetic' => '/ɛks/', 'type' => 'consonant', 'examples' => ['Xylophone', 'X-ray', 'Box'], 'order_index' => 24],
            ['letter' => 'Y', 'phonetic' => '/waɪ/', 'type' => 'consonant', 'examples' => ['Yellow', 'Yo-yo', 'Yard'], 'order_index' => 25],
            ['letter' => 'Z', 'phonetic' => '/ziː/', 'type' => 'consonant', 'examples' => ['Zebra', 'Zoo', 'Zero'], 'order_index' => 26],
        ];

        foreach ($letters as $letterData) {
            $letterData['activities'] = ['Tracing', 'Sound Match', 'Word Building'];
            $letterData['is_active'] = true;
            Letter::create($letterData);
        }
    }

    /**
     * Seed numbers data.
     */
    private function seedNumbers()
    {
        $numbers = [
            ['number' => 0, 'word' => 'zero', 'examples' => ['Nothing', 'Empty', 'None'], 'order_index' => 0],
            ['number' => 1, 'word' => 'one', 'examples' => ['One apple', 'Single', 'First'], 'order_index' => 1],
            ['number' => 2, 'word' => 'two', 'examples' => ['Two eyes', 'Pair', 'Second'], 'order_index' => 2],
            ['number' => 3, 'word' => 'three', 'examples' => ['Three wheels', 'Triangle', 'Third'], 'order_index' => 3],
            ['number' => 4, 'word' => 'four', 'examples' => ['Four legs', 'Square', 'Fourth'], 'order_index' => 4],
            ['number' => 5, 'word' => 'five', 'examples' => ['Five fingers', 'Hand', 'Fifth'], 'order_index' => 5],
            ['number' => 6, 'word' => 'six', 'examples' => ['Six sides', 'Half dozen', 'Sixth'], 'order_index' => 6],
            ['number' => 7, 'word' => 'seven', 'examples' => ['Seven days', 'Week', 'Seventh'], 'order_index' => 7],
            ['number' => 8, 'word' => 'eight', 'examples' => ['Eight legs', 'Octopus', 'Eighth'], 'order_index' => 8],
            ['number' => 9, 'word' => 'nine', 'examples' => ['Nine lives', 'Cat', 'Ninth'], 'order_index' => 9],
            ['number' => 10, 'word' => 'ten', 'examples' => ['Ten toes', 'Decade', 'Tenth'], 'order_index' => 10],
        ];

        foreach ($numbers as $numberData) {
            $numberData['activities'] = ['Counting', 'Number Match', 'Math Games'];
            $numberData['is_active'] = true;
            Number::create($numberData);
        }
    }

    /**
     * Seed shapes data.
     */
    private function seedShapes()
    {
        $shapes = [
            [
                'name' => 'Circle',
                'properties' => ['sides' => 0, 'angles' => 0, 'curved' => true],
                'examples' => ['Ball', 'Sun', 'Wheel', 'Coin'],
                'color' => '#FF6B6B',
                'order_index' => 1
            ],
            [
                'name' => 'Square',
                'properties' => ['sides' => 4, 'angles' => 4, 'equal_sides' => true],
                'examples' => ['Box', 'Window', 'Dice', 'Tile'],
                'color' => '#4ECDC4',
                'order_index' => 2
            ],
            [
                'name' => 'Triangle',
                'properties' => ['sides' => 3, 'angles' => 3],
                'examples' => ['Pyramid', 'Mountain', 'Slice of pizza', 'Roof'],
                'color' => '#45B7D1',
                'order_index' => 3
            ],
            [
                'name' => 'Rectangle',
                'properties' => ['sides' => 4, 'angles' => 4, 'opposite_sides_equal' => true],
                'examples' => ['Door', 'Book', 'Phone', 'TV'],
                'color' => '#F7DC6F',
                'order_index' => 4
            ],
            [
                'name' => 'Oval',
                'properties' => ['curved' => true, 'elongated' => true],
                'examples' => ['Egg', 'Face', 'Mirror', 'Track'],
                'color' => '#BB8FCE',
                'order_index' => 5
            ],
            [
                'name' => 'Star',
                'properties' => ['points' => 5, 'angles' => 10],
                'examples' => ['Night sky', 'Flag', 'Award', 'Christmas tree'],
                'color' => '#F8C471',
                'order_index' => 6
            ],
        ];

        foreach ($shapes as $shapeData) {
            $shapeData['activities'] = ['Shape Match', 'Drawing', 'Recognition'];
            $shapeData['is_active'] = true;
            Shape::create($shapeData);
        }
    }

    /**
     * Seed colors data.
     */
    private function seedColors()
    {
        $colors = [
            [
                'name' => 'Red',
                'hex_code' => '#FF0000',
                'rgb_code' => '255,0,0',
                'category' => 'primary',
                'examples' => ['Apple', 'Fire truck', 'Rose', 'Strawberry'],
                'order_index' => 1
            ],
            [
                'name' => 'Blue',
                'hex_code' => '#0000FF',
                'rgb_code' => '0,0,255',
                'category' => 'primary',
                'examples' => ['Sky', 'Ocean', 'Blueberry', 'Jeans'],
                'order_index' => 2
            ],
            [
                'name' => 'Yellow',
                'hex_code' => '#FFFF00',
                'rgb_code' => '255,255,0',
                'category' => 'primary',
                'examples' => ['Sun', 'Banana', 'Lemon', 'School bus'],
                'order_index' => 3
            ],
            [
                'name' => 'Green',
                'hex_code' => '#00FF00',
                'rgb_code' => '0,255,0',
                'category' => 'secondary',
                'examples' => ['Grass', 'Tree', 'Frog', 'Lettuce'],
                'order_index' => 4
            ],
            [
                'name' => 'Orange',
                'hex_code' => '#FFA500',
                'rgb_code' => '255,165,0',
                'category' => 'secondary',
                'examples' => ['Orange fruit', 'Pumpkin', 'Carrot', 'Tiger'],
                'order_index' => 5
            ],
            [
                'name' => 'Purple',
                'hex_code' => '#800080',
                'rgb_code' => '128,0,128',
                'category' => 'secondary',
                'examples' => ['Grapes', 'Eggplant', 'Lavender', 'Amethyst'],
                'order_index' => 6
            ],
            [
                'name' => 'Pink',
                'hex_code' => '#FFC0CB',
                'rgb_code' => '255,192,203',
                'category' => 'tertiary',
                'examples' => ['Flamingo', 'Cotton candy', 'Cherry blossom', 'Pig'],
                'order_index' => 7
            ],
            [
                'name' => 'Brown',
                'hex_code' => '#A52A2A',
                'rgb_code' => '165,42,42',
                'category' => 'neutral',
                'examples' => ['Tree trunk', 'Chocolate', 'Bear', 'Soil'],
                'order_index' => 8
            ],
            [
                'name' => 'Black',
                'hex_code' => '#000000',
                'rgb_code' => '0,0,0',
                'category' => 'neutral',
                'examples' => ['Night', 'Crow', 'Coal', 'Tire'],
                'order_index' => 9
            ],
            [
                'name' => 'White',
                'hex_code' => '#FFFFFF',
                'rgb_code' => '255,255,255',
                'category' => 'neutral',
                'examples' => ['Snow', 'Cloud', 'Milk', 'Paper'],
                'order_index' => 10
            ],
        ];

        foreach ($colors as $colorData) {
            $colorData['activities'] = ['Color Match', 'Coloring', 'Sorting'];
            $colorData['is_active'] = true;
            Color::create($colorData);
        }
    }
}
