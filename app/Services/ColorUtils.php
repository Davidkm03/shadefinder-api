<?php

namespace App\Services;

/**
 * Color conversion and analysis utilities.
 * 
 * Provides pure mathematical functions for color space conversions
 * (RGB, YCbCr, XYZ, CIELAB) and color difference calculations (CIEDE2000).
 */
class ColorUtils
{
    /**
     * Convert RGB to YCbCr color space using ITU-R BT.601 standard.
     *
     * @param int|float $r Red component (0-255)
     * @param int|float $g Green component (0-255)
     * @param int|float $b Blue component (0-255)
     * @return array{y: float, cb: float, cr: float} YCbCr components
     */
    public static function rgb2ycbcr($r, $g, $b): array
    {
        // Clamp RGB values to valid range
        $r = max(0, min(255, $r));
        $g = max(0, min(255, $g));
        $b = max(0, min(255, $b));

        // ITU-R BT.601 conversion formulas
        $y = 0.299 * $r + 0.587 * $g + 0.114 * $b;
        $cb = 128 - 0.168736 * $r - 0.331264 * $g + 0.5 * $b;
        $cr = 128 + 0.5 * $r - 0.418688 * $g - 0.081312 * $b;

        return [
            'y' => $y,
            'cb' => $cb,
            'cr' => $cr,
        ];
    }

    /**
     * Convert RGB to XYZ color space using sRGB D65 illuminant.
     *
     * @param int|float $r Red component (0-255)
     * @param int|float $g Green component (0-255)
     * @param int|float $b Blue component (0-255)
     * @return array{x: float, y: float, z: float} XYZ components
     */
    public static function rgb2xyz($r, $g, $b): array
    {
        // Clamp RGB values to valid range
        $r = max(0, min(255, $r));
        $g = max(0, min(255, $g));
        $b = max(0, min(255, $b));

        // Normalize to 0-1
        $r = $r / 255.0;
        $g = $g / 255.0;
        $b = $b / 255.0;

        // Apply sRGB gamma correction (inverse companding)
        $r = self::srgbGammaCorrection($r);
        $g = self::srgbGammaCorrection($g);
        $b = self::srgbGammaCorrection($b);

        // Convert to XYZ using sRGB D65 transformation matrix
        // Values are multiplied by 100 to match standard XYZ scale
        $x = ($r * 0.4124564 + $g * 0.3575761 + $b * 0.1804375) * 100;
        $y = ($r * 0.2126729 + $g * 0.7151522 + $b * 0.0721750) * 100;
        $z = ($r * 0.0193339 + $g * 0.1191920 + $b * 0.9503041) * 100;

        return [
            'x' => $x,
            'y' => $y,
            'z' => $z,
        ];
    }

    /**
     * Apply sRGB gamma correction (inverse companding).
     *
     * @param float $channel Normalized color channel (0-1)
     * @return float Linearized channel value
     */
    private static function srgbGammaCorrection(float $channel): float
    {
        if ($channel <= 0.04045) {
            return $channel / 12.92;
        }
        return pow(($channel + 0.055) / 1.055, 2.4);
    }

    /**
     * Convert XYZ to CIELAB color space using D65 illuminant.
     *
     * @param float $x X component
     * @param float $y Y component
     * @param float $z Z component
     * @return array{L: float, a: float, b: float} CIELAB components
     */
    public static function xyz2lab(float $x, float $y, float $z): array
    {
        // D65 standard illuminant reference white point
        $xn = 95.047;
        $yn = 100.0;
        $zn = 108.883;

        // Normalize by reference white
        $x = $x / $xn;
        $y = $y / $yn;
        $z = $z / $zn;

        // Apply LAB transformation function
        $x = self::labTransform($x);
        $y = self::labTransform($y);
        $z = self::labTransform($z);

        // Calculate CIELAB components
        $L = 116 * $y - 16;
        $a = 500 * ($x - $y);
        $b = 200 * ($y - $z);

        return [
            'L' => $L,
            'a' => $a,
            'b' => $b,
        ];
    }

    /**
     * Apply CIELAB transformation function with threshold.
     *
     * @param float $t Input value
     * @return float Transformed value
     */
    private static function labTransform(float $t): float
    {
        $delta = 6.0 / 29.0;
        $threshold = $delta * $delta * $delta;

        if ($t > $threshold) {
            return pow($t, 1.0 / 3.0);
        }
        return ($t / (3 * $delta * $delta)) + (4.0 / 29.0);
    }

