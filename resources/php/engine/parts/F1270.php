<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1270 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l13 = 0;
$l14 = 0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l10 = ($__bloodpdfEngineG0 - 896) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
$l11 = 0;
$l12 = (F129::run($l3, $l7));
if (((($l12 & 1) === 0))) { goto B25; }
F1262::run(((($l10 + 648) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF, $l0, $l1, $l2, $l4, $l5, $l7, $l8);
$l11 = 1;
B25:
$l13 = ((($l10 + 160) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
namespace\__storeI328($l10 + 648, $l11);
F1263::run(($l10 + 616) & 0xFFFFFFFF, $l0, $l1, $l5);
$t2 = namespace\__loadI32($l3 + 1976);
$t3 = namespace\__loadI64((($l3 + 1984) & 0xFFFFFFFF));
$t4 = namespace\__loadI3216U($l3 + 3036);
$t5 = namespace\__loadI328U($l3 + 3073);
$l14 = (F1239::run($l1, $t2, $t3, $t4, $t5, 100.0));
$l15 = (namespace\__loadF64($l3 + 2832));
$l16 = (F110::run($l1, $l14, $l15));
$l7 = (F111::run($l1, $l14, $l15));
$l17 = (F1240::run($l1, $l14, $l3));
namespace\__zero24($l10 + 592);
$l18 = -$l7;
$l19 = $l6;
$l20 = $l4;
$l21 = (namespace\__loadI64($l3 + 2176));
$l22 = (namespace\__loadF64($l10 + 640));
$l23 = (namespace\__loadF64($l10 + 632));
$l24 = (namespace\__loadF64($l10 + 624));
$l25 = (namespace\__loadF64($l10 + 616));
$l26 = (($l6 * 28) & 0xFFFFFFFF);
$l27 = (($l4 * 3152) & 0xFFFFFFFF);
$l28 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l28 === $l21))) { goto B80; }
$l29 = (\is_int($v64 = $l28 + 1) ? $v64 : namespace\__add64($l28, 1));
$l11 = ((namespace\__loadI32($l3 + 2168)) + (namespace\__mul32((($l28 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l11)) !== 15))) { goto B79; }
$l28 = (namespace\__loadI64($l10 + 600));
if ((($l28 === 0))) { goto B89; }
$l5 = (namespace\__loadI32($l10 + 592));
F1261::run(($l10 + 24) & 0xFFFFFFFF, $l0, $l3, $l5, $l28, $l6);
$l30 = (namespace\__loadI64($l10 + 40));
namespace\__storeI64($l10 + 584, $l30);
$l31 = (namespace\__loadI64($l10 + 32));
namespace\__storeI64($l10 + 576, $l31);
namespace\__storeI64($l10 + 568, (namespace\__loadI64($l10 + 24)));
if (((((($l30 < -6917529027641081856)) ? (((($l30 >> 56) & 255)) & 31) : $l31) === 0))) { goto B107; }
$t27 = namespace\__loadI64($l0 + 736);
if ((!(($l20 ^ \PHP_INT_MIN) < ($t27 ^ \PHP_INT_MIN)))) { goto B76; }
$t29 = namespace\__loadI64($l0 + 2648);
if ((!(($l19 ^ \PHP_INT_MIN) < ($t29 ^ \PHP_INT_MIN)))) { goto B75; }
$t31 = namespace\__loadI32($l0 + 728);
$t33 = namespace\__loadI32((((namespace\__loadI32($l0 + 2640)) + $l26) & 0xFFFFFFFF) + 20);
F1252::run($l2, $l1, ($l10 + 568) & 0xFFFFFFFF, ($t31 + $l27) & 0xFFFFFFFF, $l4, $t33, $l8, 0, 0, $l25, $l24, $l23, $l22, $l9);
if ((((namespace\__loadI64($l10 + 584)) >= 1))) { goto B106; }
goto B105;
B107:
if ((($l30 < 1))) { goto B105; }
B106:
namespace\f64(($l10 + 568) & 0xFFFFFFFF);
B105:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l28 === 0))) { goto B130; }
$l28 = (\is_int($v64 = $l28 + -1) ? $v64 : namespace\__add64($l28, -1));
F2066::run($l5);
$l5 = ($l5 + 112) & 0xFFFFFFFF;
continue 1;
}
B130:
namespace\__storeI64($l10 + 600, 0);
B89:
$l5 = ($l11 + 8) & 0xFFFFFFFF;
$t38 = namespace\__loadF64($l3 + 2848);
$t39 = namespace\__loadI328U($l3 + 3126);
$t40 = namespace\__loadI328U($l3 + 3127);
$l7 = (F1250::run($l1, $l14, $l5, $l15, $t38, $t39, $t40));
namespace\__storeI64($l13 + 16, (namespace\__loadI64($l5 + 16)));
namespace\__storeI64($l13 + 8, (namespace\__loadI64($l5 + 8)));
namespace\__storeI64($l13, (namespace\__loadI64($l5)));
$l28 = (namespace\__loadI64($l10 + 184));
if ((($l28 > 0))) { goto B156; }
if ((($l28 !== -5764607523034234880))) { goto B155; }
B156:
namespace\f115($l13);
B155:
namespace\__storeI328($l10 + 160, 3);
F1272::run(($l10 + 232) & 0xFFFFFFFF, $l3);
F1360::run($l2, ($l10 + 160) & 0xFFFFFFFF, ($l10 + 232) & 0xFFFFFFFF, $l4, 4294967295, $l14, $l7, $l16, $l18, $l17, $l25, $l24, $l23, $l22, $l8, 0, 0.0, 0.0);
$l28 = (namespace\__loadI64($l2 + 8));
$l30 = (\is_int($v64 = $l28 + -1) ? $v64 : namespace\__add64($l28, -1));
if (((($l28 ^ \PHP_INT_MIN) < ($l30 ^ \PHP_INT_MIN)))) { goto B74; }
$t50 = namespace\__loadI64($l0 + 2648);
if ((!(($l19 ^ \PHP_INT_MIN) < ($t50 ^ \PHP_INT_MIN)))) { goto B73; }
$l11 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2640)) + $l26) & 0xFFFFFFFF) + 20));
$l5 = (namespace\__loadI32($l2));
if ((((namespace\__loadI64($l2 + 16)) !== 0))) { goto B182; }
namespace\__store24($l10 + 160, 0, $l28, $l5);
F1248::run(($l10 + 160) & 0xFFFFFFFF, $l28, $l28, 2208199793);
$l5 = (namespace\__loadI32($l10 + 160));
$l28 = (namespace\__loadI64($l10 + 168));
namespace\__store24($l2, (namespace\__loadI64($l10 + 176)), $l28, $l5);
B182:
namespace\__storeI32((($l5 + (namespace\__mul32((($l30 & 0xFFFFFFFF)), 352))) & 0xFFFFFFFF) + 328, $l11);
$l28 = $l29;
continue 1;
B80:
$l5 = (namespace\__loadI32($l10 + 592));
$l29 = (namespace\__loadI64($l10 + 600));
if ((($l29 === 0))) { goto B72; }
F1261::run($l10, $l0, $l3, $l5, $l29, $l6);
$l28 = (namespace\__loadI64($l10 + 16));
namespace\__storeI64($l10 + 560, $l28);
$l21 = (namespace\__loadI64($l10 + 8));
namespace\__storeI64($l10 + 552, $l21);
namespace\__storeI64($l10 + 544, (namespace\__loadI64($l10)));
$t66 = namespace\__loadI64($l10 + 608);
F911::run($l5, $l29, $t66);
if (((((($l28 < -6917529027641081856)) ? (((($l28 >> 56) & 255)) & 31) : $l21) === 0))) { goto B222; }
$t68 = namespace\__loadI64($l0 + 736);
if ((!(($l20 ^ \PHP_INT_MIN) < ($t68 ^ \PHP_INT_MIN)))) { goto B71; }
$t70 = namespace\__loadI64($l0 + 2648);
if ((!(($l19 ^ \PHP_INT_MIN) < ($t70 ^ \PHP_INT_MIN)))) { goto B70; }
$t72 = namespace\__loadI32($l0 + 728);
$t74 = namespace\__loadI32((((namespace\__loadI32($l0 + 2640)) + ((($l6 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 20);
F1252::run($l2, $l1, ($l10 + 544) & 0xFFFFFFFF, ($t72 + ((($l4 * 3152) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l4, $t74, $l8, 0, 0, $l25, $l24, $l23, $l22, $l9);
if ((($l28 < 1))) { goto B69; }
namespace\f64(($l10 + 544) & 0xFFFFFFFF);
goto B69;
B222:
if ((($l28 < 1))) { goto B69; }
namespace\f64(($l10 + 544) & 0xFFFFFFFF);
goto B69;
B79:
namespace\__copy($__bloodpdfEngineM, ($l10 + 48) & 0xFFFFFFFF, $l11, 112);
F912::run(($l10 + 48) & 0xFFFFFFFF);
$t77 = namespace\f69(($l10 + 592) & 0xFFFFFFFF, 112, 2208199793);
namespace\__copy($__bloodpdfEngineM, $t77, ($l10 + 48) & 0xFFFFFFFF, 112);
$l28 = $l29;
continue 1;
}
B76:
namespace\f48(1104099896, 84);
namespace\__trap();
B75:
namespace\f48(1104099896, 92);
namespace\__trap();
B74:
namespace\f45(1104099896, 146);
namespace\__trap();
B73:
namespace\f48(1104099896, 150);
namespace\__trap();
B72:
$t78 = namespace\__loadI64($l10 + 608);
F911::run($l5, 0, $t78);
goto B69;
B71:
namespace\f48(1104099896, 183);
namespace\__trap();
B70:
namespace\f48(1104099896, 191);
namespace\__trap();
B69:
if (((($l12 & 1) === 0))) { goto B275; }
$l5 = ($l10 + 656) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l10 + 304) & 0xFFFFFFFF, $l5, 240);
F1264::run($l2, $l5);
namespace\f64(($l10 + 376) & 0xFFFFFFFF);
B275:
$__bloodpdfEngineG0 = ($l10 + 896) & 0xFFFFFFFF;
}
}
