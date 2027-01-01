<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F430 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l5 = ($__bloodpdfEngineG0 - 192) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = (namespace\__loadI328U($l3 + 72));
if (((((200 >> ($l6 & 31)) & 1) === 0))) { goto B10; }
$l6 = ($l6 + 4294967293) & 0xFFFFFFFF;
if ((($l6 <= 4))) { goto B16; }
$l7 = 6;
$l6 = 1060004;
goto B15;
B16:
$l7 = (namespace\__loadI64((($l6 << (3 & 31)) & 0xFFFFFFFF) + 1217712));
$l6 = (namespace\__loadI32((($l6 << (2 & 31)) & 0xFFFFFFFF) + 1217688));
B15:
namespace\__storeI64($l5 + 176, $l7);
namespace\__storeI32($l5 + 172, 0);
namespace\__storeI32($l5 + 168, $l6);
namespace\__storeI64($l5 + 184, 0);
if (((((($l2 < -6917529027641081856)) ? (((($l2 >> 56) & 255)) & 31) : $l1) !== 0))) { goto B33; }
namespace\__store24($l5 + 144, 0, 14, 1090356);
namespace\f192(($l5 + 168) & 0xFFFFFFFF, ($l5 + 144) & 0xFFFFFFFF);
namespace\f187(($l5 + 144) & 0xFFFFFFFF, 1089793, 65, 3948039185);
$l6 = (namespace\f74($l4, 24, 3948039185));
namespace\__storeI64($l6 + 16, (namespace\__loadI64($l5 + 160)));
namespace\__storeI64($l6 + 8, (namespace\__loadI64($l5 + 152)));
namespace\__storeI64($l6, (namespace\__loadI64($l5 + 144)));
B33:
$l2 = (namespace\__loadI64((($l3 + 64) & 0xFFFFFFFF)));
$t11 = namespace\__loadI64((($l3 + 56) & 0xFFFFFFFF));
if (((((($l2 < -6917529027641081856)) ? (((($l2 >> 56) & 255)) & 31) : $t11) !== 0))) { goto B51; }
$l2 = (namespace\__loadI64($l0 + 40));
$t14 = namespace\__loadI64($l0 + 32);
if (((((($l2 < -6917529027641081856)) ? (((($l2 >> 56) & 255)) & 31) : $t14) !== 0))) { goto B51; }
namespace\__store24($l5 + 120, 0, 14, 1090356);
namespace\f192(($l5 + 168) & 0xFFFFFFFF, ($l5 + 120) & 0xFFFFFFFF);
namespace\f187(($l5 + 120) & 0xFFFFFFFF, 1089470, 58, 3948039185);
$l3 = (namespace\f74($l4, 24, 3948039185));
namespace\__storeI64($l3 + 16, (namespace\__loadI64($l5 + 136)));
namespace\__storeI64($l3 + 8, (namespace\__loadI64($l5 + 128)));
namespace\__storeI64($l3, (namespace\__loadI64($l5 + 120)));
B51:
$l2 = (namespace\__loadI64($l0 + 8));
$l7 = (((1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN))) ? $l2 : 1;
$l6 = (namespace\__loadI32($l0));
$l2 = 1;
$l8 = 0;
$l3 = 0;
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l10 = $l3;
$l3 = ($l6 + (namespace\__mul32((($l2 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === $l2))) { goto B90; }
$l1 = (namespace\__loadI64((($l3 + 16) & 0xFFFFFFFF)));
$t24 = namespace\__loadI64((($l3 + 8) & 0xFFFFFFFF));
$l0 = (int)(($l1 < -6917529027641081856));
$l1 = ($l0) ? (((($l1 >> 56) & 255)) & 31) : $t24;
if ((($l1 !== 6))) { goto B97; }
$t26 = namespace\__loadI32($l3);
if (((namespace\f21(($l0) ? $l3 : $t26, 1058060, 6)))) { goto B96; }
$l1 = (namespace\__loadI64((($l3 + 40) & 0xFFFFFFFF)));
$t30 = namespace\__loadI64((($l3 + 32) & 0xFFFFFFFF));
$l9 = namespace\__add64($l9, (((int)((((($l1 < -6917529027641081856)) ? (((($l1 >> 56) & 255)) & 31) : $t30) === 0)))));
goto B96;
B97:
if ((($l1 !== 2))) { goto B96; }
$t32 = namespace\__loadI32($l3);
$t33 = namespace\__loadI6416U((($l0) ? $l3 : $t32));
$l1 = namespace\__rotl64(((\is_int($v64 = $t33 + -12616) ? $v64 : namespace\__add64($t33, -12616))), 56);
if (((($l1 ^ \PHP_INT_MIN) < (6 ^ \PHP_INT_MIN)))) { goto B95; }
B96:
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
$l3 = ($l3 + 112) & 0xFFFFFFFF;
continue 1;
B95:
break;
}
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
$l11 = ($l1 & 0xFFFFFFFF);
$l3 = ($l11 + 1) & 0xFFFFFFFF;
$l0 = $l8 & 1;
$l8 = 1;
if (($l0)) { continue 1; }
$l8 = 0;
$l0 = $l10 & 255;
if ((($l0 >= ($l11 & 255)))) { continue 1; }
if (($l0)) { goto B141; }
namespace\__store24($l5 + 96, 0, 14, 1090356);
namespace\f192(($l5 + 168) & 0xFFFFFFFF, ($l5 + 96) & 0xFFFFFFFF);
namespace\f187(($l5 + 96) & 0xFFFFFFFF, 1061807, 32, 3948039185);
F579::run($l3, ($l5 + 96) & 0xFFFFFFFF);
namespace\f187(($l5 + 96) & 0xFFFFFFFF, 1088693, 14, 3948039185);
namespace\__storeI64($l5 + 40, (namespace\__loadI64($l5 + 112)));
namespace\__storeI64($l5 + 32, (namespace\__loadI64($l5 + 104)));
namespace\__storeI64($l5 + 24, (namespace\__loadI64($l5 + 96)));
$l0 = ($l5 + 24) & 0xFFFFFFFF;
goto B140;
B141:
namespace\__store24($l5 + 72, 0, 14, 1090356);
namespace\f192(($l5 + 168) & 0xFFFFFFFF, ($l5 + 72) & 0xFFFFFFFF);
namespace\f187(($l5 + 72) & 0xFFFFFFFF, 1061771, 35, 3948039185);
F579::run($l10, ($l5 + 72) & 0xFFFFFFFF);
namespace\f187(($l5 + 72) & 0xFFFFFFFF, 1061840, 5, 3948039185);
F579::run($l3, ($l5 + 72) & 0xFFFFFFFF);
namespace\f187(($l5 + 72) & 0xFFFFFFFF, 1090055, 1, 3948039185);
namespace\__storeI64($l5 + 16, (namespace\__loadI64($l5 + 88)));
namespace\__storeI64($l5 + 8, (namespace\__loadI64($l5 + 80)));
namespace\__storeI64($l5, (namespace\__loadI64($l5 + 72)));
$l0 = $l5;
B140:
$l8 = (namespace\f74($l4, 24, 3948039185));
namespace\__storeI64($l8 + 16, (namespace\__loadI64($l0 + 16)));
namespace\__storeI64($l8 + 8, (namespace\__loadI64($l0 + 8)));
namespace\__storeI64($l8, (namespace\__loadI64($l0)));
$l8 = 1;
continue 1;
B90:
break;
}
if ((($l9 === 0))) { goto B192; }
namespace\__store24($l5 + 48, 0, 14, 1090356);
namespace\f192(($l5 + 168) & 0xFFFFFFFF, ($l5 + 48) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l5 + 184)) < 1))) { goto B200; }
namespace\f64(($l5 + 168) & 0xFFFFFFFF);
B200:
namespace\f187(($l5 + 48) & 0xFFFFFFFF, 1093984, 3, 3948039185);
F186::run(($l5 + 48) & 0xFFFFFFFF, $l9);
namespace\f187(($l5 + 48) & 0xFFFFFFFF, 1089304, 99, 3948039185);
$l3 = (namespace\f74($l4, 24, 3948039185));
namespace\__storeI64($l3 + 16, (namespace\__loadI64($l5 + 64)));
namespace\__storeI64($l3 + 8, (namespace\__loadI64($l5 + 56)));
namespace\__storeI64($l3, (namespace\__loadI64($l5 + 48)));
goto B10;
B192:
if ((((namespace\__loadI64($l5 + 184)) < 1))) { goto B10; }
namespace\f64(($l5 + 168) & 0xFFFFFFFF);
B10:
$__bloodpdfEngineG0 = ($l5 + 192) & 0xFFFFFFFF;
}
}
