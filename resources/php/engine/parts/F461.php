<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F461 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l39 = 0.0;
$l40 = 0.0;
$l41 = 0;
$l42 = 0;
$l43 = 0;
$l44 = 0;
$l45 = 0;
$l46 = 0;
$l47 = 0;
$l48 = 0;
$l49 = 0;
$l50 = 0;
$l51 = 0;
$l52 = 0;
$l53 = 0;
$l54 = 0;
$l55 = 0;
$l56 = 0;
$l57 = 0;
$l58 = 0;
$l59 = 0.0;
$l60 = 0.0;
$l61 = 0.0;
$l62 = 0.0;
$l7 = ($__bloodpdfEngineG0 - 75264) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
__fill($__bloodpdfEngineM, ($l7 + 56744) & 0xFFFFFFFF, 0, 648);
__fill($__bloodpdfEngineM, ($l7 + 47656) & 0xFFFFFFFF, 0, 4416);
__fill($__bloodpdfEngineM, ($l7 + 35136) & 0xFFFFFFFF, 0, 560);
__fill($__bloodpdfEngineM, ($l7 + 24992) & 0xFFFFFFFF, 0, 560);
do {
do {
$l8 = ($l0 + 11992) & 0xFFFFFFFF;
$t0 = F370::run($l8);
$t1 = (($t0 & 1) === 0);
if ($t1) { break 1; }
__storeI328($l0 + 11046, 1);
break 2;
} while (false);
do {
do {
do {
do {
do {
do {
$t2 = __loadI328U($l0 + 12905);
$t3 = $t2;
if ($t3) { break 1; }
__storeI64($l7 + 57392, 0);
$t4 = __loadI32($l0 + 10880);
$t5 = __loadI64($l0 + 10888);
$l9 = $t5;
$l10 = (($l9 === 0)) ? 437376 : $t4;
$l11 = 0;
$l3 = 0;
$l12 = 0;
$l13 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t6 = ($l9 === $l13);
if ($t6) { break 2; }
$l14 = ($l10 + $l3) & 0xFFFFFFFF;
$t7 = __loadI64($l14 + 16);
$l15 = $t7;
__storeI64($l7 + 24416, $l15);
$t8 = __loadI64($l14 + 8);
__storeI64($l7 + 24408, $t8);
$t9 = __loadI64($l14);
__storeI64($l7 + 24400, $t9);
do {
do {
$t10 = ($l15 > 0);
if ($t10) { break 1; }
$t11 = ($l15 !== -5764607523034234880);
if ($t11) { break 2; }
} while (false);
F179::run(($l7 + 24400) & 0xFFFFFFFF);
} while (false);
do {
$t12 = __ltu64($l13, $l12);
if ($t12) { break 1; }
F68::run(($l7 + 256) & 0xFFFFFFFF, $l11, $l13, $l12, 24, 551279577);
__storeI64($l7 + 57392, 0);
$t13 = __loadI32($l7 + 256);
$l11 = $t13;
__storeI32($l7 + 57392, $l11);
$t14 = __loadI64($l7 + 264);
$l12 = $t14;
} while (false);
$l14 = ($l11 + $l3) & 0xFFFFFFFF;
$t15 = __loadI64($l7 + 24416);
__storeI64($l14 + 16, $t15);
$t16 = __loadI64($l7 + 24408);
__storeI64($l14 + 8, $t16);
$t17 = __loadI64($l7 + 24400);
__storeI64($l14, $t17);
$l13 = __add64($l13, 1);
$l3 = ($l3 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI64($l7 + 57408, $l12);
__storeI64($l7 + 57400, $l9);
F464::run(($l7 + 56744) & 0xFFFFFFFF, ($l7 + 57392) & 0xFFFFFFFF, $l8, ($l0 + 11048) & 0xFFFFFFFF);
$l3 = ($l7 + 57208) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l7 + 56624) & 0xFFFFFFFF, $l3, 120);
$t18 = __loadI32($l7 + 57385);
__storeI32($l7 + 56616, $t18);
$t19 = __loadI32($l7 + 57388);
__storeI32($l7 + 56619, $t19);
$t20 = __loadI328U($l7 + 57384);
$l16 = $t20;
$t21 = __loadF64($l7 + 57376);
$l17 = $t21;
$t22 = __loadF64($l7 + 57368);
$l18 = $t22;
$t23 = __loadF64($l7 + 57360);
$l19 = $t23;
$t24 = __loadF64($l7 + 57352);
$l20 = $t24;
$t25 = __loadI64($l7 + 57344);
$l21 = $t25;
$t26 = __loadI64($l7 + 57336);
$l22 = $t26;
$t27 = __loadI32($l7 + 57332);
$l23 = $t27;
$t28 = __loadI32($l7 + 57328);
$l24 = $t28;
$l25 = 0;
__fill($__bloodpdfEngineM, $l3, 0, 184);
__copy($__bloodpdfEngineM, ($l7 + 56496) & 0xFFFFFFFF, ($l7 + 56624) & 0xFFFFFFFF, 120);
__fill($__bloodpdfEngineM, ($l7 + 56624) & 0xFFFFFFFF, 0, 120);
do {
$t29 = __loadI328U($l0 + 11704);
$t30 = ($t29 === 0);
if ($t30) { break 1; }
$t31 = __loadI64($l7 + 56552);
$t32 = __loadI328U($l7 + 57206);
$l25 = ((int)(($t31 === 0))) & ($t32 ^ 1);
} while (false);
$l26 = ($l0 + 10384) & 0xFFFFFFFF;
$l9 = 0;
$t33 = __loadI32($l7 + 56520);
$l2 = $t33;
$t34 = __loadI64($l7 + 56528);
$l27 = $t34;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t35 = ($l9 === $l27);
if ($t35) { break 2; }
do {
do {
$l28 = ($l2 + (__mul32((($l9 & 0xFFFFFFFF)), 920))) & 0xFFFFFFFF;
$t36 = __loadI328U($l28 + 911);
$t37 = $t36;
if ($t37) { break 1; }
$t38 = __loadI328U($l28);
$t39 = $t38;
if ($t39) { break 1; }
$t40 = __loadI328U($l28 + 910);
$t41 = ($t40 !== 1);
if ($t41) { break 2; }
} while (false);
F394::run(($l7 + 56496) & 0xFFFFFFFF);
F69::run($l24, $l22, $l21);
F474::run(($l7 + 56744) & 0xFFFFFFFF);
__storeI328($l0 + 11046, 1);
break 10;
} while (false);
$l9 = __add64($l9, 1);
$t42 = __loadI64($l28 + 648);
$l12 = $t42;
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t43 = ($l13 === $l12);
if ($t43) { continue 2; }
$l29 = __add64($l13, 1);
$t44 = __loadI32($l28 + 640);
$l11 = ($t44 + (__mul32((($l13 & 0xFFFFFFFF)), 608))) & 0xFFFFFFFF;
$t45 = __loadI64($l11 + 232);
$l13 = __add64($t45, 1);
$l3 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l13 = __add64($l13, -1);
$t46 = ($l13 === 0);
if ($t46) { break 2; }
$t47 = __loadI32($l11 + 224);
$l14 = ($t47 + $l3) & 0xFFFFFFFF;
$l3 = ($l3 + 112) & 0xFFFFFFFF;
$t48 = __loadI328U($l14);
$t49 = ($t48 !== 11);
if ($t49) { continue 1; }
break;
}
F394::run(($l7 + 56496) & 0xFFFFFFFF);
F69::run($l24, $l22, $l21);
F474::run(($l7 + 56744) & 0xFFFFFFFF);
__storeI328($l0 + 11046, 1);
break 11;
} while (false);
$t50 = __loadI64($l11 + 304);
$l13 = __add64($t50, 1);
$l3 = 456;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l10 = ($l3 + 472) & 0xFFFFFFFF;
do {
$l13 = __add64($l13, -1);
$t51 = (((int)(($l13 === 0))) === 0);
if ($t51) { break 1; }
$l13 = $l29;
continue 3;
} while (false);
$t52 = __loadI32($l11 + 296);
$l14 = ($t52 + $l3) & 0xFFFFFFFF;
$l3 = $l10;
$t53 = __loadI64($l14);
$l15 = $t53;
$t54 = __loadI64((($l14 + 4294967288) & 0xFFFFFFFF));
$t55 = (((($l15 < -6917529027641081856)) ? ((__shru64($l15, 56)) & 31) : $t54) === 0);
if ($t55) { continue 1; }
break;
}
break;
}
break;
}
F394::run(($l7 + 56496) & 0xFFFFFFFF);
F69::run($l24, $l22, $l21);
F474::run(($l7 + 56744) & 0xFFFFFFFF);
__storeI328($l0 + 11046, 1);
break 8;
} while (false);
do {
$t56 = (($l16 & 1) === 0);
if ($t56) { break 1; }
F394::run(($l7 + 56496) & 0xFFFFFFFF);
F69::run($l24, $l22, $l21);
F474::run(($l7 + 56744) & 0xFFFFFFFF);
__storeI328($l0 + 11046, 1);
break 8;
} while (false);
F120::run(($l7 + 240) & 0xFFFFFFFF, ($l0 + 10656) & 0xFFFFFFFF);
$t57 = __loadI32($l7 + 240);
$t58 = __loadI64($l7 + 248);
F598::run(($l7 + 216) & 0xFFFFFFFF, $t57, $t58);
__storeI64($l7 + 56464, 0);
__storeI64($l7 + 56472, 0);
__storeI64($l7 + 56480, 0);
$t59 = __loadI64($l7 + 232);
__storeI64($l7 + 56432, $t59);
$t60 = __loadI64($l7 + 224);
__storeI64($l7 + 56424, $t60);
$t61 = __loadI64($l7 + 216);
__storeI64($l7 + 56416, $t61);
$t62 = __loadI64($l0 + 10688);
__storeI64($l7 + 56368, $t62);
$t63 = __loadI64($l0 + 10696);
__storeI64($l7 + 56376, $t63);
$t64 = __loadI64($l0 + 10704);
__storeI64($l7 + 56384, $t64);
F599::run(((($l7 + 56224) & 0xFFFFFFFF) + 144) & 0xFFFFFFFF);
$t65 = __loadI64($l0 + 10776);
__storeI64($l7 + 56408, $t65);
$t66 = __loadI64($l0 + 10768);
__storeI64($l7 + 56400, $t66);
$t67 = __loadI64($l0 + 10760);
__storeI64($l7 + 56392, $t67);
F600::run(($l7 + 56392) & 0xFFFFFFFF);
$t68 = __loadI64($l0 + 10800);
__storeI64($l7 + 56456, $t68);
$t69 = __loadI64($l0 + 10792);
__storeI64($l7 + 56448, $t69);
$t70 = __loadI64($l0 + 10784);
__storeI64($l7 + 56440, $t70);
F601::run(($l7 + 56440) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l7 + 56224) & 0xFFFFFFFF, $l26, 144);
F595::run(($l7 + 56224) & 0xFFFFFFFF);
__storeI32($l7 + 56488, 0);
$t71 = __loadI328U($l0 + 12904);
$l16 = ($l0 + 12816) & 0xFFFFFFFF;
F465::run($l8, ($l7 + 56496) & 0xFFFFFFFF, $l5, $t71, $l16);
$t72 = __loadI328U($l0 + 12265);
F466::run($l5, (int)(($t72 !== 0)));
$t73 = __loadI328U($l0 + 12265);
$l3 = $t73;
__storeI328($l5 + 96, (int)(($l3 !== 0)));
F467::run($l5, 236 >> ($l3 & 31));
F475::run(($l7 + 63256) & 0xFFFFFFFF, ($l7 + 56224) & 0xFFFFFFFF, $l8);
$l10 = ($l0 + 12464) & 0xFFFFFFFF;
F517::run($l10);
__copy($__bloodpdfEngineM, $l10, ($l7 + 63256) & 0xFFFFFFFF, 144);
__storeF64($l0 + 12888, $l17);
__copy($__bloodpdfEngineM, ($l7 + 63256) & 0xFFFFFFFF, ($l7 + 56744) & 0xFFFFFFFF, 464);
__fill($__bloodpdfEngineM, ($l7 + 56744) & 0xFFFFFFFF, 0, 464);
F468::run(($l7 + 53432) & 0xFFFFFFFF, ($l7 + 56496) & 0xFFFFFFFF, $l20, $l19, ($l7 + 63256) & 0xFFFFFFFF);
F469::run(($l7 + 53432) & 0xFFFFFFFF, ($l7 + 56224) & 0xFFFFFFFF);
$t74 = __loadI32($l7 + 56496);
$t75 = __loadI64($l7 + 56504);
$t76 = __loadI64($l7 + 56512);
F471::run($t74, $t75, $t76);
__storeI64($l7 + 56512, 0);
__storeI64($l7 + 56504, 0);
__storeI64($l7 + 56496, 0);
F406::run(($l7 + 63256) & 0xFFFFFFFF);
$l3 = ($l7 + 54224) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l7 + 23192) & 0xFFFFFFFF, $l3, 312);
__copy($__bloodpdfEngineM, $l3, ($l7 + 63256) & 0xFFFFFFFF, 312);
$t77 = __loadI64($l7 + 55688);
$l13 = $t77;
__storeI64($l7 + 55688, 0);
__storeI64($l7 + 23168, $l13);
$t78 = __loadI64($l7 + 55696);
$l13 = $t78;
__storeI64($l7 + 55696, 0);
__storeI64($l7 + 23176, $l13);
$t79 = __loadI64($l7 + 55704);
$l13 = $t79;
__storeI64($l7 + 55704, 0);
__storeI64($l7 + 23184, $l13);
$l28 = ($l7 + 54664) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ((($l7 + 23192) & 0xFFFFFFFF) + 312) & 0xFFFFFFFF, $l28, 128);
__fill($__bloodpdfEngineM, $l28, 0, 128);
$l2 = ($l7 + 54792) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l7 + 23632) & 0xFFFFFFFF, $l2, 128);
__fill($__bloodpdfEngineM, $l2, 0, 128);
__fill($__bloodpdfEngineM, ($l7 + 23760) & 0xFFFFFFFF, 0, 640);
__copy($__bloodpdfEngineM, ($l7 + 52072) & 0xFFFFFFFF, ($l7 + 23192) & 0xFFFFFFFF, 1208);
__storeI328($l7 + 53280, 0);
__copy($__bloodpdfEngineM, ($l7 + 53281) & 0xFFFFFFFF, ($l7 + 23041) & 0xFFFFFFFF, 151);
do {
do {
$t80 = __loadI32($l7 + 52328);
$l3 = $t80;
$t81 = __loadI64($l7 + 52336);
$l13 = $t81;
$t82 = F479::run($l3, $l13);
$t83 = $t82 & 1;
if ($t83) { break 1; }
$l30 = ($l7 + 55688) & 0xFFFFFFFF;
$l13 = __add64($l13, 1);
$l3 = ($l3 + 2928) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l13 = __add64($l13, -1);
$t84 = ($l13 === 0);
if ($t84) { break 3; }
$t85 = __loadI328U($l3);
$t86 = $t85;
if ($t86) { break 2; }
$l14 = ($l3 + 4294966856) & 0xFFFFFFFF;
$l11 = ($l3 + 4294966848) & 0xFFFFFFFF;
$l3 = ($l3 + 2936) & 0xFFFFFFFF;
$t87 = __loadI64($l14);
$l15 = $t87;
$t88 = __loadI64($l11);
$t89 = (((($l15 < -6917529027641081856)) ? ((__shru64($l15, 56)) & 31) : $t88) === 0);
if ($t89) { continue 1; }
break;
}
} while (false);
F498::run(($l7 + 52072) & 0xFFFFFFFF);
F541::run(($l7 + 53432) & 0xFFFFFFFF);
F450::run(($l7 + 56224) & 0xFFFFFFFF);
F394::run(($l7 + 56496) & 0xFFFFFFFF);
F69::run($l24, $l22, $l21);
__storeI328($l0 + 11046, 1);
F602::run($l5);
break 8;
} while (false);
do {
$t90 = __loadI328U($l0 + 12264);
$t91 = ($t90 !== 1);
if ($t91) { break 1; }
F476::run(($l7 + 63256) & 0xFFFFFFFF);
$l3 = ($l0 + 12712) & 0xFFFFFFFF;
F477::run($l3);
__copy($__bloodpdfEngineM, $l3, ($l7 + 63256) & 0xFFFFFFFF, 48);
$t92 = __loadI32($l7 + 53408);
$t93 = __loadI64($l7 + 53416);
$l13 = $t93;
F478::run($l3, ($l7 + 56224) & 0xFFFFFFFF, 0, ($l7 + 52072) & 0xFFFFFFFF, (($l13 === 0)) ? 437376 : $t92, $l13);
} while (false);
__copy($__bloodpdfEngineM, ($l7 + 63256) & 0xFFFFFFFF, ($l7 + 56224) & 0xFFFFFFFF, 272);
__fill($__bloodpdfEngineM, ($l7 + 70048) & 0xFFFFFFFF, 0, 128);
F603::run(($l7 + 58040) & 0xFFFFFFFF, ($l7 + 56496) & 0xFFFFFFFF, $l8);
__storeI64($l7 + 18292, 0);
__storeI32($l7 + 18288, 309776);
__storeI64($l7 + 18300, 0);
__storeI32($l7 + 18308, 0);
F604::run(($l7 + 200) & 0xFFFFFFFF, ($l7 + 56496) & 0xFFFFFFFF, $l8, 0, ($l7 + 18288) & 0xFFFFFFFF);
__storeI328($l7 + 57528, 1);
$t94 = __loadF64($l7 + 208);
__storeF64($l7 + 57544, $t94);
$t95 = __loadF64($l7 + 200);
__storeF64($l7 + 57536, $t95);
$t96 = __loadF64($l0 + 12256);
F605::run(($l7 + 47656) & 0xFFFFFFFF, ($l7 + 63256) & 0xFFFFFFFF, ($l7 + 52072) & 0xFFFFFFFF, $l5, $l6, $l18, $l17, $l20, $l19, ($l7 + 57528) & 0xFFFFFFFF, ($l7 + 58040) & 0xFFFFFFFF, 1, $t96, 0, 0.0, ($l7 + 70048) & 0xFFFFFFFF);
$l3 = ($l7 + 50456) & 0xFFFFFFFF;
do {
$t97 = __loadI328U($l7 + 50456);
$t98 = ($t97 !== 1);
if ($t98) { break 1; }
F372::run($l3);
} while (false);
__fill($__bloodpdfEngineM, $l3, 0, 632);
$t99 = __loadI32($l7 + 52024);
$t100 = __loadI64($l7 + 52032);
$t101 = __loadI64($l7 + 52040);
F375::run($t99, $t100, $t101);
__storeI64($l7 + 52040, 0);
__storeI64($l7 + 52032, 0);
__storeI64($l7 + 52024, 0);
$t102 = __loadI32($l7 + 52048);
$t103 = __loadI64($l7 + 52056);
$t104 = __loadI64($l7 + 52064);
F373::run($t102, $t103, $t104);
__storeI64($l7 + 52064, 0);
__storeI64($l7 + 52056, 0);
__storeI64($l7 + 52048, 0);
$l3 = ($l7 + 49544) & 0xFFFFFFFF;
do {
$t105 = __loadI328U($l7 + 49544);
$t106 = ($t105 !== 1);
if ($t106) { break 1; }
F421::run($l3);
} while (false);
__fill($__bloodpdfEngineM, $l3, 0, 912);
$t107 = __loadI32($l7 + 52000);
$l11 = $t107;
__storeI64($l7 + 52000, 0);
$t108 = __loadI64($l7 + 52008);
$l27 = $t108;
__storeI64($l7 + 52008, 0);
$t109 = __loadI64($l7 + 52016);
$l9 = $t109;
__storeI64($l7 + 52016, 0);
$l13 = $l27;
$l3 = $l11;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t110 = ($l13 === 0);
if ($t110) { break 2; }
$t111 = __loadI64($l3 + 16);
__storeI64($l7 + 47648, $t111);
$t112 = __loadI64($l3 + 8);
__storeI64($l7 + 47640, $t112);
$t113 = __loadI64($l3);
__storeI64($l7 + 47632, $t113);
do {
$t114 = ($l9 !== 0);
if ($t114) { break 1; }
do {
$t115 = __loadI64($l7 + 47648);
$l15 = $t115;
$t116 = ($l15 > 0);
if ($t116) { break 1; }
$t117 = ($l15 !== -5764607523034234880);
if ($t117) { break 2; }
} while (false);
F179::run(($l7 + 47632) & 0xFFFFFFFF);
} while (false);
$t118 = __loadI32($l0 + 12816);
$l14 = $t118;
do {
$t119 = __loadI64($l0 + 12824);
$l15 = $t119;
$t120 = __loadI64($l0 + 12832);
$l12 = $t120;
$t121 = __ltu64($l15, $l12);
if ($t121) { break 1; }
F68::run(($l7 + 184) & 0xFFFFFFFF, $l14, $l15, $l12, 24, 551279577);
$t122 = __loadI32($l7 + 184);
$l14 = $t122;
$t123 = __loadI64($l7 + 192);
$l12 = $t123;
__storeI64($l0 + 12816, 0);
__storeI64($l0 + 12832, $l12);
__storeI32($l0 + 12816, $l14);
} while (false);
$l14 = ($l14 + (__mul32((($l15 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t124 = __loadI64($l7 + 47648);
__storeI64($l14 + 16, $t124);
$t125 = __loadI64($l7 + 47640);
__storeI64($l14 + 8, $t125);
$t126 = __loadI64($l7 + 47632);
__storeI64($l14, $t126);
__storeI64($l0 + 12824, __add64($l15, 1));
$l13 = __add64($l13, -1);
$l3 = ($l3 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t127 = __loadI64(0 + 437080);
$l13 = $t127;
$l15 = $l13 & 4294967295;
__storeI64(0 + 437080, ((($l15 === 4294967295)) ? 4294967295 : (__add64($l15, 1))) | ($l13 & -4294967296));
F69::run($l11, ($l11) ? ((($l9 === 0)) ? $l27 : 0) : $l27, $l9);
__storeI6432(0 + 437080, $l13);
do {
do {
$t128 = ($l25 === 0);
if ($t128) { break 1; }
__copy($__bloodpdfEngineM, ($l7 + 22920) & 0xFFFFFFFF, ($l7 + 56496) & 0xFFFFFFFF, 120);
F472::run(($l7 + 22920) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l7 + 56624) & 0xFFFFFFFF, ($l7 + 22920) & 0xFFFFFFFF, 120);
__copy($__bloodpdfEngineM, ($l7 + 22800) & 0xFFFFFFFF, ($l7 + 22920) & 0xFFFFFFFF, 120);
do {
$t129 = __loadI328U($l0 + 12272);
$t130 = ($t129 !== 1);
if ($t130) { break 1; }
F606::run(($l0 + 12272) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 12272, 1);
__copy($__bloodpdfEngineM, ($l0 + 12273) & 0xFFFFFFFF, ($l7 + 22793) & 0xFFFFFFFF, 127);
__storeI328($l0 + 12456, 0);
__storeF64($l0 + 12448, $l17);
__storeF64($l0 + 12440, $l18);
__storeF64($l0 + 12432, $l19);
__storeF64($l0 + 12424, $l20);
__storeI64($l0 + 12416, $l21);
__storeI64($l0 + 12408, $l22);
__storeI32($l0 + 12404, $l23);
__storeI32($l0 + 12400, $l24);
$t131 = __loadI32($l7 + 56616);
__storeI32($l0 + 12457, $t131);
$t132 = __loadI32($l7 + 56619);
__storeI32($l0 + 12460, $t132);
break 2;
} while (false);
F69::run($l24, $l22, $l21);
} while (false);
$l3 = ($l7 + 51976) & 0xFFFFFFFF;
F491::run(($l7 + 56496) & 0xFFFFFFFF, $l3, $l6, $l16);
F484::run(($l7 + 24424) & 0xFFFFFFFF, ($l7 + 56496) & 0xFFFFFFFF, $l8);
F485::run(($l7 + 63256) & 0xFFFFFFFF, $l8, $l10, ($l7 + 24424) & 0xFFFFFFFF, $l5, $l6, $l16);
F486::run(($l7 + 24424) & 0xFFFFFFFF);
$l14 = ($l0 + 8448) & 0xFFFFFFFF;
F487::run($l14);
__copy($__bloodpdfEngineM, $l14, ($l7 + 63256) & 0xFFFFFFFF, 1936);
$t133 = __loadI328U($l7 + 47656);
$l11 = $t133;
__copy($__bloodpdfEngineM, ($l7 + 21034) & 0xFFFFFFFF, (($l7 + 47656) & 0xFFFFFFFF) | 1, 1759);
$t134 = __loadI64($l7 + 49456);
$l12 = $t134;
$t135 = __loadI64($l7 + 49448);
$l13 = $t135;
$t136 = __loadI32($l7 + 49444);
$l25 = $t136;
$t137 = __loadI32($l7 + 49440);
$l14 = $t137;
$t138 = __loadI64($l7 + 49432);
$l27 = $t138;
$t139 = __loadI64($l7 + 49424);
$l9 = $t139;
$t140 = __loadI32($l7 + 49420);
$l23 = $t140;
$t141 = __loadI32($l7 + 49416);
$l10 = $t141;
__copy($__bloodpdfEngineM, ($l7 + 47552) & 0xFFFFFFFF, ($l7 + 49464) & 0xFFFFFFFF, 80);
__fill($__bloodpdfEngineM, ($l7 + 47656) & 0xFFFFFFFF, 0, 1888);
do {
$t142 = $l11;
if ($t142) { break 1; }
$t143 = __loadI32($l7 + 51928);
$t144 = __loadI64($l7 + 51936);
$t145 = __loadI64($l7 + 51944);
F142::run($t143, $t144, $t145);
__storeI64($l7 + 51944, 0);
__storeI64($l7 + 51936, 0);
__storeI64($l7 + 51928, 0);
$t146 = __loadI32($l7 + 51952);
$t147 = __loadI64($l7 + 51960);
$t148 = __loadI64($l7 + 51968);
F412::run($t146, $t147, $t148);
__storeI64($l7 + 51968, 0);
__storeI64($l7 + 51960, 0);
__storeI64($l7 + 51952, 0);
$t149 = __loadI32($l7 + 51976);
$t150 = __loadI64($l7 + 51984);
$t151 = __loadI64($l7 + 51992);
F439::run($t149, $t150, $t151);
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 0);
__storeI64($l3, 0);
F541::run(($l7 + 53432) & 0xFFFFFFFF);
F394::run(($l7 + 56496) & 0xFFFFFFFF);
break 6;
} while (false);
do {
$t152 = ($l13 !== 0);
if ($t152) { break 1; }
__storeI64($l7 + 58056, 0);
__storeI64($l7 + 58048, 0);
__storeI64($l7 + 58040, 0);
$l13 = 0;
break 5;
} while (false);
$t153 = __loadI64($l14 + 56);
$l21 = $t153;
do {
$t154 = __loadI64($l14 + 8);
$l15 = $t154;
$t155 = __ltu64($l15, 2);
if ($t155) { break 1; }
$t156 = __loadI328U($l14 + 284);
$t157 = ($t156 !== 1);
if ($t157) { break 3; }
$t158 = __loadI32($l14);
$t159 = __loadI32($l7 + 51344);
$t160 = __loadI64($l7 + 51352);
F546::run(($l7 + 70048) & 0xFFFFFFFF, $t158, $l15, __add64($l15, -2), $l21, (($l9 === 0)) ? 437376 : $l10, $l9, $t159, $t160, 0);
do {
$t161 = ($l12 !== 0);
if ($t161) { break 1; }
__storeI64($l7 + 63256, 0);
__storeI64($l7 + 63272, 0);
__storeI64($l7 + 63264, $l13);
__storeI32($l7 + 63256, $l14);
F340::run(($l7 + 63256) & 0xFFFFFFFF, $l13, $l13, 749658649);
$t162 = __loadI64($l7 + 63272);
$l12 = $t162;
$t163 = __loadI64($l7 + 63264);
$l13 = $t163;
$t164 = __loadI32($l7 + 63256);
$l14 = $t164;
} while (false);
__storeI328($l14 + 287, 1);
$l11 = ($l14 + 120) & 0xFFFFFFFF;
do {
$t165 = __loadI64($l14 + 136);
$t166 = ($t165 === 0);
if ($t166) { break 1; }
$t167 = __loadI6432U($l11);
F70::run($t167);
} while (false);
$t168 = __loadI64($l7 + 70064);
__storeI64($l11 + 16, $t168);
$t169 = __loadI64($l7 + 70056);
__storeI64($l11 + 8, $t169);
$t170 = __loadI64($l7 + 70048);
__storeI64($l11, $t170);
break 3;
} while (false);
$t171 = ($l15 !== 0);
if ($t171) { break 2; }
break 3;
} while (false);
$l24 = ($l0 + 10384) & 0xFFFFFFFF;
F462::run(($l7 + 34864) & 0xFFFFFFFF, $l24);
$t172 = __loadI328U($l0 + 5648);
$l14 = $t172;
__storeI328($l0 + 5648, 0);
do {
do {
do {
do {
do {
do {
do {
do {
$t173 = ($l14 === 0);
if ($t173) { break 1; }
__copy($__bloodpdfEngineM, ($l7 + 32072) & 0xFFFFFFFF, ($l0 + 5656) & 0xFFFFFFFF, 2792);
$t174 = __loadI328U($l0);
$l14 = $t174;
__storeI328($l0, 0);
$t175 = ($l14 === 0);
if ($t175) { break 4; }
__copy($__bloodpdfEngineM, ($l7 + 26432) & 0xFFFFFFFF, ($l0 + 8) & 0xFFFFFFFF, 5640);
$t176 = __loadI64($l7 + 35016);
$l15 = $t176;
F536::run(($l7 + 63256) & 0xFFFFFFFF, ($l7 + 32072) & 0xFFFFFFFF, ($l7 + 34864) & 0xFFFFFFFF, $l1, $l3);
$t177 = __loadI32($l7 + 35008);
$l11 = $t177;
$t178 = F537::run(($l7 + 32072) & 0xFFFFFFFF, $l11, $l15, $l1);
$l8 = $t178;
__storeI64($l7 + 70064, 0);
__storeI64($l7 + 70056, 0);
__storeI64($l7 + 70048, 0);
$t179 = !__ltu64($l1, $l15);
if ($t179) { break 3; }
$t180 = __loadI64($l7 + 34816);
$t181 = __loadI32($l7 + 34808);
$l10 = $t181;
$l13 = ($l10) ? 0 : $t180;
$l14 = ((($l13 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
$l3 = ((($l11 + (__mul32($l1, 28))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
$t182 = __loadI64($l7 + 34824);
$l9 = $t182;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t183 = __loadI32($l3);
$l3 = $t183;
$t184 = ($l3 === 4294967295);
if ($t184) { break 3; }
do {
$t185 = __ltu64($l13, $l9);
if ($t185) { break 1; }
F68::run(($l7 + 24) & 0xFFFFFFFF, $l10, $l13, $l9, 4, 935690579);
__storeI64($l7 + 34808, 0);
$t186 = __loadI32($l7 + 24);
$l10 = $t186;
__storeI32($l7 + 34808, $l10);
$t187 = __loadI64($l7 + 32);
$l9 = $t187;
} while (false);
__storeI32((($l10 + $l14) & 0xFFFFFFFF), $l3);
$t188 = !__ltu64($l3, $l15);
if ($t188) { break 6; }
$l14 = ($l14 + 4) & 0xFFFFFFFF;
$l13 = __add64($l13, 1);
$l3 = ((($l11 + (__mul32($l3, 28))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F450::run(($l7 + 34864) & 0xFFFFFFFF);
$t189 = __loadI64($l4 + 24);
__storeI64($l0 + 12784, $t189);
$t190 = __loadI64($l4 + 16);
__storeI64($l0 + 12776, $t190);
$t191 = __loadI64($l4 + 8);
__storeI64($l0 + 12768, $t191);
$t192 = __loadI64($l4);
__storeI64($l0 + 12760, $t192);
break 13;
} while (false);
__storeI64($l7 + 34824, $l9);
__storeI64($l7 + 34816, $l13);
$l14 = ((($l10 + $l14) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$l28 = 0;
$l11 = 12;
$t193 = __loadI64($l7 + 70056);
$l9 = $t193;
$t194 = __loadI64($l7 + 70064);
$l27 = $t194;
$l12 = 0;
$l15 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t195 = ($l13 === $l15);
if ($t195) { break 2; }
$t196 = __loadI32($l14);
$l10 = $t196;
do {
$t197 = __ltu64($l15, $l12);
if ($t197) { break 1; }
F68::run(($l7 + 8) & 0xFFFFFFFF, $l28, $l15, $l12, 16, 935690579);
__storeI64($l7 + 70048, 0);
$t198 = __loadI32($l7 + 8);
$l28 = $t198;
__storeI32($l7 + 70048, $l28);
$t199 = __loadI64($l7 + 16);
$l27 = $t199;
$l12 = $l27;
} while (false);
$l3 = ($l28 + $l11) & 0xFFFFFFFF;
__storeI32($l3, $l8);
__storeI32((($l3 + 4294967292) & 0xFFFFFFFF), 4);
__storeI32((($l3 + 4294967288) & 0xFFFFFFFF), $l1);
__storeI32((($l3 + 4294967284) & 0xFFFFFFFF), $l10);
$l14 = ($l14 + 4294967292) & 0xFFFFFFFF;
$l11 = ($l11 + 16) & 0xFFFFFFFF;
$l9 = __add64($l15, 1);
$l15 = $l9;
continue 1;
}
} while (false);
__storeI64($l7 + 70056, $l9);
__storeI64($l7 + 70064, $l27);
} while (false);
F538::run(($l7 + 32072) & 0xFFFFFFFF, ($l7 + 34864) & 0xFFFFFFFF, ($l7 + 63256) & 0xFFFFFFFF, ($l7 + 29896) & 0xFFFFFFFF, ($l7 + 70048) & 0xFFFFFFFF);
do {
$t200 = __loadI64($l7 + 70064);
$t201 = ($t200 === 0);
if ($t201) { break 1; }
$t202 = __loadI6432U($l7 + 70048);
F70::run($t202);
} while (false);
F539::run(($l7 + 63256) & 0xFFFFFFFF);
$t203 = __loadI32($l7 + 34328);
$t204 = __loadI64($l7 + 34336);
F540::run(($l7 + 26432) & 0xFFFFFFFF, ($l0 + 12712) & 0xFFFFFFFF, ($l7 + 34864) & 0xFFFFFFFF, $l2, $t203, $t204);
$t205 = __loadI64($l7 + 34344);
__storeI64($l7 + 26424, $t205);
$t206 = __loadI64($l7 + 34336);
__storeI64($l7 + 26416, $t206);
$t207 = __loadI64($l7 + 34328);
__storeI64($l7 + 26408, $t207);
__storeI64($l7 + 34328, 0);
__storeI64($l7 + 34336, 0);
__storeI64($l7 + 34344, 0);
$l14 = ($l7 + 33304) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l7 + 26280) & 0xFFFFFFFF, $l14, 128);
__fill($__bloodpdfEngineM, $l14, 0, 128);
$l11 = ($l7 + 33432) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l7 + 26152) & 0xFFFFFFFF, $l11, 128);
__fill($__bloodpdfEngineM, $l11, 0, 128);
$t208 = __loadI64($l0 + 12840);
$l13 = $t208;
__storeI64($l0 + 12840, 0);
$t209 = __loadI64($l0 + 12848);
$l15 = $t209;
__storeI64($l0 + 12848, 0);
$t210 = __loadI64($l0 + 12856);
$l9 = $t210;
__storeI64($l0 + 12856, 0);
__storeI64($l7 + 26104, 0);
__storeI64($l7 + 26112, 0);
__storeI64($l7 + 26120, 0);
__storeI64($l7 + 26144, $l9);
__storeI64($l7 + 26136, $l15);
__storeI64($l7 + 26128, $l13);
__copy($__bloodpdfEngineM, ($l7 + 63256) & 0xFFFFFFFF, ($l7 + 34864) & 0xFFFFFFFF, 272);
F542::run(($l7 + 70048) & 0xFFFFFFFF, ($l7 + 26432) & 0xFFFFFFFF, ($l7 + 63256) & 0xFFFFFFFF, ($l7 + 26408) & 0xFFFFFFFF, ($l7 + 26280) & 0xFFFFFFFF, ($l7 + 26152) & 0xFFFFFFFF, $l1, ($l7 + 26128) & 0xFFFFFFFF, ($l7 + 26104) & 0xFFFFFFFF, 0);
$l3 = ($l0 + 12840) & 0xFFFFFFFF;
$t211 = __loadI64($l0 + 12856);
$t212 = (((int)(($t211 === 0))) === 0);
if ($t212) { break 3; }
break 4;
} while (false);
F450::run(($l7 + 34864) & 0xFFFFFFFF);
break 4;
} while (false);
F41::run(467845289, 51);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t213 = __loadI6432U($l3);
F70::run($t213);
} while (false);
$t214 = __loadI64($l7 + 70064);
__storeI64($l3 + 16, $t214);
$t215 = __loadI64($l7 + 70056);
__storeI64($l3 + 8, $t215);
$t216 = __loadI64($l7 + 70048);
__storeI64($l3, $t216);
F543::run(($l7 + 26432) & 0xFFFFFFFF, $l6);
F348::run(($l7 + 26432) & 0xFFFFFFFF, $l5, ($l0 + 12792) & 0xFFFFFFFF);
F543::run(($l7 + 26432) & 0xFFFFFFFF, $l6);
F347::run(($l7 + 26432) & 0xFFFFFFFF, ($l0 + 12816) & 0xFFFFFFFF);
F607::run(($l7 + 24992) & 0xFFFFFFFF, ($l7 + 26432) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l7 + 8720) & 0xFFFFFFFF, ($l7 + 24992) & 0xFFFFFFFF, 560);
F608::run(($l7 + 8720) & 0xFFFFFFFF, ($l7 + 24992) & 0xFFFFFFFF);
do {
$t217 = __loadI328U($l7 + 8720);
$t218 = ($t217 === 0);
if ($t218) { break 1; }
$l3 = ($l7 + 34328) & 0xFFFFFFFF;
$l10 = ($l7 + 25000) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l7 + 25832) & 0xFFFFFFFF, $l10, 272);
__fill($__bloodpdfEngineM, $l10, 0, 272);
$t219 = __loadI64($l7 + 25288);
__storeI64($l7 + 25824, $t219);
$t220 = __loadI64($l7 + 25280);
__storeI64($l7 + 25816, $t220);
$t221 = __loadI64($l7 + 25272);
__storeI64($l7 + 25808, $t221);
__storeI64($l7 + 25272, 0);
__storeI64($l7 + 25280, 0);
__storeI64($l7 + 25288, 0);
$l10 = ($l7 + 25296) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l7 + 25680) & 0xFFFFFFFF, $l10, 128);
__fill($__bloodpdfEngineM, $l10, 0, 128);
$l10 = ($l7 + 25424) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l7 + 25552) & 0xFFFFFFFF, $l10, 128);
__fill($__bloodpdfEngineM, $l10, 0, 128);
F609::run($l24, ($l7 + 25832) & 0xFFFFFFFF, $l4);
do {
$t222 = __loadI64($l7 + 34344);
$t223 = ($t222 === 0);
if ($t223) { break 1; }
$t224 = __loadI6432U($l7 + 34328);
F70::run($t224);
} while (false);
$t225 = __loadI64($l7 + 25824);
__storeI64($l3 + 16, $t225);
$t226 = __loadI64($l7 + 25816);
__storeI64($l3 + 8, $t226);
$t227 = __loadI64($l7 + 25808);
__storeI64($l3, $t227);
F451::run($l14);
__copy($__bloodpdfEngineM, $l14, ($l7 + 25680) & 0xFFFFFFFF, 128);
F451::run($l11);
__copy($__bloodpdfEngineM, $l11, ($l7 + 25552) & 0xFFFFFFFF, 128);
$t228 = __loadI64($l4);
F610::run(($l7 + 32072) & 0xFFFFFFFF, $t228);
} while (false);
$l3 = ($l0 + 1) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l7 + 3080) & 0xFFFFFFFF, ($l7 + 26432) & 0xFFFFFFFF, 5640);
do {
$t229 = __loadI328U($l0);
$t230 = ($t229 !== 1);
if ($t230) { break 1; }
F530::run($l0);
} while (false);
__storeI328($l0, 1);
__copy($__bloodpdfEngineM, $l3, ($l7 + 3073) & 0xFFFFFFFF, 5647);
} while (false);
__copy($__bloodpdfEngineM, ($l7 + 281) & 0xFFFFFFFF, ($l7 + 32072) & 0xFFFFFFFF, 2792);
do {
$l3 = ($l0 + 5648) & 0xFFFFFFFF;
$t231 = __loadI328U($l3);
$t232 = ($t231 !== 1);
if ($t232) { break 1; }
F611::run($l3);
} while (false);
__storeI328($l0 + 5648, 1);
__copy($__bloodpdfEngineM, ($l0 + 5649) & 0xFFFFFFFF, ($l7 + 274) & 0xFFFFFFFF, 2799);
$t233 = __loadI64($l4);
__storeI64($l0 + 12760, $t233);
$t234 = __loadI64($l4 + 8);
__storeI64($l0 + 12768, $t234);
$t235 = __loadI64($l4 + 16);
__storeI64($l0 + 12776, $t235);
$t236 = __loadI64($l4 + 24);
__storeI64($l0 + 12784, $t236);
$t237 = __loadI328U($l7 + 24992);
$t238 = ($t237 !== 1);
if ($t238) { break 6; }
F612::run(($l7 + 24992) & 0xFFFFFFFF);
break 6;
} while (false);
$t239 = __loadI328U($l14 + 284);
$t240 = ($t239 !== 1);
if ($t240) { break 1; }
$t241 = __loadI32($l14);
$t242 = __loadI64($l14 + 8);
$l22 = $t242;
$t243 = __loadI32($l7 + 51344);
$t244 = __loadI64($l7 + 51352);
F546::run(($l7 + 58040) & 0xFFFFFFFF, (($l22 === 0)) ? 437376 : $t241, $l22, __add64($l15, -1), $l21, (($l9 === 0)) ? 437376 : $l10, $l9, $t243, $t244, 1);
break 2;
} while (false);
__storeI64($l7 + 58056, 0);
__storeI64($l7 + 58048, 0);
__storeI64($l7 + 58040, 0);
} while (false);
$l24 = ($l7 + 51088) & 0xFFFFFFFF;
$l31 = ($l7 + 21041) & 0xFFFFFFFF;
$l11 = ($l0 + 12840) & 0xFFFFFFFF;
do {
$t245 = __loadI64($l0 + 12856);
$t246 = ($t245 === 0);
if ($t246) { break 1; }
$t247 = __loadI6432U($l11);
F70::run($t247);
} while (false);
$t248 = __loadI64($l7 + 58056);
__storeI64($l11 + 16, $t248);
$t249 = __loadI64($l7 + 58048);
__storeI64($l11 + 8, $t249);
$t250 = __loadI64($l7 + 58040);
__storeI64($l11, $t250);
$t251 = __loadI64($l3);
$l15 = $t251;
__storeI64($l3, 0);
$t252 = __loadI64($l3 + 8);
$l21 = $t252;
__storeI64($l3 + 8, 0);
$t253 = __loadI64($l3 + 16);
$l22 = $t253;
__storeI64($l3 + 16, 0);
__storeI64($l7 + 47528, $l15);
__storeI64($l7 + 47536, $l21);
__storeI64($l7 + 47544, $l22);
$l3 = ($l7 + 51824) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l7 + 20928) & 0xFFFFFFFF, $l3, 104);
__fill($__bloodpdfEngineM, $l3, 0, 104);
$t254 = __loadI32($l7 + 51932);
$l32 = $t254;
$t255 = __loadI32($l7 + 51928);
$l11 = $t255;
__storeI64($l7 + 51928, 0);
$t256 = __loadI64($l7 + 51936);
$l15 = $t256;
__storeI64($l7 + 51936, 0);
$t257 = __loadI64($l7 + 51944);
$l33 = $t257;
__storeI64($l7 + 51944, 0);
__copy($__bloodpdfEngineM, ($l7 + 20616) & 0xFFFFFFFF, $l24, 312);
__fill($__bloodpdfEngineM, $l24, 0, 312);
$l3 = ($l7 + 51648) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l7 + 20440) & 0xFFFFFFFF, $l3, 176);
__fill($__bloodpdfEngineM, $l3, 0, 176);
$l3 = ($l7 + 51400) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l7 + 20192) & 0xFFFFFFFF, $l3, 248);
__fill($__bloodpdfEngineM, $l3, 0, 248);
$t258 = __loadI64($l7 + 51952);
$l21 = $t258;
__storeI64($l7 + 51952, 0);
$t259 = __loadI64($l7 + 51960);
$l22 = $t259;
__storeI64($l7 + 51960, 0);
$t260 = __loadI64($l7 + 51968);
$l29 = $t260;
__storeI64($l7 + 51968, 0);
__storeI64($l7 + 20184, $l29);
__storeI64($l7 + 20176, $l22);
__storeI64($l7 + 20168, $l21);
__copy($__bloodpdfEngineM, ($l7 + 18288) & 0xFFFFFFFF, $l31, 1752);
__storeI64($l7 + 20080, $l12);
__storeI64($l7 + 20072, $l13);
__storeI32($l7 + 20068, $l25);
__storeI32($l7 + 20064, $l14);
__storeI64($l7 + 20056, $l27);
__storeI64($l7 + 20048, $l9);
__storeI32($l7 + 20044, $l23);
__storeI32($l7 + 20040, $l10);
__copy($__bloodpdfEngineM, ($l7 + 20088) & 0xFFFFFFFF, ($l7 + 47552) & 0xFFFFFFFF, 80);
do {
do {
do {
do {
$l23 = (($l15 === 0)) ? 437376 : $l11;
$t261 = __loadI32($l7 + 20168);
$l25 = $t261;
$t262 = __loadI64($l7 + 20176);
$l12 = $t262;
$l14 = (($l12 === 0)) ? 437376 : $l25;
$t263 = F369::run($l23, $l15, ($l7 + 20616) & 0xFFFFFFFF, $l14, $l12, 0);
$t264 = (($t263 & 1) === 0);
if ($t264) { break 1; }
$t265 = __loadI64($l7 + 20968);
$l13 = $t265;
$t266 = __loadI32($l7 + 20960);
$l10 = $t266;
break 2;
} while (false);
$t267 = __loadI32($l7 + 20960);
$l10 = $t267;
$t268 = __loadI64($l7 + 20968);
$l13 = $t268;
$l31 = (int)(($l13 === 0));
$t269 = F369::run(($l31) ? 437376 : $l10, $l13, ($l7 + 20616) & 0xFFFFFFFF, $l14, $l12, 0);
$t270 = (($t269 & 1) === 0);
if ($t270) { break 2; }
} while (false);
F613::run(($l7 + 18288) & 0xFFFFFFFF);
$t271 = __loadI64($l7 + 20184);
F412::run($l25, $l12, $t271);
F411::run(($l7 + 20192) & 0xFFFFFFFF);
F409::run(($l7 + 20440) & 0xFFFFFFFF);
F407::run(($l7 + 20616) & 0xFFFFFFFF);
F142::run($l11, $l15, $l33);
$t272 = __loadI64($l7 + 20976);
F141::run($l10, $l13, $t272);
$l3 = 1;
break 2;
} while (false);
$l3 = 1;
do {
do {
$t273 = F378::run(($l7 + 20928) & 0xFFFFFFFF, ($l7 + 20616) & 0xFFFFFFFF, ($l7 + 20440) & 0xFFFFFFFF, $l14, $l12);
$t274 = $t273 & 1;
if ($t274) { break 1; }
$t275 = __loadI3216U($l7 + 21028);
$t276 = $t275 & 65535;
if ($t276) { break 1; }
do {
$t277 = __loadI64($l7 + 20880);
$l27 = $t277;
$t278 = __loadI32($l7 + 21012);
$l14 = $t278;
$t279 = !__ltu64($l14, $l27);
if ($t279) { break 1; }
$t280 = __loadI32($l7 + 20872);
$l24 = $t280;
$l34 = ($l24 + (__mul32($l14, 2936))) & 0xFFFFFFFF;
$t281 = __loadI328U($l34 + 2899);
$t282 = $t281;
if ($t282) { break 2; }
$l35 = ($l7 + 20960) & 0xFFFFFFFF;
$l36 = ($l7 + 68576) & 0xFFFFFFFF;
$l37 = ($l7 + 68472) & 0xFFFFFFFF;
$l38 = ($l7 + 68728) & 0xFFFFFFFF;
$l3 = ($l10 + 84) & 0xFFFFFFFF;
$l9 = -1;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = __add64($l9, 1);
$t283 = ($l13 === $l9);
if ($t283) { break 2; }
$t284 = __loadI32($l3);
$l14 = $t284;
$t285 = !__ltu64($l14, $l27);
if ($t285) { break 3; }
$l3 = ($l3 + 104) & 0xFFFFFFFF;
$t286 = __loadI328U((($l24 + (__mul32($l14, 2936))) & 0xFFFFFFFF) + 2852);
$t287 = ($t286 !== 2);
if ($t287) { continue 1; }
break;
}
F613::run(($l7 + 18288) & 0xFFFFFFFF);
$t288 = __loadI64($l7 + 20184);
F412::run($l25, $l12, $t288);
F411::run(($l7 + 20192) & 0xFFFFFFFF);
F409::run(($l7 + 20440) & 0xFFFFFFFF);
F407::run(($l7 + 20616) & 0xFFFFFFFF);
F142::run($l11, $l15, $l33);
$t289 = __loadI64($l7 + 20976);
F141::run($l10, $l13, $t289);
$l3 = 1;
break 6;
} while (false);
$t290 = __loadI328U($l34 + 2917);
$t291 = __loadI32($l7 + 21020);
F371::run(($l7 + 58040) & 0xFFFFFFFF, ($l7 + 56496) & 0xFFFFFFFF, $l8, ($l7 + 20616) & 0xFFFFFFFF, ($l7 + 20440) & 0xFFFFFFFF, ($l7 + 20192) & 0xFFFFFFFF, ($l7 + 20168) & 0xFFFFFFFF, $t290, $t291);
__copy($__bloodpdfEngineM, ($l7 + 70048) & 0xFFFFFFFF, ($l7 + 58040) & 0xFFFFFFFF, 5216);
$t292 = __loadI328U($l0 + 12269);
$l3 = $t292;
__storeI328($l7 + 75258, $l3);
__storeI328($l7 + 75257, 1);
__copy($__bloodpdfEngineM, ($l7 + 58047) & 0xFFFFFFFF, ($l7 + 18288) & 0xFFFFFFFF, 1880);
do {
$t293 = __loadI328U($l7 + 70048);
$t294 = ($t293 !== 1);
if ($t294) { break 1; }
F343::run(($l7 + 70048) & 0xFFFFFFFF);
} while (false);
__storeI328($l7 + 70048, 1);
__copy($__bloodpdfEngineM, (($l7 + 70048) & 0xFFFFFFFF) | 1, ($l7 + 58040) & 0xFFFFFFFF, 1887);
F507::run(($l7 + 69544) & 0xFFFFFFFF, $l3);
do {
$t295 = __loadI328U($l0 + 12265);
$l3 = $t295;
$t296 = ($l3 === 0);
if ($t296) { break 1; }
F509::run(($l7 + 69656) & 0xFFFFFFFF);
__storeI64($l7 + 69672, 0);
__storeI64($l7 + 69664, 0);
__storeI64($l7 + 69656, 0);
__storeI64($l7 + 69684, 0);
__storeI32($l7 + 69680, 309776);
__storeI64($l7 + 69692, 0);
__storeI32($l7 + 69700, 0);
__storeI64($l7 + 69708, 0);
__storeI32($l7 + 69704, 309776);
__storeI64($l7 + 69716, 0);
__storeI32($l7 + 69724, 0);
__storeI328($l7 + 69728, $l3);
} while (false);
__copy($__bloodpdfEngineM, ($l7 + 57535) & 0xFFFFFFFF, ($l7 + 69544) & 0xFFFFFFFF, 504);
do {
$t297 = __loadI328U($l7 + 72568);
$t298 = ($t297 !== 1);
if ($t298) { break 1; }
F396::run(($l7 + 72568) & 0xFFFFFFFF);
} while (false);
__storeI328($l7 + 72568, 1);
__copy($__bloodpdfEngineM, ($l7 + 72569) & 0xFFFFFFFF, ($l7 + 57528) & 0xFFFFFFFF, 511);
do {
$t299 = __loadI64($l7 + 74488);
$t300 = __loadI32($l7 + 21016);
$l3 = $t300;
$t301 = !__ltu64($l3, $t299);
if ($t301) { break 1; }
$t302 = __loadI32($l7 + 74480);
$l3 = ($t302 + (__mul32($l3, 96))) & 0xFFFFFFFF;
$t303 = __loadF64($l3 + 24);
$l18 = $t303;
$t304 = __loadF64($l3 + 64);
$l19 = $t304;
$t305 = __loadF64($l3 + 32);
$l39 = $t305;
$t306 = __loadF64($l3);
$l17 = $t306;
$t307 = F377::run(($l7 + 70048) & 0xFFFFFFFF);
$l20 = $t307;
$l3 = 0;
$t308 = F359::run(($l7 + 70048) & 0xFFFFFFFF);
$l40 = (($l17 < ($l20 * (0.5)))) ? $l17 : (0.0);
F379::run(($l7 + 70048) & 0xFFFFFFFF, ($l7 + 20928) & 0xFFFFFFFF, 0, $t308 + $l40);
$l34 = ($l7 + 74352) & 0xFFFFFFFF;
$t309 = __loadI32($l7 + 74776);
$t310 = __loadI64($l7 + 74784);
$l9 = $t310;
F175::run(($l7 + 69512) & 0xFFFFFFFF, ($l7 + 20928) & 0xFFFFFFFF, $l34, (($l9 === 0)) ? 437376 : $t309, $l9);
$l9 = 0;
__storeI64($l35, 0);
__storeI64($l35 + 8, 0);
$t311 = __loadI64($l7 + 20976);
$l29 = $t311;
__storeI64($l35 + 16, 0);
$t312 = __loadF64($l7 + 69520);
$l20 = $t312;
F141::run(0, 0, 0);
$l14 = (int)(($l39 == (0.0)));
$l25 = (int)(($l19 == (0.0)));
$t313 = F377::run(($l7 + 70048) & 0xFFFFFFFF);
$l17 = $t313;
$l12 = 0;
$l8 = 0;
$l24 = 0;
$l27 = 0;
do {
$t314 = $l31;
if ($t314) { break 1; }
F138::run(($l7 + 160) & 0xFFFFFFFF, 0, 0, 0, 8, $l13, 0, 696894971);
$t315 = __loadI64($l7 + 176);
$l12 = $t315;
$t316 = __loadI32($l7 + 160);
$l8 = $t316;
F138::run(($l7 + 136) & 0xFFFFFFFF, 0, 0, 0, 8, $l13, 0, 696894971);
$t317 = __loadI32($l7 + 136);
$l24 = $t317;
$t318 = __loadI64($l7 + 152);
$l27 = $t318;
} while (false);
$l41 = $l14 & $l25;
$l19 = $l17 * (0.45);
$l42 = ($l7 + 74776) & 0xFFFFFFFF;
$l25 = ($l7 + 73512) & 0xFFFFFFFF;
$l14 = $l10;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t319 = ($l13 === $l9);
if ($t319) { break 2; }
$t320 = __loadF64((($l14 + 8) & 0xFFFFFFFF));
$l17 = $t320;
do {
$t321 = __ltu64($l9, $l12);
if ($t321) { break 1; }
F68::run(($l7 + 120) & 0xFFFFFFFF, $l8, $l9, $l12, 8, 696894971);
$t322 = __loadI32($l7 + 120);
$l8 = $t322;
$t323 = __loadI64($l7 + 128);
$l12 = $t323;
} while (false);
__storeF64((($l8 + $l3) & 0xFFFFFFFF), $l17);
$t324 = F380::run($l14, $l25, $l34, $l19);
$l17 = $t324;
do {
$t325 = __ltu64($l9, $l27);
if ($t325) { break 1; }
F68::run(($l7 + 104) & 0xFFFFFFFF, $l24, $l9, $l27, 8, 696894971);
$t326 = __loadI32($l7 + 104);
$l24 = $t326;
$t327 = __loadI64($l7 + 112);
$l27 = $t327;
} while (false);
__storeF64((($l24 + $l3) & 0xFFFFFFFF), $l17);
$l9 = __add64($l9, 1);
$l14 = ($l14 + 104) & 0xFFFFFFFF;
$l3 = ($l3 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t328 = __loadI32($l7 + 47528);
$t329 = __loadI64($l7 + 47536);
$l22 = $t329;
$l43 = (($l22 === 0)) ? 437376 : $t328;
$l44 = 0;
$l21 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$l35 = (int)(($l21 === $l13));
$t330 = $l35;
if ($t330) { break 1; }
__copy($__bloodpdfEngineM, ($l7 + 69296) & 0xFFFFFFFF, ($l10 + (__mul32((($l21 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF, 104);
do {
$t331 = ($l29 !== 0);
if ($t331) { break 1; }
F140::run(($l7 + 69296) & 0xFFFFFFFF);
} while (false);
$t332 = __loadI64($l7 + 73776);
$t333 = __loadI32($l7 + 69380);
$l3 = $t333;
$t334 = __ltu64($l3, $t332);
if ($t334) { break 2; }
F41::run(348447485, 248);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t335 = ($l27 === 0);
if ($t335) { break 1; }
F70::run($l24);
} while (false);
$l21 = $l13;
$t336 = ($l12 === 0);
if ($t336) { break 2; }
F70::run($l8);
$l21 = $l13;
break 2;
} while (false);
$t337 = __loadF64($l7 + 69320);
$l19 = $t337;
$t338 = __loadF64($l7 + 69304);
$l17 = $t338;
$t339 = __loadI32($l7 + 73768);
$l3 = ($t339 + (__mul32($l3, 2936))) & 0xFFFFFFFF;
$t340 = __loadI328U($l3 + 2897);
$l31 = $t340;
do {
$t341 = __loadI328U($l3 + 2852);
$t342 = (($t341 & 6) === 2);
if ($t342) { break 1; }
$l20 = $l17 - $l20;
$t343 = __loadI328U($l7 + 75253);
$l3 = $t343;
do {
do {
do {
do {
do {
do {
$t344 = $l44 & 1;
if ($t344) { break 1; }
$t345 = __loadI32($l7 + 75216);
$t346 = $t345;
if ($t346) { break 1; }
$t347 = $l3 & 1;
if ($t347) { break 2; }
} while (false);
$t348 = $l3 & 1;
if ($t348) { break 5; }
$t349 = ($l20 > (0.0));
if ($t349) { break 2; }
break 3;
} while (false);
do {
do {
$t350 = ($l41 === 0);
if ($t350) { break 1; }
$t351 = F385::run($l40, $l20);
$l20 = $t351;
break 2;
} while (false);
$l20 = $l40 + $l20;
} while (false);
$l44 = 1;
$t352 = F350::run(($l7 + 70048) & 0xFFFFFFFF);
$t353 = (((int)(($l20 <= $t352))) === 0);
if ($t353) { break 4; }
$t354 = __loadF64($l7 + 75160);
$l20 = $l20 + $t354;
$l44 = 1;
break 3;
} while (false);
$t355 = F350::run(($l7 + 70048) & 0xFFFFFFFF);
$t356 = (((int)(($l20 <= $t355))) === 0);
if ($t356) { break 1; }
$t357 = __loadF64($l7 + 75160);
$l20 = $l20 + $t357;
break 2;
} while (false);
$t358 = (((int)(($l20 < (0.0)))) === 0);
if ($t358) { break 2; }
$t359 = __loadF64($l7 + 75160);
$l39 = $t359;
$l20 = $l20 + $l39;
$t360 = ($l39 < (0.0));
if ($t360) { break 1; }
do {
$t361 = ($l20 < (0.0));
if ($t361) { break 1; }
$t362 = __ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l20))[1]) & 9223372036854775807));
if ($t362) { break 1; }
$l20 = (($l20 > (0.0))) ? $l20 : (0.0);
break 2;
} while (false);
$l20 = 0.0;
} while (false);
__storeF64($l7 + 75160, $l20);
} while (false);
$l20 = $l17 + $l19;
} while (false);
$l21 = __add64($l21, 1);
$t363 = __loadI328U($l7 + 69398);
$t364 = ($t363 !== 6);
if ($t364) { break 2; }
$t365 = __loadI64($l7 + 69336);
$l9 = __add64($t365, 1);
$t366 = __loadI32($l7 + 69328);
$l3 = ($t366 + 103) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = __add64($l9, -1);
$t367 = ($l9 === 0);
if ($t367) { break 3; }
$t368 = __loadI328U($l3);
$l14 = $t368;
$l3 = ($l3 + 104) & 0xFFFFFFFF;
$t369 = ($l14 !== 1);
if ($t369) { continue 1; }
break;
}
do {
$t370 = ($l27 === 0);
if ($t370) { break 1; }
F70::run($l24);
} while (false);
do {
$t371 = ($l12 === 0);
if ($t371) { break 1; }
F70::run($l8);
} while (false);
__copy($__bloodpdfEngineM, ($l7 + 57424) & 0xFFFFFFFF, ($l7 + 69296) & 0xFFFFFFFF, 104);
__copy($__bloodpdfEngineM, ($l7 + 69401) & 0xFFFFFFFF, ($l7 + 57417) & 0xFFFFFFFF, 111);
} while (false);
$t372 = __loadI64(0 + 437080);
$l9 = $t372;
$l12 = $l9 & 4294967295;
__storeI64(0 + 437080, ((($l12 === 4294967295)) ? 4294967295 : (__add64($l12, 1))) | ($l9 & -4294967296));
$t373 = ($l10 === 0);
if ($t373) { break 3; }
$t374 = ($l29 === 0);
if ($t374) { break 3; }
$l9 = __sub64($l13, $l21);
$l3 = (int)(__ltu64($l13, $l9));
$l13 = 0;
$l9 = ($l3) ? 0 : $l9;
$l3 = ((((__mul32((($l21 & 0xFFFFFFFF)), 104)) + $l10) & 0xFFFFFFFF) + 32) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t375 = ($l9 === 0);
if ($t375) { break 4; }
$t376 = __loadI32($l3);
$t377 = __loadI64($l3 + 8);
$t378 = __loadI64($l3 + 16);
F141::run($t376, $t377, $t378);
$l9 = __add64($l9, -1);
$l3 = ($l3 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t379 = (($l31 & 255) !== 2);
if ($t379) { break 1; }
$t380 = !__ltu64($l21, $l13);
if ($t380) { break 1; }
$t381 = __loadI328U($l7 + 75253);
$t382 = $t381 & 1;
if ($t382) { break 1; }
$l3 = ((($l21 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$t383 = __loadF64((($l8 + $l3) & 0xFFFFFFFF));
$l17 = $t383 - ($l17 + $l19);
$t384 = __loadF64((($l24 + $l3) & 0xFFFFFFFF));
$l17 = ($l19 + ((($l17 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l17))[1]) & 9223372036854775807))) ? (0.0) : $l17) : (0.0))) + $t384;
$t385 = F350::run(($l7 + 70048) & 0xFFFFFFFF);
$t386 = (((int)(($l17 > ($t385 + (0.5))))) === 0);
if ($t386) { break 1; }
$t387 = F377::run(($l7 + 70048) & 0xFFFFFFFF);
$t388 = (((int)(($l17 <= ($t387 + (0.5))))) === 0);
if ($t388) { break 1; }
F388::run(($l7 + 70048) & 0xFFFFFFFF);
} while (false);
F383::run(($l7 + 70048) & 0xFFFFFFFF, ($l7 + 69296) & 0xFFFFFFFF, $l18, $l23, $l15, $l5, $l43, $l22);
$t389 = __loadI6432U($l7 + 75216);
F390::run(($l7 + 70048) & 0xFFFFFFFF, $l23, $l15, $l5, $l22, $t389);
continue 1;
}
} while (false);
F142::run($l10, $l13, $l29);
__storeI6432(0 + 437080, $l12);
$t390 = ($l35 === 0);
if ($t390) { break 5; }
F405::run(($l7 + 70048) & 0xFFFFFFFF);
F142::run($l11, $l15, $l33);
$l3 = 1;
break 6;
} while (false);
F41::run(348447485, 136);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(348447485, 51);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(348447485, 34);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F613::run(($l7 + 18288) & 0xFFFFFFFF);
$t391 = __loadI64($l7 + 20184);
F412::run($l25, $l12, $t391);
F411::run(($l7 + 20192) & 0xFFFFFFFF);
F409::run(($l7 + 20440) & 0xFFFFFFFF);
F407::run(($l7 + 20616) & 0xFFFFFFFF);
F142::run($l11, $l15, $l33);
$t392 = __loadI64($l7 + 20976);
F141::run($l10, $l13, $t392);
break 2;
} while (false);
__copy($__bloodpdfEngineM, ($l7 + 69192) & 0xFFFFFFFF, ($l7 + 69408) & 0xFFFFFFFF, 104);
do {
$t393 = __loadI64($l7 + 73776);
$t394 = __loadI32($l7 + 69276);
$l43 = $t394;
$l45 = $l43;
$t395 = __ltu64($l45, $t393);
if ($t395) { break 1; }
F41::run(348447485, 473);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t396 = __loadI32($l7 + 73768);
$l3 = __mul32($l43, 2936);
$t397 = __loadI328U((($t396 + $l3) & 0xFFFFFFFF) + 2896);
F553::run(($l7 + 70048) & 0xFFFFFFFF, $t397);
do {
do {
do {
do {
do {
do {
do {
do {
$t398 = __loadI64($l7 + 73776);
$t399 = !__ltu64($l45, $t398);
if ($t399) { break 1; }
$t400 = __loadI32($l7 + 69224);
$l10 = $t400;
__storeI64($l7 + 69224, 0);
$t401 = __loadI64($l7 + 69232);
$l27 = $t401;
__storeI64($l7 + 69232, 0);
$t402 = __loadI64($l7 + 69240);
$l21 = $t402;
__storeI64($l7 + 69240, 0);
__storeI64($l7 + 69168, 0);
$t403 = __loadI32($l7 + 73768);
$l3 = ($t403 + $l3) & 0xFFFFFFFF;
$t404 = __loadF64($l3 + 2736);
$l39 = $t404;
$t405 = __loadI328U($l3 + 2893);
$l46 = $t405;
$l47 = 0;
$l48 = 0;
$l49 = 0;
$l50 = 0;
$l24 = 0;
$l8 = 0;
$l51 = 0;
$l52 = 0;
$l31 = 0;
$l53 = 0;
$l9 = 0;
$l54 = 0;
$l22 = 0;
$l55 = 0;
$l29 = 0;
$l56 = 0;
$l57 = 0;
$l13 = 0;
$l41 = 0;
$l44 = 0;
$l35 = 0;
$l58 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l3 = ($l10 + (__mul32((($l13 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t406 = ($l27 === $l13);
if ($t406) { break 2; }
__copy($__bloodpdfEngineM, ($l7 + 69064) & 0xFFFFFFFF, $l3, 104);
do {
$t407 = ($l21 !== 0);
if ($t407) { break 1; }
F140::run(($l7 + 69064) & 0xFFFFFFFF);
} while (false);
$l12 = __add64($l13, 1);
do {
do {
do {
$t408 = __loadI328U($l7 + 69166);
$l14 = $t408;
$t409 = ($l14 + 4294967289) & 0xFFFFFFFF;
if ($t409 === 0) { break 1; } elseif ($t409 === 1) { break 3; } elseif ($t409 === 2) { break 2; } else { break 3; }
} while (false);
do {
$t410 = __ltu64($l22, $l54);
if ($t410) { break 1; }
F68::run(($l7 + 72) & 0xFFFFFFFF, $l24, $l22, $l54, 104, 696894971);
$t411 = __loadI32($l7 + 72);
$l24 = $t411;
$t412 = __loadI64($l7 + 80);
$l54 = $t412;
} while (false);
__copy($__bloodpdfEngineM, ($l24 + (__mul32((($l22 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF, ($l7 + 69064) & 0xFFFFFFFF, 104);
$l22 = __add64($l22, 1);
$l13 = $l12;
continue 5;
} while (false);
do {
$t413 = __ltu64($l29, $l55);
if ($t413) { break 1; }
F68::run(($l7 + 88) & 0xFFFFFFFF, $l8, $l29, $l55, 104, 696894971);
$t414 = __loadI64($l7 + 96);
$l55 = $t414;
$t415 = __loadI32($l7 + 88);
$l50 = $t415;
$l8 = $l50;
} while (false);
__copy($__bloodpdfEngineM, ($l8 + (__mul32((($l29 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF, ($l7 + 69064) & 0xFFFFFFFF, 104);
$l29 = __add64($l29, 1);
$l31 = $l8;
$l13 = $l12;
continue 4;
} while (false);
do {
do {
do {
do {
do {
$t416 = ($l14 !== 8);
if ($t416) { break 1; }
$t417 = __loadI328U($l7 + 69167);
$t418 = (($t417 & 255) === 1);
if ($t418) { break 2; }
} while (false);
$t419 = ($l14 + 4294967288) & 0xFFFFFFFF;
if ($t419 === 0) { break 3; } elseif ($t419 === 1) { break 2; } elseif ($t419 === 2) { break 3; } else { break 2; }
} while (false);
$t420 = __loadI64($l7 + 73776);
$t421 = __loadI32($l7 + 69148);
$l3 = $t421;
$t422 = !__ltu64($l3, $t420);
if ($t422) { break 8; }
$t423 = __loadI32($l7 + 73768);
$l3 = __mul32($l3, 2936);
$t424 = __loadI328U((($t423 + $l3) & 0xFFFFFFFF) + 2896);
$l44 = $t424;
$t425 = __loadI6432U($l7 + 69160);
$l58 = $t425;
$t426 = __loadI32($l7 + 69096);
$t427 = __loadI64($l7 + 69104);
$t428 = __loadI64($l7 + 69112);
F141::run($t426, $t427, $t428);
$t429 = __loadI32($l7 + 73768);
$t430 = __loadI328U((($t429 + $l3) & 0xFFFFFFFF) + 2897);
$l41 = $t430;
$l35 = 1;
$l13 = $l12;
continue 6;
} while (false);
$t431 = __loadI64($l7 + 73776);
$t432 = __loadI32($l7 + 69148);
$l3 = $t432;
$t433 = !__ltu64($l3, $t431);
if ($t433) { break 8; }
$t434 = __loadI32($l7 + 73768);
$t435 = __loadI328U((($t434 + (__mul32($l3, 2936))) & 0xFFFFFFFF) + 2908);
$t436 = ($t435 === 0);
if ($t436) { break 2; }
do {
$t437 = __ltu64($l57, $l56);
if ($t437) { break 1; }
F68::run(($l7 + 56) & 0xFFFFFFFF, $l47, $l57, $l56, 104, 696894971);
$t438 = __loadI32($l7 + 56);
$l47 = $t438;
$t439 = __loadI64($l7 + 64);
$l56 = $t439;
} while (false);
__copy($__bloodpdfEngineM, ($l47 + (__mul32((($l57 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF, ($l7 + 69064) & 0xFFFFFFFF, 104);
$l57 = __add64($l57, 1);
$l13 = $l12;
continue 5;
} while (false);
$t440 = __loadI32($l7 + 69096);
$t441 = __loadI64($l7 + 69104);
$t442 = __loadI64($l7 + 69112);
F141::run($t440, $t441, $t442);
$l13 = __add64($l13, 1);
$l3 = ($l3 + 104) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
do {
$t443 = __ltu64($l9, $l51);
if ($t443) { break 1; }
F68::run(($l7 + 40) & 0xFFFFFFFF, $l52, $l9, $l51, 104, 696894971);
__storeI64($l7 + 69168, 0);
$t444 = __loadI32($l7 + 40);
$l52 = $t444;
__storeI32($l7 + 69168, $l52);
$t445 = __loadI64($l7 + 48);
$l49 = $t445;
$l51 = $l49;
} while (false);
__copy($__bloodpdfEngineM, ($l52 + (__mul32((($l9 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF, ($l7 + 69064) & 0xFFFFFFFF, 104);
$l53 = $l52;
$l48 = __add64($l9, 1);
$l9 = $l48;
$l13 = $l12;
continue 2;
} while (false);
break;
}
$t446 = __loadI64(0 + 437080);
$l13 = $t446;
$l12 = $l13 & 4294967295;
__storeI64(0 + 437080, ((($l12 === 4294967295)) ? 4294967295 : (__add64($l12, 1))) | ($l13 & -4294967296));
__storeI64($l7 + 69176, $l48);
__storeI64($l7 + 69184, $l49);
F142::run($l10, ($l10) ? ((($l21 === 0)) ? $l27 : 0) : $l27, $l21);
__storeI6432(0 + 437080, $l13);
$l3 = 1;
do {
$t447 = $l35 & 1;
if ($t447) { break 1; }
F142::run($l47, $l57, $l56);
F142::run($l50, $l29, $l55);
F142::run($l24, $l22, $l54);
F142::run($l52, $l48, $l49);
$t448 = __loadI32($l7 + 69224);
$t449 = __loadI64($l7 + 69232);
$t450 = __loadI64($l7 + 69240);
F141::run($t448, $t449, $t450);
F405::run(($l7 + 70048) & 0xFFFFFFFF);
F142::run($l11, $l15, $l33);
break 10;
} while (false);
do {
$t451 = F387::run($l44);
$t452 = (($t451 & 1) === 0);
if ($t452) { break 1; }
F553::run(($l7 + 70048) & 0xFFFFFFFF, $l44);
} while (false);
$l3 = ($l53 + 88) & 0xFFFFFFFF;
$t453 = __loadI64($l7 + 74488);
$l12 = $t453;
$l8 = ($l12 & 0xFFFFFFFF);
$l20 = 0.0;
$t454 = __loadI32($l7 + 74480);
$l10 = $t454;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t455 = ($l9 !== 0);
if ($t455) { break 1; }
$l3 = ($l24 + 24) & 0xFFFFFFFF;
$l19 = 0.0;
$l13 = $l22;
break 3;
} while (false);
$t456 = __loadI32($l3);
$l14 = $t456;
$t457 = ($l14 >= $l8);
if ($t457) { break 6; }
$l14 = ($l10 + (__mul32($l14, 96))) & 0xFFFFFFFF;
$t458 = __loadF64($l14 + 16);
$t459 = __loadF64($l14);
$t460 = __loadF64((($l3 + 4294967232) & 0xFFFFFFFF));
$l20 = $t458 + (($l20 + $t459) + $t460);
$l9 = __add64($l9, -1);
$l3 = ($l3 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t461 = ($l13 === 0);
if ($t461) { break 2; }
$l13 = __add64($l13, -1);
$t462 = __loadF64($l3);
$l19 = $l19 + $t462;
$l3 = ($l3 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l3 = ($l31 + 24) & 0xFFFFFFFF;
$l17 = 0.0;
$l13 = $l29;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t463 = ($l13 === 0);
if ($t463) { break 2; }
$l13 = __add64($l13, -1);
$t464 = __loadF64($l3);
$l17 = $l17 + $t464;
$l3 = ($l3 + 104) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t465 = __loadI32($l7 + 69280);
$l3 = $t465;
$t466 = !__ltu64($l3, $l12);
if ($t466) { break 5; }
$t467 = __loadI64($l7 + 73776);
$t468 = !__ltu64($l45, $t467);
if ($t468) { break 6; }
$l3 = ($l10 + (__mul32($l3, 96))) & 0xFFFFFFFF;
$t469 = __loadF64($l3 + 48);
$t470 = __loadF64($l3 + 80);
$l59 = $t469 + $t470;
$t471 = __loadF64($l3 + 64);
$l60 = $t471;
$t472 = __loadF64($l3 + 32);
$l61 = $t472;
do {
$t473 = __loadI32($l7 + 73768);
$t474 = __loadI328U((($t473 + (__mul32($l43, 2936))) & 0xFFFFFFFF) + 2899);
$t475 = ($t474 !== 1);
if ($t475) { break 1; }
$t476 = __loadF64($l7 + 75176);
__storeF64($l7 + 75176, $l59 + $t476);
} while (false);
$l40 = 0.0;
do {
$l8 = (int)(($l22 === 0));
$t477 = $l8;
if ($t477) { break 1; }
$l40 = 0.0;
$t478 = (((int)(($l19 > (0.0)))) === 0);
if ($t478) { break 1; }
$l40 = 0.0;
$t479 = F377::run(($l7 + 70048) & 0xFFFFFFFF);
$t480 = (((int)(($l19 <= (($t479 * (0.25)) + (0.01))))) === 0);
if ($t480) { break 1; }
$t481 = F614::run($l24, $l22, $l25);
$l40 = ($t481 & 1) ? $l19 : (0.0);
} while (false);
$l14 = $l46 & 255;
$l3 = 0;
$t482 = ($l29 === 0);
if ($t482) { break 7; }
$l62 = 0.0;
$t483 = (((int)(($l17 > (0.0)))) === 0);
if ($t483) { break 7; }
$t484 = F377::run(($l7 + 70048) & 0xFFFFFFFF);
$t485 = (((int)(($l17 <= (($t484 * (0.25)) + (0.01))))) === 0);
if ($t485) { break 8; }
$t486 = F614::run($l31, $l29, $l25);
$t487 = (($t486 & 1) === 0);
if ($t487) { break 8; }
$t488 = F377::run(($l7 + 70048) & 0xFFFFFFFF);
$t489 = (((int)((($l17 + $l40) <= (($t488 * (0.5)) + (0.01))))) === 0);
if ($t489) { break 8; }
$l3 = 1;
$l62 = $l17;
break 8;
} while (false);
F41::run(348447485, 482);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(348447485, 552);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(348447485, 586);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(348447485, 622);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(348447485, 687);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(348447485, 712);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l62 = 0.0;
} while (false);
$l39 = ($l14) ? (0.0) : $l39;
$l61 = $l61 + $l60;
$t490 = __loadI64($l7 + 74256);
__storeI64($l7 + 69056, $t490);
$t491 = __loadI64($l7 + 74232);
__storeI64($l7 + 69048, $t491);
$t492 = __loadI64($l7 + 74208);
__storeI64($l7 + 69040, $t492);
$t493 = __loadI64($l7 + 74184);
__storeI64($l7 + 69032, $t493);
$t494 = __loadI64($l7 + 74336);
__storeI64($l7 + 69024, $t494);
$t495 = __loadI64($l7 + 74328);
__storeI64($l7 + 69016, $t495);
$t496 = __loadI64($l7 + 74320);
__storeI64($l7 + 69008, $t496);
$t497 = __loadI64($l7 + 74784);
$l13 = $t497;
F543::run(($l7 + 70048) & 0xFFFFFFFF, $l6);
F337::run(($l7 + 68896) & 0xFFFFFFFF, ($l7 + 70048) & 0xFFFFFFFF, $l58, 0, $l5, ($l7 + 47528) & 0xFFFFFFFF);
do {
$t498 = __loadI328U($l7 + 75253);
$t499 = $t498;
if ($t499) { break 1; }
$t500 = __loadF64($l7 + 68928);
$t501 = __loadI328U($l7 + 68896);
$l14 = $t501;
$l19 = ($l19 + ($l20 + $l61)) + (($l14) ? ($l39 + $t500) : (0.0));
$t502 = F350::run(($l7 + 70048) & 0xFFFFFFFF);
$t503 = (((int)(($l19 > ($t502 + (0.5))))) === 0);
if ($t503) { break 1; }
$t504 = F377::run(($l7 + 70048) & 0xFFFFFFFF);
$t505 = (((int)(($l19 <= ($t504 + (0.5))))) === 0);
if ($t505) { break 1; }
F388::run(($l7 + 70048) & 0xFFFFFFFF);
$t506 = __loadI64($l7 + 47536);
$t507 = __loadI6432U($l7 + 75216);
F390::run(($l7 + 70048) & 0xFFFFFFFF, $l23, $l15, $l5, $t506, $t507);
$t508 = __loadI328U($l7 + 75257);
$t509 = ($t508 !== 1);
if ($t509) { break 1; }
$t510 = __loadI32($l7 + 75240);
$t511 = $t510;
if ($t511) { break 1; }
$t512 = __loadI64($l7 + 75200);
$t513 = __loadI6432U($l7 + 75216);
$t514 = ($t512 !== $t513);
if ($t514) { break 1; }
$l10 = ($l7 + 74104) & 0xFFFFFFFF;
do {
$t515 = ($l14 === 0);
if ($t515) { break 1; }
F364::run(($l7 + 68896) & 0xFFFFFFFF);
} while (false);
__storeI328($l7 + 68896, 0);
F351::run($l10, ($l7 + 69008) & 0xFFFFFFFF);
F352::run($l42, $l13);
} while (false);
$t516 = __loadI32($l7 + 75216);
$t517 = F359::run(($l7 + 70048) & 0xFFFFFFFF);
$t518 = __loadF64($l7 + 75160);
F379::run(($l7 + 70048) & 0xFFFFFFFF, ($l7 + 69192) & 0xFFFFFFFF, $t516, $t517 + $t518);
$l10 = 0;
F552::run(($l7 + 70048) & 0xFFFFFFFF, ($l7 + 69168) & 0xFFFFFFFF, $l18, 0);
$t519 = __loadI32($l7 + 74776);
$t520 = __loadI64($l7 + 74784);
$l9 = $t520;
$t521 = F378::run(($l7 + 69192) & 0xFFFFFFFF, $l25, $l34, (($l9 === 0)) ? 437376 : $t519, $l9);
$l25 = $t521;
$t522 = __loadI64($l7 + 74808);
$t523 = __loadI32($l7 + 75216);
$l14 = $t523;
$t524 = !__ltu64($l14, $t522);
if ($t524) { break 3; }
$l25 = $l25 & 1;
$t525 = __loadI328U($l7 + 75253);
$l23 = $t525;
$t526 = __loadI32($l7 + 74800);
$t527 = __loadI64((($t526 + (__mul32($l14, 896))) & 0xFFFFFFFF) + 600);
$l9 = $t527;
$t528 = __loadF64($l7 + 75160);
$l19 = $t528;
__storeF64($l7 + 75160, $l39 + ($l61 + $l19));
F550::run(($l7 + 70048) & 0xFFFFFFFF, ($l8) ? 437376 : $l24, $l22, $l18, $l39, 1);
do {
$t529 = __loadI328U($l7 + 70048);
$t530 = ($t529 === 0);
if ($t530) { break 1; }
$t531 = __loadI64($l7 + 71840);
$t532 = !__ltu64($l58, $t531);
if ($t532) { break 1; }
$t533 = __loadI32($l7 + 71832);
$t534 = __loadI32((($t533 + (__mul32((($l58 & 0xFFFFFFFF)), 288))) & 0xFFFFFFFF) + 280);
$l10 = $t534;
} while (false);
__storeI64($l38, 0);
__storeI64($l38 + 8, 0);
__storeI64($l38 + 16, 0);
$t535 = __loadF64($l7 + 69512);
$l20 = $t535;
__copy($__bloodpdfEngineM, ($l7 + 63256) & 0xFFFFFFFF, ($l7 + 70048) & 0xFFFFFFFF, 5216);
$t536 = __loadF64($l7 + 69528);
$l61 = $t536;
__copy($__bloodpdfEngineM, $l37, ($l7 + 69192) & 0xFFFFFFFF, 104);
__copy($__bloodpdfEngineM, $l36, ($l7 + 69008) & 0xFFFFFFFF, 56);
__storeF64($l7 + 68760, $l61);
__storeI64($l7 + 68648, $l33);
__storeI64($l7 + 68640, $l15);
__storeI32($l7 + 68636, $l32);
__storeI32($l7 + 68632, $l11);
__storeI328($l7 + 68888, $l3);
__storeF64($l7 + 68792, $l17);
__storeF64($l7 + 68784, $l40);
__storeF64($l7 + 68776, $l39);
__storeI64($l7 + 68720, $l56);
__storeI64($l7 + 68712, $l57);
$l3 = 0;
__storeI32($l7 + 68708, 0);
__storeI32($l7 + 68704, $l47);
__storeI64($l7 + 68696, $l55);
__storeI64($l7 + 68688, $l29);
__storeI32($l7 + 68684, 0);
__storeI32($l7 + 68680, $l50);
__storeI64($l7 + 68672, $l54);
__storeI64($l7 + 68664, $l22);
__storeI32($l7 + 68660, 0);
__storeI32($l7 + 68656, $l24);
__storeF64($l7 + 68768, $l18);
__storeF64($l7 + 68752, $l18 + $l20);
__storeI328($l7 + 68890, $l46);
__storeI328($l7 + 68889, $l25);
__storeF64($l7 + 68800, $l62);
__storeF64($l7 + 68808, $l60);
__storeF64($l7 + 68816, $l59);
__storeI64($l7 + 68824, $l13);
__storeI32($l7 + 68872, $l14);
__storeF64($l7 + 68832, $l19);
__storeI64($l7 + 68840, $l9);
__storeI328($l7 + 68892, $l23);
__storeI328($l7 + 68891, 1);
__storeI64($l7 + 68848, 0);
__storeI64($l7 + 68856, $l58);
__storeI32($l7 + 68884, $l10);
__storeI328($l7 + 68893, $l41);
__storeI64($l7 + 68876, -1);
__storeI64($l7 + 68864, 0);
F349::run(($l7 + 63256) & 0xFFFFFFFF, ($l7 + 68896) & 0xFFFFFFFF, $l5, ($l7 + 47528) & 0xFFFFFFFF);
F543::run(($l7 + 63256) & 0xFFFFFFFF, $l6);
__copy($__bloodpdfEngineM, ($l7 + 36248) & 0xFFFFFFFF, ($l7 + 63256) & 0xFFFFFFFF, 5640);
} while (false);
F394::run(($l7 + 56496) & 0xFFFFFFFF);
do {
$t537 = $l3;
if ($t537) { break 1; }
__copy($__bloodpdfEngineM, ($l7 + 41888) & 0xFFFFFFFF, ($l7 + 36248) & 0xFFFFFFFF, 5640);
F347::run(($l7 + 41888) & 0xFFFFFFFF, $l16);
F607::run(($l7 + 35136) & 0xFFFFFFFF, ($l7 + 41888) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l7 + 17728) & 0xFFFFFFFF, ($l7 + 35136) & 0xFFFFFFFF, 560);
F608::run(($l7 + 17728) & 0xFFFFFFFF, ($l7 + 35136) & 0xFFFFFFFF);
do {
$t538 = __loadI328U($l7 + 17728);
$t539 = ($t538 === 0);
if ($t539) { break 1; }
$l3 = ($l7 + 35144) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l7 + 35976) & 0xFFFFFFFF, $l3, 272);
__fill($__bloodpdfEngineM, $l3, 0, 272);
$t540 = __loadI64($l7 + 35432);
__storeI64($l7 + 35968, $t540);
$t541 = __loadI64($l7 + 35424);
__storeI64($l7 + 35960, $t541);
$t542 = __loadI64($l7 + 35416);
__storeI64($l7 + 35952, $t542);
__storeI64($l7 + 35416, 0);
__storeI64($l7 + 35424, 0);
__storeI64($l7 + 35432, 0);
$l3 = ($l7 + 35440) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l7 + 35824) & 0xFFFFFFFF, $l3, 128);
__fill($__bloodpdfEngineM, $l3, 0, 128);
$l3 = ($l7 + 35568) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l7 + 35696) & 0xFFFFFFFF, $l3, 128);
__fill($__bloodpdfEngineM, $l3, 0, 128);
F609::run($l26, ($l7 + 35976) & 0xFFFFFFFF, $l4);
do {
$t543 = __loadI64($l7 + 55704);
$t544 = ($t543 === 0);
if ($t544) { break 1; }
$t545 = __loadI6432U($l7 + 55688);
F70::run($t545);
} while (false);
$t546 = __loadI64($l7 + 35968);
__storeI64($l30 + 16, $t546);
$t547 = __loadI64($l7 + 35960);
__storeI64($l30 + 8, $t547);
$t548 = __loadI64($l7 + 35952);
__storeI64($l30, $t548);
F451::run($l28);
__copy($__bloodpdfEngineM, $l28, ($l7 + 35824) & 0xFFFFFFFF, 128);
F451::run($l2);
__copy($__bloodpdfEngineM, $l2, ($l7 + 35696) & 0xFFFFFFFF, 128);
$t549 = __loadI64($l4);
F610::run(($l7 + 53432) & 0xFFFFFFFF, $t549);
} while (false);
__copy($__bloodpdfEngineM, ((($l7 + 14929) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF, ($l7 + 53432) & 0xFFFFFFFF, 2792);
do {
$t550 = __loadI328U($l0 + 5648);
$t551 = ($t550 !== 1);
if ($t551) { break 1; }
F611::run(($l0 + 5648) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 5648, 1);
__copy($__bloodpdfEngineM, ($l0 + 5649) & 0xFFFFFFFF, ($l7 + 14929) & 0xFFFFFFFF, 2799);
__copy($__bloodpdfEngineM, ((($l7 + 9282) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF, ($l7 + 41888) & 0xFFFFFFFF, 5640);
do {
$t552 = __loadI328U($l0);
$t553 = ($t552 !== 1);
if ($t553) { break 1; }
F530::run($l0);
} while (false);
__storeI328($l0, 1);
__copy($__bloodpdfEngineM, ($l0 + 1) & 0xFFFFFFFF, ($l7 + 9282) & 0xFFFFFFFF, 5647);
$t554 = __loadI32($l0 + 12792);
$t555 = __loadI64($l0 + 12800);
$t556 = __loadI64($l0 + 12808);
F439::run($t554, $t555, $t556);
__storeI32($l0 + 12896, $l1);
$t557 = __loadI64($l7 + 47544);
__storeI64($l0 + 12808, $t557);
$t558 = __loadI64($l7 + 47536);
__storeI64($l0 + 12800, $t558);
$t559 = __loadI64($l7 + 47528);
__storeI64($l0 + 12792, $t559);
$t560 = __loadI64($l4);
__storeI64($l0 + 12760, $t560);
$t561 = __loadI64($l4 + 8);
__storeI64($l0 + 12768, $t561);
$t562 = __loadI64($l4 + 16);
__storeI64($l0 + 12776, $t562);
$t563 = __loadI64($l4 + 24);
__storeI64($l0 + 12784, $t563);
do {
$t564 = __loadI64($l0 + 12080);
$t565 = ($t564 < 1);
if ($t565) { break 1; }
F61::run(($l0 + 12064) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 12068, 0);
__storeI32($l0 + 12064, 309776);
__storeI64($l0 + 12076, 0);
__storeI32($l0 + 12084, 0);
__storeI328($l0 + 12905, 1);
break 2;
} while (false);
$t566 = __loadI32($l7 + 47528);
$t567 = __loadI64($l7 + 47536);
$t568 = __loadI64($l7 + 47544);
F439::run($t566, $t567, $t568);
F541::run(($l7 + 53432) & 0xFFFFFFFF);
} while (false);
do {
$t569 = __loadI328U($l0 + 12905);
$t570 = $t569;
if ($t570) { break 1; }
do {
$t571 = __loadI328U($l0 + 12272);
$t572 = ($t571 !== 1);
if ($t572) { break 1; }
F606::run(($l0 + 12272) & 0xFFFFFFFF);
} while (false);
__storeI328($l0 + 11046, 1);
__storeI328($l0 + 12272, 0);
F602::run($l5);
} while (false);
F497::run(($l7 + 47656) & 0xFFFFFFFF);
$t573 = __loadI328U($l7 + 35136);
$t574 = ($t573 !== 1);
if ($t574) { break 2; }
F612::run(($l7 + 35136) & 0xFFFFFFFF);
break 2;
} while (false);
F41::run(348447485, 935);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l7 + 75264) & 0xFFFFFFFF;
}
}
