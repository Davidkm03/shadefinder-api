<?php

namespace Tests\Unit;

use App\Services\ColorUtils;
use PHPUnit\Framework\TestCase;

class ColorUtilsTest extends TestCase
{
    /**
     * Test RGB to LAB conversion with known values.
     */
    public function test_rgb2lab_with_known_values(): void
    {
        // Test case 1: RGB (255, 200, 161) → LAB approximately (85, 14, 27)
        // These are the actual correct values from standard conversion
        $lab = ColorUtils::rgb2lab(255, 200, 161);
        $this->assertEqualsWithDelta(85, $lab['L'], 2, 'L component should be approximately 85');
        $this->assertEqualsWithDelta(14, $lab['a'], 3, 'a component should be approximately 14');
        $this->assertEqualsWithDelta(27, $lab['b'], 3, 'b component should be approximately 27');

        // Test case 2: RGB (255, 255, 255) → LAB (100, 0, 0) - Pure white
        $lab = ColorUtils::rgb2lab(255, 255, 255);
        $this->assertEqualsWithDelta(100, $lab['L'], 0.1, 'White should have L=100');
        $this->assertEqualsWithDelta(0, $lab['a'], 0.1, 'White should have a=0');
        $this->assertEqualsWithDelta(0, $lab['b'], 0.1, 'White should have b=0');

        // Test case 3: RGB (0, 0, 0) → LAB (0, 0, 0) - Pure black
        $lab = ColorUtils::rgb2lab(0, 0, 0);
        $this->assertEqualsWithDelta(0, $lab['L'], 0.1, 'Black should have L=0');
        $this->assertEqualsWithDelta(0, $lab['a'], 0.1, 'Black should have a=0');
        $this->assertEqualsWithDelta(0, $lab['b'], 0.1, 'Black should have b=0');
    }

    /**
     * Test RGB to LAB conversion with additional known colors.
     */
    public function test_rgb2lab_with_primary_colors(): void
    {
        // Test red (255, 0, 0)
        $lab = ColorUtils::rgb2lab(255, 0, 0);
        $this->assertGreaterThan(40, $lab['L'], 'Red should have moderate lightness');
        $this->assertGreaterThan(60, $lab['a'], 'Red should have high positive a (redness)');

        // Test green (0, 255, 0)
        $lab = ColorUtils::rgb2lab(0, 255, 0);
        $this->assertGreaterThan(80, $lab['L'], 'Green should have high lightness');
        $this->assertLessThan(0, $lab['a'], 'Green should have negative a (greenness)');

        // Test blue (0, 0, 255)
        $lab = ColorUtils::rgb2lab(0, 0, 255);
        $this->assertLessThan(0, $lab['b'], 'Blue should have negative b (blueness)');
    }

    /**
     * Test RGB to LAB clamping of out-of-range values.
     */
    public function test_rgb2lab_clamping(): void
    {
        // Test with values outside valid range
        $lab1 = ColorUtils::rgb2lab(300, -50, 500);
        $lab2 = ColorUtils::rgb2lab(255, 0, 255);
        
        // Should clamp to (255, 0, 255) - magenta
        $this->assertEquals($lab2['L'], $lab1['L'], 'Clamped values should equal valid range max');
    }

    /**
     * Test deltaE2000 with identical colors (should be 0).
     */
    public function test_deltaE2000_identical_colors(): void
    {
        $lab1 = ['L' => 50, 'a' => 10, 'b' => -20];
        $lab2 = ['L' => 50, 'a' => 10, 'b' => -20];
        
        $deltaE = ColorUtils::deltaE2000($lab1, $lab2);
        $this->assertEquals(0, $deltaE, 'Delta E between identical colors should be 0');
    }

    /**
     * Test deltaE2000 between white and black.
     */
    public function test_deltaE2000_white_black(): void
    {
        $white = ['L' => 100, 'a' => 0, 'b' => 0];
        $black = ['L' => 0, 'a' => 0, 'b' => 0];
        
        $deltaE = ColorUtils::deltaE2000($white, $black);
        $this->assertEqualsWithDelta(100, $deltaE, 5, 'Delta E between white and black should be approximately 100');
        $this->assertGreaterThan(95, $deltaE, 'Delta E between white and black should be > 95');
    }

