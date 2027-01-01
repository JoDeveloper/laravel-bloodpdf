<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1659 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
$l2 = 0.0;
$l3 = 0;
$l2 = 1.0;
do {
$t0 = ($l0 == (1.0));
if ($t0) { break 1; }
$t1 = ($l1 == (0.0));
if ($t1) { break 1; }
do {
$t2 = ($l0 != (0.0));
if ($t2) { break 1; }
$s0 = (($l1 > (0.0))) ? (0.0) : (INF);
return $s0;
} while (false);
do {
$l2 = __ftrunc($l1);
$t3 = ($l2 != $l1);
if ($t3) { break 1; }
$t4 = (((int)(((\abs($l1)) <= (1024.0)))) === 0);
if ($t4) { break 1; }
$l3 = __sat_u64(((($l1 < (0.0))) ? (-$l2) : $l2));
$l2 = 1.0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t5 = ($l3 === 0);
if ($t5) { break 2; }
$l2 = ((($l3 & 1) === 0)) ? $l2 : ($l2 * $l0);
$l3 = (($l3 >> 1) & 9223372036854775807);
$l0 = $l0 * $l0;
continue 1;
}
} while (false);
$s0 = (($l1 < (0.0))) ? (__fdiv((1.0), $l2)) : $l2;
return $s0;
} while (false);
$l2 = NAN;
$t6 = (((int)(($l0 > (0.0)))) === 0);
if ($t6) { break 1; }
$t7 = F1673::run($l0);
$t8 = F1674::run($l1 * $t7);
$l2 = $t8;
} while (false);
return $l2;
}
}
