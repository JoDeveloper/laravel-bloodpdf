<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F119 {
public static function run($l0, $l1, $l2) {
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l3 = (namespace\__loadI64($l1 + 16));
$t1 = namespace\__loadI64($l1 + 8);
$l4 = (int)(($l3 < -6917529027641081856));
$l3 = ($l4) ? (((($l3 >> 56) & 255)) & 31) : $t1;
if ((!(($l2 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B8; }
$t3 = namespace\__loadI32($l1);
$l4 = ($l4) ? $l1 : $t3;
$l5 = ($l4 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l1 = (namespace\__loadI328S($l5));
if (((($l1 >= 0x80000000 ? $l1 - 0x100000000 : $l1) > namespace\__s32(4294967295)))) { goto B5; }
if (((($l1 & 4294967264) !== 4294967232))) { goto B7; }
$l6 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
if ((!(($l6 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B7; }
$l4 = (namespace\__loadI328S((($l4 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if (((($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) > namespace\__s32(4294967231)))) { goto B6; }
$l1 = $l1 & 31;
if ((($l1 < 2))) { goto B6; }
$l1 = (($l1 << (6 & 31)) & 0xFFFFFFFF) | ($l4 & 63);
$l3 = 2;
goto B4;
B8:
namespace\f48(571580737, 4);
namespace\__trap();
B7:
if (((($l1 & 4294967280) !== 4294967264))) { goto B42; }
$l6 = (\is_int($v64 = $l2 + 2) ? $v64 : namespace\__add64($l2, 2));
if ((!(($l6 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B42; }
$l5 = (namespace\__loadI328S((($l5 + 1) & 0xFFFFFFFF)));
if (((($l5 >= 0x80000000 ? $l5 - 0x100000000 : $l5) > namespace\__s32(4294967231)))) { goto B6; }
$l4 = (namespace\__loadI328S((($l4 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if (((($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) > namespace\__s32(4294967231)))) { goto B6; }
$l7 = $l1 & 15;
$l5 = ((($l5 & 63) << (6 & 31)) & 0xFFFFFFFF) | (($l7 << (12 & 31)) & 0xFFFFFFFF);
if ((($l5 < 2048))) { goto B6; }
$l1 = $l5 | ($l4 & 63);
$l3 = 3;
if ((($l5 < 55296))) { goto B4; }
if ((($l7 > 13))) { goto B4; }
goto B6;
B42:
if (((($l1 & 4294967288) !== 4294967280))) { goto B6; }
$l6 = (\is_int($v64 = $l2 + 3) ? $v64 : namespace\__add64($l2, 3));
if ((!(($l6 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B6; }
$l7 = (namespace\__loadI328S((($l5 + 1) & 0xFFFFFFFF)));
if (((($l7 >= 0x80000000 ? $l7 - 0x100000000 : $l7) > namespace\__s32(4294967231)))) { goto B6; }
$l5 = (namespace\__loadI328S((($l5 + 2) & 0xFFFFFFFF)));
if (((($l5 >= 0x80000000 ? $l5 - 0x100000000 : $l5) > namespace\__s32(4294967231)))) { goto B6; }
$l4 = (namespace\__loadI328S((($l4 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if (((($l4 >= 0x80000000 ? $l4 - 0x100000000 : $l4) > namespace\__s32(4294967231)))) { goto B6; }
$l1 = ((($l7 & 63) << (12 & 31)) & 0xFFFFFFFF) | ((($l1 & 7) << (18 & 31)) & 0xFFFFFFFF);
if ((((($l1 + 4294901760) & 0xFFFFFFFF) > 1048575))) { goto B6; }
$l1 = (((($l5 & 63) << (6 & 31)) & 0xFFFFFFFF) | ($l4 & 63)) | $l1;
$l3 = 4;
goto B4;
B6:
$l1 = 65533;
B5:
$l3 = 1;
B4:
namespace\__storeI32($l0, $l1);
namespace\__storeI64($l0 + 8, (\is_int($v64 = $l2 + $l3) ? $v64 : namespace\__add64($l2, $l3)));
}
}
