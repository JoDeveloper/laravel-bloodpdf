<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1248 {
public static function run($l0, $l1, $l2, $l3) {
do {
do {
do {
$t0 = (($l3 & 255) + 4294967295) & 0xFFFFFFFF;
if ($t0 === 0) { break 1; } elseif ($t0 === 1) { break 2; } elseif ($t0 === 2) { break 3; } elseif ($t0 === 3) { break 3; } elseif ($t0 === 4) { break 2; } elseif ($t0 === 5) { break 1; } else { break 3; }
} while (false);
$s0 = (($l1 > $l2)) ? ($l0 + (($l1 - $l2) * (0.5))) : $l0;
return $s0;
} while (false);
$l0 = (($l1 > $l2)) ? ($l0 + ($l1 - $l2)) : $l0;
} while (false);
return $l0;
}
}
