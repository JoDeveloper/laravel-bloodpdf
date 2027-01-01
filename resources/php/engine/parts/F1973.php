<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1973 {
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
$l7 = (($t0 <= (4.0))) ? 4 : 8;
$l8 = __fdiv(($l6 - $l5), (__u64tof($l7)));
$l6 = $l8 * (0.25);
$t1 = F221::run($l6);
$t2 = F220::run($l6);
$l6 = (__fdiv($t1, $t2)) * (1.3333333333333333);
$l9 = $l4 * $l6;
$l10 = $l3 * $l6;
$l11 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l7 === $l11);
if ($t3) { break 2; }
$l6 = $l5 + ($l8 * (__u64tof($l11)));
$t4 = F220::run($l6);
$l12 = $t4;
$t5 = F221::run($l6);
$l13 = $t5;
$l6 = $l8 + $l6;
$t6 = F220::run($l6);
$t7 = ($l1 + ($l3 * $l12)) - ($l10 * $l13);
$t8 = ($l9 * $l12) + ($l2 + ($l4 * $l13));
$l12 = $t6;
$l13 = $l1 + ($l3 * $l12);
$t9 = F221::run($l6);
$l6 = $t9;
$t10 = $l13 + ($l10 * $l6);
$l6 = $l2 + ($l4 * $l6);
F1807::run($l0, $t7, $t8, $t10, $l6 - ($l9 * $l12), $l13, $l6);
$l11 = __add64($l11, 1);
continue 1;
}
} while (false);
}
}
