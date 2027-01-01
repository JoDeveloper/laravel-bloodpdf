<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1095 {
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
$l11 = 0;
$l2 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
namespace\__zero24($l2 + 24);
$l3 = (namespace\__loadI64($l1 + 16));
$t1 = namespace\__loadI64($l1 + 8);
$l4 = (int)(($l3 < -6917529027641081856));
$l5 = ($l4) ? (((($l3 >> 56) & 255)) & 31) : $t1;
$t2 = namespace\__loadI32($l1);
$l6 = ($l4) ? $l1 : $t2;
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l3 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B31; }
$l7 = ($l3 & 0xFFFFFFFF);
$l4 = ($l6 + $l7) & 0xFFFFFFFF;
$l8 = (namespace\__loadI328U($l4));
if ((($l8 > 32))) { goto B34; }
if (((((((namespace\__shru64(4294981120, $l8)) & 0xFFFFFFFF)) & 1) === 0))) { goto B34; }
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
continue 1;
B34:
if ((($l8 !== 46))) { goto B30; }
$l4 = ($l6 + $l7) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 !== $l3))) { goto B51; }
$l3 = $l5;
goto B27;
B51:
if ((((namespace\__loadI328U($l4)) !== 46))) { goto B27; }
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
continue 1;
}
B31:
if ((((namespace\__loadI64($l2 + 32)) !== 0))) { goto B65; }
$t13 = namespace\__loadI32($l2 + 24);
$t14 = namespace\__loadI64($l2 + 40);
namespace\f325($t13, 0, $t14);
namespace\__storeI328($l0, 0);
goto B29;
B65:
namespace\__storeI328($l0, 1);
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l2 + 24)));
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l2 + 32)));
namespace\__storeI64($l0 + 24, (namespace\__loadI64($l2 + 40)));
goto B29;
B30:
$l7 = (F2107::run($l8));
if (((namespace\__s32((namespace\__s8_32($l8 & 255))) < namespace\__s32(0)))) { goto B87; }
if (((($l7 & 1) === 0))) { goto B86; }
B87:
$l9 = $l3;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 !== $l9))) { goto B96; }
$l9 = $l5;
goto B28;
B96:
$l8 = (namespace\__loadI328S($l4));
if (((F2107::run($l8)) & 1)) { goto B102; }
if (((($l8 >= 0x80000000 ? $l8 - 0x100000000 : $l8) > namespace\__s32(4294967295)))) { goto B28; }
B102:
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l9 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
continue 1;
}
B86:
$t26 = namespace\__loadI32($l2 + 24);
$t27 = namespace\__loadI64($l2 + 32);
$t28 = namespace\__loadI64($l2 + 40);
namespace\f325($t26, $t27, $t28);
namespace\__storeI328($l0, 0);
B29:
$__bloodpdfEngineG0 = ($l2 + 48) & 0xFFFFFFFF;
return;
B28:
namespace\f67($l2, $l1, $l3, $l9);
$l3 = (namespace\__loadI64($l2));
$l10 = (namespace\__loadI64($l2 + 8));
$l11 = (namespace\__loadI64($l2 + 16));
$l4 = (namespace\f74(($l2 + 24) & 0xFFFFFFFF, 24, 2169310339));
namespace\__storeI64($l4 + 16, $l11);
namespace\__storeI64($l4 + 8, $l10);
namespace\__storeI64($l4, $l3);
$l3 = $l9;
continue 1;
B27:
$l4 = (namespace\f255(($l2 + 24) & 0xFFFFFFFF, 24, 2169310339));
namespace\__store24($l4, 0, 1, 1089229);
$t34 = namespace\__loadI64($l2 + 32);
namespace\__storeI64($l2 + 32, (\is_int($v64 = $t34 + 1) ? $v64 : namespace\__add64($t34, 1)));
continue 1;
}
}
}
