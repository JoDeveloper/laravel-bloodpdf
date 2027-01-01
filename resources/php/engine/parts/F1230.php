<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1230 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0.0;
$l16 = 0;
$l17 = 0.0;
$l18 = 0;
$l19 = 0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0;
$l23 = 0.0;
$l24 = 0;
$l25 = 0.0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0.0;
$l31 = 0.0;
$l32 = 0.0;
$l33 = 0.0;
$l34 = 0.0;
$l35 = 0;
$l36 = 0;
$l9 = ($__bloodpdfEngineG0 - 3680) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
$l10 = 0;
namespace\__fill($__bloodpdfEngineM, ($l9 + 808) & 0xFFFFFFFF, 0, 48);
namespace\__zero24($l9 + 200);
namespace\__storeI64($l9 + 192, 0);
$t0 = namespace\__loadI64($l1 + 2432);
$l11 = $l3;
if ((!(($l11 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B37; }
$l10 = (namespace\__loadI32((((namespace\__loadI32($l1 + 2424)) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B37:
$t4 = namespace\__loadI64($l1 + 736);
if ((!(($l10 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN)))) { goto B51; }
$l12 = ((namespace\__loadI32($l1 + 728)) + ((($l10 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
F143::run(($l9 + 3488) & 0xFFFFFFFF, $l12, $l4);
F144::run(($l9 + 3456) & 0xFFFFFFFF, $l12);
F551::run(($l9 + 3424) & 0xFFFFFFFF, $l12, $l4);
$l13 = 0;
$l14 = ($l1 + 2496) & 0xFFFFFFFF;
F1390::run(($l9 + 888) & 0xFFFFFFFF, $l14, $l3, 0);
$l15 = (namespace\__loadF64($l12 + 2928));
namespace\f552(($l9 + 176) & 0xFFFFFFFF, ($l12 + 1448) & 0xFFFFFFFF, $l4);
$l16 = (namespace\__loadI64($l9 + 184));
namespace\f552(($l9 + 160) & 0xFFFFFFFF, ($l12 + 1472) & 0xFFFFFFFF, $l5);
$l17 = (namespace\__loadF64($l9 + 3408));
$l18 = (int)(($l17 > (0.001)));
$l19 = (namespace\__loadI64($l9 + 160));
$l20 = 0.0;
$l21 = (namespace\__loadF64($l9 + 168));
$l22 = 0;
$l23 = 0.0;
if ((((namespace\__loadI64($l9 + 176)) !== 1))) { goto B79; }
$l22 = 1;
$t14 = namespace\__loadI328U((($l12 + 3037) & 0xFFFFFFFF));
$t15 = namespace\__loadF64($l9 + 3496);
$t16 = namespace\__loadF64($l9 + 3512);
$t17 = namespace\__loadF64($l9 + 3464);
$t18 = namespace\__loadF64($l9 + 3480);
$l23 = (F553::run($t14, \unpack('e', \pack('q', $l16))[1], $t15, $t16, $t17, $t18));
B79:
$l17 = ($l18) ? $l17 : (2.0);
$l18 = (int)(($l15 > (0.001)));
if ((($l19 !== 1))) { goto B94; }
$l13 = 1;
$t21 = namespace\__loadI328U((($l12 + 3037) & 0xFFFFFFFF));
$t22 = namespace\__loadF64($l9 + 3488);
$t23 = namespace\__loadF64($l9 + 3504);
$t24 = namespace\__loadF64($l9 + 3456);
$t25 = namespace\__loadF64($l9 + 3472);
$l20 = (F1191::run($t21, $l21, $t22, $t23, $t24, $t25));
B94:
$l17 = ($l18) ? $l15 : $l17;
$l24 = ($l19 & 0xFFFFFFFF);
$l18 = (namespace\__loadI328U($l9 + 3417));
if ((((namespace\__loadI328U($l9 + 3416)) !== 1))) { goto B110; }
$l15 = (namespace\__loadF64($l9 + 3392));
if ((($l15 > (0.0)))) { goto B49; }
B110:
if (((($l18 & 1) === 0))) { goto B50; }
$l15 = (namespace\__loadF64($l9 + 3400));
if (((((int)(($l15 > (0.0)))) === 0))) { goto B50; }
$l15 = ((namespace\__loadI328U($l9 + 3418))) ? ($l17 * $l15) : (225.0);
goto B48;
B51:
namespace\f48(1855824993, 6);
namespace\__trap();
B50:
$l15 = 225.0;
if ((((namespace\__loadI328U($l9 + 3418)) === 0))) { goto B49; }
if (((((int)(($l4 < (10000000.0)))) === 0))) { goto B49; }
if (((((int)(($l4 >= (0.0)))) === 0))) { goto B49; }
$l15 = 0.0;
$t40 = namespace\__loadF64($l9 + 3512);
$t41 = namespace\__loadF64($l9 + 3496);
$t42 = namespace\__loadF64($l9 + 3480);
$t43 = namespace\__loadF64($l9 + 3464);
$t44 = namespace\__loadF64($l9 + 3448);
$t45 = namespace\__loadF64($l9 + 3432);
$l25 = ((((($l4 - $t40) - $t41) - $t42) - $t43) - $t44) - $t45;
if (((((int)(($l25 >= (0.0)))) === 0))) { goto B49; }
$l15 = $l25;
if ((($l25 != (0.0)))) { goto B49; }
$l15 = 0.0;
if (((($l18 & 1) === 0))) { goto B47; }
goto B48;
B49:
if (((($l18 & 1) === 0))) { goto B47; }
B48:
$l25 = (namespace\__loadF64($l9 + 3400));
if (((((int)(($l25 > (0.0)))) === 0))) { goto B47; }
F1391::run(($l9 + 888) & 0xFFFFFFFF);
goto B46;
B47:
$l25 = ((namespace\__loadI328U($l9 + 3418))) ? (namespace\__fdiv($l15, $l17)) : (112.5);
F1391::run(($l9 + 888) & 0xFFFFFFFF);
B46:
$l18 = ($l9 + 368) & 0xFFFFFFFF;
$l26 = ($l9 + 336) & 0xFFFFFFFF;
F1962::run(($l9 + 144) & 0xFFFFFFFF, $l12, $l7, $l8, $l22, $l23, $l13, $l20, $l24, $l21, $l15, $l25, $l17, $l4, $l5, ($l9 + 3488) & 0xFFFFFFFF, ($l9 + 3456) & 0xFFFFFFFF);
$l15 = (namespace\__loadF64($l9 + 152));
$l20 = (namespace\__loadF64($l9 + 144));
$l5 = (F662::run($l20));
namespace\__storeI64($l9 + 864, 0);
namespace\__storeI64($l9 + 856, 0);
namespace\__storeF64($l9 + 880, (F662::run($l15)));
namespace\__storeF64($l9 + 872, $l5);
namespace\__fill($__bloodpdfEngineM, ($l9 + 3552) & 0xFFFFFFFF, 0, 128);
$t57 = namespace\__loadI32($l12 + 3028);
F1394::run(($l9 + 808) & 0xFFFFFFFF, $l14, $l3, ($l9 + 856) & 0xFFFFFFFF, $l2, $t57, $l1, ($l9 + 3552) & 0xFFFFFFFF, 0);
$l13 = ($l9 + 832) & 0xFFFFFFFF;
$l19 = 0;
if ((((namespace\__loadI64($l9 + 840)) === 0))) { goto B191; }
$l19 = (namespace\__loadI64($l13));
namespace\__storeI64($l13, 0);
$l16 = (namespace\__loadI64($l13 + 8));
namespace\__storeI64($l13 + 8, 0);
$l27 = (namespace\__loadI64($l13 + 16));
namespace\__storeI64($l13 + 16, 0);
namespace\__storeI64($l9 + 3568, $l27);
namespace\__storeI64($l9 + 3560, $l16);
namespace\__storeI64($l9 + 3552, $l19);
F1395::run(($l9 + 680) & 0xFFFFFFFF, $l1, ($l9 + 3552) & 0xFFFFFFFF);
$t63 = namespace\__loadI32($l12 + 3028);
F1394::run(($l9 + 3552) & 0xFFFFFFFF, $l14, $l3, ($l9 + 856) & 0xFFFFFFFF, $l2, $t63, $l1, ($l9 + 680) & 0xFFFFFFFF, 0);
$t64 = namespace\__loadI32($l9 + 808);
$t65 = namespace\__loadI64($l9 + 816);
$t66 = namespace\__loadI64($l9 + 824);
F1396::run($t64, $t65, $t66, 0, 0, 0);
namespace\__copy($__bloodpdfEngineM, ($l9 + 808) & 0xFFFFFFFF, ($l9 + 3552) & 0xFFFFFFFF, 48);
$l19 = (namespace\__loadI64($l9 + 840));
B191:
$t68 = namespace\__loadI32($l9 + 832);
$t69 = namespace\__loadI64($l9 + 848);
F1397::run($t68, $l19, $t69);
namespace\__zero24($l13);
$l22 = (namespace\__loadI32($l9 + 808));
$l24 = (namespace\__loadI32($l9 + 812));
namespace\__storeI64($l9 + 808, 0);
$l28 = (namespace\__loadI64($l9 + 816));
namespace\__storeI64($l9 + 816, 0);
$l29 = (namespace\__loadI64($l9 + 824));
namespace\__storeI64($l9 + 824, 0);
$l25 = (namespace\__loadF64($l9 + 3472));
$l5 = (namespace\__loadF64($l9 + 3456));
$l21 = (namespace\__loadF64($l9 + 3504));
$l17 = (namespace\__loadF64($l9 + 3488));
$l8 = (namespace\__loadF64($l9 + 3512));
$t79 = namespace\__loadF64($l9 + 3496);
$l30 = (namespace\__loadF64($l9 + 3480));
$t81 = namespace\__loadF64($l9 + 3464);
$l31 = ((($l20 + $l8) + $t79) + $l30) + $t81;
F1964::run($l12, $l4, $l31, $l7, ($l9 + 3424) & 0xFFFFFFFF);
namespace\__storeI64($l26, (namespace\__loadI64($l9 + 3488)));
namespace\__storeI64($l26 + 8, (namespace\__loadI64($l9 + 3496)));
namespace\__storeI64($l26 + 16, (namespace\__loadI64($l9 + 3504)));
namespace\__storeI64($l26 + 24, (namespace\__loadI64($l9 + 3512)));
namespace\__storeI64($l18, (namespace\__loadI64($l9 + 3456)));
namespace\__storeI64($l18 + 8, (namespace\__loadI64($l9 + 3464)));
namespace\__storeI64($l18 + 16, (namespace\__loadI64($l9 + 3472)));
namespace\__storeI64($l18 + 24, (namespace\__loadI64($l9 + 3480)));
namespace\__storeI64($l9 + 328, (namespace\__loadI64($l9 + 3448)));
namespace\__storeI64($l9 + 320, (namespace\__loadI64($l9 + 3440)));
namespace\__storeI64($l9 + 312, (namespace\__loadI64($l9 + 3432)));
namespace\__storeI64($l9 + 304, (namespace\__loadI64($l9 + 3424)));
$l7 = (F145::run(($l1 + 3024) & 0xFFFFFFFF, ($l9 + 304) & 0xFFFFFFFF));
namespace\__zero24($l9 + 656);
F1985::run(($l9 + 3552) & 0xFFFFFFFF, $l14, $l3);
$l4 = $l21 + ($l15 + $l17);
if ((((namespace\__loadI328U($l9 + 3552)) === 1))) { goto B283; }
$l32 = 0.0;
$l21 = 0.75;
$l23 = 0.75;
$l33 = 0.0;
goto B282;
B283:
$l33 = (namespace\__loadF64($l9 + 3568));
$l32 = (namespace\__loadF64($l9 + 3560));
$t99 = namespace\__loadF64($l9 + 3584);
$l23 = namespace\__fdiv($l15, $t99);
$t100 = namespace\__loadF64($l9 + 3576);
$l21 = namespace\__fdiv($l20, $t100);
B282:
$l4 = $l4 + $l5;
$l12 = 4294967295;
$l19 = (namespace\__loadI64($l1 + 2648));
if ((!(($l11 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B304; }
$l12 = (namespace\__loadI32((((((namespace\__loadI32($l1 + 2640)) + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF)));
B304:
$l25 = $l4 + $l25;
$l34 = $l5 + $l17;
$l8 = $l30 + $l8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l12 === 4294967295))) { goto B322; }
$l11 = $l12;
if ((!(($l11 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B321; }
$t107 = namespace\__loadI32($l1 + 2640);
$l13 = (($l12 * 28) & 0xFFFFFFFF);
if ((((namespace\__loadI328U((((($t107 + $l13) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF))) !== 1))) { goto B330; }
F872::run(($l9 + 120) & 0xFFFFFFFF, $l14, $l12);
$l19 = (namespace\__loadI64($l9 + 136));
namespace\__storeI64($l9 + 296, $l19);
namespace\__storeI64($l9 + 288, (namespace\__loadI64($l9 + 128)));
namespace\__storeI64($l9 + 280, (namespace\__loadI64($l9 + 120)));
$l18 = (F440::run(($l9 + 280) & 0xFFFFFFFF, 1249136));
if ((($l19 < 1))) { goto B346; }
namespace\f64(($l9 + 280) & 0xFFFFFFFF);
B346:
if (((($l18 & 1) === 0))) { goto B330; }
F2224::run(($l9 + 104) & 0xFFFFFFFF, $l14, $l12, 1244624);
$l15 = (namespace\__loadF64($l9 + 112));
$l16 = (namespace\__loadI64($l9 + 104));
F2224::run(($l9 + 88) & 0xFFFFFFFF, $l14, $l12, 1244696);
$l5 = (namespace\__loadF64($l9 + 96));
$l27 = (namespace\__loadI64($l9 + 88));
F2224::run(($l9 + 72) & 0xFFFFFFFF, $l14, $l12, 1247696);
$l4 = (namespace\__loadF64($l9 + 80));
$l19 = (namespace\__loadI64($l9 + 72));
F2224::run(($l9 + 56) & 0xFFFFFFFF, $l14, $l12, 1241016);
$l17 = $l21 * ((($l19 === 0)) ? (0.0) : $l4);
if (((((int)(($l17 > (0.0)))) === 0))) { goto B330; }
$t123 = namespace\__loadF64($l9 + 64);
$t124 = namespace\__loadI64($l9 + 56);
$l20 = $l23 * ((($t124 === 0)) ? (0.0) : $t123);
if (((((int)(($l20 > (0.0)))) === 0))) { goto B330; }
$l26 = (namespace\__loadI32($l1 + 4640));
if ((($l26 > 255))) { goto B330; }
$l18 = (namespace\__loadI32($l1 + 4644));
$l12 = ($l18 + 10) & 0xFFFFFFFF;
if ((($l12 < $l18))) { goto B320; }
if ((($l12 > 560))) { goto B330; }
$l4 = $l21 * (((($l16 === 0)) ? (0.0) : $l15) - $l32);
$l15 = $l23 * (((($l27 === 0)) ? (0.0) : $l5) - $l33);
namespace\__storeI32($l1 + 4644, $l12);
namespace\__storeI32($l1 + 4640, ($l26 + 1) & 0xFFFFFFFF);
$l12 = 4294967295;
$l19 = (namespace\__loadI64($l1 + 2648));
if ((!(($l11 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B393; }
$l12 = (namespace\__loadI32((((((namespace\__loadI32($l1 + 2640)) + $l13) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF)));
B393:
$l15 = $l15 + $l34;
$l5 = $l4 + $l8;
$l4 = 0.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l12 === 4294967295))) { goto B405; }
$l16 = $l12;
if ((!(($l16 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B319; }
$t137 = namespace\__loadI32($l1 + 2640);
$l18 = (($l12 * 28) & 0xFFFFFFFF);
if ((((namespace\__loadI328U((((($t137 + $l18) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF))) !== 1))) { goto B413; }
namespace\__zero24($l9 + 632);
F742::run($l1, $l2, $l12, $l17, $l20, $l6, 0, 0.0, ($l9 + 632) & 0xFFFFFFFF);
$l27 = (namespace\__loadI64($l9 + 648));
$l35 = (namespace\__loadI64($l9 + 640));
$l19 = $l35;
$l26 = (namespace\__loadI32($l9 + 632));
$l12 = $l26;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l19 === 0))) { goto B431; }
namespace\__copy($__bloodpdfEngineM, ($l9 + 528) & 0xFFFFFFFF, $l12, 104);
$t144 = namespace\__loadF64($l9 + 528);
$t145 = namespace\__loadF64($l9 + 536);
F113::run($l1, ($l9 + 528) & 0xFFFFFFFF, $l5 - $t144, ($l4 + $l15) - $t145);
$l19 = (\is_int($v64 = $l19 + -1) ? $v64 : namespace\__add64($l19, -1));
$l12 = ($l12 + 104) & 0xFFFFFFFF;
$t146 = namespace\__loadF64($l9 + 552);
$l4 = $l4 + $t146;
namespace\f114(($l9 + 656) & 0xFFFFFFFF, ($l9 + 528) & 0xFFFFFFFF);
continue 1;
}
B431:
$l19 = (namespace\__loadI64(0 + 1299160));
$l36 = $l19 & 4294967295;
namespace\__storeI64(0 + 1299160, ((($l36 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l36 + 1) ? $v64 : namespace\__add64($l36, 1)))) | ($l19 & -4294967296));
namespace\f154($l26, ($l26) ? ((($l27 === 0)) ? $l35 : 0) : $l35, $l27);
namespace\__storeI6432(0 + 1299160, $l19);
$l19 = (namespace\__loadI64($l1 + 2648));
B413:
$l12 = 4294967295;
if ((!(($l16 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { continue 1; }
$l12 = (namespace\__loadI32((((((namespace\__loadI32($l1 + 2640)) + $l18) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF)));
continue 1;
}
B405:
$l12 = (namespace\__loadI32($l1 + 4644));
$l18 = ($l12 + 4294967286) & 0xFFFFFFFF;
if ((($l18 > $l12))) { goto B318; }
namespace\__storeI32($l1 + 4644, $l18);
$l12 = (namespace\__loadI32($l1 + 4640));
$l18 = ($l12 + 4294967295) & 0xFFFFFFFF;
if ((($l18 > $l12))) { goto B317; }
namespace\__storeI32($l1 + 4640, $l18);
B330:
$l12 = 4294967295;
$l19 = (namespace\__loadI64($l1 + 2648));
if ((!(($l11 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { continue 1; }
$l12 = (namespace\__loadI32((((((namespace\__loadI32($l1 + 2640)) + $l13) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF)));
continue 1;
}
B322:
namespace\__storeI64($l9 + 256, 0);
namespace\__storeI64($l9 + 248, 0);
namespace\__storeF64($l9 + 272, $l25);
namespace\__storeF64($l9 + 264, $l31);
F146::run(($l9 + 424) & 0xFFFFFFFF, 13, ($l9 + 248) & 0xFFFFFFFF, $l10, $l7, 0, 0, ($l9 + 656) & 0xFFFFFFFF);
if ((($l28 === 0))) { goto B496; }
$l19 = (F148::run(($l9 + 424) & 0xFFFFFFFF, ($l1 + 4104) & 0xFFFFFFFF));
$l11 = (namespace\__loadI64($l1 + 4112));
if ((!(($l19 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B316; }
$l12 = (namespace\__loadI32($l1 + 4104));
if ((((namespace\__loadI64($l1 + 4120)) !== 0))) { goto B507; }
namespace\__store24($l9 + 3552, 0, $l11, $l12);
namespace\f149(($l9 + 3552) & 0xFFFFFFFF, $l11, $l11, 3711649987);
$l12 = (namespace\__loadI32($l9 + 3552));
$l11 = (namespace\__loadI64($l9 + 3560));
namespace\__store24($l1 + 4104, (namespace\__loadI64($l9 + 3568)), $l11, $l12);
B507:
$l12 = ($l12 + (namespace\__mul32((($l19 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
$l13 = ($l12 + 240) & 0xFFFFFFFF;
$t170 = namespace\__loadI32($l13);
$l18 = ($l12 + 248) & 0xFFFFFFFF;
$t171 = namespace\__loadI64($l18);
$l26 = ($l12 + 256) & 0xFFFFFFFF;
$t172 = namespace\__loadI64($l26);
F330::run($t170, $t171, $t172);
namespace\__storeI64($l26, $l29);
namespace\__storeI64($l18, $l28);
namespace\__storeI32((($l12 + 244) & 0xFFFFFFFF), $l24);
namespace\__storeI32($l13, $l22);
goto B495;
B496:
F330::run($l22, 0, $l29);
B495:
F871::run($l1, ($l9 + 424) & 0xFFFFFFFF, $l3, $l6);
if ((((namespace\__loadI32($l9 + 504)) === 0))) { goto B543; }
$l12 = 0;
namespace\__fill($__bloodpdfEngineM, ($l9 + 3552) & 0xFFFFFFFF, 0, 128);
namespace\__storeI328($l9 + 3551, 0);
F2225::run(($l9 + 32) & 0xFFFFFFFF, $l14, $l3, ($l9 + 3552) & 0xFFFFFFFF, ($l9 + 3551) & 0xFFFFFFFF);
$l19 = (namespace\__loadI64($l9 + 48));
namespace\__storeI64($l9 + 3536, $l19);
namespace\__storeI64($l9 + 3528, (namespace\__loadI64($l9 + 40)));
namespace\__storeI64($l9 + 3520, (namespace\__loadI64($l9 + 32)));
F297::run(($l9 + 3552) & 0xFFFFFFFF);
F2226::run(($l9 + 192) & 0xFFFFFFFF, $l14, $l3, 1, ($l9 + 3520) & 0xFFFFFFFF);
if ((($l19 < 1))) { goto B560; }
namespace\f64(($l9 + 3520) & 0xFFFFFFFF);
B560:
if (((namespace\__loadI328U($l9 + 192)))) { goto B566; }
$l19 = 0;
$l1 = 1098060;
$l11 = 0;
goto B565;
B566:
$l11 = (namespace\__loadI64($l9 + 216));
$l19 = (namespace\__loadI64($l9 + 208));
$l12 = (namespace\__loadI32($l9 + 204));
$l1 = (namespace\__loadI32($l9 + 200));
B565:
namespace\__storeI64($l9 + 408, $l19);
namespace\__storeI32($l9 + 404, $l12);
namespace\__storeI32($l9 + 400, $l1);
namespace\__storeI64($l9 + 416, $l11);
namespace\f65(($l9 + 8) & 0xFFFFFFFF, ($l9 + 400) & 0xFFFFFFFF);
$l19 = (namespace\__loadI64($l9 + 24));
namespace\__storeI64($l9 + 240, $l19);
$l16 = (namespace\__loadI64($l9 + 16));
namespace\__storeI64($l9 + 232, $l16);
namespace\__storeI64($l9 + 224, (namespace\__loadI64($l9 + 8)));
if ((($l11 < 1))) { goto B597; }
namespace\f64(($l9 + 400) & 0xFFFFFFFF);
B597:
$l11 = (($l19 < -6917529027641081856)) ? (((($l19 >> 56) & 255)) & 31) : $l16;
if ((($l19 < 1))) { goto B603; }
namespace\f64(($l9 + 224) & 0xFFFFFFFF);
B603:
if ((($l11 !== 0))) { goto B543; }
namespace\__storeI328($l9 + 527, (namespace\__loadI328U($l9 + 527)) | 2);
B543:
namespace\__copy($__bloodpdfEngineM, $l0, ($l9 + 424) & 0xFFFFFFFF, 104);
$__bloodpdfEngineG0 = ($l9 + 3680) & 0xFFFFFFFF;
return;
B321:
namespace\f48(1855824993, 313);
namespace\__trap();
B320:
namespace\f45(1855824993, 385);
namespace\__trap();
B319:
namespace\f48(1855824993, 422);
namespace\__trap();
B318:
namespace\f45(1855824993, 494);
namespace\__trap();
B317:
namespace\f45(1855824993, 501);
namespace\__trap();
B316:
namespace\f48(1855824993, 539);
namespace\__trap();
}
}
