<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1694 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l5 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = $l2 & 255;
if ((($l6 > 4))) { goto B16; }
if ((((1 << ($l6 & 31)) & 0xFFFFFFFF) & 19)) { goto B15; }
B16:
$l7 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l5 + 72, $l7);
namespace\__storeI64($l5 + 64, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l5 + 56, (namespace\__loadI64($l1)));
if ((($l7 > 0))) { goto B31; }
if ((($l7 !== -5764607523034234880))) { goto B30; }
B31:
namespace\f115(($l5 + 56) & 0xFFFFFFFF);
$l7 = (namespace\__loadI64($l5 + 72));
B30:
$l8 = (namespace\__loadI64($l5 + 64));
$l6 = (namespace\__loadI32($l5 + 60));
$l3 = (namespace\__loadI32($l5 + 56));
goto B14;
B15:
$l7 = (namespace\__loadI64($l1 + 16));
$t12 = namespace\__loadI64($l1 + 8);
$l6 = (int)(($l7 < -6917529027641081856));
$l9 = ($l6) ? (((($l7 >> 56) & 255)) & 31) : $t12;
$l7 = 0;
$l10 = $l3 & 1;
$l11 = (int)((($l2 & 255) === 4));
$t13 = namespace\__loadI32($l1);
$l12 = ($l6) ? $l1 : $t13;
$l6 = $l12;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === 0))) { goto B60; }
if ((!(($l7 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B60; }
$l3 = (namespace\__loadI328U($l6));
if ((($l3 === 9))) { goto B67; }
if ((($l3 === 32))) { goto B67; }
if (($l11)) { goto B60; }
if ((($l3 > 13))) { goto B60; }
if ((((((1 << ($l3 & 31)) & 0xFFFFFFFF) & 13312) === 0))) { goto B60; }
B67:
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
continue 1;
}
B60:
$l6 = ((((($l9 & 0xFFFFFFFF)) + $l12) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF;
$l10 = $l4 & 1;
$l11 = (int)((($l2 & 255) === 4));
$l8 = $l9;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === 0))) { goto B90; }
if ((!(($l7 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B90; }
$l3 = (namespace\__loadI328U($l6));
if ((($l3 === 9))) { goto B97; }
if ((($l3 === 32))) { goto B97; }
if (($l11)) { goto B90; }
if ((($l3 > 13))) { goto B90; }
if ((((((1 << ($l3 & 31)) & 0xFFFFFFFF) & 13312) === 0))) { goto B90; }
B97:
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
continue 1;
}
B90:
if ((($l7 !== 0))) { goto B116; }
if ((($l8 !== $l9))) { goto B116; }
$l7 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l5 + 48, $l7);
namespace\__storeI64($l5 + 40, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l5 + 32, (namespace\__loadI64($l1)));
if ((($l7 > 0))) { goto B129; }
if ((($l7 !== -5764607523034234880))) { goto B128; }
B129:
namespace\f115(($l5 + 32) & 0xFFFFFFFF);
$l7 = (namespace\__loadI64($l5 + 48));
B128:
$l8 = (namespace\__loadI64($l5 + 40));
$l6 = (namespace\__loadI32($l5 + 36));
$l3 = (namespace\__loadI32($l5 + 32));
goto B14;
B116:
if (((($l8 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B13; }
if (((($l9 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B13; }
if ((($l7 === $l9))) { goto B151; }
$t44 = namespace\__loadI328S((($l12 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t44 >= 0x80000000 ? $t44 - 0x100000000 : $t44) <= namespace\__s32(4294967231)))) { goto B12; }
B151:
if ((($l8 === $l9))) { goto B158; }
$t47 = namespace\__loadI328S((($l12 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t47 >= 0x80000000 ? $t47 - 0x100000000 : $t47) <= namespace\__s32(4294967231)))) { goto B11; }
B158:
F710::run(($l5 + 8) & 0xFFFFFFFF, ($l12 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l8 - $l7) ? $v64 : namespace\__sub64($l8, $l7)), 2106947255);
$l7 = (namespace\__loadI64($l5 + 24));
$l8 = (namespace\__loadI64($l5 + 16));
$l6 = (namespace\__loadI32($l5 + 12));
$l3 = (namespace\__loadI32($l5 + 8));
B14:
namespace\__storeI32($l0, $l3);
namespace\__storeI32($l0 + 4, $l6);
namespace\__storeI64($l0 + 8, $l8);
namespace\__storeI64($l0 + 16, $l7);
$__bloodpdfEngineG0 = ($l5 + 80) & 0xFFFFFFFF;
return;
B13:
namespace\f48(1053473627, 139);
namespace\__trap();
B12:
namespace\f52(1053473627, 139);
namespace\__trap();
B11:
namespace\f52(1053473627, 139);
namespace\__trap();
}
}
