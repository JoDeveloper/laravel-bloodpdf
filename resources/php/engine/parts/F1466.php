<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1466 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l8 = namespace\__fdiv(($l6 - $l5), (namespace\__u64tof($l7)));
$l6 = $l8 * (0.25);
$t0 = F219::run($l6);
$t1 = F218::run($l6);
$l6 = (namespace\__fdiv($t0, $t1)) * (1.3333333333333333);
$l9 = $l4 * $l6;
$l10 = $l3 * $l6;
$l11 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === $l11))) { goto B12; }
$l6 = $l5 + ($l8 * (namespace\__u64tof($l11)));
$l12 = (F218::run($l6));
$l13 = (F219::run($l6));
$l14 = $l8 + $l6;
$l6 = (F218::run($l14));
$l14 = (F219::run($l14));
F1444::run($l0, ($l1 + ($l3 * $l12)) - ($l10 * $l13), ($l9 * $l12) + ($l2 + ($l4 * $l13)), 1244232);
$l12 = $l1 + ($l3 * $l6);
$l13 = $l2 + ($l4 * $l14);
F1444::run($l0, $l12 + ($l10 * $l14), $l13 - ($l9 * $l6), 1244232);
F1444::run($l0, $l12, $l13, 1244280);
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
continue 1;
}
B12:
}
}
