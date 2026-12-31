<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1680 {
public static function run($l0, $l1, $l2) {
$l3 = 0;
$l3 = 0;
do {
do {
do {
do {
do {
do {
$t0 = (($l1 & 255) + 4294967295) & 0xFFFFFFFF;
if ($t0 === 0) { break 1; } elseif ($t0 === 1) { break 2; } elseif ($t0 === 2) { break 3; } elseif ($t0 === 3) { break 4; } elseif ($t0 === 4) { break 5; } else { break 6; }
} while (false);
$s0 = (int)(($l0 >= ($l2 + (-0.01))));
return $s0;
} while (false);
$s0 = (int)(($l0 <= ($l2 + (0.01))));
return $s0;
} while (false);
$s0 = (int)(($l0 > ($l2 + (0.001))));
return $s0;
} while (false);
$s0 = (int)(($l0 < ($l2 + (-0.001))));
return $s0;
} while (false);
$l3 = (int)(((\abs(($l0 - $l2))) < (0.5)));
} while (false);
return $l3;
}
}
