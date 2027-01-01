<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1466 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l8 = __fdiv(($l6 - $l5), (__u64tof($l7)));
$l6 = $l8 * (0.25);
$t0 = F219::run($l6);
$t1 = F218::run($l6);
$l6 = (__fdiv($t0, $t1)) * (1.3333333333333333);
$l9 = $l4 * $l6;
$l10 = $l3 * $l6;
$l11 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = ($l7 === $l11);
if ($t2) { break 2; }
$l6 = $l5 + ($l8 * (__u64tof($l11)));
$t3 = F218::run($l6);
$l12 = $t3;
$t4 = F219::run($l6);
$l13 = $t4;
$l14 = $l8 + $l6;
$t5 = F218::run($l14);
$l6 = $t5;
$t6 = F219::run($l14);
$l14 = $t6;
F1444::run($l0, ($l1 + ($l3 * $l12)) - ($l10 * $l13), ($l9 * $l12) + ($l2 + ($l4 * $l13)), 1244232);
$l12 = $l1 + ($l3 * $l6);
$l13 = $l2 + ($l4 * $l14);
F1444::run($l0, $l12 + ($l10 * $l14), $l13 - ($l9 * $l6), 1244232);
F1444::run($l0, $l12, $l13, 1244280);
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1));
continue 1;
}
} while (false);
}
}
