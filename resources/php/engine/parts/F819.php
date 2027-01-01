<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F819 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l5 = ($__bloodpdfEngineG0 - 240) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l1 = ($l1 + 141) & 0xFFFFFFFF;
$t0 = F476::run($l0);
$t1 = namespace\__loadF64($l0 + 3144);
$l6 = ($t0 + $t1) - $l4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 === 0))) { goto B30; }
$t3 = namespace\__loadI64((($l1 + 4294967259) & 0xFFFFFFFF));
if ((!(($l3 ^ \PHP_INT_MIN) < ($t3 ^ \PHP_INT_MIN)))) { goto B35; }
$l7 = ($l1 + 4294967295) & 0xFFFFFFFF;
if (((namespace\__loadI328U($l7)))) { goto B35; }
$l8 = (namespace\__loadI64($l0 + 2648));
$l9 = (namespace\__loadI32((($l1 + 4294967291) & 0xFFFFFFFF)));
$l10 = $l9;
if ((!(($l10 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B43; }
$l11 = (namespace\__loadI64((($l1 + 4294967275) & 0xFFFFFFFF)));
$l12 = (namespace\__loadI32($l0 + 2640));
$l9 = (($l9 * 920) & 0xFFFFFFFF);
$l13 = ($l12 + $l9) & 0xFFFFFFFF;
$l14 = (namespace\__loadI64((($l13 + 600) & 0xFFFFFFFF)));
if ((!(($l11 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B43; }
$l15 = (namespace\__loadI64((($l1 + 4294967283) & 0xFFFFFFFF)));
$l16 = (namespace\__loadI32((($l13 + 592) & 0xFFFFFFFF)));
$l13 = namespace\__mul32((($l11 & 0xFFFFFFFF)), 104);
$l17 = ($l16 + $l13) & 0xFFFFFFFF;
$t16 = namespace\__loadI64((($l17 + 40) & 0xFFFFFFFF));
if ((!(($l15 ^ \PHP_INT_MIN) < ($t16 ^ \PHP_INT_MIN)))) { goto B43; }
$t18 = namespace\__loadI32((($l17 + 32) & 0xFFFFFFFF));
$l17 = namespace\__mul32((($l15 & 0xFFFFFFFF)), 104);
$t19 = namespace\__loadF64((((($t18 + $l17) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
$l4 = $l6 - $t19;
if (((((int)(($l4 >= (0.0)))) === 0))) { goto B71; }
if ((($l4 != (0.0)))) { goto B70; }
B71:
$l4 = 0.0;
B70:
$l18 = (namespace\__loadI328U($l1));
F691::run(($l5 + 8) & 0xFFFFFFFF, 11, 0);
if ((((namespace\__loadI64($l0 + 2656)) !== 0))) { goto B86; }
namespace\__store24($l5 + 216, 0, $l8, $l12);
F618::run(($l5 + 216) & 0xFFFFFFFF, $l8, $l8, 39660645);
$l12 = (namespace\__loadI32($l5 + 216));
$l8 = (namespace\__loadI64($l5 + 224));
namespace\__store24($l0 + 2640, (namespace\__loadI64($l5 + 232)), $l8, $l12);
$l16 = ($l12 + $l9) & 0xFFFFFFFF;
$l14 = (namespace\__loadI64((($l16 + 600) & 0xFFFFFFFF)));
$l16 = (namespace\__loadI32((($l16 + 592) & 0xFFFFFFFF)));
B86:
if ((!(($l11 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B29; }
$l12 = ($l12 + $l9) & 0xFFFFFFFF;
$l19 = ($l12 + 608) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l19)) !== 0))) { goto B112; }
namespace\__store24($l5 + 216, 0, $l14, $l16);
namespace\f539(($l5 + 216) & 0xFFFFFFFF, $l14, $l14, 39660645);
$l16 = (namespace\__loadI32($l5 + 216));
$l8 = (namespace\__loadI64($l5 + 224));
namespace\__storeI64($l19, (namespace\__loadI64($l5 + 232)));
namespace\__storeI64((($l12 + 600) & 0xFFFFFFFF), $l8);
namespace\__storeI32((($l12 + 596) & 0xFFFFFFFF), 0);
namespace\__storeI32((($l12 + 592) & 0xFFFFFFFF), $l16);
B112:
$l12 = ($l16 + $l13) & 0xFFFFFFFF;
$l19 = ($l12 + 40) & 0xFFFFFFFF;
$l8 = (namespace\__loadI64($l19));
if ((!(($l15 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B28; }
$l20 = ($l12 + 32) & 0xFFFFFFFF;
$l16 = (namespace\__loadI32($l20));
$l21 = ($l12 + 48) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l21)) !== 0))) { goto B142; }
namespace\__store24($l5 + 216, 0, $l8, $l16);
namespace\f539(($l5 + 216) & 0xFFFFFFFF, $l8, $l8, 39660645);
$l16 = (namespace\__loadI32($l5 + 216));
$l8 = (namespace\__loadI64($l5 + 224));
namespace\__storeI64($l21, (namespace\__loadI64($l5 + 232)));
namespace\__storeI64($l19, $l8);
namespace\__storeI32((($l12 + 36) & 0xFFFFFFFF), 0);
namespace\__storeI32($l20, $l16);
B142:
$l12 = ($l16 + $l17) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l5 + 112) & 0xFFFFFFFF, $l12, 104);
namespace\__copy($__bloodpdfEngineM, $l12, ($l5 + 8) & 0xFFFFFFFF, 104);
F778::run($l0, ($l5 + 112) & 0xFFFFFFFF, $l18, 0, $l4);
$l8 = (namespace\__loadI64($l0 + 2648));
if ((!(($l10 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B27; }
$l12 = (namespace\__loadI32($l0 + 2640));
$l10 = (namespace\__loadI64((((($l12 + $l9) & 0xFFFFFFFF) + 600) & 0xFFFFFFFF)));
if ((!(($l11 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B26; }
if ((((namespace\__loadI64($l0 + 2656)) !== 0))) { goto B176; }
namespace\__store24($l5 + 216, 0, $l8, $l12);
F618::run(($l5 + 216) & 0xFFFFFFFF, $l8, $l8, 39660645);
$l12 = (namespace\__loadI32($l5 + 216));
$l10 = (namespace\__loadI64($l5 + 224));
namespace\__store24($l0 + 2640, (namespace\__loadI64($l5 + 232)), $l10, $l12);
$l10 = (namespace\__loadI64((((($l12 + $l9) & 0xFFFFFFFF) + 600) & 0xFFFFFFFF)));
B176:
if ((!(($l11 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B25; }
$l12 = ($l12 + $l9) & 0xFFFFFFFF;
$l16 = ($l12 + 592) & 0xFFFFFFFF;
$l9 = (namespace\__loadI32($l16));
$l18 = ($l12 + 608) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l18)) !== 0))) { goto B203; }
namespace\__store24($l5 + 216, 0, $l10, $l9);
namespace\f539(($l5 + 216) & 0xFFFFFFFF, $l10, $l10, 39660645);
$l9 = (namespace\__loadI32($l5 + 216));
$l10 = (namespace\__loadI64($l5 + 224));
namespace\__storeI64($l18, (namespace\__loadI64($l5 + 232)));
namespace\__storeI64((($l12 + 600) & 0xFFFFFFFF), $l10);
namespace\__storeI32((($l12 + 596) & 0xFFFFFFFF), 0);
namespace\__storeI32($l16, $l9);
B203:
$l9 = ($l9 + $l13) & 0xFFFFFFFF;
$l12 = ($l9 + 40) & 0xFFFFFFFF;
$l10 = (namespace\__loadI64($l12));
if ((!(($l15 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B24; }
$l16 = ($l9 + 32) & 0xFFFFFFFF;
$l13 = (namespace\__loadI32($l16));
$l18 = ($l9 + 48) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l18)) !== 0))) { goto B232; }
namespace\__store24($l5 + 216, 0, $l10, $l13);
namespace\f539(($l5 + 216) & 0xFFFFFFFF, $l10, $l10, 39660645);
$l13 = (namespace\__loadI32($l5 + 216));
$l10 = (namespace\__loadI64($l5 + 224));
namespace\__storeI64($l18, (namespace\__loadI64($l5 + 232)));
namespace\__storeI64($l12, $l10);
namespace\__storeI32((($l9 + 36) & 0xFFFFFFFF), 0);
namespace\__storeI32($l16, $l13);
B232:
$l9 = ($l13 + $l17) & 0xFFFFFFFF;
$t70 = namespace\__loadI32((($l9 + 32) & 0xFFFFFFFF));
$t71 = namespace\__loadI64((($l9 + 40) & 0xFFFFFFFF));
$t72 = namespace\__loadI64((($l9 + 48) & 0xFFFFFFFF));
namespace\f538($t70, $t71, $t72);
namespace\__copy($__bloodpdfEngineM, $l9, ($l5 + 112) & 0xFFFFFFFF, 104);
B43:
namespace\__storeI328($l1, 0);
namespace\__storeI328($l7, 1);
B35:
$l2 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
$l1 = ($l1 + 144) & 0xFFFFFFFF;
continue 1;
}
B30:
$__bloodpdfEngineG0 = ($l5 + 240) & 0xFFFFFFFF;
return;
B29:
namespace\f48(19830322, 96);
namespace\__trap();
B28:
namespace\f48(19830322, 96);
namespace\__trap();
B27:
namespace\f48(19830322, 118);
namespace\__trap();
B26:
namespace\f48(19830322, 118);
namespace\__trap();
B25:
namespace\f48(19830322, 117);
namespace\__trap();
B24:
namespace\f48(19830322, 117);
namespace\__trap();
}
}
