<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2127 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l9 = ($__bloodpdfEngineG0 - 1120) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
if (((($l4 & 6) !== 2))) { goto B30; }
$l10 = 0;
$t1 = namespace\__loadI64($l0 + 2432);
$l11 = (namespace\__loadI32($l2 + 640));
if ((!(($l11 ^ \PHP_INT_MIN) < ($t1 ^ \PHP_INT_MIN)))) { goto B34; }
$l10 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2424)) + (($l11 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B34:
$t6 = namespace\__loadI64($l0 + 736);
if ((!(($l10 ^ \PHP_INT_MIN) < ($t6 ^ \PHP_INT_MIN)))) { goto B29; }
$t8 = namespace\__loadF64($l2 + 464);
$t9 = namespace\__loadF64($l2 + 472);
$t10 = namespace\__loadI328U($l2 + 681);
$t11 = namespace\__loadF64($l2 + 576);
$l12 = (($t10) ? ($t8 + $t9) : (0.0)) + $t11;
$l13 = (namespace\__loadF64($l2 + 112));
$l14 = (namespace\__loadF64($l2 + 128));
$l6 = (namespace\__loadI328U((((((namespace\__loadI32($l0 + 728)) + ((($l10 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3104) & 0xFFFFFFFF)));
$t16 = namespace\__loadI32($l2 + 288);
$l15 = (namespace\__loadI64($l2 + 296));
if (((((F1174::run((($l15 === 0)) ? 1299392 : $t16, $l15)) & 1) === 0))) { goto B22; }
$l10 = 0;
$t20 = namespace\__loadI64($l0 + 2432);
if ((!(($l3 ^ \PHP_INT_MIN) < ($t20 ^ \PHP_INT_MIN)))) { goto B66; }
$l10 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2424)) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B66:
$t24 = namespace\__loadI64($l0 + 736);
if ((!(($l10 ^ \PHP_INT_MIN) < ($t24 ^ \PHP_INT_MIN)))) { goto B28; }
if (((F1206::run((namespace\__loadI328U((((((namespace\__loadI32($l0 + 728)) + ((($l10 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3035) & 0xFFFFFFFF))))) & 1)) { goto B22; }
F1541::run(($l9 + 776) & 0xFFFFFFFF, $l0);
namespace\__storeI64($l9 + 768, (namespace\__loadI64($l0 + 2928)));
namespace\__storeI64($l9 + 760, (namespace\__loadI64($l0 + 2904)));
namespace\__storeI64($l9 + 752, (namespace\__loadI64($l0 + 2880)));
namespace\__storeI64($l9 + 744, (namespace\__loadI64($l0 + 2856)));
namespace\__storeI64($l9 + 736, (namespace\__loadI64($l0 + 3008)));
namespace\__storeI64($l9 + 728, (namespace\__loadI64($l0 + 3000)));
namespace\__storeI64($l9 + 720, (namespace\__loadI64($l0 + 2992)));
$l16 = (namespace\__loadI64($l0 + 4112));
$l15 = 0;
$l10 = 0;
$l17 = 0;
$l18 = (namespace\__loadI64($l0 + 4472));
if ((($l18 === 0))) { goto B102; }
namespace\f78(($l9 + 24) & 0xFFFFFFFF, 0, 0, 0, 4, $l18, 0, 2890712165);
$l15 = (namespace\__loadI64($l0 + 4472));
$l10 = (namespace\__loadI32($l9 + 24));
$l17 = (namespace\__loadI64($l9 + 40));
B102:
$l19 = ($l2 + 288) & 0xFFFFFFFF;
$l5 = ($l0 + 4464) & 0xFFFFFFFF;
$l20 = ($l0 + 4104) & 0xFFFFFFFF;
$l21 = ($l0 + 2776) & 0xFFFFFFFF;
namespace\__store24($l9 + 696, $l17, 0, $l10);
$l10 = 208;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l15 === 0))) { goto B124; }
$l11 = (namespace\__loadI32((((namespace\__loadI32($l5)) + $l10) & 0xFFFFFFFF)));
namespace\__storeI32((namespace\f74(($l9 + 696) & 0xFFFFFFFF, 4, 2890712165)), $l11);
$l15 = (\is_int($v64 = $l15 + -1) ? $v64 : namespace\__add64($l15, -1));
$l10 = ($l10 + 224) & 0xFFFFFFFF;
continue 1;
}
B124:
namespace\__storeI64($l9 + 688, (namespace\__loadI64($l19 + 16)));
namespace\__storeI64($l9 + 680, (namespace\__loadI64($l19 + 8)));
namespace\__storeI64($l9 + 672, (namespace\__loadI64($l19)));
F2350::run(($l9 + 672) & 0xFFFFFFFF);
$l17 = (namespace\__loadI64($l2 + 328));
namespace\__storeI64($l9 + 664, $l17);
$l15 = (namespace\__loadI64($l2 + 320));
namespace\__storeI64($l9 + 656, $l15);
$l18 = (namespace\__loadI64($l2 + 312));
namespace\__storeI64($l9 + 648, $l18);
if ((($l17 === 0))) { goto B155; }
if ((($l15 !== 0))) { goto B158; }
namespace\__zero24($l9 + 648);
goto B155;
B158:
namespace\f2351($l9, (($l18 & 0xFFFFFFFF)), $l15, $l15, 40, 8, 1);
namespace\__storeI32($l9 + 652, 0);
namespace\__storeI64($l9 + 664, (namespace\__loadI64($l9 + 16)));
namespace\__storeI64($l9 + 656, (namespace\__loadI64($l9 + 8)));
namespace\__storeI6432($l9 + 648, (namespace\__loadI64($l9)));
B155:
namespace\__zero24($l9 + 624);
$t58 = namespace\__loadF64($l2 + 160);
$l22 = (namespace\__loadF64($l2 + 152));
$t60 = namespace\__loadI328U($l2 + 192);
F1195::run(($l9 + 592) & 0xFFFFFFFF, $l0, $l1, ($l9 + 672) & 0xFFFFFFFF, $l14, $l12, $t58, $l22, ($t60) ? $l22 : (-1.0), $l6, $l7, 0, 0, ($l9 + 648) & 0xFFFFFFFF, ($l9 + 624) & 0xFFFFFFFF);
$t61 = namespace\__loadI32($l9 + 624);
$t62 = namespace\__loadI64($l9 + 632);
$t63 = namespace\__loadI64($l9 + 640);
namespace\f154($t61, $t62, $t63);
if ((((namespace\__loadI64($l9 + 664)) === 0))) { goto B187; }
namespace\f85((namespace\__loadI6432U($l9 + 648)));
B187:
$l22 = (namespace\__loadF64($l9 + 616));
$t68 = namespace\__loadI32($l9 + 592);
$t69 = namespace\__loadI64($l9 + 600);
$t70 = namespace\__loadI64($l9 + 608);
F2352::run($t68, $t69, $t70);
F1015::run($l0, ($l9 + 776) & 0xFFFFFFFF);
$t71 = namespace\__loadI64($l9 + 800);
F171::run(($l0 + 4200) & 0xFFFFFFFF, $t71);
$t72 = namespace\__loadI64($l9 + 808);
F171::run(($l0 + 4224) & 0xFFFFFFFF, $t72);
$t73 = namespace\__loadI64($l9 + 816);
F518::run(($l0 + 4176) & 0xFFFFFFFF, $t73);
$t74 = namespace\__loadI64($l9 + 824);
F513::run($l5, $t74);
$l15 = (namespace\__loadI64($l9 + 832));
$t76 = namespace\__loadI32($l9 + 776);
$t77 = namespace\__loadI64($l9 + 784);
$t78 = namespace\__loadI64($l9 + 792);
F1542::run($t76, $t77, $t78);
F1141::run(($l0 + 4488) & 0xFFFFFFFF, $l15);
$l10 = 208;
$l17 = (namespace\__loadI64($l9 + 704));
$l1 = (namespace\__loadI32($l9 + 696));
$l2 = $l1;
$l15 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l17 === $l15))) { goto B226; }
$l18 = (namespace\__loadI64($l0 + 4472));
if (((($l15 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B225; }
namespace\f48(1445356082, 172);
namespace\__trap();
B226:
if ((((namespace\__loadI64($l9 + 712)) === 0))) { goto B236; }
namespace\f85($l1);
B236:
F504::run($l20, $l16);
F503::run($l21, ($l9 + 720) & 0xFFFFFFFF);
$l12 = $l12 + $l22;
goto B22;
B225:
$l11 = (namespace\__loadI32($l0 + 4464));
$l5 = (namespace\__loadI32($l2));
if ((((namespace\__loadI64($l0 + 4480)) !== 0))) { goto B251; }
namespace\__store24($l9 + 864, 0, $l18, $l11);
F131::run(($l9 + 864) & 0xFFFFFFFF, $l18, $l18, 2890712165);
$l11 = (namespace\__loadI32($l9 + 864));
$l18 = (namespace\__loadI64($l9 + 872));
namespace\__store24($l0 + 4464, (namespace\__loadI64($l9 + 880)), $l18, $l11);
B251:
namespace\__storeI32((($l11 + $l10) & 0xFFFFFFFF), $l5);
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : namespace\__add64($l15, 1));
$l2 = ($l2 + 4) & 0xFFFFFFFF;
$l10 = ($l10 + 224) & 0xFFFFFFFF;
continue 1;
}
B30:
$l10 = 0;
$t93 = namespace\__loadI64($l0 + 2432);
if ((!(($l3 ^ \PHP_INT_MIN) < ($t93 ^ \PHP_INT_MIN)))) { goto B278; }
$l10 = (namespace\__loadI32((((namespace\__loadI32($l0 + 2424)) + (($l3 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
B278:
$t97 = namespace\__loadI64($l0 + 736);
if ((!(($l10 ^ \PHP_INT_MIN) < ($t97 ^ \PHP_INT_MIN)))) { goto B27; }
$l11 = ((namespace\__loadI32($l0 + 728)) + ((($l10 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l15 = (namespace\__loadI64((($l11 + 2592) & 0xFFFFFFFF)));
$t101 = namespace\__loadI64((($l11 + 2584) & 0xFFFFFFFF));
if (((((($l15 < -6917529027641081856)) ? (((($l15 >> 56) & 255)) & 31) : $t101) === 0))) { goto B289; }
if (((namespace\__loadI328U($l0 + 4701)) & 1)) { goto B289; }
$l11 = (F1361::run($l0, $l1, $l3, $l10, $l8));
namespace\__storeI64($l9 + 232, 0);
namespace\__storeI64($l9 + 240, 0);
namespace\__storeI64($l9 + 88, 0);
namespace\__storeI64($l9 + 96, 0);
namespace\__storeI64($l9 + 104, 0);
namespace\__storeF64($l9 + 216, (namespace\__loadF64($l2 + 128)));
$t107 = namespace\__loadF64($l2 + 464);
$t108 = namespace\__loadF64($l2 + 472);
$t109 = namespace\__loadI328U($l2 + 681);
$t110 = namespace\__loadF64($l2 + 576);
namespace\__storeF64($l9 + 224, (($t109) ? ($t107 + $t108) : (0.0)) + $t110);
$t111 = namespace\__loadI32($l0 + 776);
F146::run(($l9 + 352) & 0xFFFFFFFF, 0, ($l9 + 216) & 0xFFFFFFFF, $t111, 0, 0, 0, ($l9 + 88) & 0xFFFFFFFF);
$l15 = (F148::run(($l9 + 352) & 0xFFFFFFFF, ($l0 + 4104) & 0xFFFFFFFF));
$l17 = (namespace\__loadI64($l0 + 4112));
if ((!(($l15 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B26; }
$l10 = (namespace\__loadI32($l0 + 4104));
if ((((namespace\__loadI64($l0 + 4120)) !== 0))) { goto B324; }
namespace\__store24($l9 + 864, 0, $l17, $l10);
namespace\f149(($l9 + 864) & 0xFFFFFFFF, $l17, $l17, 2890712165);
$l10 = (namespace\__loadI32($l9 + 864));
$l17 = (namespace\__loadI64($l9 + 872));
namespace\__store24($l0 + 4104, (namespace\__loadI64($l9 + 880)), $l17, $l10);
B324:
namespace\__storeI32((((($l10 + (namespace\__mul32((($l15 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF) + 684) & 0xFFFFFFFF), $l11);
namespace\f114(($l2 + 264) & 0xFFFFFFFF, ($l9 + 352) & 0xFFFFFFFF);
goto B21;
B289:
if ((((namespace\__loadI328U((($l11 + 3115) & 0xFFFFFFFF))) !== 1))) { goto B347; }
if (((namespace\__loadI328U($l0 + 4700)) & 1)) { goto B347; }
$l11 = 1;
$t125 = namespace\__loadI32($l2 + 288);
$l15 = (namespace\__loadI64($l2 + 296));
if (((((F1174::run((($l15 === 0)) ? 1299392 : $t125, $l15)) & 1) === 0))) { goto B355; }
$t129 = namespace\__loadF64($l2 + 160);
F1360::run($l0, $l1, ($l2 + 288) & 0xFFFFFFFF, $l3, $l10, $l7, $t129, $l8, ($l2 + 700) & 0xFFFFFFFF);
goto B20;
B355:
$l10 = (F1939::run($l0, $l1, $l3, $l10, $l7, $l8));
namespace\__storeI64($l9 + 200, 0);
namespace\__storeI64($l9 + 208, 0);
namespace\__storeI64($l9 + 64, 0);
namespace\__storeI64($l9 + 72, 0);
namespace\__storeI64($l9 + 80, 0);
namespace\__storeF64($l9 + 184, (namespace\__loadF64($l2 + 128)));
$t132 = namespace\__loadF64($l2 + 464);
$t133 = namespace\__loadF64($l2 + 472);
$t134 = namespace\__loadI328U($l2 + 681);
$t135 = namespace\__loadF64($l2 + 576);
namespace\__storeF64($l9 + 192, (($t134) ? ($t132 + $t133) : (0.0)) + $t135);
$t136 = namespace\__loadI32($l0 + 776);
F146::run(($l9 + 248) & 0xFFFFFFFF, 0, ($l9 + 184) & 0xFFFFFFFF, $t136, 0, 0, 0, ($l9 + 64) & 0xFFFFFFFF);
$l15 = (F148::run(($l9 + 248) & 0xFFFFFFFF, ($l0 + 4104) & 0xFFFFFFFF));
namespace\f75(($l9 + 48) & 0xFFFFFFFF, 0, 0, 0, 4, 2890712165);
$l17 = (namespace\__loadI64($l9 + 56));
$l11 = (namespace\__loadI32($l9 + 48));
namespace\__storeI32($l11, $l10);
$l18 = (namespace\__loadI64($l0 + 4112));
if ((!(($l15 ^ \PHP_INT_MIN) < ($l18 ^ \PHP_INT_MIN)))) { goto B25; }
$l10 = (namespace\__loadI32($l0 + 4104));
if ((((namespace\__loadI64($l0 + 4120)) !== 0))) { goto B396; }
namespace\__store24($l9 + 864, 0, $l18, $l10);
namespace\f149(($l9 + 864) & 0xFFFFFFFF, $l18, $l18, 2890712165);
$l10 = (namespace\__loadI32($l9 + 864));
$l18 = (namespace\__loadI64($l9 + 872));
namespace\__store24($l0 + 4104, (namespace\__loadI64($l9 + 880)), $l18, $l10);
B396:
$l0 = ($l10 + (namespace\__mul32((($l15 & 0xFFFFFFFF)), 696))) & 0xFFFFFFFF;
$l10 = ($l0 + 544) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l10)) === 0))) { goto B415; }
namespace\f85((namespace\__loadI6432U((($l0 + 528) & 0xFFFFFFFF))));
B415:
namespace\__storeI64($l10, $l17);
namespace\__storeI64((($l0 + 536) & 0xFFFFFFFF), 1);
namespace\__storeI32((($l0 + 532) & 0xFFFFFFFF), 0);
namespace\__storeI32((($l0 + 528) & 0xFFFFFFFF), $l11);
namespace\f114(($l2 + 264) & 0xFFFFFFFF, ($l9 + 248) & 0xFFFFFFFF);
goto B21;
B347:
if (($l5 & 255)) { goto B431; }
$l11 = 0;
goto B20;
B431:
$l10 = ($l2 + 288) & 0xFFFFFFFF;
$t152 = namespace\__loadI32($l2 + 288);
$l15 = (namespace\__loadI64($l2 + 296));
if (((((F1174::run((($l15 === 0)) ? 1299392 : $t152, $l15)) & 1) === 0))) { goto B438; }
$t156 = namespace\__loadI64($l0 + 736);
if ((!(($l7 ^ \PHP_INT_MIN) < ($t156 ^ \PHP_INT_MIN)))) { goto B24; }
$l0 = ((namespace\__loadI32($l0 + 728)) + ((($l7 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t159 = namespace\__loadI32($l0 + 1952);
$t160 = namespace\__loadI64((($l0 + 1960) & 0xFFFFFFFF));
$t161 = namespace\__loadI3216U($l0 + 3012);
$t162 = namespace\__loadI328U($l0 + 3049);
$l11 = (F1176::run($l1, $t159, $t160, $t161, $t162, 100.0));
$l2 = ($l9 + 880) & 0xFFFFFFFF;
namespace\__storeI64($l2 + 16, (namespace\__loadI64($l8 + 16)));
namespace\__storeI64($l2 + 8, (namespace\__loadI64($l8 + 8)));
namespace\__storeI64($l2, (namespace\__loadI64($l8)));
$l15 = (namespace\__loadI64($l9 + 896));
if ((($l15 > 0))) { goto B464; }
if ((($l15 !== -5764607523034234880))) { goto B463; }
B464:
namespace\f73($l2);
B463:
namespace\__storeI64($l9 + 916, 0);
namespace\__storeI32($l9 + 912, 1098060);
namespace\__storeI32($l9 + 904, 4294967295);
namespace\__storeI328($l9 + 877, $l6);
namespace\__storeI328($l9 + 876, $l5);
namespace\__storeI32($l9 + 872, $l3);
namespace\__storeI328($l9 + 864, 9);
namespace\__storeI64($l9 + 924, 0);
namespace\__storeI32($l9 + 932, 0);
F1209::run(($l9 + 112) & 0xFFFFFFFF, $l0);
F1194::run($l10, ($l9 + 864) & 0xFFFFFFFF, ($l9 + 112) & 0xFFFFFFFF, $l11, 0.0, 0.0, 0.0, 0.0, $l8);
goto B21;
B438:
F1175::run($l10);
$t170 = namespace\__loadI64($l0 + 736);
if ((!(($l7 ^ \PHP_INT_MIN) < ($t170 ^ \PHP_INT_MIN)))) { goto B23; }
$l10 = (namespace\__loadI328U((((((namespace\__loadI32($l0 + 728)) + ((($l7 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3104) & 0xFFFFFFFF)));
$l13 = (namespace\__loadF64($l2 + 128));
$l22 = (namespace\__loadF64($l2 + 576));
$l11 = (namespace\__loadI328U($l2 + 681));
$l23 = (namespace\__loadF64($l2 + 472));
$l24 = (namespace\__loadF64($l2 + 464));
$l4 = (namespace\__loadI328U($l2 + 192));
$l14 = (namespace\__loadF64($l2 + 160));
$l12 = (namespace\__loadF64($l2 + 152));
namespace\__fill($__bloodpdfEngineM, ($l9 + 968) & 0xFFFFFFFF, 0, 152);
F1299::run(($l9 + 968) & 0xFFFFFFFF, $l0, $l1, $l3, $l14, $l12, $l8);
namespace\__copy($__bloodpdfEngineM, ($l9 + 864) & 0xFFFFFFFF, ($l9 + 968) & 0xFFFFFFFF, 104);
namespace\__fill($__bloodpdfEngineM, ($l9 + 968) & 0xFFFFFFFF, 0, 104);
F964::run($l0, ($l9 + 864) & 0xFFFFFFFF, ($l9 + 1072) & 0xFFFFFFFF, $l5, $l6, $l13, $l14, ($l4) ? $l12 : (-1.0), $l10, $l22 + (($l11) ? ($l24 + $l23) : (0.0)), ($l2 + 312) & 0xFFFFFFFF, ($l2 + 264) & 0xFFFFFFFF);
goto B21;
B29:
namespace\f48(1445356082, 22);
namespace\__trap();
B28:
namespace\f48(1445356082, 55);
namespace\__trap();
B27:
namespace\f48(1445356082, 236);
namespace\__trap();
B26:
namespace\f48(1445356082, 290);
namespace\__trap();
B25:
namespace\f48(1445356082, 390);
namespace\__trap();
B24:
namespace\f48(1445356082, 416);
namespace\__trap();
B23:
namespace\f48(1445356082, 482);
namespace\__trap();
B22:
$l14 = ($l6) ? ($l14 + $l13) : $l14;
$l10 = ($l9 + 496) & 0xFFFFFFFF;
namespace\__storeI64($l10 + 16, (namespace\__loadI64($l8 + 16)));
namespace\__storeI64($l10, (namespace\__loadI64($l8)));
namespace\__storeI64($l10 + 8, (namespace\__loadI64($l8 + 8)));
namespace\__storeI328($l9 + 456, 0);
$l13 = ($l6) ? (1.0) : (0.0);
$l15 = (namespace\__loadI64($l9 + 512));
if ((($l15 > 0))) { goto B549; }
if ((($l15 !== -5764607523034234880))) { goto B548; }
B549:
namespace\f73($l10);
B548:
namespace\__storeI32($l9 + 576, $l3);
namespace\__storeI64($l9 + 524, 0);
namespace\__storeI32($l9 + 520, 1098060);
namespace\__storeI64($l9 + 532, 0);
namespace\__storeI32($l9 + 540, 0);
namespace\__storeI3216($l9 + 588, 256);
namespace\__storeF64($l9 + 552, $l12);
namespace\__storeF64($l9 + 544, $l14);
namespace\__storeI64($l9 + 580, 0);
namespace\__storeI64($l9 + 568, 0);
namespace\__storeF64($l9 + 560, $l13);
if (((($l4 & 255) !== 3))) { goto B570; }
F530::run(($l0 + 4224) & 0xFFFFFFFF, ($l9 + 456) & 0xFFFFFFFF);
goto B21;
B570:
F530::run(($l0 + 4200) & 0xFFFFFFFF, ($l9 + 456) & 0xFFFFFFFF);
B21:
$l11 = 1;
B20:
$__bloodpdfEngineG0 = ($l9 + 1120) & 0xFFFFFFFF;
return $l11;
}
}
