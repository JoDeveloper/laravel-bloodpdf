<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1358 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0.0;
$l28 = 0.0;
$l29 = 0.0;
$l12 = ($__bloodpdfEngineG0 - 7248) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
if (((($l5 & 1) === 0))) { goto B28; }
F880::run(($l12 + 32) & 0xFFFFFFFF, $l0, $l3);
$l13 = (namespace\__loadI64($l12 + 32));
if (((($l13 & 255) === 1))) { goto B27; }
goto B26;
B28:
F881::run(($l12 + 48) & 0xFFFFFFFF, $l0, $l3);
$l13 = (namespace\__loadI64($l12 + 48));
if (((($l13 & 255) !== 1))) { goto B26; }
F1202::run($l0, $l3);
B27:
$l14 = (($l13 >> 32) & 4294967295);
$l15 = ($l14 & 0xFFFFFFFF);
if (((F1203::run($l0, $l15, $l3, $l10)) & 1)) { goto B26; }
$t7 = namespace\__loadI64($l0 + 736);
if ((!(($l14 ^ \PHP_INT_MIN) < ($t7 ^ \PHP_INT_MIN)))) { goto B55; }
$t9 = namespace\__loadI32($l0 + 728);
namespace\__copy($__bloodpdfEngineM, ($l12 + 64) & 0xFFFFFFFF, ($t9 + ((($l15 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, 3128);
F136::run(($l12 + 64) & 0xFFFFFFFF);
namespace\__copy($__bloodpdfEngineM, ($l12 + 4120) & 0xFFFFFFFF, ($l12 + 64) & 0xFFFFFFFF, 3128);
if ((((namespace\__loadI328U($l12 + 7206)) !== 1))) { goto B54; }
$l16 = (namespace\__loadI328U($l12 + 7155));
if ((($l16 === 20))) { goto B53; }
$l17 = ($l12 + 3480) & 0xFFFFFFFF;
$l18 = ($l12 + 112) & 0xFFFFFFFF;
$l19 = ($l12 + 80) & 0xFFFFFFFF;
$l20 = (namespace\__loadI64($l2 + 8));
$l13 = -1;
$l21 = (namespace\__loadI64($l12 + 6272));
$l22 = (namespace\__loadI32($l12 + 6264));
$l5 = $l22;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l13 = (\is_int($v64 = $l13 + 1) ? $v64 : namespace\__add64($l13, 1));
if ((($l21 === $l13))) { goto B81; }
$l23 = (namespace\__loadI328U($l5));
$l5 = ($l5 + 112) & 0xFFFFFFFF;
if ((($l23 !== 15))) { continue 1; }
break;
}
F1207::run($l0, $l1, $l2, ($l12 + 4120) & 0xFFFFFFFF, $l15, $l4, $l3, $l6, $l10, $l11);
namespace\f854(($l12 + 4120) & 0xFFFFFFFF);
$t20 = namespace\__loadI64($l0 + 736);
if ((!(($l14 ^ \PHP_INT_MIN) < ($t20 ^ \PHP_INT_MIN)))) { goto B52; }
$t22 = namespace\__loadI32($l0 + 728);
F1367::run($l2, $l20, ($t22 + ((($l15 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l6, $l8, $l9);
goto B26;
B81:
F1198::run(($l12 + 8) & 0xFFFFFFFF, $l0, ($l12 + 4120) & 0xFFFFFFFF, (($l21 === 0)) ? 1299392 : $l22, $l21, $l3);
$l13 = (namespace\__loadI64($l12 + 24));
namespace\__storeI64($l12 + 4112, $l13);
$l21 = (namespace\__loadI64($l12 + 16));
namespace\__storeI64($l12 + 4104, $l21);
namespace\__storeI64($l12 + 4096, (namespace\__loadI64($l12 + 8)));
$l5 = (namespace\__loadI328U($l12 + 7207));
if (($l5)) { goto B112; }
$l24 = ((($l13 >> 56) & 255)) & 31;
goto B50;
B112:
$l24 = ((($l13 >> 56) & 255)) & 31;
if (((((($l13 < -6917529027641081856)) ? $l24 : $l21) !== 0))) { goto B120; }
if (((((F1204::run(($l12 + 4120) & 0xFFFFFFFF)) & 1) === 0))) { goto B50; }
B120:
$t31 = namespace\__loadI64($l0 + 736);
if ((!(($l4 ^ \PHP_INT_MIN) < ($t31 ^ \PHP_INT_MIN)))) { goto B51; }
$l0 = ((namespace\__loadI32($l0 + 728)) + ((($l4 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t34 = namespace\__loadI32($l0 + 1952);
$t35 = namespace\__loadI64((($l0 + 1960) & 0xFFFFFFFF));
$t36 = namespace\__loadI3216U($l0 + 3012);
$t37 = namespace\__loadI328U($l0 + 3049);
$l23 = (F1176::run($l1, $t34, $t35, $t36, $t37, 100.0));
$l1 = (namespace\__loadI328U($l12 + 7208));
namespace\f854(($l12 + 4120) & 0xFFFFFFFF);
namespace\__storeI64($l19 + 16, (namespace\__loadI64($l10 + 16)));
namespace\__storeI64($l19 + 8, (namespace\__loadI64($l10 + 8)));
namespace\__storeI64($l19, (namespace\__loadI64($l10)));
$l13 = (namespace\__loadI64($l12 + 96));
if ((($l13 > 0))) { goto B149; }
if ((($l13 !== -5764607523034234880))) { goto B148; }
B149:
namespace\f73($l19);
B148:
namespace\__storeI64($l18 + 16, (namespace\__loadI64($l12 + 4112)));
namespace\__storeI64($l18 + 8, (namespace\__loadI64($l12 + 4104)));
namespace\__storeI64($l18, (namespace\__loadI64($l12 + 4096)));
namespace\__storeI32($l12 + 104, $l15);
namespace\__storeI328($l12 + 77, $l1);
namespace\__storeI328($l12 + 76, $l5);
namespace\__storeI32($l12 + 72, $l3);
namespace\__storeI328($l12 + 64, 9);
F1209::run(($l12 + 3264) & 0xFFFFFFFF, $l0);
F1194::run($l2, ($l12 + 64) & 0xFFFFFFFF, ($l12 + 3264) & 0xFFFFFFFF, $l23, 0.0, 0.0, 0.0, 0.0, $l10);
goto B26;
B55:
namespace\f48(647560609, 32);
namespace\__trap();
B54:
namespace\f854(($l12 + 4120) & 0xFFFFFFFF);
goto B26;
B53:
namespace\f854(($l12 + 4120) & 0xFFFFFFFF);
goto B26;
B52:
namespace\f48(647560609, 85);
namespace\__trap();
B51:
namespace\f48(647560609, 120);
namespace\__trap();
B50:
if (((((($l13 < -6917529027641081856)) ? $l24 : $l21) === 0))) { goto B191; }
if ((($l16 > 7))) { goto B190; }
if ((((((1 << ($l16 & 31)) & 0xFFFFFFFF) & 168) === 0))) { goto B190; }
namespace\f854(($l12 + 4120) & 0xFFFFFFFF);
F1210::run(($l12 + 3992) & 0xFFFFFFFF, $l0, $l1, $l15, $l3, ($l12 + 4096) & 0xFFFFFFFF, $l10, $l6, $l7, 1, 0);
if ((((namespace\__loadI64($l12 + 4112)) < 1))) { goto B200; }
namespace\f64(($l12 + 4096) & 0xFFFFFFFF);
B200:
F1211::run($l0, $l1, $l2, ($l12 + 3992) & 0xFFFFFFFF, $l15, $l4, $l10);
namespace\__storeI328($l11, 0);
goto B189;
B191:
if ((($l13 < 1))) { goto B210; }
namespace\f64(($l12 + 4096) & 0xFFFFFFFF);
B210:
$l5 = (F1204::run(($l12 + 4120) & 0xFFFFFFFF));
namespace\f854(($l12 + 4120) & 0xFFFFFFFF);
if (((($l5 & 1) === 0))) { goto B189; }
F1218::run(($l12 + 3368) & 0xFFFFFFFF, $l0, $l1, $l15, $l6, $l7, 0);
$t57 = namespace\__loadI32($l12 + 3456);
F111::run(($l12 + 64) & 0xFFFFFFFF, $t57, ($l0 + 3024) & 0xFFFFFFFF);
$t58 = namespace\__loadI64($l0 + 736);
if ((!(($l14 ^ \PHP_INT_MIN) < ($t58 ^ \PHP_INT_MIN)))) { goto B23; }
$l7 = (namespace\__loadF64($l12 + 80));
$l25 = (namespace\__loadF64($l12 + 64));
$l26 = (namespace\__loadF64($l12 + 3392));
$l27 = (namespace\__loadF64($l12 + 72));
$l28 = (namespace\__loadF64($l12 + 88));
$l29 = (namespace\__loadF64($l12 + 3384));
$l5 = ((namespace\__loadI32($l0 + 728)) + ((($l15 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t67 = namespace\__loadI32($l5 + 1952);
$t68 = namespace\__loadI64((($l5 + 1960) & 0xFFFFFFFF));
$t69 = namespace\__loadI3216U($l5 + 3012);
$t70 = namespace\__loadI328U($l5 + 3049);
$l3 = (F1176::run($l1, $t67, $t68, $t69, $t70, 100.0));
F1200::run(($l12 + 3336) & 0xFFFFFFFF, $l0, $l1, $l4);
F1209::run(($l12 + 3192) & 0xFFFFFFFF, $l5);
$l7 = $l7 + ($l26 + $l25);
$t72 = F1177::run($l1, $l3, $l5);
F1371::run($l2, ($l12 + 3368) & 0xFFFFFFFF, $l7, ($l12 + 3192) & 0xFFFFFFFF, $l3, $l27 + ($l29 + $l28), $l7, $t72, ($l12 + 3336) & 0xFFFFFFFF, $l10);
namespace\__storeI328($l11, 0);
goto B189;
B190:
$l5 = (F135::run(($l12 + 4120) & 0xFFFFFFFF, $l6));
namespace\f854(($l12 + 4120) & 0xFFFFFFFF);
$l23 = 0;
if (((($l5 & 1) === 0))) { goto B258; }
F1199::run($l17, $l0, $l1, $l2, $l15, $l4, $l6, $l10);
$l23 = 1;
B258:
namespace\__storeI328($l12 + 3472, $l23);
F1200::run(($l12 + 3960) & 0xFFFFFFFF, $l0, $l1, $l4);
$t75 = namespace\__loadI64($l0 + 736);
if ((!(($l14 ^ \PHP_INT_MIN) < ($t75 ^ \PHP_INT_MIN)))) { goto B25; }
$t77 = namespace\__loadI64($l0 + 2648);
if ((!(($l3 ^ \PHP_INT_MIN) < ($t77 ^ \PHP_INT_MIN)))) { goto B24; }
$t79 = namespace\__loadI32($l0 + 728);
$t81 = namespace\__loadI32((((((namespace\__loadI32($l0 + 2640)) + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF));
F1189::run($l2, $l1, ($l12 + 4096) & 0xFFFFFFFF, ($t79 + ((($l15 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l15, $t81, $l10, 0, 0, ($l12 + 3960) & 0xFFFFFFFF, $l11);
if ((((namespace\__loadI64($l12 + 4112)) < 1))) { goto B276; }
namespace\f64(($l12 + 4096) & 0xFFFFFFFF);
B276:
if (((($l5 & 1) === 0))) { goto B189; }
namespace\__copy($__bloodpdfEngineM, ($l12 + 3720) & 0xFFFFFFFF, $l17, 240);
F1201::run($l2, $l17);
namespace\f64(($l12 + 3792) & 0xFFFFFFFF);
B189:
$t85 = namespace\__loadI64($l0 + 736);
if ((!(($l14 ^ \PHP_INT_MIN) < ($t85 ^ \PHP_INT_MIN)))) { goto B22; }
$t87 = namespace\__loadI32($l0 + 728);
F1367::run($l2, $l20, ($t87 + ((($l15 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l6, $l8, $l9);
B26:
$__bloodpdfEngineG0 = ($l12 + 7248) & 0xFFFFFFFF;
return;
B25:
namespace\f48(647560609, 222);
namespace\__trap();
B24:
namespace\f48(647560609, 230);
namespace\__trap();
B23:
namespace\f48(647560609, 286);
namespace\__trap();
B22:
namespace\f48(647560609, 330);
namespace\__trap();
}
}
