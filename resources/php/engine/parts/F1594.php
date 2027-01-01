<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1594 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
$l7 = 0;
$l2 = (namespace\__loadI64($l0 + 8));
$l3 = (int)(((4095 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)));
$l4 = (namespace\__loadI64($l1 + 16));
$t2 = namespace\__loadI64($l1 + 8);
$l5 = (($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $t2;
$l6 = $l3 & ((int)(($l5 !== 0)));
if (($l3)) { goto B11; }
if ((($l5 === 0))) { goto B11; }
$t5 = namespace\__loadI32($l1);
$l3 = (($l4 < -6917529027641081856)) ? $l1 : $t5;
$l4 = $l5;
$l7 = (\is_int($v64 = 4096 - $l2) ? $v64 : namespace\__sub64(4096, $l2));
if ((!(($l7 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B19; }
$l4 = (\is_int($v64 = $l2 + -4096) ? $v64 : namespace\__add64($l2, -4096));
$l1 = ((($l3 - (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4096) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((((int)(($l4 === 0))) === 0))) { goto B27; }
$s0 = 1;
return $s0;
B27:
$t8 = namespace\__loadI328S($l1);
if (((($t8 >= 0x80000000 ? $t8 - 0x100000000 : $t8) > namespace\__s32(4294967231)))) { goto B33; }
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
continue 1;
B33:
break;
}
$l4 = (\is_int($v64 = 0 - $l4) ? $v64 : namespace\__sub64(0, $l4));
B19:
$l6 = (int)((($l7 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)));
namespace\f98($l0, $l3, $l4);
B11:
return $l6;
}
}
