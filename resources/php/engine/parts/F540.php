<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F540 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l17 = 0;
$l8 = ($__bloodpdfEngineG0 - 304) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
$l9 = ($l0 + 2776) & 0xFFFFFFFF;
$l10 = ($l0 + 3024) & 0xFFFFFFFF;
$l11 = ($l0 + 472) & 0xFFFFFFFF;
$l12 = ($l0 + 4256) & 0xFFFFFFFF;
$l13 = (namespace\__loadI64($l2 + 8));
$t1 = namespace\__loadI32($l2);
$l14 = ((((namespace\__mul32((($l13 & 0xFFFFFFFF)), 136)) + $t1) & 0xFFFFFFFF) + 4294967248) & 0xFFFFFFFF;
$l15 = $l6 & 255;
$l16 = $l5 & 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l13 === 0))) { goto B17; }
$l5 = ((namespace\__loadI328U((($l14 + 4294967208) & 0xFFFFFFFF)))) ? (($l14 + 4294967216) & 0xFFFFFFFF) : $l3;
namespace\__storeI64($l8 + 272, (namespace\__loadI64($l5)));
namespace\__storeI64($l8 + 280, (namespace\__loadI64($l5 + 8)));
namespace\__storeI64($l8 + 288, (namespace\__loadI64($l5 + 16)));
namespace\__storeI64($l8 + 296, (namespace\__loadI64($l5 + 24)));
$l5 = (namespace\__loadI32((($l14 + 32) & 0xFFFFFFFF)));
if ((((namespace\__loadI328U((($l14 + 44) & 0xFFFFFFFF))) !== 1))) { goto B35; }
$t11 = namespace\__loadI64($l0 + 2648);
if ((!(($l5 ^ \PHP_INT_MIN) < ($t11 ^ \PHP_INT_MIN)))) { goto B16; }
$t13 = namespace\__loadI32((($l14 + 36) & 0xFFFFFFFF));
$t15 = namespace\__loadI32((((namespace\__loadI32($l0 + 2640)) + ((($l5 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 20);
$t16 = namespace\__loadI328U((($l14 + 45) & 0xFFFFFFFF));
$t17 = namespace\__loadF64($l14);
$t18 = namespace\__loadF64((($l14 + 8) & 0xFFFFFFFF));
$t19 = namespace\__loadF64((($l14 + 16) & 0xFFFFFFFF));
$t20 = namespace\__loadF64((($l14 + 24) & 0xFFFFFFFF));
F1159::run(($l8 + 48) & 0xFFFFFFFF, $l0, $l1, $t13, $t15, ($l14 + 4294967272) & 0xFFFFFFFF, ($l8 + 272) & 0xFFFFFFFF, ($l14 + 4294967248) & 0xFFFFFFFF, $l4, $t16, $t17, $t18, $t19, $t20);
goto B34;
B35:
$t21 = namespace\__loadI32($l7);
$l17 = (namespace\__loadI64($l7 + 8));
$t23 = namespace\__loadI328U((($l14 + 45) & 0xFFFFFFFF));
$t24 = namespace\__loadF64($l14);
$t25 = namespace\__loadF64((($l14 + 8) & 0xFFFFFFFF));
$t26 = namespace\__loadF64((($l14 + 16) & 0xFFFFFFFF));
$t27 = namespace\__loadF64((($l14 + 24) & 0xFFFFFFFF));
F1160::run(($l8 + 48) & 0xFFFFFFFF, $l0, $l1, $l5, ($l8 + 272) & 0xFFFFFFFF, ($l14 + 4294967248) & 0xFFFFFFFF, (($l17 === 0)) ? 1299584 : $t21, $l17, $l4, $t23, $t24, $t25, $t26, $t27);
B34:
namespace\__copy($__bloodpdfEngineM, ($l8 + 160) & 0xFFFFFFFF, ($l8 + 48) & 0xFFFFFFFF, 112);
if ((($l15 === 0))) { goto B64; }
namespace\__storeI328($l8 + 267, (namespace\__loadI328U($l8 + 267)) | $l6);
B64:
if ((($l16 === 0))) { goto B72; }
if (((F1778::run(($l8 + 160) & 0xFFFFFFFF, $l3, $l0, $l1, 0)) & 1)) { goto B71; }
B72:
namespace\f145($l7, ($l8 + 160) & 0xFFFFFFFF);
goto B70;
B71:
$l17 = (namespace\__loadI64($l0 + 4608));
$t34 = namespace\__loadI64($l0 + 4600);
if (((((($l17 < -6917529027641081856)) ? (((($l17 >> 56) & 255)) & 31) : $t34) === 0))) { goto B82; }
$t36 = namespace\__loadI32($l0 + 4352);
$l17 = (namespace\__loadI64($l0 + 4360));
F1779::run(($l8 + 8) & 0xFFFFFFFF, $l12, ($l8 + 160) & 0xFFFFFFFF, $l11, $l10, $l9, (($l17 === 0)) ? 1299584 : $t36, $l17, $l1);
$t38 = namespace\__loadI32($l8 + 192);
$t39 = namespace\__loadI64($l8 + 200);
$t40 = namespace\__loadI64($l8 + 208);
namespace\f442($t38, $t39, $t40);
namespace\__copy($__bloodpdfEngineM, $l12, ($l8 + 8) & 0xFFFFFFFF, 40);
goto B70;
B82:
$t41 = namespace\__loadI32($l8 + 192);
$t42 = namespace\__loadI64($l8 + 200);
$t43 = namespace\__loadI64($l8 + 208);
namespace\f442($t41, $t42, $t43);
B70:
$l13 = (\is_int($v64 = $l13 + -1) ? $v64 : namespace\__add64($l13, -1));
$l14 = ($l14 + 4294967160) & 0xFFFFFFFF;
continue 1;
}
B17:
$t44 = namespace\__loadI32($l2);
$t45 = namespace\__loadI64($l2 + 8);
$t46 = namespace\__loadI64($l2 + 16);
F511::run($t44, $t45, $t46);
$__bloodpdfEngineG0 = ($l8 + 304) & 0xFFFFFFFF;
return;
B16:
namespace\f48(928833748, 28);
namespace\__trap();
}
}
