<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F587 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0.0;
$l12 = 0.0;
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
$l25 = 0;
$l8 = ($__bloodpdfEngineG0 - 8576) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
__fill($__bloodpdfEngineM, ($l8 + 5248) & 0xFFFFFFFF, 0, 3304);
$l9 = ($l0 + 1360) & 0xFFFFFFFF;
$t0 = F581::run($l9);
$l10 = $t0;
F437::run(($l8 + 3336) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l8 + 4696) & 0xFFFFFFFF, $l9, 272);
__copy($__bloodpdfEngineM, $l9, ($l8 + 3336) & 0xFFFFFFFF, 272);
F586::run(($l8 + 3336) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l8 + 1976) & 0xFFFFFFFF, $l0, 1360);
__copy($__bloodpdfEngineM, $l0, ($l8 + 3336) & 0xFFFFFFFF, 1360);
__copy($__bloodpdfEngineM, ($l8 + 3336) & 0xFFFFFFFF, $l3, 96);
__fill($__bloodpdfEngineM, $l3, 0, 80);
__storeI64($l3 + 88, 4194304);
__storeI64($l3 + 80, 32);
$t1 = __loadF64($l0 + 1904);
$l11 = $t1;
$t2 = __loadF64($l0 + 1912);
$l12 = $t2;
F438::run(($l8 + 5248) & 0xFFFFFFFF, ($l8 + 4696) & 0xFFFFFFFF, ($l8 + 1976) & 0xFFFFFFFF, ($l8 + 3336) & 0xFFFFFFFF, $l11, $l12);
__storeI64($l8 + 8024, 0);
__storeI64($l8 + 8032, 0);
__storeF64($l8 + 8048, (\floor((__fdiv($l12, (0.75))))) * (0.75));
__storeF64($l8 + 8040, (\floor((__fdiv($l11, (0.75))))) * (0.75));
$t3 = __loadI64($l0 + 1880);
$l13 = $t3;
__storeI64($l0 + 1880, 0);
$t4 = __loadI64($l0 + 1888);
$l14 = $t4;
__storeI64($l0 + 1888, 0);
$t5 = __loadI64($l0 + 1896);
$l15 = $t5;
__storeI64($l0 + 1896, 0);
__storeI64($l8 + 3352, $l15);
__storeI64($l8 + 3344, $l14);
__storeI64($l8 + 3336, $l13);
$t6 = __loadI32($l8 + 8104);
$t7 = __loadI64($l8 + 8112);
$t8 = __loadI64($l8 + 8120);
F439::run($t6, $t7, $t8);
$t9 = __loadI64($l8 + 3352);
__storeI64($l8 + 8120, $t9);
$t10 = __loadI64($l8 + 3344);
__storeI64($l8 + 8112, $t10);
$t11 = __loadI64($l8 + 3336);
__storeI64($l8 + 8104, $t11);
$l16 = ($l0 + 1632) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l8 + 3336) & 0xFFFFFFFF, $l16, 128);
__fill($__bloodpdfEngineM, $l16, 0, 128);
$l17 = ($l8 + 7304) & 0xFFFFFFFF;
F440::run($l17);
__copy($__bloodpdfEngineM, $l17, ($l8 + 3336) & 0xFFFFFFFF, 128);
__storeI64($l8 + 4972, 0);
__storeI32($l8 + 4968, 309776);
__storeI64($l8 + 4980, 0);
__storeI32($l8 + 4988, 0);
F170::run(($l8 + 5144) & 0xFFFFFFFF, ($l8 + 5248) & 0xFFFFFFFF, $l2, $l10, $l11, $l12, ($l8 + 4968) & 0xFFFFFFFF, 0, 0.0);
do {
$t12 = __loadI64($l8 + 4984);
$t13 = ($t12 < 1);
if ($t13) { break 1; }
F61::run(($l8 + 4968) & 0xFFFFFFFF);
} while (false);
$t14 = F588::run(($l8 + 5248) & 0xFFFFFFFF, $l2, $l10, ($l8 + 5144) & 0xFFFFFFFF);
$t15 = __loadI32($l8 + 8080);
$t16 = __loadI64($l8 + 8088);
$t17 = __loadI64($l8 + 8096);
F445::run($t15, $t16, $t17);
__storeI64($l8 + 8096, 0);
__storeI64($l8 + 8088, 0);
__storeI64($l8 + 8080, 0);
$t18 = __loadI32($l8 + 8152);
$t19 = __loadI64($l8 + 8160);
$t20 = __loadI64($l8 + 8168);
F446::run($t18, $t19, $t20);
__storeI64($l8 + 8168, 0);
__storeI64($l8 + 8160, 0);
__storeI64($l8 + 8152, 0);
$t21 = __loadI32($l8 + 8176);
$t22 = __loadI64($l8 + 8184);
$t23 = __loadI64($l8 + 8192);
F446::run($t21, $t22, $t23);
__storeI64($l8 + 8192, 0);
__storeI64($l8 + 8184, 0);
__storeI64($l8 + 8176, 0);
$l10 = ($l8 + 8200) & 0xFFFFFFFF;
do {
$t24 = __loadI64($l8 + 8216);
$t25 = ($t24 === 0);
if ($t25) { break 1; }
$t26 = __loadI6432U($l8 + 8200);
F70::run($t26);
} while (false);
__storeI64($l10 + 16, 0);
__storeI64($l10 + 8, 0);
__storeI64($l10, 0);
$l10 = ($l8 + 8224) & 0xFFFFFFFF;
do {
$t27 = __loadI64($l8 + 8240);
$t28 = ($t27 === 0);
if ($t28) { break 1; }
$t29 = __loadI6432U($l8 + 8224);
F70::run($t29);
} while (false);
__storeI64($l10 + 16, 0);
__storeI64($l10 + 8, 0);
__storeI64($l10, 0);
$t30 = __loadI32($l8 + 8248);
$t31 = __loadI64($l8 + 8256);
$t32 = __loadI64($l8 + 8264);
F443::run($t30, $t31, $t32);
__storeI64($l8 + 8264, 0);
__storeI64($l8 + 8256, 0);
__storeI64($l8 + 8248, 0);
$t33 = __loadI32($l8 + 8272);
$t34 = __loadI64($l8 + 8280);
$t35 = __loadI64($l8 + 8288);
F447::run($t33, $t34, $t35);
__storeI64($l8 + 8288, 0);
__storeI64($l8 + 8280, 0);
__storeI64($l8 + 8272, 0);
$t36 = __loadI32($l8 + 8320);
$t37 = __loadI64($l8 + 8328);
$t38 = __loadI64($l8 + 8336);
F448::run($t36, $t37, $t38);
__storeI64($l8 + 8336, 0);
__storeI64($l8 + 8328, 0);
__storeI64($l8 + 8320, 0);
$l10 = ($l8 + 8344) & 0xFFFFFFFF;
do {
$t39 = __loadI64($l8 + 8360);
$t40 = ($t39 === 0);
if ($t40) { break 1; }
$t41 = __loadI6432U($l8 + 8344);
F70::run($t41);
} while (false);
$l18 = ($l0 + 1880) & 0xFFFFFFFF;
$l19 = ($l8 + 8104) & 0xFFFFFFFF;
$l13 = 0;
__storeI64($l10 + 16, 0);
__storeI64($l10 + 8, 0);
__storeI64($l10, 0);
$t42 = __loadI32($l8 + 8368);
$t43 = __loadI64($l8 + 8376);
$t44 = __loadI64($l8 + 8384);
F375::run($t42, $t43, $t44);
__storeI64($l8 + 8384, 0);
__storeI64($l8 + 8376, 0);
__storeI64($l8 + 8368, 0);
$t45 = __loadI32($l8 + 8392);
$t46 = __loadI64($l8 + 8400);
$t47 = __loadI64($l8 + 8408);
F373::run($t45, $t46, $t47);
__storeI64($l8 + 8408, 0);
__storeI64($l8 + 8400, 0);
__storeI64($l8 + 8392, 0);
$t48 = __loadI32($l8 + 8416);
$t49 = __loadI64($l8 + 8424);
$t50 = __loadI64($l8 + 8432);
F449::run($t48, $t49, $t50);
__storeI64($l8 + 8432, 0);
__storeI64($l8 + 8424, 0);
__storeI64($l8 + 8416, 0);
$t51 = __loadI32($l8 + 8056);
$t52 = __loadI64($l8 + 8064);
$l14 = $t52;
F589::run(($l8 + 5144) & 0xFFFFFFFF, (($l14 === 0)) ? 437376 : $t51, $l14, $l4, $l6, 0);
$l20 = ($l8 + 8128) & 0xFFFFFFFF;
$l21 = ($l8 + 8056) & 0xFFFFFFFF;
$t53 = __loadI64($l8 + 8136);
$l15 = $t53;
$l10 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t54 = ($l15 === $l13);
if ($t54) { break 2; }
$t55 = __loadI64($l8 + 8136);
$t56 = !__ltu64($l13, $t55);
if ($t56) { break 3; }
$t57 = __loadI32($l8 + 8128);
$t58 = __loadI32($l8 + 8056);
$t59 = __loadI64($l8 + 8064);
$l14 = $t59;
F589::run(($t57 + $l10) & 0xFFFFFFFF, (($l14 === 0)) ? 437376 : $t58, $l14, $l4, $l6, 0);
$l10 = ($l10 + 104) & 0xFFFFFFFF;
$l13 = __add64($l13, 1);
continue 1;
}
} while (false);
$t60 = __loadI64($l5 + 8);
$l22 = $t60;
F68::run(($l8 + 40) & 0xFFFFFFFF, 0, 0, 0, 104, 3370248105);
$t61 = __loadI64($l8 + 48);
$l23 = $t61;
$t62 = __loadI32($l8 + 40);
$l4 = $t62;
__copy($__bloodpdfEngineM, $l4, ($l8 + 5144) & 0xFFFFFFFF, 104);
$t63 = __loadI64($l8 + 8136);
$l15 = $t63;
$t64 = __loadI32($l8 + 8128);
$l6 = $t64;
__storeI64($l20 + 8, 0);
$t65 = __loadI64($l8 + 8144);
$l24 = $t65;
__storeI64($l20 + 16, 0);
__storeI64($l20, 0);
__storeI32($l8 + 5124, 0);
__storeI32($l8 + 5120, $l4);
$l10 = 104;
$l13 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l14 = __add64($l13, 1);
$t66 = ($l15 === $l13);
if ($t66) { break 2; }
__copy($__bloodpdfEngineM, ($l8 + 5016) & 0xFFFFFFFF, ((($l6 + $l10) & 0xFFFFFFFF) + 4294967192) & 0xFFFFFFFF, 104);
do {
$t67 = ($l24 !== 0);
if ($t67) { break 1; }
F140::run(($l8 + 5016) & 0xFFFFFFFF);
} while (false);
do {
$t68 = __ltu64($l14, $l23);
if ($t68) { break 1; }
F68::run(($l8 + 24) & 0xFFFFFFFF, $l4, $l14, $l23, 104, 3370248105);
__storeI64($l8 + 5120, 0);
$t69 = __loadI32($l8 + 24);
$l4 = $t69;
__storeI32($l8 + 5120, $l4);
$t70 = __loadI64($l8 + 32);
$l23 = $t70;
} while (false);
__copy($__bloodpdfEngineM, ($l4 + $l10) & 0xFFFFFFFF, ($l8 + 5016) & 0xFFFFFFFF, 104);
$l10 = ($l10 + 104) & 0xFFFFFFFF;
$l13 = $l14;
continue 1;
}
} while (false);
$t71 = __loadI64(0 + 437080);
$l13 = $t71;
$l25 = $l13 & 4294967295;
__storeI64(0 + 437080, ((($l25 === 4294967295)) ? 4294967295 : (__add64($l25, 1))) | ($l13 & -4294967296));
__storeI64($l8 + 5128, $l14);
__storeI64($l8 + 5136, $l23);
F142::run($l6, ($l6) ? ((($l24 === 0)) ? $l15 : 0) : $l15, $l24);
__storeI6432(0 + 437080, $l13);
$t72 = __loadI64($l8 + 8112);
F590::run($l5, ($l8 + 5120) & 0xFFFFFFFF, ($l8 + 5248) & 0xFFFFFFFF, ($l8 + 7128) & 0xFFFFFFFF, ($l8 + 6880) & 0xFFFFFFFF, $l21, $l2, $t72);
$t73 = __loadI32($l8 + 8056);
$t74 = __loadI64($l8 + 8064);
$t75 = __loadI64($l8 + 8072);
F412::run($t73, $t74, $t75);
__storeI64($l21 + 16, 0);
__storeI64($l21 + 8, 0);
__storeI64($l21, 0);
$t76 = __loadI64($l5 + 8);
$l13 = $t76;
$l14 = __sub64($l13, $l22);
$l13 = (__ltu64($l13, $l14)) ? 0 : $l14;
$l10 = __mul32((($l22 & 0xFFFFFFFF)), 584);
$l4 = ($l8 + 1944) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t77 = ($l13 === 0);
if ($t77) { break 2; }
do {
do {
$t78 = __loadI32($l5);
$l21 = $t78;
$l6 = ($l21 + $l10) & 0xFFFFFFFF;
$t79 = __loadI328U($l6);
$t80 = ($t79 !== 24);
if ($t80) { break 1; }
$t81 = __loadI32((($l6 + 8) & 0xFFFFFFFF));
$l2 = $t81;
$l20 = ($l2 + $l1) & 0xFFFFFFFF;
$t82 = ($l20 < $l2);
if ($t82) { break 2; }
$t83 = __loadI64((($l6 + 40) & 0xFFFFFFFF));
__storeI64($l4 + 24, $t83);
$t84 = __loadI64((($l6 + 32) & 0xFFFFFFFF));
__storeI64($l4 + 16, $t84);
$t85 = __loadI64((($l6 + 24) & 0xFFFFFFFF));
__storeI64($l4 + 8, $t85);
$t86 = __loadI64((($l6 + 16) & 0xFFFFFFFF));
__storeI64($l4, $t86);
do {
$t87 = __loadI64($l5 + 16);
$t88 = ($t87 !== 0);
if ($t88) { break 1; }
__storeI64($l8 + 8552, 0);
__storeI64($l8 + 8568, 0);
__storeI32($l8 + 8552, $l21);
$t89 = __loadI64($l5 + 8);
$l14 = $t89;
__storeI64($l8 + 8560, $l14);
F591::run(($l8 + 8552) & 0xFFFFFFFF, $l14, $l14, 3370248105);
$t90 = __loadI32($l8 + 8552);
$l21 = $t90;
__storeI32($l5, $l21);
$t91 = __loadI64($l8 + 8560);
__storeI64($l5 + 8, $t91);
$t92 = __loadI64($l8 + 8568);
__storeI64($l5 + 16, $t92);
} while (false);
$l6 = ($l21 + $l10) & 0xFFFFFFFF;
F592::run($l6);
__storeI32((($l6 + 8) & 0xFFFFFFFF), $l20);
__storeI328($l6, 24);
__copy($__bloodpdfEngineM, ($l6 + 12) & 0xFFFFFFFF, ($l8 + 1940) & 0xFFFFFFFF, 36);
} while (false);
$l13 = __add64($l13, -1);
$l10 = ($l10 + 584) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F38::run(1685124052, 129);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t93 = __loadI328U($l8 + 8536);
$t94 = __loadI328U($l8 + 8537);
F549::run($t93, $t94, $l7);
$t95 = __loadI32($l8 + 8296);
$l4 = $t95;
__storeI64($l8 + 8296, 0);
$t96 = __loadI64($l8 + 8304);
$l15 = $t96;
__storeI64($l8 + 8304, 0);
$t97 = __loadI64($l8 + 8312);
$l24 = $t97;
__storeI64($l8 + 8312, 0);
$t98 = __loadI64($l7 + 8);
$l22 = $t98;
$l5 = __mul32((($l22 & 0xFFFFFFFF)), 24);
$t99 = __loadI64($l7 + 16);
$l23 = $t99;
$l10 = 0;
$l13 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t100 = ($l15 === $l13);
if ($t100) { break 2; }
$l6 = ($l4 + $l10) & 0xFFFFFFFF;
$t101 = __loadI64($l6 + 16);
__storeI64($l8 + 5008, $t101);
$t102 = __loadI64($l6 + 8);
__storeI64($l8 + 5000, $t102);
$t103 = __loadI64($l6);
__storeI64($l8 + 4992, $t103);
do {
$t104 = ($l24 !== 0);
if ($t104) { break 1; }
do {
$t105 = __loadI64($l8 + 5008);
$l14 = $t105;
$t106 = ($l14 > 0);
if ($t106) { break 1; }
$t107 = ($l14 !== -5764607523034234880);
if ($t107) { break 2; }
} while (false);
F179::run(($l8 + 4992) & 0xFFFFFFFF);
} while (false);
$t108 = __loadI32($l7);
$l6 = $t108;
do {
$l14 = __add64($l22, $l13);
$t109 = __ltu64($l14, $l23);
if ($t109) { break 1; }
F68::run(($l8 + 8) & 0xFFFFFFFF, $l6, $l14, $l23, 24, 3370248105);
$t110 = __loadI32($l8 + 8);
$l6 = $t110;
$t111 = __loadI64($l8 + 16);
$l23 = $t111;
__storeI64($l7, 0);
__storeI64($l7 + 16, $l23);
__storeI32($l7, $l6);
} while (false);
$l6 = ((($l6 + $l5) & 0xFFFFFFFF) + $l10) & 0xFFFFFFFF;
$t112 = __loadI64($l8 + 5008);
__storeI64($l6 + 16, $t112);
$t113 = __loadI64($l8 + 5000);
__storeI64($l6 + 8, $t113);
$t114 = __loadI64($l8 + 4992);
__storeI64($l6, $t114);
__storeI64($l7 + 8, __add64($l14, 1));
$l13 = __add64($l13, 1);
$l10 = ($l10 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t115 = __loadI64(0 + 437080);
$l13 = $t115;
$l14 = $l13 & 4294967295;
__storeI64(0 + 437080, ((($l14 === 4294967295)) ? 4294967295 : (__add64($l14, 1))) | ($l13 & -4294967296));
F69::run($l4, ($l4) ? ((($l24 === 0)) ? $l15 : 0) : $l15, $l24);
__storeI6432(0 + 437080, $l13);
$l10 = ($l8 + 7688) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l8 + 1840) & 0xFFFFFFFF, $l10, 96);
__fill($__bloodpdfEngineM, $l10, 0, 96);
F593::run($l3);
__copy($__bloodpdfEngineM, $l3, ($l8 + 1840) & 0xFFFFFFFF, 96);
$l10 = ((($l8 + 5248) & 0xFFFFFFFF) + 1360) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l8 + 1568) & 0xFFFFFFFF, $l10, 272);
__fill($__bloodpdfEngineM, $l10, 0, 272);
F450::run($l9);
__copy($__bloodpdfEngineM, $l9, ($l8 + 1568) & 0xFFFFFFFF, 272);
__copy($__bloodpdfEngineM, ($l8 + 208) & 0xFFFFFFFF, ($l8 + 5248) & 0xFFFFFFFF, 1360);
__fill($__bloodpdfEngineM, ($l8 + 5248) & 0xFFFFFFFF, 0, 1360);
F498::run($l0);
__copy($__bloodpdfEngineM, $l0, ($l8 + 208) & 0xFFFFFFFF, 1360);
$t116 = __loadI64($l19);
$l13 = $t116;
__storeI64($l19, 0);
$t117 = __loadI64($l19 + 8);
$l14 = $t117;
__storeI64($l19 + 8, 0);
$t118 = __loadI64($l19 + 16);
$l15 = $t118;
__storeI64($l19 + 16, 0);
__storeI64($l8 + 200, $l15);
__storeI64($l8 + 192, $l14);
__storeI64($l8 + 184, $l13);
$t119 = __loadI32($l0 + 1880);
$t120 = __loadI64($l0 + 1888);
$t121 = __loadI64($l0 + 1896);
F439::run($t119, $t120, $t121);
$t122 = __loadI64($l8 + 200);
__storeI64($l18 + 16, $t122);
$t123 = __loadI64($l8 + 192);
__storeI64($l18 + 8, $t123);
$t124 = __loadI64($l8 + 184);
__storeI64($l18, $t124);
__copy($__bloodpdfEngineM, ($l8 + 56) & 0xFFFFFFFF, $l17, 128);
__fill($__bloodpdfEngineM, $l17, 0, 128);
F440::run($l16);
__copy($__bloodpdfEngineM, $l16, ($l8 + 56) & 0xFFFFFFFF, 128);
F452::run(($l8 + 5248) & 0xFFFFFFFF);
$__bloodpdfEngineG0 = ($l8 + 8576) & 0xFFFFFFFF;
return;
} while (false);
F41::run(1685124052, 78);
throw new \RuntimeException('wasm trap: unreachable');
}
}
