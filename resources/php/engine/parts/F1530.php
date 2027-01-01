<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1530 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
$l4 = $l3 - $l4;
do {
$t0 = (($l0 & 1) === 0);
if ($t0) { break 1; }
do {
$t1 = (($l1 & 1) === 0);
if ($t1) { break 1; }
$s0 = (($l4 >= (0.0))) ? ($l4 * (0.5)) : (($l7 & 1) ? $l4 : (0.0));
return $s0;
} while (false);
$l4 = $l4 - $l6;
$s0 = (($l4 >= (0.0))) ? $l4 : (($l7 & 1) ? $l4 : (0.0));
return $s0;
} while (false);
do {
$t2 = $l1 & 1;
if ($t2) { break 1; }
do {
do {
do {
do {
do {
$t3 = (($l2 & 255) + 4294967293) & 0xFFFFFFFF;
if ($t3 === 0) { break 1; } elseif ($t3 === 1) { break 2; } elseif ($t3 === 2) { break 3; } elseif ($t3 === 3) { break 4; } else { break 5; }
} while (false);
$s0 = ($l7 & 1) ? $l5 : ($l4 - $l6);
return $s0;
} while (false);
$s0 = ($l8 & 1) ? ($l4 - $l6) : $l5;
return $s0;
} while (false);
$s0 = ($l8 & 1) ? $l5 : ($l4 - $l6);
return $s0;
} while (false);
$s0 = $l5 + ((($l4 - $l5) - $l6) * (0.5));
return $s0;
} while (false);
$s0 = ($l7 & 1) ? ($l4 - $l6) : $l5;
return $s0;
} while (false);
return ((($l4 - $l5) >= (0.0))) ? $l5 : (($l7 & 1) ? $l4 : $l5);
}
}
