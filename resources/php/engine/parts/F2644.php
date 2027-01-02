<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2644 {
public static function run($l0, $l1, $l2, $l3) {
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l4 = (namespace\__loadI64($l0 + 376));
if (((($l2 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B11; }
$l1 = 0;
$l3 = 0;
goto B10;
B11:
$l5 = (\is_int($v64 = $l3 - $l2) ? $v64 : namespace\__sub64($l3, $l2));
F2661::run($l0, $l5);
$l6 = (namespace\__loadI64($l1 + 16));
$t3 = namespace\__loadI64($l1 + 8);
$l7 = (int)(($l6 < -6917529027641081856));
$l6 = ($l7) ? (((($l6 >> 56) & 255)) & 31) : $t3;
if (((($l6 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B9; }
$t5 = namespace\__loadI32($l1);
$l7 = ($l7) ? $l1 : $t5;
$l1 = ($l7 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t6 = namespace\__loadI328S($l1);
if (((($t6 >= 0x80000000 ? $t6 - 0x100000000 : $t6) <= namespace\__s32(4294967231)))) { goto B8; }
if ((($l3 === $l6))) { goto B33; }
$t9 = namespace\__loadI328S((($l7 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t9 >= 0x80000000 ? $t9 - 0x100000000 : $t9) <= namespace\__s32(4294967231)))) { goto B7; }
B33:
namespace\f94(($l0 + 368) & 0xFFFFFFFF, $l1, $l5);
$l2 = (namespace\__loadI64($l0 + 376));
$l3 = (\is_int($v64 = $l2 - $l4) ? $v64 : namespace\__sub64($l2, $l4));
$l1 = (int)((($l2 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)));
B10:
if (($l1 & 1)) { goto B6; }
$t13 = namespace\__loadI32($l0 + 600);
$t14 = F2649::run($l0, 3, 0, (int)(($t13 !== 0)), ($l4 & 0xFFFFFFFF), ($l3 & 0xFFFFFFFF));
return;
B9:
namespace\f48(304055153, 16);
namespace\__trap();
B8:
namespace\f52(304055153, 16);
namespace\__trap();
B7:
namespace\f52(304055153, 16);
namespace\__trap();
B6:
namespace\f45(304055153, 26);
namespace\__trap();
}
}
