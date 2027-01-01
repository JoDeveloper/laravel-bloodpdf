<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F713 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l1 = 1114112;
$l2 = (namespace\__loadI64($l0 + 8));
$l3 = (namespace\__loadI64($l0 + 16));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B9; }
$l4 = ((namespace\__loadI32($l0)) + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l5 = (namespace\__loadI328S($l4));
if (((($l5 >= 0x80000000 ? $l5 - 0x100000000 : $l5) <= namespace\__s32(4294967295)))) { goto B17; }
$l1 = $l5 & 255;
$l2 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
goto B16;
B17:
$l1 = 65533;
if ((($l5 >= 4294967232))) { goto B30; }
$l6 = 1;
goto B29;
B30:
$l2 = (\is_int($v64 = $l2 - $l3) ? $v64 : namespace\__sub64($l2, $l3));
if ((($l5 > 4294967263))) { goto B39; }
if ((($l5 < 4294967234))) { goto B38; }
if ((!((1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B38; }
$l7 = (namespace\__loadI328S((($l4 + 1) & 0xFFFFFFFF)));
if (((($l7 >= 0x80000000 ? $l7 - 0x100000000 : $l7) > namespace\__s32(4294967231)))) { goto B38; }
$l1 = ((($l5 & 31) << (6 & 31)) & 0xFFFFFFFF) | ($l7 & 63);
$l6 = 2;
goto B29;
B39:
if ((($l5 < 4294967280))) { goto B56; }
if ((($l5 > 4294967284))) { goto B38; }
if ((!((3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B38; }
$l7 = (namespace\__loadI328U((($l4 + 1) & 0xFFFFFFFF)));
if ((($l7 < ((($l5 === 4294967280)) ? 144 : 128)))) { goto B38; }
if ((($l7 > (((($l5 === 4294967284)) ? 4294967183 : 4294967231) & 255)))) { goto B38; }
$l8 = (namespace\__loadI328S((($l4 + 2) & 0xFFFFFFFF)));
if (((($l8 >= 0x80000000 ? $l8 - 0x100000000 : $l8) > namespace\__s32(4294967231)))) { goto B38; }
$l9 = (namespace\__loadI328S((($l4 + 3) & 0xFFFFFFFF)));
if (((($l9 >= 0x80000000 ? $l9 - 0x100000000 : $l9) > namespace\__s32(4294967231)))) { goto B38; }
$l5 = ((($l7 & 63) << (12 & 31)) & 0xFFFFFFFF) | ((($l5 & 7) << (18 & 31)) & 0xFFFFFFFF);
if ((($l5 > 1114111))) { goto B55; }
$l1 = (((($l8 & 63) << (6 & 31)) & 0xFFFFFFFF) | ($l9 & 63)) | $l5;
if ((((($l1 + 4294909952) & 0xFFFFFFFF) >= 4294965248))) { goto B55; }
$l6 = 4;
goto B29;
B56:
if ((((2 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B54; }
goto B38;
B55:
F51::run(130680193, 244);
namespace\__trap();
B54:
$l7 = (namespace\__loadI328U((($l4 + 1) & 0xFFFFFFFF)));
if ((($l7 < ((($l5 === 4294967264)) ? 160 : 128)))) { goto B38; }
if ((($l7 > (((($l5 === 4294967277)) ? 4294967199 : 4294967231) & 255)))) { goto B38; }
$l8 = (namespace\__loadI328S((($l4 + 2) & 0xFFFFFFFF)));
if (((($l8 >= 0x80000000 ? $l8 - 0x100000000 : $l8) > namespace\__s32(4294967231)))) { goto B38; }
$l5 = ((($l7 & 63) << (6 & 31)) & 0xFFFFFFFF) | ((($l5 & 15) << (12 & 31)) & 0xFFFFFFFF);
if ((((($l5 + 4294909952) & 0xFFFFFFFF) >= 4294965248))) { goto B37; }
$l1 = $l5 | ($l8 & 63);
$l6 = 3;
goto B29;
B38:
$l6 = (($l5 < 4294967264)) ? 2 : ((($l5 < 4294967280)) ? 3 : 4);
$l2 = ((($l6 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN))) ? $l6 : $l2;
$l6 = (((1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN))) ? $l2 : 1;
$l5 = ($l4 + 1) & 0xFFFFFFFF;
$l2 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === $l2))) { goto B29; }
$t32 = namespace\__loadI328S($l5);
if (((($t32 >= 0x80000000 ? $t32 - 0x100000000 : $t32) <= namespace\__s32(4294967231)))) { goto B119; }
$l6 = $l2;
goto B29;
B119:
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
continue 1;
}
B37:
F51::run(130680193, 151);
namespace\__trap();
B29:
$l2 = (\is_int($v64 = $l3 + $l6) ? $v64 : namespace\__add64($l3, $l6));
if ((!(($l2 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B16; }
namespace\f45(1939374321, 33);
namespace\__trap();
B16:
namespace\__storeI64($l0 + 16, $l2);
B9:
return $l1;
}
}
