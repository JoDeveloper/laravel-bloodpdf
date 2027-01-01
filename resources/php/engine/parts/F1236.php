<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1236 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l3 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 0;
namespace\__zero24($l3 + 56);
$l5 = (namespace\__loadI64($l1 + 16));
$t1 = namespace\__loadI64($l1 + 8);
$l6 = (int)(($l5 < -6917529027641081856));
$l7 = ($l6) ? (((($l5 >> 56) & 255)) & 31) : $t1;
$t2 = namespace\__loadI32($l1);
$l8 = ($l6) ? $l1 : $t2;
$l6 = $l2 & 255;
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l9 = ($l4 & 0xFFFFFFFF);
$l1 = ($l8 + $l9) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l10 = $l5;
if ((($l7 === $l10))) { goto B33; }
$l5 = (\is_int($v64 = $l10 + 1) ? $v64 : namespace\__add64($l10, 1));
$l2 = (namespace\__loadI328U($l1));
$l1 = ($l1 + 1) & 0xFFFFFFFF;
if ((($l2 !== $l6))) { continue 1; }
break;
}
if (((($l10 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B28; }
$l1 = ($l8 + $l9) & 0xFFFFFFFF;
$t7 = namespace\__loadI328S($l1);
if (((($t7 >= 0x80000000 ? $t7 - 0x100000000 : $t7) <= namespace\__s32(4294967231)))) { goto B27; }
F642::run(($l3 + 32) & 0xFFFFFFFF, $l1, (\is_int($v64 = $l10 - $l4) ? $v64 : namespace\__sub64($l10, $l4)), 3756483485);
$l10 = (namespace\__loadI64($l3 + 32));
$l4 = (namespace\__loadI64($l3 + 40));
$l11 = (namespace\__loadI64($l3 + 48));
$l1 = (namespace\f74(($l3 + 56) & 0xFFFFFFFF, 24, 3756483485));
namespace\__storeI64($l1 + 16, $l11);
namespace\__storeI64($l1 + 8, $l4);
namespace\__storeI64($l1, $l10);
$l4 = $l5;
continue 1;
B33:
break;
}
if (((($l7 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B26; }
if ((($l7 === $l4))) { goto B72; }
$t15 = namespace\__loadI328S((($l8 + $l9) & 0xFFFFFFFF));
if (((($t15 >= 0x80000000 ? $t15 - 0x100000000 : $t15) <= namespace\__s32(4294967231)))) { goto B25; }
B72:
F642::run(($l3 + 8) & 0xFFFFFFFF, ($l8 + $l9) & 0xFFFFFFFF, (\is_int($v64 = $l7 - $l4) ? $v64 : namespace\__sub64($l7, $l4)), 3756483485);
$l5 = (namespace\__loadI64($l3 + 8));
$l10 = (namespace\__loadI64($l3 + 16));
$l7 = (namespace\__loadI64($l3 + 24));
$l1 = (namespace\f74(($l3 + 56) & 0xFFFFFFFF, 24, 3756483485));
namespace\__storeI64($l1 + 16, $l7);
namespace\__storeI64($l1 + 8, $l10);
namespace\__storeI64($l1, $l5);
namespace\__storeI64($l0, (namespace\__loadI64($l3 + 56)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l3 + 64)));
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l3 + 72)));
$__bloodpdfEngineG0 = ($l3 + 80) & 0xFFFFFFFF;
return;
B28:
namespace\f48(1878241742, 18);
namespace\__trap();
B27:
namespace\f52(1878241742, 18);
namespace\__trap();
B26:
namespace\f48(1878241742, 34);
namespace\__trap();
B25:
namespace\f52(1878241742, 34);
namespace\__trap();
}
}
