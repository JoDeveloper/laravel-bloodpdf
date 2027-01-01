<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F531 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l13 = 0;
$l8 = ($__bloodpdfEngineG0 - 240) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
$l9 = (namespace\__loadI64($l2 + 8));
$t1 = namespace\__loadI32($l2);
$l10 = ((((namespace\__mul32((($l9 & 0xFFFFFFFF)), 136)) + $t1) & 0xFFFFFFFF) + 4294967248) & 0xFFFFFFFF;
$l11 = $l6 & 255;
$l12 = $l5 & 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === 0))) { goto B13; }
$l5 = ((namespace\__loadI328U((($l10 + 4294967208) & 0xFFFFFFFF)))) ? (($l10 + 4294967216) & 0xFFFFFFFF) : $l3;
namespace\__storeI64($l8 + 208, (namespace\__loadI64($l5)));
namespace\__storeI64($l8 + 216, (namespace\__loadI64($l5 + 8)));
namespace\__storeI64($l8 + 224, (namespace\__loadI64($l5 + 16)));
namespace\__storeI64($l8 + 232, (namespace\__loadI64($l5 + 24)));
$l5 = (namespace\__loadI32((($l10 + 32) & 0xFFFFFFFF)));
if ((((namespace\__loadI328U((($l10 + 44) & 0xFFFFFFFF))) !== 1))) { goto B31; }
$t11 = namespace\__loadI64($l0 + 2648);
if ((!(($l5 ^ \PHP_INT_MIN) < ($t11 ^ \PHP_INT_MIN)))) { goto B12; }
$t13 = namespace\__loadI32((($l10 + 36) & 0xFFFFFFFF));
$t15 = namespace\__loadI32((((((namespace\__loadI32($l0 + 2640)) + ((($l5 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF));
$t16 = namespace\__loadI328U((($l10 + 45) & 0xFFFFFFFF));
$t17 = namespace\__loadF64($l10);
$t18 = namespace\__loadF64((($l10 + 8) & 0xFFFFFFFF));
$t19 = namespace\__loadF64((($l10 + 16) & 0xFFFFFFFF));
$t20 = namespace\__loadF64((($l10 + 24) & 0xFFFFFFFF));
F1122::run($l8, $l0, $l1, $t13, $t15, ($l10 + 4294967272) & 0xFFFFFFFF, ($l8 + 208) & 0xFFFFFFFF, ($l10 + 4294967248) & 0xFFFFFFFF, $l4, $t16, $t17, $t18, $t19, $t20);
goto B30;
B31:
$t21 = namespace\__loadI32($l7);
$l13 = (namespace\__loadI64($l7 + 8));
$t23 = namespace\__loadI328U((($l10 + 45) & 0xFFFFFFFF));
$t24 = namespace\__loadF64($l10);
$t25 = namespace\__loadF64((($l10 + 8) & 0xFFFFFFFF));
$t26 = namespace\__loadF64((($l10 + 16) & 0xFFFFFFFF));
$t27 = namespace\__loadF64((($l10 + 24) & 0xFFFFFFFF));
F1123::run($l8, $l0, $l1, $l5, ($l8 + 208) & 0xFFFFFFFF, ($l10 + 4294967248) & 0xFFFFFFFF, (($l13 === 0)) ? 1299392 : $t21, $l13, $l4, $t23, $t24, $t25, $t26, $t27);
B30:
namespace\__copy($__bloodpdfEngineM, ($l8 + 104) & 0xFFFFFFFF, $l8, 104);
if ((($l11 === 0))) { goto B60; }
namespace\__storeI328($l8 + 207, (namespace\__loadI328U($l8 + 207)) | $l6);
B60:
if ((($l12 === 0))) { goto B68; }
if (((F1772::run(($l8 + 104) & 0xFFFFFFFF, $l3, $l0, $l1, 0)) & 1)) { goto B67; }
B68:
namespace\f114($l7, ($l8 + 104) & 0xFFFFFFFF);
goto B66;
B67:
$t33 = namespace\__loadI32($l8 + 136);
$t34 = namespace\__loadI64($l8 + 144);
$t35 = namespace\__loadI64($l8 + 152);
namespace\f456($t33, $t34, $t35);
B66:
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : namespace\__add64($l9, -1));
$l10 = ($l10 + 4294967160) & 0xFFFFFFFF;
continue 1;
}
B13:
$t36 = namespace\__loadI32($l2);
$t37 = namespace\__loadI64($l2 + 8);
$t38 = namespace\__loadI64($l2 + 16);
F301::run($t36, $t37, $t38);
$__bloodpdfEngineG0 = ($l8 + 240) & 0xFFFFFFFF;
return;
B12:
namespace\f48(928833748, 28);
namespace\__trap();
}
}
