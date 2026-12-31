<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1705 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = (($l0 & 1) === 0);
if ($t0) { break 1; }
$l4 = $l3 - $l4;
$t1 = (($l1 & 1) === 0);
if ($t1) { break 2; }
$l5 = 0.0;
$l4 = $l4 * (0.5);
$t2 = ($l4 < (0.0));
if ($t2) { break 8; }
$t3 = __ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l4))[1]) & 9223372036854775807));
if ($t3) { break 8; }
$s0 = (($l4 > (0.0))) ? $l4 : (0.0);
return $s0;
} while (false);
$t4 = $l1 & 1;
if ($t4) { break 7; }
$l4 = $l3 - $l4;
$t5 = (($l2 & 255) + 4294967293) & 0xFFFFFFFF;
if ($t5 === 0) { break 2; } elseif ($t5 === 1) { break 3; } elseif ($t5 === 2) { break 4; } elseif ($t5 === 3) { break 5; } else { break 6; }
} while (false);
$l5 = 0.0;
$l4 = $l4 - $l6;
$t6 = ($l4 < (0.0));
if ($t6) { break 6; }
$t7 = __ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l4))[1]) & 9223372036854775807));
if ($t7) { break 6; }
$s0 = (($l4 > (0.0))) ? $l4 : (0.0);
return $s0;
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
$l5 = ($l7 & 1) ? ($l4 - $l6) : $l5;
} while (false);
return $l5;
}
}
