<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F727 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l2 = (namespace\__loadI64($l0 + 16));
$t1 = namespace\__loadI64($l0 + 8);
$l3 = (int)(($l2 < -6917529027641081856));
$l4 = ($l3) ? (((($l2 >> 56) & 255)) & 31) : $t1;
$l5 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
$l2 = (namespace\__loadI64($l1 + 16));
$t3 = namespace\__loadI64($l1 + 8);
$l6 = (int)(($l2 < -6917529027641081856));
$l7 = ($l6) ? (((($l2 >> 56) & 255)) & 31) : $t3;
$l8 = ($l7 & 0xFFFFFFFF);
$t4 = namespace\__loadI32($l1);
$l9 = ($l6) ? $l1 : $t4;
$t5 = namespace\__loadI32($l0);
$l6 = ($l3) ? $l0 : $t5;
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l11 = $l10;
$l12 = ($l11 & 0xFFFFFFFF);
$l0 = ($l6 + $l12) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l2 = $l10;
if (((($l4 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B29; }
$l3 = (int)(($l4 === $l2));
if ((($l3 === 0))) { goto B36; }
$l10 = $l5;
$l13 = $l4;
goto B30;
B36:
$l1 = (namespace\__loadI328U($l0));
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l10 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
$l1 = ($l1 + 4294967287) & 0xFFFFFFFF;
if ((($l1 > 23))) { continue 1; }
if ((((((1 << ($l1 & 31)) & 0xFFFFFFFF) & 8388627) === 0))) { continue 1; }
break;
}
$l13 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
B30:
if ((!(($l11 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { continue 1; }
$l0 = ($l6 + $l12) & 0xFFFFFFFF;
$t12 = namespace\__loadI328S($l0);
if (((($t12 >= 0x80000000 ? $t12 - 0x100000000 : $t12) <= namespace\__s32(4294967231)))) { goto B23; }
if (($l3)) { goto B63; }
$t15 = namespace\__loadI328S((($l6 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t15 >= 0x80000000 ? $t15 - 0x100000000 : $t15) <= namespace\__s32(4294967231)))) { goto B22; }
B63:
if (((((\is_int($v64 = $l13 - $l11) ? $v64 : namespace\__sub64($l13, $l11))) !== $l7))) { continue 1; }
if (((namespace\f21($l0, $l9, $l8)))) { continue 1; }
B29:
break;
}
$s0 = (int)(!(($l4 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)));
return $s0;
B23:
namespace\f52(807388853, 45);
namespace\__trap();
B22:
namespace\f52(807388853, 45);
namespace\__trap();
}
}
