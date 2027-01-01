<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1868 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
$t0 = F152::run($l3, $l4);
$t1 = $l6 - $l5;
$l6 = $t0;
$l7 = (($l6 <= (4.0))) ? 4 : ((($l6 <= (16.0))) ? 8 : 16);
$l8 = __fdiv($t1, (__u64tof($l7)));
$l6 = $l8 * (0.25);
$t2 = F221::run($l6);
$t3 = F220::run($l6);
$l6 = (__fdiv($t2, $t3)) * (1.3333333333333333);
$l9 = $l4 * $l6;
$l10 = $l3 * $l6;
$l11 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = ($l7 === $l11);
if ($t4) { break 2; }
$l6 = $l5 + ($l8 * (__u64tof($l11)));
$t5 = F220::run($l6);
$l12 = $t5;
$t6 = F221::run($l6);
$l13 = $t6;
$l6 = $l8 + $l6;
$t7 = F220::run($l6);
$t8 = ($l1 + ($l3 * $l12)) - ($l10 * $l13);
$t9 = ($l9 * $l12) + ($l2 + ($l4 * $l13));
$l12 = $t7;
$l13 = $l1 + ($l3 * $l12);
$t10 = F221::run($l6);
$l6 = $t10;
$t11 = $l13 + ($l10 * $l6);
$l6 = $l2 + ($l4 * $l6);
F1807::run($l0, $t8, $t9, $t11, $l6 - ($l9 * $l12), $l13, $l6);
$l11 = __add64($l11, 1);
continue 1;
}
} while (false);
}
}
