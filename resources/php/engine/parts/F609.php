<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F609 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0;
$l14 = 0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l2 = ($__bloodpdfEngineG0 - 1792) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = ($l0 + 2688) & 0xFFFFFFFF;
$t0 = namespace\__loadI32($l1);
$l4 = (namespace\__loadI64($l1 + 16));
$l5 = (int)(($l4 < -6917529027641081856));
$l6 = ($l5) ? $l1 : $t0;
$t2 = namespace\__loadI64($l1 + 8);
$l4 = ($l5) ? (((($l4 >> 56) & 255)) & 31) : $t2;
$l7 = (namespace\__loadI64($l0 + 2704));
$t4 = namespace\__loadI64($l0 + 2696);
$l5 = (int)(($l7 < -6917529027641081856));
if ((($l4 !== (($l5) ? (((($l7 >> 56) & 255)) & 31) : $t4)))) { goto B40; }
if ((($l4 === 0))) { goto B39; }
$t7 = namespace\__loadI32($l0 + 2688);
if ((((namespace\f21($l6, ($l5) ? $l3 : $t7, ($l4 & 0xFFFFFFFF))) === 0))) { goto B39; }
B40:
if (((namespace\__loadI328U($l0 + 3270)))) { goto B57; }
if (((namespace\__loadI328U($l0 + 3269)) & 1)) { goto B56; }
B57:
$l5 = (namespace\__loadI32($l0 + 3224));
F250::run(($l2 + 1224) & 0xFFFFFFFF, ($l0 + 2320) & 0xFFFFFFFF, ($l0 + 1616) & 0xFFFFFFFF, $l5, $l1, 1, 0);
F354::run($l2, ($l2 + 1224) & 0xFFFFFFFF);
$l8 = (namespace\__loadF64($l2 + 8));
$l9 = (namespace\__loadF64($l2));
$l10 = (F662::run((namespace\__loadF64($l2 + 1728))));
$l11 = (F662::run((namespace\__loadF64($l2 + 1712))));
$l6 = (namespace\__loadI328U($l0 + 1892));
$l12 = (namespace\__loadF64($l2 + 1688));
namespace\__copy($__bloodpdfEngineM, ($l2 + 88) & 0xFFFFFFFF, ($l2 + 1224) & 0xFFFFFFFF, 568);
F352::run(($l2 + 656) & 0xFFFFFFFF, $l6, ($l2 + 88) & 0xFFFFFFFF);
$l7 = (namespace\__loadI64($l0 + 2648));
$l13 = $l5;
if ((!(($l13 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B38; }
$l14 = (namespace\__loadI32($l0 + 2640));
$l6 = ($l14 + ((($l5 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l15 = (namespace\__loadF64($l6 + 816));
$l16 = (namespace\__loadF64($l6 + 808));
$t28 = namespace\__loadF64($l2 + 1072);
$t29 = namespace\__loadI328U($l2 + 1084);
$l17 = (F663::run($t28, $t29));
$l18 = (namespace\__loadF64($l2 + 1200));
$l19 = (namespace\__loadF64($l2 + 1160));
$t33 = namespace\__loadF64($l2 + 1024);
$t34 = namespace\__loadI328U($l2 + 1036);
$l20 = (F663::run($t33, $t34));
$l4 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l2 + 80, $l4);
namespace\__storeI64($l2 + 64, (namespace\__loadI64($l1)));
namespace\__storeI64($l2 + 72, (namespace\__loadI64($l1 + 8)));
$l21 = (namespace\__loadF64($l2 + 1136));
$l22 = (namespace\__loadF64($l2 + 1176));
if ((($l4 > 0))) { goto B121; }
if ((($l4 !== -5764607523034234880))) { goto B120; }
B121:
namespace\f73(($l2 + 64) & 0xFFFFFFFF);
B120:
$l17 = $l17 + $l19;
$l19 = $l20 + $l21;
$l23 = 0;
if ((((namespace\__loadI64($l0 + 2656)) !== 0))) { goto B132; }
namespace\__store24($l2 + 88, 0, $l7, $l14);
F601::run(($l2 + 88) & 0xFFFFFFFF, $l7, $l7, 70872843);
$l14 = (namespace\__loadI32($l2 + 88));
$l7 = (namespace\__loadI64($l2 + 96));
$l4 = (namespace\__loadI64($l2 + 104));
namespace\__store24($l0 + 2640, $l4, $l7, $l14);
$l23 = (int)(($l4 === 0));
B132:
$l17 = $l17 + $l18;
$l18 = $l19 + $l22;
$l24 = ($l14 + ((($l5 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l6 = ($l24 + 568) & 0xFFFFFFFF;
if ((((namespace\__loadI64((($l24 + 584) & 0xFFFFFFFF))) < 1))) { goto B157; }
namespace\f64($l6);
B157:
namespace\__storeI64($l6 + 16, (namespace\__loadI64($l2 + 80)));
namespace\__storeI64($l6 + 8, (namespace\__loadI64($l2 + 72)));
namespace\__storeI64($l6, (namespace\__loadI64($l2 + 64)));
namespace\__storeF64((($l24 + 816) & 0xFFFFFFFF), $l18);
namespace\__storeF64((($l24 + 808) & 0xFFFFFFFF), $l17);
if ((!(($l13 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B37; }
$l19 = (\ceil((($l9 * (1.3333333333333333)) + (-1.0E-6)))) * (0.75);
if ((($l23 === 0))) { goto B174; }
namespace\__store24($l2 + 88, 0, $l7, $l14);
F601::run(($l2 + 88) & 0xFFFFFFFF, $l7, $l7, 70872843);
$l14 = (namespace\__loadI32($l2 + 88));
$l4 = (namespace\__loadI64($l2 + 96));
namespace\__store24($l0 + 2640, (namespace\__loadI64($l2 + 104)), $l4, $l14);
B174:
namespace\__storeF64((((($l14 + ((($l5 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 824) & 0xFFFFFFFF), $l19);
$l4 = (namespace\__loadI64($l0 + 2648));
if ((!(($l13 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B36; }
$l19 = $l12 - $l11;
$l20 = (\ceil((($l8 * (1.3333333333333333)) + (-1.0E-6)))) * (0.75);
$l24 = (namespace\__loadI32($l0 + 2640));
$l14 = 0;
if ((((namespace\__loadI64($l0 + 2656)) !== 0))) { goto B202; }
namespace\__store24($l2 + 88, 0, $l4, $l24);
F601::run(($l2 + 88) & 0xFFFFFFFF, $l4, $l4, 70872843);
$l24 = (namespace\__loadI32($l2 + 88));
$l4 = (namespace\__loadI64($l2 + 96));
$l7 = (namespace\__loadI64($l2 + 104));
namespace\__store24($l0 + 2640, $l7, $l4, $l24);
$l14 = (int)(($l7 === 0));
B202:
$l6 = ($l24 + ((($l5 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeF64((($l6 + 880) & 0xFFFFFFFF), $l19);
namespace\__storeF64((($l6 + 872) & 0xFFFFFFFF), $l10);
namespace\__storeF64((($l6 + 848) & 0xFFFFFFFF), $l8);
namespace\__storeF64((($l6 + 840) & 0xFFFFFFFF), $l9);
namespace\__storeF64((($l6 + 832) & 0xFFFFFFFF), $l20);
if ((!(($l13 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B35; }
$t67 = namespace\__loadF64((($l6 + 864) & 0xFFFFFFFF));
$l8 = (\ceil((((namespace\__fdiv($l8, $t67)) * (1.3333333333333333)) + (-1.0E-6)))) * (0.75);
if ((($l14 === 0))) { goto B233; }
namespace\__store24($l2 + 88, 0, $l4, $l24);
F601::run(($l2 + 88) & 0xFFFFFFFF, $l4, $l4, 70872843);
$l24 = (namespace\__loadI32($l2 + 88));
$l4 = (namespace\__loadI64($l2 + 96));
namespace\__store24($l0 + 2640, (namespace\__loadI64($l2 + 104)), $l4, $l24);
B233:
$l6 = (($l5 * 920) & 0xFFFFFFFF);
namespace\__storeF64((((($l24 + $l6) & 0xFFFFFFFF) + 856) & 0xFFFFFFFF), $l8);
$l6 = ((namespace\__loadI32($l0 + 2640)) + $l6) & 0xFFFFFFFF;
F339::run($l6);
namespace\__copy($__bloodpdfEngineM, $l6, ($l2 + 656) & 0xFFFFFFFF, 568);
$l4 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l2 + 56, $l4);
namespace\__storeI64($l2 + 48, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l2 + 40, (namespace\__loadI64($l1)));
if ((($l4 > 0))) { goto B265; }
if ((($l4 !== -5764607523034234880))) { goto B264; }
B265:
namespace\f73(($l2 + 40) & 0xFFFFFFFF);
B264:
if ((((namespace\__loadI64($l0 + 2704)) < 1))) { goto B273; }
namespace\f64($l3);
B273:
$l8 = $l17 - $l16;
namespace\__storeI64($l3 + 16, (namespace\__loadI64($l2 + 56)));
namespace\__storeI64($l3 + 8, (namespace\__loadI64($l2 + 48)));
namespace\__storeI64($l3, (namespace\__loadI64($l2 + 40)));
namespace\__storeI32($l0 + 3228, 0);
if ((((namespace\__loadI328U((($l6 + 563) & 0xFFFFFFFF))) !== 1))) { goto B287; }
namespace\__storeI32($l0 + 3256, 0);
B287:
$l9 = $l18 - $l15;
if ((((\abs($l8)) > (0.01)))) { goto B294; }
if (((((int)(((\abs($l9)) > (0.01)))) === 0))) { goto B39; }
B294:
$l24 = ($l0 + 2616) & 0xFFFFFFFF;
$l14 = ($l0 + 1896) & 0xFFFFFFFF;
$l25 = (namespace\__loadI64((($l6 + 600) & 0xFFFFFFFF)));
$l3 = (($l5 * 920) & 0xFFFFFFFF);
$l1 = 0;
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l25 === $l4))) { goto B39; }
$l26 = (namespace\__loadI64($l0 + 2648));
if ((!(($l13 ^ \PHP_INT_MIN) < ($l26 ^ \PHP_INT_MIN)))) { goto B34; }
$l5 = (namespace\__loadI32($l0 + 2640));
$l7 = (namespace\__loadI64((((($l5 + $l3) & 0xFFFFFFFF) + 600) & 0xFFFFFFFF)));
if ((!(($l4 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B33; }
if ((((namespace\__loadI64($l0 + 2656)) !== 0))) { goto B321; }
namespace\__store24($l2 + 88, 0, $l26, $l5);
F601::run(($l2 + 88) & 0xFFFFFFFF, $l26, $l26, 70872843);
$l5 = (namespace\__loadI32($l2 + 88));
$l7 = (namespace\__loadI64($l2 + 96));
namespace\__store24($l0 + 2640, (namespace\__loadI64($l2 + 104)), $l7, $l5);
$l7 = (namespace\__loadI64((((($l5 + $l3) & 0xFFFFFFFF) + 600) & 0xFFFFFFFF)));
B321:
if ((!(($l4 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B32; }
$l6 = ($l5 + $l3) & 0xFFFFFFFF;
$l23 = ($l6 + 592) & 0xFFFFFFFF;
$l5 = (namespace\__loadI32($l23));
$l27 = ($l6 + 608) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l27)) !== 0))) { goto B348; }
namespace\__store24($l2 + 88, 0, $l7, $l5);
namespace\f519(($l2 + 88) & 0xFFFFFFFF, $l7, $l7, 70872843);
$l5 = (namespace\__loadI32($l2 + 88));
$l7 = (namespace\__loadI64($l2 + 96));
namespace\__storeI64($l27, (namespace\__loadI64($l2 + 104)));
namespace\__storeI64((($l6 + 600) & 0xFFFFFFFF), $l7);
namespace\__storeI32((($l6 + 596) & 0xFFFFFFFF), 0);
namespace\__storeI32($l23, $l5);
B348:
F598::run(($l5 + $l1) & 0xFFFFFFFF, $l8, $l9, $l14, $l24);
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
$l1 = ($l1 + 104) & 0xFFFFFFFF;
continue 1;
}
B56:
F589::run($l0, $l1);
if (((namespace\__loadI328U($l0 + 3271)))) { goto B39; }
$t109 = namespace\__loadI64($l0 + 2648);
$l5 = (namespace\__loadI32($l0 + 3224));
if ((!(($l5 ^ \PHP_INT_MIN) < ($t109 ^ \PHP_INT_MIN)))) { goto B31; }
$l5 = ((namespace\__loadI32($l0 + 2640)) + ((($l5 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI64($l2 + 16, (namespace\__loadI64((($l5 + 568) & 0xFFFFFFFF))));
namespace\__storeI64($l2 + 24, (namespace\__loadI64((($l5 + 576) & 0xFFFFFFFF))));
$l7 = (namespace\__loadI64((($l5 + 584) & 0xFFFFFFFF)));
namespace\__storeI64($l2 + 32, $l7);
if ((($l7 > 0))) { goto B393; }
if ((($l7 !== -5764607523034234880))) { goto B392; }
B393:
namespace\f73(($l2 + 16) & 0xFFFFFFFF);
$l7 = (namespace\__loadI64($l2 + 32));
B392:
$t119 = namespace\__loadI64($l2 + 24);
$l5 = (int)(($l7 < -6917529027641081856));
if ((((($l5) ? (((($l7 >> 56) & 255)) & 31) : $t119) !== $l4))) { goto B405; }
if ((($l4 === 0))) { goto B404; }
$t122 = namespace\__loadI32($l2 + 16);
if ((((namespace\f21(($l5) ? (($l2 + 16) & 0xFFFFFFFF) : $t122, $l6, ($l4 & 0xFFFFFFFF))) === 0))) { goto B404; }
B405:
if ((((namespace\__loadI64($l0 + 2704)) < 1))) { goto B417; }
namespace\f64($l3);
B417:
namespace\__storeI64($l3 + 16, (namespace\__loadI64($l2 + 32)));
namespace\__storeI64($l3 + 8, (namespace\__loadI64($l2 + 24)));
namespace\__storeI64($l3, (namespace\__loadI64($l2 + 16)));
F609::run($l0, $l1);
goto B403;
B404:
if ((($l7 < 1))) { goto B403; }
namespace\f64(($l2 + 16) & 0xFFFFFFFF);
B403:
namespace\__storeI328($l0 + 3272, 1);
B39:
$__bloodpdfEngineG0 = ($l2 + 1792) & 0xFFFFFFFF;
return;
B38:
namespace\f48(35436421, 54);
namespace\__trap();
B37:
namespace\f48(35436421, 116);
namespace\__trap();
B36:
namespace\f48(35436421, 124);
namespace\__trap();
B35:
namespace\f48(35436421, 160);
namespace\__trap();
B34:
namespace\f48(35436421, 227);
namespace\__trap();
B33:
namespace\f48(35436421, 227);
namespace\__trap();
B32:
namespace\f48(35436421, 220);
namespace\__trap();
B31:
namespace\f48(35436421, 246);
namespace\__trap();
}
}
