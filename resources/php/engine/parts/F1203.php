<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1203 {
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
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l10 = ($__bloodpdfEngineG0 - 896) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l10;
$l11 = 0;
$l12 = (F135::run($l3, $l7));
if (((($l12 & 1) === 0))) { goto B21; }
F1195::run(((($l10 + 648) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF, $l0, $l1, $l2, $l4, $l5, $l7, $l8);
$l11 = 1;
B21:
$l13 = ((($l10 + 160) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
namespace\__storeI328($l10 + 648, $l11);
F1196::run(($l10 + 616) & 0xFFFFFFFF, $l0, $l1, $l5);
$t2 = namespace\__loadI32($l3 + 1952);
$t3 = namespace\__loadI64((($l3 + 1960) & 0xFFFFFFFF));
$t4 = namespace\__loadI3216U($l3 + 3012);
$t5 = namespace\__loadI328U($l3 + 3049);
$l14 = (F1172::run($l1, $t2, $t3, $t4, $t5, 100.0));
$l15 = (namespace\__loadF64($l3 + 2808));
$l16 = (F117::run($l1, $l14, $l15));
$l7 = (F118::run($l1, $l14, $l15));
$l17 = (F1173::run($l1, $l14, $l3));
namespace\__zero24($l10 + 592);
$l18 = -$l7;
$l19 = $l6;
$l20 = $l4;
$l21 = (namespace\__loadI64($l3 + 2152));
$l22 = (($l6 * 28) & 0xFFFFFFFF);
$l23 = (($l4 * 3128) & 0xFFFFFFFF);
$l24 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l24 === $l21))) { goto B68; }
$l25 = (\is_int($v64 = $l24 + 1) ? $v64 : namespace\__add64($l24, 1));
$l11 = ((namespace\__loadI32($l3 + 2144)) + (namespace\__mul32((($l24 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l11)) !== 15))) { goto B67; }
$l24 = (namespace\__loadI64($l10 + 600));
if ((($l24 === 0))) { goto B77; }
$l5 = (namespace\__loadI32($l10 + 592));
F1194::run(($l10 + 24) & 0xFFFFFFFF, $l0, $l3, $l5, $l24, $l6);
$l26 = (namespace\__loadI64($l10 + 40));
namespace\__storeI64($l10 + 584, $l26);
$l27 = (namespace\__loadI64($l10 + 32));
namespace\__storeI64($l10 + 576, $l27);
namespace\__storeI64($l10 + 568, (namespace\__loadI64($l10 + 24)));
if (((((($l26 < -6917529027641081856)) ? (((($l26 >> 56) & 255)) & 31) : $l27) === 0))) { goto B95; }
$t23 = namespace\__loadI64($l0 + 264);
if ((!(($l20 ^ \PHP_INT_MIN) < ($t23 ^ \PHP_INT_MIN)))) { goto B64; }
$t25 = namespace\__loadI64($l0 + 1624);
if ((!(($l19 ^ \PHP_INT_MIN) < ($t25 ^ \PHP_INT_MIN)))) { goto B63; }
$t27 = namespace\__loadI32($l0 + 256);
$t29 = namespace\__loadI32((((((namespace\__loadI32($l0 + 1616)) + $l22) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF));
F1185::run($l2, $l1, ($l10 + 568) & 0xFFFFFFFF, ($t27 + $l23) & 0xFFFFFFFF, $l4, $t29, $l8, 0, 0, ($l10 + 616) & 0xFFFFFFFF, $l9);
if ((((namespace\__loadI64($l10 + 584)) >= 1))) { goto B94; }
goto B93;
B95:
if ((($l26 < 1))) { goto B93; }
B94:
namespace\f64(($l10 + 568) & 0xFFFFFFFF);
B93:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l24 === 0))) { goto B118; }
$l24 = (\is_int($v64 = $l24 + -1) ? $v64 : namespace\__add64($l24, -1));
F2034::run($l5);
$l5 = ($l5 + 112) & 0xFFFFFFFF;
continue 1;
}
B118:
namespace\__storeI64($l10 + 600, 0);
B77:
$l5 = ($l11 + 8) & 0xFFFFFFFF;
$t34 = namespace\__loadF64($l3 + 2824);
$t35 = namespace\__loadI328U($l3 + 3102);
$t36 = namespace\__loadI328U($l3 + 3103);
$l7 = (F1183::run($l1, $l14, $l5, $l15, $t34, $t35, $t36));
namespace\__storeI64($l13 + 16, (namespace\__loadI64($l5 + 16)));
namespace\__storeI64($l13 + 8, (namespace\__loadI64($l5 + 8)));
namespace\__storeI64($l13, (namespace\__loadI64($l5)));
$l24 = (namespace\__loadI64($l10 + 184));
if ((($l24 > 0))) { goto B144; }
if ((($l24 !== -5764607523034234880))) { goto B143; }
B144:
namespace\f73($l13);
B143:
namespace\__storeI328($l10 + 160, 3);
F1205::run(($l10 + 232) & 0xFFFFFFFF, $l3);
F1362::run($l2, ($l10 + 160) & 0xFFFFFFFF, ($l10 + 232) & 0xFFFFFFFF, $l4, 4294967295, $l14, $l7, $l16, $l18, $l17, ($l10 + 616) & 0xFFFFFFFF, $l8, 0, 0.0, 0.0);
$l24 = (namespace\__loadI64($l2 + 8));
$l26 = (\is_int($v64 = $l24 + -1) ? $v64 : namespace\__add64($l24, -1));
if (((($l24 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN)))) { goto B62; }
$t46 = namespace\__loadI64($l0 + 1624);
if ((!(($l19 ^ \PHP_INT_MIN) < ($t46 ^ \PHP_INT_MIN)))) { goto B61; }
$l11 = (namespace\__loadI32((((((namespace\__loadI32($l0 + 1616)) + $l22) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF)));
$l5 = (namespace\__loadI32($l2));
if ((((namespace\__loadI64($l2 + 16)) !== 0))) { goto B170; }
namespace\__store24($l10 + 160, 0, $l24, $l5);
F1181::run(($l10 + 160) & 0xFFFFFFFF, $l24, $l24, 2208199793);
$l5 = (namespace\__loadI32($l10 + 160));
$l24 = (namespace\__loadI64($l10 + 168));
namespace\__store24($l2, (namespace\__loadI64($l10 + 176)), $l24, $l5);
B170:
namespace\__storeI32((((($l5 + (namespace\__mul32((($l26 & 0xFFFFFFFF)), 352))) & 0xFFFFFFFF) + 328) & 0xFFFFFFFF), $l11);
$l24 = $l25;
continue 1;
B68:
$l5 = (namespace\__loadI32($l10 + 592));
$l25 = (namespace\__loadI64($l10 + 600));
if ((($l25 === 0))) { goto B60; }
F1194::run($l10, $l0, $l3, $l5, $l25, $l6);
$l24 = (namespace\__loadI64($l10 + 16));
namespace\__storeI64($l10 + 560, $l24);
$l21 = (namespace\__loadI64($l10 + 8));
namespace\__storeI64($l10 + 552, $l21);
namespace\__storeI64($l10 + 544, (namespace\__loadI64($l10)));
$t62 = namespace\__loadI64($l10 + 608);
F873::run($l5, $l25, $t62);
if (((((($l24 < -6917529027641081856)) ? (((($l24 >> 56) & 255)) & 31) : $l21) === 0))) { goto B210; }
$t64 = namespace\__loadI64($l0 + 264);
if ((!(($l20 ^ \PHP_INT_MIN) < ($t64 ^ \PHP_INT_MIN)))) { goto B59; }
$t66 = namespace\__loadI64($l0 + 1624);
if ((!(($l19 ^ \PHP_INT_MIN) < ($t66 ^ \PHP_INT_MIN)))) { goto B58; }
$t68 = namespace\__loadI32($l0 + 256);
$t70 = namespace\__loadI32((((((namespace\__loadI32($l0 + 1616)) + ((($l6 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 20) & 0xFFFFFFFF));
F1185::run($l2, $l1, ($l10 + 544) & 0xFFFFFFFF, ($t68 + ((($l4 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF, $l4, $t70, $l8, 0, 0, ($l10 + 616) & 0xFFFFFFFF, $l9);
if ((($l24 < 1))) { goto B57; }
namespace\f64(($l10 + 544) & 0xFFFFFFFF);
goto B57;
B210:
if ((($l24 < 1))) { goto B57; }
namespace\f64(($l10 + 544) & 0xFFFFFFFF);
goto B57;
B67:
namespace\__copy($__bloodpdfEngineM, ($l10 + 48) & 0xFFFFFFFF, $l11, 112);
F875::run(($l10 + 48) & 0xFFFFFFFF);
$t73 = namespace\f74(($l10 + 592) & 0xFFFFFFFF, 112, 2208199793);
namespace\__copy($__bloodpdfEngineM, $t73, ($l10 + 48) & 0xFFFFFFFF, 112);
$l24 = $l25;
continue 1;
}
B64:
namespace\f48(1104099896, 84);
namespace\__trap();
B63:
namespace\f48(1104099896, 92);
namespace\__trap();
B62:
namespace\f45(1104099896, 146);
namespace\__trap();
B61:
namespace\f48(1104099896, 150);
namespace\__trap();
B60:
$t74 = namespace\__loadI64($l10 + 608);
F873::run($l5, 0, $t74);
goto B57;
B59:
namespace\f48(1104099896, 183);
namespace\__trap();
B58:
namespace\f48(1104099896, 191);
namespace\__trap();
B57:
if (((($l12 & 1) === 0))) { goto B263; }
$l5 = ($l10 + 656) & 0xFFFFFFFF;
namespace\__copy($__bloodpdfEngineM, ($l10 + 304) & 0xFFFFFFFF, $l5, 240);
F1197::run($l2, $l5);
namespace\f64(($l10 + 376) & 0xFFFFFFFF);
B263:
$__bloodpdfEngineG0 = ($l10 + 896) & 0xFFFFFFFF;
}
}
