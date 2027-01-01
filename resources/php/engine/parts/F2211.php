<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2211 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
if ((($l2 > 128))) { goto B9; }
$l4 = (namespace\__loadI64($l0 + 152));
if ((!(($l1 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B9; }
$l5 = (namespace\__loadI32($l0 + 144));
$l1 = ($l5 + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t5 = ((namespace\__loadI328U($l1 + 26)) + 4294967295) & 0xFFFFFFFF;
if ($t5 === 0) { goto B19; } elseif ($t5 === 1) { goto B18; } else { goto B9; }
B19:
$l6 = ($l2 + 1) & 0xFFFFFFFF;
$l1 = ($l1 + 4) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l1 = (namespace\__loadI32($l1));
if ((($l1 === 4294967295))) { goto B9; }
if ((!(($l1 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B17; }
$l2 = ($l5 + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U((($l2 + 26) & 0xFFFFFFFF))) !== 1))) { goto B38; }
if (((((F1897::run($l0, $l1)) & 1) === 0))) { goto B37; }
B38:
F2211::run($l0, $l1, $l6, $l3);
B37:
$l1 = ($l2 + 8) & 0xFFFFFFFF;
continue 1;
}
B18:
$l2 = (namespace\__loadI32($l1 + 16));
if (($l2)) { goto B16; }
goto B9;
B17:
namespace\f48(997170436, 77);
namespace\__trap();
B16:
$l7 = $l2;
$l1 = (namespace\__loadI32($l1 + 12));
$l8 = (\is_int($v64 = $l7 + $l1) ? $v64 : namespace\__add64($l7, $l1));
$l4 = (namespace\__loadI64($l0 + 208));
$t17 = namespace\__loadI64($l0 + 200);
$l2 = (int)(($l4 < -6917529027641081856));
$l4 = ($l2) ? (((($l4 >> 56) & 255)) & 31) : $t17;
if (((($l4 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B9; }
$t19 = namespace\__loadI32($l0 + 192);
$l2 = ($l2) ? (($l0 + 192) & 0xFFFFFFFF) : $t19;
$l1 = ($l2 + $l1) & 0xFFFFFFFF;
$t20 = namespace\__loadI328S($l1);
if (((($t20 >= 0x80000000 ? $t20 - 0x100000000 : $t20) <= namespace\__s32(4294967231)))) { goto B8; }
if ((($l8 === $l4))) { goto B79; }
$t23 = namespace\__loadI328S((($l2 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t23 >= 0x80000000 ? $t23 - 0x100000000 : $t23) <= namespace\__s32(4294967231)))) { goto B7; }
B79:
namespace\f98($l3, $l1, $l7);
return;
B9:
return;
B8:
namespace\f52(997170436, 50);
namespace\__trap();
B7:
namespace\f52(997170436, 50);
namespace\__trap();
}
}
