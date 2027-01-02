<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1355 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l9 = ($__bloodpdfEngineG0 - 3888) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
$l4 = (F1961::run($l0, $l1, $l3, $l4, $l5, $l7));
F597::run(($l9 + 32) & 0xFFFFFFFF, ($l0 + 2136) & 0xFFFFFFFF, $l3);
$t1 = namespace\__loadI64($l0 + 736);
$l10 = (namespace\__loadI64($l9 + 32));
$l11 = ((($l10 & 255) === 0)) ? $l5 : ((((($l10 >> 32) & 4294967295)) & 0xFFFFFFFF));
$l10 = $l11;
if ((!(($l10 ^ \PHP_INT_MIN) < ($t1 ^ \PHP_INT_MIN)))) { goto B20; }
$t4 = namespace\__loadI32($l0 + 728);
namespace\__copy($__bloodpdfEngineM, ($l9 + 736) & 0xFFFFFFFF, ($t4 + ((($l11 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF, 3152);
F130::run(($l9 + 736) & 0xFFFFFFFF);
$l12 = (namespace\__loadI64($l2 + 8));
if ((((namespace\__loadI328U($l9 + 3846)) !== 1))) { goto B19; }
if ((((namespace\__loadI328U($l9 + 3795)) === 20))) { goto B18; }
$t10 = namespace\__loadI32($l9 + 2904);
$l13 = (namespace\__loadI64($l9 + 2912));
F1261::run(($l9 + 8) & 0xFFFFFFFF, $l0, ($l9 + 736) & 0xFFFFFFFF, (($l13 === 0)) ? 1299584 : $t10, $l13, $l3);
$l13 = (namespace\__loadI64($l9 + 24));
namespace\__storeI64($l9 + 728, $l13);
$l14 = (namespace\__loadI64($l9 + 16));
namespace\__storeI64($l9 + 720, $l14);
namespace\__storeI64($l9 + 712, (namespace\__loadI64($l9 + 8)));
if (((((($l13 < -6917529027641081856)) ? (((($l13 >> 56) & 255)) & 31) : $l14) === 0))) { goto B51; }
$l15 = ($l9 + 200) & 0xFFFFFFFF;
$l16 = (F129::run(($l9 + 736) & 0xFFFFFFFF, $l6));
namespace\f888(($l9 + 736) & 0xFFFFFFFF);
if (((($l16 & 1) === 0))) { goto B58; }
F1262::run($l15, $l0, $l1, $l2, $l11, $l5, $l6, $l7);
B58:
F1263::run(($l9 + 680) & 0xFFFFFFFF, $l0, $l1, $l5);
$t18 = namespace\__loadI64($l0 + 736);
if ((!(($l10 ^ \PHP_INT_MIN) < ($t18 ^ \PHP_INT_MIN)))) { goto B17; }
$t20 = namespace\__loadI64($l0 + 2648);
if ((!(($l3 ^ \PHP_INT_MIN) < ($t20 ^ \PHP_INT_MIN)))) { goto B16; }
$t22 = namespace\__loadI32($l0 + 728);
$t24 = namespace\__loadI32((((namespace\__loadI32($l0 + 2640)) + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 20);
$t25 = namespace\__loadF64($l9 + 680);
$t26 = namespace\__loadF64($l9 + 688);
$t27 = namespace\__loadF64($l9 + 696);
$t28 = namespace\__loadF64($l9 + 704);
F1252::run($l2, $l1, ($l9 + 712) & 0xFFFFFFFF, ($t22 + ((($l11 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l11, $t24, $l7, 0, 0, $t25, $t26, $t27, $t28, $l8);
if ((($l13 < 1))) { goto B78; }
namespace\f64(($l9 + 712) & 0xFFFFFFFF);
B78:
if (((($l16 & 1) === 0))) { goto B15; }
namespace\__copy($__bloodpdfEngineM, ($l9 + 440) & 0xFFFFFFFF, $l15, 240);
F1264::run($l2, $l15);
namespace\f64(($l9 + 512) & 0xFFFFFFFF);
goto B15;
B51:
if ((($l13 < 1))) { goto B90; }
namespace\f64(($l9 + 712) & 0xFFFFFFFF);
B90:
namespace\f888(($l9 + 736) & 0xFFFFFFFF);
goto B15;
B20:
namespace\f48(495395388, 19);
namespace\__trap();
B19:
namespace\f888(($l9 + 736) & 0xFFFFFFFF);
goto B15;
B18:
namespace\f888(($l9 + 736) & 0xFFFFFFFF);
goto B15;
B17:
namespace\f48(495395388, 78);
namespace\__trap();
B16:
namespace\f48(495395388, 86);
namespace\__trap();
B15:
$l10 = (namespace\__loadI64($l2 + 8));
if ((!(($l12 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B115; }
$l0 = (namespace\__loadI32($l2));
if (((((int)(((namespace\__loadI64($l2 + 16)) === 0))) === 0))) { goto B122; }
namespace\__store24($l9 + 48, 0, $l10, $l0);
F1248::run(($l9 + 48) & 0xFFFFFFFF, $l10, $l10, 990790777);
$l0 = (namespace\__loadI32($l9 + 48));
$l13 = (namespace\__loadI64($l9 + 56));
namespace\__store24($l2, (namespace\__loadI64($l9 + 64)), $l13, $l0);
B122:
$l10 = (\is_int($v64 = $l10 - $l12) ? $v64 : namespace\__sub64($l10, $l12));
$l0 = ((((namespace\__mul32((($l12 & 0xFFFFFFFF)), 352)) + $l0) & 0xFFFFFFFF) + 332) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === 0))) { goto B114; }
namespace\__storeI32($l0, $l4);
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
$l0 = ($l0 + 352) & 0xFFFFFFFF;
continue 1;
}
B115:
$t41 = namespace\__loadI64($l0 + 736);
if (((($l5 ^ \PHP_INT_MIN) < ($t41 ^ \PHP_INT_MIN)))) { goto B153; }
namespace\f48(495395388, 123);
namespace\__trap();
B153:
$l0 = ((namespace\__loadI32($l0 + 728)) + ((($l5 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t44 = namespace\__loadI32($l0 + 1976);
$t45 = namespace\__loadI64((($l0 + 1984) & 0xFFFFFFFF));
$t46 = namespace\__loadI3216U($l0 + 3036);
$t47 = namespace\__loadI328U($l0 + 3073);
$l5 = (F1239::run($l1, $t44, $t45, $t46, $t47, 100.0));
namespace\__storeI64($l9 + 60, 0);
namespace\__storeI32($l9 + 56, 1098293);
namespace\__storeI328($l9 + 48, 0);
namespace\__storeI64($l9 + 68, 0);
namespace\__storeI32($l9 + 76, 0);
F1272::run(($l9 + 120) & 0xFFFFFFFF, $l0);
F1257::run($l2, ($l9 + 48) & 0xFFFFFFFF, ($l9 + 120) & 0xFFFFFFFF, $l5, 0.0, 0.0, 0.0, 0.0, $l7);
$l12 = (namespace\__loadI64($l2 + 8));
if ((!(($l10 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B113; }
$l0 = (namespace\__loadI32($l2));
if ((((namespace\__loadI64($l2 + 16)) !== 0))) { goto B181; }
namespace\__store24($l9 + 48, 0, $l12, $l0);
F1248::run(($l9 + 48) & 0xFFFFFFFF, $l12, $l12, 990790777);
$l0 = (namespace\__loadI32($l9 + 48));
$l12 = (namespace\__loadI64($l9 + 56));
namespace\__store24($l2, (namespace\__loadI64($l9 + 64)), $l12, $l0);
B181:
namespace\__storeI32((($l0 + (namespace\__mul32((($l10 & 0xFFFFFFFF)), 352))) & 0xFFFFFFFF) + 332, $l4);
B114:
$__bloodpdfEngineG0 = ($l9 + 3888) & 0xFFFFFFFF;
return;
B113:
namespace\f48(495395388, 155);
namespace\__trap();
}
}