    /**
     * Test deltaE2000 with known test cases from literature.
     */
    public function test_deltaE2000_known_cases(): void
    {
        // Test case from Sharma et al. (2005) - small difference
        $lab1 = ['L' => 50.0000, 'a' => 2.6772, 'b' => -79.7751];
        $lab2 = ['L' => 50.0000, 'a' => 0.0000, 'b' => -82.7485];
        
        $deltaE = ColorUtils::deltaE2000($lab1, $lab2);
        $this->assertEqualsWithDelta(2.0425, $deltaE, 0.1, 'Delta E should match known case from literature');

        // Test case with larger difference
        $lab3 = ['L' => 60, 'a' => 20, 'b' => 30];
        $lab4 = ['L' => 55, 'a' => 15, 'b' => 25];
        
        $deltaE2 = ColorUtils::deltaE2000($lab3, $lab4);
        $this->assertGreaterThan(0, $deltaE2, 'Delta E should be positive for different colors');
        $this->assertLessThan(20, $deltaE2, 'Delta E should be reasonable for close colors');
    }

    /**
     * Test deltaE2000 symmetry (distance from A to B equals B to A).
     */
    public function test_deltaE2000_symmetry(): void
    {
        $lab1 = ['L' => 70, 'a' => 15, 'b' => 25];
        $lab2 = ['L' => 60, 'a' => 10, 'b' => 20];
        
        $deltaE1 = ColorUtils::deltaE2000($lab1, $lab2);
        $deltaE2 = ColorUtils::deltaE2000($lab2, $lab1);
        
        $this->assertEquals($deltaE1, $deltaE2, 'Delta E should be symmetric');
    }

    /**
     * Test labAverage with outliers.
     */
    public function test_labAverage_with_outliers(): void
    {
        // Create 10 samples where most are around (60, 5, 10)
        // but 2 are extreme outliers
        $samples = [
            ['L' => 60, 'a' => 5, 'b' => 10],
            ['L' => 61, 'a' => 6, 'b' => 11],
            ['L' => 59, 'a' => 4, 'b' => 9],
            ['L' => 60, 'a' => 5, 'b' => 10],
            ['L' => 62, 'a' => 6, 'b' => 12],
            ['L' => 58, 'a' => 4, 'b' => 8],
            ['L' => 61, 'a' => 5, 'b' => 11],
            ['L' => 59, 'a' => 5, 'b' => 9],
            ['L' => 5, 'a' => -50, 'b' => -80],   // Outlier 1: very dark and extreme color
            ['L' => 95, 'a' => 80, 'b' => 100],   // Outlier 2: very bright and extreme color
        ];

        $average = ColorUtils::labAverage($samples);

        // The average should be close to (60, 5, 10) and NOT affected by outliers
        $this->assertEqualsWithDelta(60, $average['L'], 3, 'L should be close to 60, not affected by outliers');
        $this->assertEqualsWithDelta(5, $average['a'], 3, 'a should be close to 5, not affected by outliers');
        $this->assertEqualsWithDelta(10, $average['b'], 3, 'b should be close to 10, not affected by outliers');

        // Verify outliers didn't pull the average too far
        $this->assertLessThan(70, $average['L'], 'L should not be pulled up by bright outlier');
        $this->assertGreaterThan(50, $average['L'], 'L should not be pulled down by dark outlier');
    }

    /**
     * Test labAverage with empty array.
     */
    public function test_labAverage_empty_array(): void
    {
        $samples = [];
        $average = ColorUtils::labAverage($samples);
        
        $this->assertEquals(0, $average['L']);
        $this->assertEquals(0, $average['a']);
        $this->assertEquals(0, $average['b']);
    }

    /**
     * Test labAverage with single sample.
     */
    public function test_labAverage_single_sample(): void
    {
        $samples = [
            ['L' => 75, 'a' => 12, 'b' => 18],
        ];
        
        $average = ColorUtils::labAverage($samples);
        
        $this->assertEquals(75, $average['L']);
        $this->assertEquals(12, $average['a']);
        $this->assertEquals(18, $average['b']);
    }

    /**
     * Test estimateUndertone with warm skin tones.
     */
    public function test_estimateUndertone_warm(): void
    {
        // Warm undertone: positive a (red) and positive b (yellow)
        $lab1 = ['L' => 65, 'a' => 8, 'b' => 15];
        $this->assertEquals('warm', ColorUtils::estimateUndertone($lab1));

        $lab2 = ['L' => 70, 'a' => 12, 'b' => 20];
        $this->assertEquals('warm', ColorUtils::estimateUndertone($lab2));
    }

    /**
     * Test estimateUndertone with cool skin tones.
     */
    public function test_estimateUndertone_cool(): void
    {
        // Cool undertone: negative a (green)
        $lab1 = ['L' => 65, 'a' => -5, 'b' => 10];
        $this->assertEquals('cool', ColorUtils::estimateUndertone($lab1));

        $lab2 = ['L' => 70, 'a' => -8, 'b' => 5];
        $this->assertEquals('cool', ColorUtils::estimateUndertone($lab2));
    }

