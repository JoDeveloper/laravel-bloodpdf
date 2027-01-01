<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F412 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l4 = ($__bloodpdfEngineG0 - 144) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F738::run($l0, $l1, $l2, $l3);
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = __loadI32($l1 + 92);
$l5 = $t0;
$t1 = ($l5 === 4294967295);
if ($t1) { break 1; }
$t2 = __loadI64($l0 + 6312);
$l6 = $l5;
$t3 = !__ltu64($l6, $t2);
if ($t3) { break 1; }
F739::run($l0, $l1, $l2, $l3);
$t4 = __loadI64($l0 + 6336);
$l7 = $l2;
$t5 = !__ltu64($l7, $t4);
if ($t5) { break 2; }
$t6 = __loadI64($l0 + 6312);
$t7 = !__ltu64($l6, $t6);
if ($t7) { break 3; }
$t8 = __loadI32($l0 + 6328);
$l1 = ($t8 + (__mul32($l2, 920))) & 0xFFFFFFFF;
$t9 = __loadF64($l1 + 864);
$l8 = $t9;
$t10 = __loadF64($l1 + 816);
$l9 = $t10;
do {
$t11 = __loadI32($l0 + 6304);
$l1 = ($t11 + (__mul32($l5, 696))) & 0xFFFFFFFF;
$t12 = __loadI64((($l1 + 536) & 0xFFFFFFFF));
$t13 = ($t12 === 0);
if ($t13) { break 1; }
$t14 = __loadI64($l0 + 6672);
$t15 = ($t14 === 0);
if ($t15) { break 1; }
$t16 = __loadI64((($l1 + 544) & 0xFFFFFFFF));
__storeI64($l4 + 112, $t16);
$t17 = __loadI64((($l1 + 536) & 0xFFFFFFFF));
__storeI64($l4 + 104, $t17);
$t18 = __loadI64((($l1 + 528) & 0xFFFFFFFF));
__storeI64($l4 + 96, $t18);
F503::run(($l4 + 96) & 0xFFFFFFFF);
$t19 = __loadI32($l4 + 96);
$l1 = $t19;
$t20 = __loadI64($l4 + 104);
$l10 = $t20;
F554::run($l0, (($l10 === 0)) ? 1298368 : $l1, $l10, $l2, 0);
$t21 = __loadI64($l4 + 112);
$t22 = ($t21 === 0);
if ($t22) { break 1; }
F85::run($l1);
} while (false);
$t23 = __loadI64($l0 + 6312);
$t24 = !__ltu64($l6, $t23);
if ($t24) { break 4; }
do {
$t25 = __loadI32($l0 + 6304);
$t26 = __loadI32((((($t25 + (__mul32($l5, 696))) & 0xFFFFFFFF) + 684) & 0xFFFFFFFF));
$l1 = $t26;
$t27 = ($l1 === 4294967295);
if ($t27) { break 1; }
$t28 = __loadI64($l0 + 6720);
$t29 = !__ltu64($l1, $t28);
if ($t29) { break 1; }
$t30 = __loadI64($l0 + 6336);
$l11 = $t30;
$t31 = !__ltu64($l7, $l11);
if ($t31) { break 1; }
$t32 = __loadI32($l0 + 6712);
$l12 = ($t32 + (__mul32($l1, 136))) & 0xFFFFFFFF;
$t33 = __loadI64((($l12 + 104) & 0xFFFFFFFF));
__storeI64($l4 + 72, $t33);
$t34 = __loadI64((($l12 + 112) & 0xFFFFFFFF));
__storeI64($l4 + 80, $t34);
$t35 = __loadI64((($l12 + 120) & 0xFFFFFFFF));
$l10 = $t35;
__storeI64($l4 + 88, $l10);
do {
do {
$t36 = ($l10 > 0);
if ($t36) { break 1; }
$t37 = ($l10 !== -5764607523034234880);
if ($t37) { break 2; }
} while (false);
F73::run(($l4 + 72) & 0xFFFFFFFF);
} while (false);
do {
$t38 = __loadI32($l0 + 6328);
$l12 = $t38;
$l13 = ($l12 + (__mul32($l2, 920))) & 0xFFFFFFFF;
$t39 = __loadI32((($l13 + 688) & 0xFFFFFFFF));
$t40 = __loadI64((($l13 + 696) & 0xFFFFFFFF));
$l10 = $t40;
$t41 = F740::run((($l10 === 0)) ? 1298368 : $t39, $l10, ($l4 + 72) & 0xFFFFFFFF);
$t42 = $t41 & 1;
if ($t42) { break 1; }
do {
$t43 = __loadI64($l0 + 6344);
$t44 = ($t43 !== 0);
if ($t44) { break 1; }
__storeI64($l4 + 136, 0);
__storeI64($l4 + 128, $l11);
__storeI32($l4 + 124, 0);
__storeI32($l4 + 120, $l12);
F561::run(($l4 + 120) & 0xFFFFFFFF, $l11, $l11, 1492305251);
$t45 = __loadI32($l4 + 120);
$l12 = $t45;
$t46 = __loadI64($l4 + 128);
$l11 = $t46;
$t47 = __loadI64($l4 + 136);
__storeI64($l0 + 6344, $t47);
__storeI64($l0 + 6336, $l11);
__storeI32($l0 + 6332, 0);
__storeI32($l0 + 6328, $l12);
} while (false);
F71::run(((($l12 + (__mul32($l2, 920))) & 0xFFFFFFFF) + 688) & 0xFFFFFFFF, ($l4 + 72) & 0xFFFFFFFF, $l1);
} while (false);
$t48 = !__ltu64($l7, $l11);
if ($t48) { break 6; }
do {
$t49 = __loadI64($l0 + 6344);
$t50 = ($t49 !== 0);
if ($t50) { break 1; }
__storeI64($l4 + 136, 0);
__storeI64($l4 + 128, $l11);
__storeI32($l4 + 124, 0);
__storeI32($l4 + 120, $l12);
F561::run(($l4 + 120) & 0xFFFFFFFF, $l11, $l11, 1492305251);
$t51 = __loadI32($l4 + 120);
$l12 = $t51;
$t52 = __loadI64($l4 + 128);
$l7 = $t52;
$t53 = __loadI64($l4 + 136);
__storeI64($l0 + 6344, $t53);
__storeI64($l0 + 6336, $l7);
__storeI32($l0 + 6332, 0);
__storeI32($l0 + 6328, $l12);
} while (false);
F71::run(((($l12 + (__mul32($l2, 920))) & 0xFFFFFFFF) + 712) & 0xFFFFFFFF, ($l4 + 72) & 0xFFFFFFFF, $l1);
$t54 = __loadI64($l4 + 88);
$t55 = ($t54 < 1);
if ($t55) { break 1; }
F64::run(($l4 + 72) & 0xFFFFFFFF);
} while (false);
$t56 = __loadI64($l0 + 6312);
$l7 = $t56;
$t57 = !__ltu64($l6, $l7);
if ($t57) { break 6; }
$l9 = ((1.0) - $l8) * $l9;
do {
$t58 = __loadI32($l0 + 6304);
$l1 = ($t58 + (__mul32($l5, 696))) & 0xFFFFFFFF;
$t59 = __loadI64((($l1 + 304) & 0xFFFFFFFF));
$l10 = $t59;
$t60 = __loadI64((($l1 + 296) & 0xFFFFFFFF));
$t61 = (((($l10 < -6917529027641081856)) ? ((__shru64($l10, 56)) & 31) : $t60) === 0);
if ($t61) { break 1; }
$l12 = ($l0 + 6176) & 0xFFFFFFFF;
$t62 = F741::run($l12, ($l1 + 288) & 0xFFFFFFFF);
$t63 = $t62 & 1;
if ($t63) { break 1; }
$t64 = __loadI32($l0 + 6432);
$l13 = $t64;
$t65 = F74::run(($l0 + 6424) & 0xFFFFFFFF, 16, 1492305251);
$l1 = $t65;
__storeI32($l1 + 8, $l2);
__storeF64($l1, ($l3 * $l8) + $l9);
$t66 = __loadI64($l0 + 6312);
$t67 = !__ltu64($l6, $t66);
if ($t67) { break 8; }
$t68 = __loadI32($l0 + 6304);
$l1 = ($t68 + (__mul32($l5, 696))) & 0xFFFFFFFF;
$t69 = __loadI64((($l1 + 288) & 0xFFFFFFFF));
__storeI64($l4 + 48, $t69);
$t70 = __loadI64((($l1 + 296) & 0xFFFFFFFF));
__storeI64($l4 + 56, $t70);
$t71 = __loadI64((($l1 + 304) & 0xFFFFFFFF));
$l7 = $t71;
__storeI64($l4 + 64, $l7);
do {
do {
$t72 = ($l7 > 0);
if ($t72) { break 1; }
$t73 = ($l7 !== -5764607523034234880);
if ($t73) { break 2; }
} while (false);
F73::run(($l4 + 48) & 0xFFFFFFFF);
$t74 = __loadI64($l4 + 64);
$l7 = $t74;
} while (false);
$t75 = __loadI32($l4 + 48);
$t76 = __loadI32($l4 + 52);
$t77 = __loadI64($l4 + 56);
F384::run($l12, $t75, $t76, $t77, $l7, $l13);
$t78 = __loadI64($l0 + 6312);
$l7 = $t78;
} while (false);
$t79 = !__ltu64($l6, $l7);
if ($t79) { break 8; }
$t80 = __loadI32($l0 + 6304);
$l1 = ($t80 + (__mul32($l5, 696))) & 0xFFFFFFFF;
$t81 = __loadI328U($l1 + 690);
$l5 = $t81;
$t82 = ($l5 === 0);
if ($t82) { break 1; }
$l12 = ($l1 + 376) & 0xFFFFFFFF;
$t83 = __loadI64($l12);
$l6 = $t83;
$l13 = ($l1 + 368) & 0xFFFFFFFF;
$t84 = __loadI64($l13);
$t85 = (((($l6 < -6917529027641081856)) ? ((__shru64($l6, 56)) & 31) : $t84) === 0);
if ($t85) { break 1; }
$t86 = __loadI64($l12);
$l6 = $t86;
__storeI64($l4 + 24, $l6);
$t87 = __loadI64($l13);
__storeI64($l4 + 16, $t87);
$t88 = __loadI64((($l1 + 360) & 0xFFFFFFFF));
__storeI64($l4 + 8, $t88);
$l3 = ($l3 * $l8) + $l9;
do {
do {
$t89 = ($l6 > 0);
if ($t89) { break 1; }
$t90 = ($l6 !== -5764607523034234880);
if ($t90) { break 2; }
} while (false);
F73::run(($l4 + 8) & 0xFFFFFFFF);
} while (false);
__storeI328($l4 + 45, $l5);
__storeI32($l4 + 40, $l2);
__storeF64($l4 + 32, $l3);
$t91 = __loadI328U((($l1 + 689) & 0xFFFFFFFF));
__storeI328($l4 + 44, $t91);
$t92 = F74::run(($l0 + 6448) & 0xFFFFFFFF, 40, 1492305251);
__copy($__bloodpdfEngineM, $t92, ($l4 + 8) & 0xFFFFFFFF, 40);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 144) & 0xFFFFFFFF;
return;
} while (false);
F48::run(746152625, 28);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(746152625, 38);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(746152625, 62);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(746152625, 121);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(746152625, 129);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(746152625, 165);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(746152625, 174);
throw new \RuntimeException('wasm trap: unreachable');
}
}
