<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1902 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
$l7 = 0.0;
$l8 = 0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
$l7 = $l3;
do {
$t0 = ($l3 > $l4);
if ($t0) { break 1; }
$l7 = $l3;
$t1 = ($l4 != $l4);
if ($t1) { break 1; }
$l7 = $l4;
$t2 = ($l3 != $l4);
if ($t2) { break 1; }
$l7 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) & (\unpack('q', \pack('e', $l3))[1]))))[1];
} while (false);
$l8 = (($l7 <= (4.0))) ? 4 : ((($l7 <= (16.0))) ? 8 : 16);
$l6 = __fdiv(($l6 - $l5), (__u64tof($l8)));
$l7 = $l6 * (0.25);
$t3 = F219::run($l7);
$t4 = F218::run($l7);
$l7 = (__fdiv($t3, $t4)) * (1.3333333333333333);
$l9 = $l4 * $l7;
$l10 = $l3 * $l7;
$l11 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t5 = ($l8 === $l11);
if ($t5) { break 2; }
$l7 = $l5 + ($l6 * (__u64tof($l11)));
$t6 = F218::run($l7);
$l12 = $t6;
$t7 = F219::run($l7);
$l13 = $t7;
$l7 = $l6 + $l7;
$t8 = F218::run($l7);
$t9 = ($l1 + ($l3 * $l12)) - ($l10 * $l13);
$t10 = ($l9 * $l12) + ($l2 + ($l4 * $l13));
$l12 = $t8;
$l13 = $l1 + ($l3 * $l12);
$t11 = F219::run($l7);
$l7 = $t11;
$t12 = $l13 + ($l10 * $l7);
$l7 = $l2 + ($l4 * $l7);
F1843::run($l0, $t9, $t10, $t12, $l7 - ($l9 * $l12), $l13, $l7);
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : __add64($l11, 1));
continue 1;
}
} while (false);
}
}