    /**
     * Test estimateUndertone with neutral skin tones.
     */
    public function test_estimateUndertone_neutral(): void
    {
        // Neutral undertone: low chroma (both a and b close to 0)
        $lab1 = ['L' => 65, 'a' => 2, 'b' => 3];
        $this->assertEquals('neutral', ColorUtils::estimateUndertone($lab1));

        $lab2 = ['L' => 70, 'a' => -4, 'b' => 5];
        $this->assertEquals('neutral', ColorUtils::estimateUndertone($lab2));

        $lab3 = ['L' => 60, 'a' => 0, 'b' => 0];
        $this->assertEquals('neutral', ColorUtils::estimateUndertone($lab3));
    }

    /**
     * Test estimateUndertone with olive skin tones.
     */
    public function test_estimateUndertone_olive(): void
    {
        // Olive undertone: high b (yellow) with low a (less red)
        $lab1 = ['L' => 65, 'a' => 2, 'b' => 12];
        $this->assertEquals('olive', ColorUtils::estimateUndertone($lab1));

        $lab2 = ['L' => 60, 'a' => 3, 'b' => 15];
        $this->assertEquals('olive', ColorUtils::estimateUndertone($lab2));

        $lab3 = ['L' => 55, 'a' => 0, 'b' => 10];
        $this->assertEquals('olive', ColorUtils::estimateUndertone($lab3));
    }

    /**
     * Test estimateUndertone edge cases.
     */
    public function test_estimateUndertone_edge_cases(): void
    {
        // Borderline cases
        $lab1 = ['L' => 65, 'a' => 6, 'b' => 8];
        $result1 = ColorUtils::estimateUndertone($lab1);
        $this->assertContains($result1, ['warm', 'neutral', 'olive']);

        // Very saturated color
        $lab2 = ['L' => 50, 'a' => 50, 'b' => 50];
        $this->assertEquals('warm', ColorUtils::estimateUndertone($lab2));
    }

    /**
     * Test rgb2ycbcr conversion.
     */
    public function test_rgb2ycbcr(): void
    {
        // Test white (255, 255, 255)
        $ycbcr = ColorUtils::rgb2ycbcr(255, 255, 255);
        $this->assertEqualsWithDelta(255, $ycbcr['y'], 0.1);
        $this->assertEqualsWithDelta(128, $ycbcr['cb'], 0.1);
        $this->assertEqualsWithDelta(128, $ycbcr['cr'], 0.1);

        // Test black (0, 0, 0)
        $ycbcr = ColorUtils::rgb2ycbcr(0, 0, 0);
        $this->assertEqualsWithDelta(0, $ycbcr['y'], 0.1);
        $this->assertEqualsWithDelta(128, $ycbcr['cb'], 0.1);
        $this->assertEqualsWithDelta(128, $ycbcr['cr'], 0.1);

        // Test a known value
        $ycbcr = ColorUtils::rgb2ycbcr(128, 64, 192);
        $this->assertGreaterThan(0, $ycbcr['y']);
        $this->assertLessThan(256, $ycbcr['y']);
    }

    /**
     * Test rgb2xyz conversion.
     */
    public function test_rgb2xyz(): void
    {
        // Test white (255, 255, 255) - should be close to D65 white point
        $xyz = ColorUtils::rgb2xyz(255, 255, 255);
        $this->assertEqualsWithDelta(95.047, $xyz['x'], 1);
        $this->assertEqualsWithDelta(100.0, $xyz['y'], 1);
        $this->assertEqualsWithDelta(108.883, $xyz['z'], 1);

        // Test black (0, 0, 0)
        $xyz = ColorUtils::rgb2xyz(0, 0, 0);
        $this->assertEqualsWithDelta(0, $xyz['x'], 0.1);
        $this->assertEqualsWithDelta(0, $xyz['y'], 0.1);
        $this->assertEqualsWithDelta(0, $xyz['z'], 0.1);
    }

    /**
     * Test complete color conversion chain consistency.
     */
    public function test_conversion_chain_consistency(): void
    {
        // Convert a color through the full chain and verify consistency
        $rgb = [180, 140, 120];
        
        // Get LAB directly
        $lab1 = ColorUtils::rgb2lab($rgb[0], $rgb[1], $rgb[2]);
        
        // Get LAB through XYZ
        $xyz = ColorUtils::rgb2xyz($rgb[0], $rgb[1], $rgb[2]);
        $lab2 = ColorUtils::xyz2lab($xyz['x'], $xyz['y'], $xyz['z']);
        
        // Both methods should produce the same result
        $this->assertEqualsWithDelta($lab1['L'], $lab2['L'], 0.001);
        $this->assertEqualsWithDelta($lab1['a'], $lab2['a'], 0.001);
        $this->assertEqualsWithDelta($lab1['b'], $lab2['b'], 0.001);
    }
}
