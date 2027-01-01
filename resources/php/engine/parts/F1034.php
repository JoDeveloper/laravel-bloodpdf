<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1034 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l2 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F1035::run(($l2 + 32) & 0xFFFFFFFF, $l1);
$l3 = (namespace\__loadI32($l2 + 32));
$l4 = 0;
$l1 = 0;
$l5 = 0;
$l6 = (namespace\__loadI64($l2 + 40));
if ((($l6 === 0))) { goto B19; }
namespace\f78(($l2 + 8) & 0xFFFFFFFF, 0, 0, 0, 4, $l6, 0, 3802495561);
$l1 = (namespace\__loadI32($l2 + 8));
$l5 = (namespace\__loadI64($l2 + 24));
B19:
namespace\__store24($l2 + 56, $l5, 0, $l1);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B37; }
$l7 = ($l3 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l1 = (namespace\__loadI328S($l7));
if (((($l1 >= 0x80000000 ? $l1 - 0x100000000 : $l1) < namespace\__s32(0)))) { goto B40; }
namespace\f134(($l2 + 56) & 0xFFFFFFFF, $l1);
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
continue 1;
B40:
if (((($l1 & 4294967264) !== 4294967232))) { goto B36; }
$l5 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
if ((!(($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B36; }
$l7 = (namespace\__loadI328S((($l3 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if (((($l7 >= 0x80000000 ? $l7 - 0x100000000 : $l7) > namespace\__s32(4294967231)))) { goto B55; }
$l1 = $l1 & 31;
if ((($l1 < 2))) { goto B55; }
namespace\f134(($l2 + 56) & 0xFFFFFFFF, (($l1 << (6 & 31)) & 0xFFFFFFFF) | ($l7 & 63));
$l4 = (\is_int($v64 = $l4 + 2) ? $v64 : namespace\__add64($l4, 2));
continue 1;
B55:
namespace\f134(($l2 + 56) & 0xFFFFFFFF, 65533);
$l4 = $l5;
continue 1;
B37:
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l2 + 72)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l2 + 64)));
namespace\__storeI64($l0, (namespace\__loadI64($l2 + 56)));
if ((((namespace\__loadI64($l2 + 48)) === 0))) { goto B77; }
namespace\f85($l3);
B77:
$__bloodpdfEngineG0 = ($l2 + 80) & 0xFFFFFFFF;
return;
B36:
if (((($l1 & 4294967280) !== 4294967264))) { goto B86; }
$l5 = (\is_int($v64 = $l4 + 2) ? $v64 : namespace\__add64($l4, 2));
if ((!(($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B86; }
$l8 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
$l7 = (namespace\__loadI328S((($l3 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if (((($l7 >= 0x80000000 ? $l7 - 0x100000000 : $l7) > namespace\__s32(4294967231)))) { goto B92; }
$l9 = (namespace\__loadI328S((($l3 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if (((($l9 >= 0x80000000 ? $l9 - 0x100000000 : $l9) > namespace\__s32(4294967231)))) { goto B92; }
$t24 = (($l7 & 63) << (6 & 31)) & 0xFFFFFFFF;
$l7 = $l1 & 15;
$l1 = $t24 | (($l7 << (12 & 31)) & 0xFFFFFFFF);
if ((($l1 < 2048))) { goto B92; }
if ((($l1 < 55296))) { goto B107; }
if ((($l7 < 14))) { goto B92; }
B107:
namespace\f134(($l2 + 56) & 0xFFFFFFFF, $l1 | ($l9 & 63));
$l4 = (\is_int($v64 = $l4 + 3) ? $v64 : namespace\__add64($l4, 3));
continue 1;
B92:
namespace\f134(($l2 + 56) & 0xFFFFFFFF, 65533);
$l4 = $l8;
continue 1;
B86:
if (((($l1 & 4294967288) !== 4294967280))) { goto B121; }
$l5 = (\is_int($v64 = $l4 + 3) ? $v64 : namespace\__add64($l4, 3));
if ((!(($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B121; }
$l8 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
$l9 = (namespace\__loadI328S((($l3 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if (((($l9 >= 0x80000000 ? $l9 - 0x100000000 : $l9) > namespace\__s32(4294967231)))) { goto B127; }
$l7 = (namespace\__loadI328S((($l7 + 2) & 0xFFFFFFFF)));
if (((($l7 >= 0x80000000 ? $l7 - 0x100000000 : $l7) > namespace\__s32(4294967231)))) { goto B127; }
$l10 = (namespace\__loadI328S((($l3 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if (((($l10 >= 0x80000000 ? $l10 - 0x100000000 : $l10) > namespace\__s32(4294967231)))) { goto B127; }
$l1 = ((($l9 & 63) << (12 & 31)) & 0xFFFFFFFF) | ((($l1 & 7) << (18 & 31)) & 0xFFFFFFFF);
if ((((($l1 + 4294901760) & 0xFFFFFFFF) > 1048575))) { goto B127; }
namespace\f134(($l2 + 56) & 0xFFFFFFFF, (((($l7 & 63) << (6 & 31)) & 0xFFFFFFFF) | ($l10 & 63)) | $l1);
$l4 = (\is_int($v64 = $l4 + 4) ? $v64 : namespace\__add64($l4, 4));
continue 1;
B127:
namespace\f134(($l2 + 56) & 0xFFFFFFFF, 65533);
$l4 = $l8;
continue 1;
B121:
namespace\f134(($l2 + 56) & 0xFFFFFFFF, 65533);
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
continue 1;
}
}
}
