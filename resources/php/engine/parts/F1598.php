<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1598 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l5 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = 0;
$l7 = (namespace\__loadI64($l1 + 16));
$t1 = namespace\__loadI64($l1 + 8);
$l8 = (int)(($l7 < -6917529027641081856));
$l9 = ($l8) ? (((($l7 >> 56) & 255)) & 31) : $t1;
if ((($l9 !== 0))) { goto B14; }
if (((($l0 >= 0x80000000 ? $l0 - 0x100000000 : $l0) <= namespace\__s32(0)))) { goto B22; }
$l7 = (\is_int($v64 = $l0 + -1) ? $v64 : namespace\__add64($l0, -1));
goto B12;
B22:
$l7 = 0;
if (((($l0 >= 0x80000000 ? $l0 - 0x100000000 : $l0) > namespace\__s32(4294967295)))) { goto B12; }
$l10 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
if ((($l10 < $l2))) { goto B13; }
$l7 = ($l0 >= 0x80000000 ? $l0 - 0x100000000 : $l0);
$t6 = (int)(($l7 < 0));
$l7 = (\is_int($v64 = $l10 + $l7) ? $v64 : namespace\__add64($l10, $l7));
if ((($t6 === ((int)(($l7 < $l10)))))) { goto B12; }
namespace\f45(1244023243, 18);
namespace\__trap();
B14:
namespace\__zero24($l5 + 8);
$t8 = namespace\__loadI32($l1);
$l11 = ($l8) ? $l1 : $t8;
$l12 = ($l9 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === $l4))) { goto B51; }
$l13 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l14 = ($l3 + (namespace\__mul32((($l6 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$l7 = (namespace\__loadI64($l14 + 8));
$l1 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === 0))) { goto B50; }
$l8 = ((namespace\__loadI32($l14)) + $l1) & 0xFFFFFFFF;
$l10 = (namespace\__loadI64((($l8 + 16) & 0xFFFFFFFF)));
$t14 = namespace\__loadI64((($l8 + 8) & 0xFFFFFFFF));
$l15 = (int)(($l10 < -6917529027641081856));
if ((((($l15) ? (((($l10 >> 56) & 255)) & 31) : $t14) !== $l9))) { goto B64; }
$t16 = namespace\__loadI32($l8);
if ((((namespace\f21(($l15) ? $l8 : $t16, $l11, $l12)) === 0))) { goto B63; }
B64:
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l1 = ($l1 + 24) & 0xFFFFFFFF;
continue 1;
B63:
break;
}
namespace\__storeI64((namespace\f69(($l5 + 8) & 0xFFFFFFFF, 8, 2488046487)), $l6);
goto B50;
B51:
$l7 = (namespace\__loadI64($l5 + 16));
if ((($l7 === 0))) { goto B93; }
if (((($l0 >= 0x80000000 ? $l0 - 0x100000000 : $l0) < namespace\__s32(0)))) { goto B92; }
$l1 = (($l0 > 1)) ? $l0 : 1;
$l10 = $l1;
if (((($l7 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B91; }
$l8 = (namespace\__loadI32($l5 + 8));
$l7 = (namespace\__loadI64((((($l8 + (($l1 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF)));
if ((((namespace\__loadI64($l5 + 24)) === 0))) { goto B12; }
namespace\f80($l8);
goto B12;
B93:
if ((((namespace\__loadI64($l5 + 24)) === 0))) { goto B88; }
namespace\f80((namespace\__loadI6432U($l5 + 8)));
goto B88;
B92:
if ((($l0 === 2147483648))) { goto B90; }
$l10 = ((0 - $l0) & 0xFFFFFFFF);
if (((($l7 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B123; }
$l1 = (namespace\__loadI32($l5 + 8));
$l7 = (namespace\__loadI64((((($l1 + (($l0 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + (((($l7 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
if ((((namespace\__loadI64($l5 + 24)) === 0))) { goto B12; }
namespace\f80($l1);
goto B12;
B123:
if ((((namespace\__loadI64($l5 + 24)) === 0))) { goto B137; }
namespace\f80((namespace\__loadI6432U($l5 + 8)));
B137:
$l7 = (\is_int($v64 = $l7 - $l10) ? $v64 : namespace\__sub64($l7, $l10));
goto B12;
B91:
if ((((namespace\__loadI64($l5 + 24)) === 0))) { goto B147; }
namespace\f80((namespace\__loadI6432U($l5 + 8)));
B147:
$l7 = (\is_int($v64 = $l10 - $l7) ? $v64 : namespace\__sub64($l10, $l7));
$l10 = (\is_int($v64 = $l2 + $l7) ? $v64 : namespace\__add64($l2, $l7));
if (((((int)(($l7 < 0))) !== ((int)(($l10 < $l2)))))) { goto B89; }
$l7 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
if ((($l7 < $l10))) { goto B12; }
namespace\f45(1244023243, 107);
namespace\__trap();
B90:
namespace\f45(1244023243, 61);
namespace\__trap();
B89:
namespace\f45(1244023243, 108);
namespace\__trap();
B88:
$l7 = $l2;
goto B12;
B50:
$l6 = $l13;
continue 1;
}
B13:
namespace\f45(1244023243, 19);
namespace\__trap();
B12:
$__bloodpdfEngineG0 = ($l5 + 32) & 0xFFFFFFFF;
return $l7;
}
}
