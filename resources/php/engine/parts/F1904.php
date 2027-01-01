<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1904 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
$l8 = 0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
$l7 = $l3;
if ((($l3 > $l4))) { goto B8; }
$l7 = $l3;
if ((($l4 != $l4))) { goto B8; }
$l7 = $l4;
if ((($l3 != $l4))) { goto B8; }
$l7 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l4))[1]) & (\unpack('q', \pack('e', $l3))[1]))))[1];
B8:
$l8 = (($l7 <= (4.0))) ? 4 : ((($l7 <= (16.0))) ? 8 : 16);
$l6 = namespace\__fdiv(($l6 - $l5), (namespace\__u64tof($l8)));
$l7 = $l6 * (0.25);
$t3 = F220::run($l7);
$t4 = F219::run($l7);
$l7 = (namespace\__fdiv($t3, $t4)) * (1.3333333333333333);
$l9 = $l4 * $l7;
$l10 = $l3 * $l7;
$l11 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === $l11))) { goto B28; }
$l7 = $l5 + ($l6 * (namespace\__u64tof($l11)));
$l12 = (F219::run($l7));
$l13 = (F220::run($l7));
$l7 = $l6 + $l7;
$t8 = F219::run($l7);
$t9 = ($l1 + ($l3 * $l12)) - ($l10 * $l13);
$t10 = ($l9 * $l12) + ($l2 + ($l4 * $l13));
$l12 = $t8;
$l13 = $l1 + ($l3 * $l12);
$l7 = (F220::run($l7));
$t12 = $l13 + ($l10 * $l7);
$l7 = $l2 + ($l4 * $l7);
F1843::run($l0, $t9, $t10, $t12, $l7 - ($l9 * $l12), $l13, $l7);
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
continue 1;
}
B28:
}
}