    /**
     * Convert RGB directly to CIELAB color space.
     *
     * @param int|float $r Red component (0-255)
     * @param int|float $g Green component (0-255)
     * @param int|float $b Blue component (0-255)
     * @return array{L: float, a: float, b: float} CIELAB components
     */
    public static function rgb2lab($r, $g, $b): array
    {
        $xyz = self::rgb2xyz($r, $g, $b);
        return self::xyz2lab($xyz['x'], $xyz['y'], $xyz['z']);
    }

    /**
     * Calculate color difference using CIEDE2000 formula.
     *
     * Implements the complete CIEDE2000 color difference equation
     * with default parametric factors kL=1, kC=1, kH=1.
     *
     * @param array{L: float, a: float, b: float} $lab1 First color in CIELAB
     * @param array{L: float, a: float, b: float} $lab2 Second color in CIELAB
     * @return float Color difference (ΔE2000)
     */
    public static function deltaE2000(array $lab1, array $lab2): float
    {
        $L1 = $lab1['L'];
        $a1 = $lab1['a'];
        $b1 = $lab1['b'];
        
        $L2 = $lab2['L'];
        $a2 = $lab2['a'];
        $b2 = $lab2['b'];

        // Calculate C and h
        $C1 = sqrt($a1 * $a1 + $b1 * $b1);
        $C2 = sqrt($a2 * $a2 + $b2 * $b2);
        $C_bar = ($C1 + $C2) / 2.0;

        // Calculate a' (prime)
        $G = 0.5 * (1 - sqrt(pow($C_bar, 7) / (pow($C_bar, 7) + pow(25, 7))));
        $a1_prime = $a1 * (1 + $G);
        $a2_prime = $a2 * (1 + $G);

        // Calculate C' and h'
        $C1_prime = sqrt($a1_prime * $a1_prime + $b1 * $b1);
        $C2_prime = sqrt($a2_prime * $a2_prime + $b2 * $b2);

        $h1_prime = self::calculateHuePrime($a1_prime, $b1);
        $h2_prime = self::calculateHuePrime($a2_prime, $b2);

        // Calculate ΔL', ΔC', ΔH'
        $delta_L_prime = $L2 - $L1;
        $delta_C_prime = $C2_prime - $C1_prime;

        // Calculate Δh'
        $delta_h_prime = 0;
        if ($C1_prime * $C2_prime != 0) {
            $diff = $h2_prime - $h1_prime;
            if (abs($diff) <= 180) {
                $delta_h_prime = $diff;
            } elseif ($diff > 180) {
                $delta_h_prime = $diff - 360;
            } else {
                $delta_h_prime = $diff + 360;
            }
        }

        $delta_H_prime = 2 * sqrt($C1_prime * $C2_prime) * sin(deg2rad($delta_h_prime / 2));

        // Calculate mean values
        $L_bar_prime = ($L1 + $L2) / 2.0;
        $C_bar_prime = ($C1_prime + $C2_prime) / 2.0;

        // Calculate mean hue
        $h_bar_prime = 0;
        if ($C1_prime * $C2_prime != 0) {
            $sum = $h1_prime + $h2_prime;
            if (abs($h1_prime - $h2_prime) <= 180) {
                $h_bar_prime = $sum / 2.0;
            } elseif ($sum < 360) {
                $h_bar_prime = ($sum + 360) / 2.0;
            } else {
                $h_bar_prime = ($sum - 360) / 2.0;
            }
        }

        // Calculate T
        $T = 1 - 0.17 * cos(deg2rad($h_bar_prime - 30))
            + 0.24 * cos(deg2rad(2 * $h_bar_prime))
            + 0.32 * cos(deg2rad(3 * $h_bar_prime + 6))
            - 0.20 * cos(deg2rad(4 * $h_bar_prime - 63));

        // Calculate SL, SC, SH
        $SL = 1 + ((0.015 * pow($L_bar_prime - 50, 2)) / sqrt(20 + pow($L_bar_prime - 50, 2)));
        $SC = 1 + 0.045 * $C_bar_prime;
        $SH = 1 + 0.015 * $C_bar_prime * $T;

        // Calculate RT
        $delta_theta = 30 * exp(-pow(($h_bar_prime - 275) / 25, 2));
        $RC = 2 * sqrt(pow($C_bar_prime, 7) / (pow($C_bar_prime, 7) + pow(25, 7)));
        $RT = -$RC * sin(deg2rad(2 * $delta_theta));

        // Parametric factors (kL=1, kC=1, kH=1)
        $kL = 1.0;
        $kC = 1.0;
        $kH = 1.0;

        // Calculate final ΔE2000
        $term1 = $delta_L_prime / ($kL * $SL);
        $term2 = $delta_C_prime / ($kC * $SC);
        $term3 = $delta_H_prime / ($kH * $SH);
        $term4 = $RT * ($delta_C_prime / ($kC * $SC)) * ($delta_H_prime / ($kH * $SH));

        $deltaE = sqrt($term1 * $term1 + $term2 * $term2 + $term3 * $term3 + $term4);

        return $deltaE;
    }

