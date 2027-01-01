<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1260 {
public static function run($l0, $l1, $l2, $l3) {
$l2 = (($l2 <= (0.0))) ? $l2 : ((\ceil((($l2 * (85.33333333333333)) + (-1.0E-6)))) * (0.01171875));
do {
do {
do {
$t0 = (($l3 & 255) + 4294967295) & 0xFFFFFFFF;
if ($t0 === 0) { break 1; } elseif ($t0 === 1) { break 2; } elseif ($t0 === 2) { break 3; } elseif ($t0 === 3) { break 3; } elseif ($t0 === 4) { break 2; } elseif ($t0 === 5) { break 1; } else { break 3; }
} while (false);
$t1 = (((int)(($l1 > $l2))) === 0);
if ($t1) { break 2; }
$t2 = F622::run(($l1 - $l2) * (0.5));
$s0 = $l0 + $t2;
return $s0;
} while (false);
$l0 = (($l1 > $l2)) ? ($l0 + ($l1 - $l2)) : $l0;
} while (false);
return $l0;
}
}
