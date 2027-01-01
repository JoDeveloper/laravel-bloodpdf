<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1360 {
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
$l9 = ($__bloodpdfEngineG0 - 3856) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
$l4 = (F1939::run($l0, $l1, $l3, $l4, $l5, $l7));
F587::run(($l9 + 24) & 0xFFFFFFFF, ($l0 + 2136) & 0xFFFFFFFF, $l3);
$t1 = namespace\__loadI64($l0 + 736);
$l10 = (namespace\__loadI64($l9 + 24));
$l11 = ((($l10 & 255) === 0)) ? $l5 : ((((($l10 >> 32) & 4294967295)) & 0xFFFFFFFF));
$l10 = $l11;
if ((!(($l10 ^ \PHP_INT_MIN) < ($t1 ^ \PHP_INT_MIN)))) { goto B20; }
$t4 = namespace\__loadI32($l0 + 728);
namespace\__copy($__bloodpdfEngineM, ($l9 + 728) & 0xFFFFFFFF, ($t4 + ((($l11 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, 3128);
F136::run(($l9 + 728) & 0xFFFFFFFF);
$l12 = (namespace\__loadI64($l2 + 8));
if ((((namespace\__loadI328U($l9 + 3814)) !== 1))) { goto B19; }
if ((((namespace\__loadI328U($l9 + 3763)) === 20))) { goto B18; }
$t10 = namespace\__loadI32($l9 + 2872);
$l13 = (namespace\__loadI64($l9 + 2880));
F1198::run($l9, $l0, ($l9 + 728) & 0xFFFFFFFF, (($l13 === 0)) ? 1299392 : $t10, $l13, $l3);
$l13 = (namespace\__loadI64($l9 + 16));
namespace\__storeI64($l9 + 720, $l13);
$l14 = (namespace\__loadI64($l9 + 8));
namespace\__storeI64($l9 + 712, $l14);
namespace\__storeI64($l9 + 704, (namespace\__loadI64($l9)));
if (((((($l13 < -6917529027641081856)) ? (((($l13 >> 56) & 255)) & 31) : $l14) === 0))) { goto B51; }
$l15 = ($l9 + 192) & 0xFFFFFFFF;
$l16 = (F135::run(($l9 + 728) & 0xFFFFFFFF, $l6));
namespace\f854(($l9 + 728) & 0xFFFFFFFF);
if (((($l16 & 1) === 0))) { goto B58; }
F1199::run($l15, $l0, $l1, $l2, $l11, $l5, $l6, $l7);
B58:
F1200::run(($l9 + 672) & 0xFFFFFFFF, $l0, $l1, $l5);
$t18 = namespace\__loadI64($l0 + 736);
if ((!(($l10 ^ \PHP_INT_MIN) < ($t18 ^ \PHP_INT_MIN)))) { goto B17; }
$t20 = namespace\__loadI64($l0 + 2648);
if ((!(($l3 ^ \PHP_INT_MIN) < ($t20 ^ \PHP_INT_MIN)))) { goto B16; }
$t22 = namespace\__loadI32($l0 + 728);
$t24 = namespace\__loadI32((((((namespace\__loadI32($l0 + 2640)) + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF));
F1189::run($l2, $l1, ($l9 + 704) & 0xFFFFFFFF, ($t22 + ((($l11 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l11, $t24, $l7, 0, 0, ($l9 + 672) & 0xFFFFFFFF, $l8);
if ((($l13 < 1))) { goto B74; }
namespace\f64(($l9 + 704) & 0xFFFFFFFF);
B74:
if (((($l16 & 1) === 0))) { goto B15; }
namespace\__copy($__bloodpdfEngineM, ($l9 + 432) & 0xFFFFFFFF, $l15, 240);
F1201::run($l2, $l15);
namespace\f64(($l9 + 504) & 0xFFFFFFFF);
goto B15;
B51:
if ((($l13 < 1))) { goto B86; }
namespace\f64(($l9 + 704) & 0xFFFFFFFF);
B86:
namespace\f854(($l9 + 728) & 0xFFFFFFFF);
goto B15;
B20:
namespace\f48(495395388, 19);
namespace\__trap();
B19:
namespace\f854(($l9 + 728) & 0xFFFFFFFF);
goto B15;
B18:
namespace\f854(($l9 + 728) & 0xFFFFFFFF);
goto B15;
B17:
namespace\f48(495395388, 78);
namespace\__trap();
B16:
namespace\f48(495395388, 86);
namespace\__trap();
B15:
$l10 = (namespace\__loadI64($l2 + 8));
if ((!(($l12 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B111; }
$l0 = (namespace\__loadI32($l2));
if (((((int)(((namespace\__loadI64($l2 + 16)) === 0))) === 0))) { goto B118; }
namespace\__store24($l9 + 40, 0, $l10, $l0);
F1185::run(($l9 + 40) & 0xFFFFFFFF, $l10, $l10, 990790777);
$l0 = (namespace\__loadI32($l9 + 40));
$l13 = (namespace\__loadI64($l9 + 48));
namespace\__store24($l2, (namespace\__loadI64($l9 + 56)), $l13, $l0);
B118:
$l10 = (\is_int($v64 = $l10 - $l12) ? $v64 : namespace\__sub64($l10, $l12));
$l0 = ((((namespace\__mul32((($l12 & 0xFFFFFFFF)), 352)) + $l0) & 0xFFFFFFFF) + 332) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === 0))) { goto B110; }
namespace\__storeI32($l0, $l4);
$l10 = (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1));
$l0 = ($l0 + 352) & 0xFFFFFFFF;
continue 1;
}
B111:
$t37 = namespace\__loadI64($l0 + 736);
if (((($l5 ^ \PHP_INT_MIN) < ($t37 ^ \PHP_INT_MIN)))) { goto B149; }
namespace\f48(495395388, 123);
namespace\__trap();
B149:
$l0 = ((namespace\__loadI32($l0 + 728)) + ((($l5 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t40 = namespace\__loadI32($l0 + 1952);
$t41 = namespace\__loadI64((($l0 + 1960) & 0xFFFFFFFF));
$t42 = namespace\__loadI3216U($l0 + 3012);
$t43 = namespace\__loadI328U($l0 + 3049);
$l5 = (F1176::run($l1, $t40, $t41, $t42, $t43, 100.0));
namespace\__storeI64($l9 + 52, 0);
namespace\__storeI32($l9 + 48, 1098060);
namespace\__storeI328($l9 + 40, 0);
namespace\__storeI64($l9 + 60, 0);
namespace\__storeI32($l9 + 68, 0);
F1209::run(($l9 + 112) & 0xFFFFFFFF, $l0);
F1194::run($l2, ($l9 + 40) & 0xFFFFFFFF, ($l9 + 112) & 0xFFFFFFFF, $l5, 0.0, 0.0, 0.0, 0.0, $l7);
$l12 = (namespace\__loadI64($l2 + 8));
if ((!(($l10 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B109; }
$l0 = (namespace\__loadI32($l2));
if ((((namespace\__loadI64($l2 + 16)) !== 0))) { goto B177; }
namespace\__store24($l9 + 40, 0, $l12, $l0);
F1185::run(($l9 + 40) & 0xFFFFFFFF, $l12, $l12, 990790777);
$l0 = (namespace\__loadI32($l9 + 40));
$l12 = (namespace\__loadI64($l9 + 48));
namespace\__store24($l2, (namespace\__loadI64($l9 + 56)), $l12, $l0);
B177:
namespace\__storeI32((((($l0 + (namespace\__mul32((($l10 & 0xFFFFFFFF)), 352))) & 0xFFFFFFFF) + 332) & 0xFFFFFFFF), $l4);
B110:
$__bloodpdfEngineG0 = ($l9 + 3856) & 0xFFFFFFFF;
return;
B109:
namespace\f48(495395388, 155);
namespace\__trap();
}
}