    /**
     * Calculate hue angle in degrees for CIEDE2000.
     *
     * @param float $a_prime Prime a component
     * @param float $b b component
     * @return float Hue angle in degrees (0-360)
     */
    private static function calculateHuePrime(float $a_prime, float $b): float
    {
        if ($a_prime == 0 && $b == 0) {
            return 0;
        }

        $h = rad2deg(atan2($b, $a_prime));
        if ($h < 0) {
            $h += 360;
        }

        return $h;
    }

    /**
     * Calculate robust average of LAB color samples using trimmed median.
     *
     * Removes outliers by trimming 20% of extreme values before averaging.
     * This provides a more robust estimate when samples contain noise.
     *
     * @param array<array{L: float, a: float, b: float}> $samples Array of LAB color samples
     * @return array{L: float, a: float, b: float} Average LAB color
     */
    public static function labAverage(array $samples): array
    {
        if (empty($samples)) {
            return ['L' => 0.0, 'a' => 0.0, 'b' => 0.0];
        }

        if (count($samples) == 1) {
            return $samples[0];
        }

        // Extract each component
        $L_values = array_column($samples, 'L');
        $a_values = array_column($samples, 'a');
        $b_values = array_column($samples, 'b');

        // Calculate trimmed mean for each component (remove 20% outliers)
        $L_avg = self::trimmedMean($L_values, 0.2);
        $a_avg = self::trimmedMean($a_values, 0.2);
        $b_avg = self::trimmedMean($b_values, 0.2);

        return [
            'L' => $L_avg,
            'a' => $a_avg,
            'b' => $b_avg,
        ];
    }

    /**
     * Calculate trimmed mean by removing extreme values.
     *
     * @param array<float> $values Array of numeric values
     * @param float $trim_percent Percentage to trim from each end (0-0.5)
     * @return float Trimmed mean
     */
    private static function trimmedMean(array $values, float $trim_percent): float
    {
        if (empty($values)) {
            return 0.0;
        }

        $count = count($values);
        if ($count <= 2) {
            return array_sum($values) / $count;
        }

        // Sort values
        sort($values);

        // Calculate how many values to trim from each end
        $trim_count = (int) floor($count * $trim_percent);
        
        // Ensure we don't trim everything
        if ($trim_count * 2 >= $count) {
            $trim_count = (int) floor(($count - 1) / 2);
        }

        // Trim and calculate mean
        $trimmed = array_slice($values, $trim_count, $count - 2 * $trim_count);
        
        if (empty($trimmed)) {
            return array_sum($values) / $count;
        }

        return array_sum($trimmed) / count($trimmed);
    }

    /**
     * Estimate skin undertone based on CIELAB a* and b* values.
     *
     * Uses empirical rules to classify undertone:
     * - warm: reddish and yellowish (a > 0, b > 0)
     * - cool: greenish (a < 0)
     * - neutral: low chroma (|a| < 6, |b| < 6)
     * - olive: yellowish with low red (b > 8, a < 4)
     *
     * @param array{L: float, a: float, b: float} $lab CIELAB color
     * @return string Undertone classification ('warm', 'cool', 'neutral', 'olive')
     */
    public static function estimateUndertone(array $lab): string
    {
        $a = $lab['a'];
        $b = $lab['b'];

        // Check for neutral (low chroma)
        if (abs($a) < 6 && abs($b) < 6) {
            return 'neutral';
        }

        // Check for cool (greenish - negative a*) - prioritize before olive
        if ($a < 0) {
            return 'cool';
        }

        // Check for olive (high yellow, low red)
        if ($b > 8 && $a < 4) {
            return 'olive';
        }

        // Check for warm (reddish and yellowish)
        if ($a > 0 && $b > 0) {
            return 'warm';
        }

        // Default to neutral if no clear classification
        return 'neutral';
    }
}
