<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F631 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l30 = 0;
$l31 = 0;
$l32 = 0.0;
$l33 = 0;
$l34 = 0.0;
$l35 = 0;
$l36 = 0;
$l37 = 0;
$l38 = 0;
$l39 = 0;
$l40 = 0;
$l41 = 0;
$l42 = 0;
$l43 = 0;
$l44 = 0.0;
$l45 = 0;
$l46 = 0;
$l47 = 0.0;
$l48 = 0.0;
$l49 = 0.0;
$l17 = ($__bloodpdfEngineG0 - 19984) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l17;
__fill($__bloodpdfEngineM, ($l17 + 13824) & 0xFFFFFFFF, 0, 6160);
__fill($__bloodpdfEngineM, ($l17 + 7664) & 0xFFFFFFFF, 0, 48);
do {
do {
$t0 = __loadI64($l3 + 264);
$t1 = __loadI32($l1 + 84);
$l18 = $t1;
$t2 = !__ltu64($l18, $t0);
if ($t2) { break 1; }
do {
$t3 = __loadI32($l3 + 256);
$l18 = ($t3 + (__mul32($l18, 3128))) & 0xFFFFFFFF;
$t4 = __loadI328U($l18 + 3035);
$t5 = ($t4 > 1);
if ($t5) { break 1; }
$t6 = __loadI32($l18 + 3004);
$t7 = ($t6 === 0);
if ($t7) { break 2; }
} while (false);
do {
$t8 = __loadI328U($l16);
$t9 = ($t8 !== 1);
if ($t9) { break 1; }
F449::run($l16);
} while (false);
$t10 = __loadI32($l15);
$t11 = __loadI64($l15 + 8);
$t12 = __loadI64($l15 + 16);
F329::run($t10, $t11, $t12);
$t13 = __loadI32($l14);
$t14 = __loadI64($l14 + 8);
$t15 = __loadI64($l14 + 16);
F328::run($t13, $t14, $t15);
F632::run($l7);
$t16 = __loadI32($l6);
$t17 = __loadI64($l6 + 8);
$t18 = __loadI64($l6 + 16);
F334::run($t16, $t17, $t18);
F445::run($l5);
F443::run($l4);
F441::run($l3);
$t19 = __loadI32($l2);
$t20 = __loadI64($l2 + 8);
$t21 = __loadI64($l2 + 16);
F154::run($t19, $t20, $t21);
$t22 = __loadI32($l1 + 32);
$t23 = __loadI64($l1 + 40);
$t24 = __loadI64($l1 + 48);
F476::run($t22, $t23, $t24);
$l1 = 0;
break 2;
} while (false);
$l19 = ($l0 + 8) & 0xFFFFFFFF;
$l20 = ($l17 + 7352) & 0xFFFFFFFF;
$l21 = ($l17 + 7328) & 0xFFFFFFFF;
$l22 = ($l17 + 7184) & 0xFFFFFFFF;
$l23 = ($l17 + 7000) & 0xFFFFFFFF;
F633::run(($l17 + 13824) & 0xFFFFFFFF, $l1, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l14, $l15);
__copy($__bloodpdfEngineM, ($l17 + 7776) & 0xFFFFFFFF, ($l17 + 13824) & 0xFFFFFFFF, 6048);
__storeI64($l17 + 7720, 0);
__storeI64($l17 + 7728, 0);
__storeI64($l17 + 7736, 0);
$t25 = __loadI64($l17 + 19888);
__storeI64($l17 + 7768, $t25);
$t26 = __loadI64($l17 + 19880);
__storeI64($l17 + 7760, $t26);
$t27 = __loadI64($l17 + 19872);
__storeI64($l17 + 7752, $t27);
$t28 = __loadF64($l17 + 19944);
__storeF64($l17 + 7744, $t28);
$t29 = __loadI64($l17 + 19912);
$l24 = $t29;
$t30 = __loadF64($l17 + 19928);
$l25 = $t30;
$t31 = __loadF64($l17 + 19936);
$l26 = $t31;
$t32 = __loadI328U($l17 + 19977);
$l18 = $t32;
$t33 = __loadF64($l17 + 19960);
$l27 = $t33;
$t34 = __loadF64($l17 + 19920);
$l28 = $t34;
$t35 = __loadF64($l17 + 19952);
$l29 = $t35;
$t36 = __loadI32($l17 + 19896);
$l30 = $t36;
$t37 = __loadI64($l17 + 19904);
$l31 = $t37;
$t38 = __loadI328U($l17 + 19976);
__storeI328($l17 + 7719, $t38);
$t39 = __loadF64($l17 + 19968);
$l32 = $t39;
F634::run(($l17 + 7664) & 0xFFFFFFFF, (($l31 === 0)) ? 1298624 : $l30, $l31, ($l17 + 7776) & 0xFFFFFFFF);
$l14 = (($l12 === 0)) ? 1298624 : $l11;
$t40 = __loadI32($l2);
$t41 = __loadI64($l2 + 8);
$l33 = $t41;
$l6 = (($l33 === 0)) ? 1298624 : $t40;
$l34 = $l28 + $l29;
$t42 = __loadI32($l17 + 7664);
$l35 = $t42;
$l3 = ($l35 + 8) & 0xFFFFFFFF;
$t43 = __loadI32($l17 + 7688);
$l36 = $t43;
$l15 = ($l36 + 8) & 0xFFFFFFFF;
$l37 = ($l17 + 12480) & 0xFFFFFFFF;
$l38 = ($l17 + 12728) & 0xFFFFFFFF;
$t44 = __loadI64($l17 + 7704);
$l39 = $t44;
$t45 = __loadI64($l17 + 7696);
$l40 = $t45;
$t46 = __loadI64($l17 + 7680);
$l41 = $t46;
$t47 = __loadI64($l17 + 7672);
$l42 = $t47;
$l1 = $l30;
$l43 = 0;
$l44 = 0.0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t48 = ($l31 === $l43);
if ($t48) { break 1; }
__copy($__bloodpdfEngineM, ($l17 + 7560) & 0xFFFFFFFF, $l1, 104);
do {
$t49 = ($l24 !== 0);
if ($t49) { break 1; }
F332::run(($l17 + 7560) & 0xFFFFFFFF);
} while (false);
$t50 = __loadI64($l17 + 12152);
$t51 = __loadI32($l17 + 7644);
$l7 = $t51;
$t52 = __ltu64($l7, $t50);
if ($t52) { break 2; }
F48::run(1823821022, 111);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t53 = ($l39 === 0);
if ($t53) { break 1; }
F85::run($l36);
} while (false);
do {
$t54 = ($l41 === 0);
if ($t54) { break 1; }
F85::run($l35);
} while (false);
$t55 = __loadI64(0 + 1298392);
$l43 = $t55;
$l12 = $l43 & 4294967295;
__storeI64(0 + 1298392, ((($l12 === 4294967295)) ? 4294967295 : (__add64($l12, 1))) | ($l43 & -4294967296));
F154::run($l30, ($l30) ? ((($l24 === 0)) ? $l31 : 0) : $l31, $l24);
__storeI6432(0 + 1298392, $l43);
$t56 = __loadI64($l17 + 12696);
$l43 = $t56;
$t57 = __loadI64($l17 + 12704);
$l12 = $t57;
$t58 = __loadI64($l17 + 12712);
$l33 = $t58;
$t59 = __loadI64($l17 + 12560);
$l45 = $t59;
$t60 = __loadI64($l17 + 12584);
$l46 = $t60;
$t61 = __loadI64($l17 + 12608);
$l31 = $t61;
$t62 = __loadI64($l17 + 12632);
$l24 = $t62;
$t63 = __loadI64($l17 + 13208);
$l42 = $t63;
F635::run($l23, 6, 0);
__storeI32($l17 + 7548, 0);
__fill($__bloodpdfEngineM, $l22, 0, 144);
__copy($__bloodpdfEngineM, ($l17 + 32) & 0xFFFFFFFF, ($l17 + 7776) & 0xFFFFFFFF, 6048);
$t64 = __loadI64($l17 + 7768);
__storeI64($l21 + 16, $t64);
$t65 = __loadI64($l17 + 7760);
__storeI64($l21 + 8, $t65);
$t66 = __loadI64($l17 + 7752);
__storeI64($l21, $t66);
$t67 = __loadI64($l17 + 7720);
__storeI64($l20, $t67);
$t68 = __loadI64($l17 + 7728);
__storeI64($l20 + 8, $t68);
$t69 = __loadI64($l17 + 7736);
__storeI64($l20 + 16, $t69);
$t70 = __loadI64($l2);
__storeI64($l17 + 7160, $t70);
$t71 = __loadI64($l2 + 8);
__storeI64($l17 + 7168, $t71);
$t72 = __loadI64($l2 + 16);
__storeI64($l17 + 7176, $t72);
__storeI328($l17 + 7554, 0);
__storeI3216($l17 + 7552, 0);
__storeF64($l17 + 7408, $l27);
__storeF64($l17 + 7400, $l29);
__storeI64($l17 + 7392, 0);
__storeF64($l17 + 7384, $l28);
__storeF64($l17 + 7376, $l28);
__fill($__bloodpdfEngineM, ($l17 + 7416) & 0xFFFFFFFF, 0, 48);
__storeI32($l17 + 7536, 0);
__storeI64($l17 + 7464, $l42);
__storeI64($l17 + 7152, $l24);
__storeI64($l17 + 7144, $l31);
__storeI64($l17 + 7136, $l46);
__storeI64($l17 + 7128, $l45);
__storeI64($l17 + 7120, $l33);
__storeI64($l17 + 7112, $l12);
__storeI64($l17 + 7104, $l43);
__storeI64($l17 + 7472, 0);
__storeI64($l17 + 7480, 0);
__storeI328($l17 + 7557, 0);
__storeI3216($l17 + 7555, 257);
__storeI64($l17 + 7488, 0);
__storeI64($l17 + 7496, 0);
__storeI64($l17 + 7540, -1);
__storeI64($l17 + 7504, 0);
__copy($__bloodpdfEngineM, ((($l17 + 32) & 0xFFFFFFFF) + 6048) & 0xFFFFFFFF, $l16, 920);
__storeI64($l17 + 7520, 0);
__storeI64($l17 + 7512, 0);
$l1 = 1;
__storeI328($l17 + 7558, 1);
__storeF64($l17 + 7528, $l44);
F636::run(($l17 + 32) & 0xFFFFFFFF, $l13);
__copy($__bloodpdfEngineM, $l19, ($l17 + 32) & 0xFFFFFFFF, 7528);
break 4;
} while (false);
$t73 = __loadI328U($l17 + 7663);
$l9 = $t73;
$t74 = __loadI32($l17 + 7652);
$l5 = $t74;
$t75 = __loadI64($l17 + 7608);
$l45 = $t75;
$t76 = __loadI64($l17 + 7600);
$l46 = $t76;
$t77 = __loadI32($l17 + 7592);
$l4 = $t77;
$t78 = __loadF64($l17 + 7584);
$l47 = $t78;
$t79 = __loadF64($l17 + 7568);
$l48 = $t79;
$t80 = __loadI32($l17 + 12144);
$l7 = ($t80 + (__mul32($l7, 3128))) & 0xFFFFFFFF;
$t81 = __loadI328U($l7 + 3083);
$l11 = $t81;
do {
$t82 = __loadI328U($l7 + 3036);
$l7 = $t82;
$t83 = (($l7 & 6) === 2);
if ($t83) { break 1; }
$t84 = __loadI32($l17 + 7648);
$l8 = $t84;
F637::run(($l17 + 7776) & 0xFFFFFFFF, $l48 - $l32, 1, ($l17 + 7719) & 0xFFFFFFFF, $l26, $l25, $l18, ($l17 + 7744) & 0xFFFFFFFF, 1);
F111::run($l17, $l8, $l38);
$l32 = $l48 + $l47;
$t85 = __loadF64($l17 + 16);
$l44 = $t85;
$t86 = __loadF64($l17 + 7744);
$t87 = ($t86 == (0.0));
if ($t87) { break 1; }
$t88 = F638::run(($l17 + 7560) & 0xFFFFFFFF, $l37, $l48);
$l49 = $t88;
$t89 = (((int)(($l49 > (0.0)))) === 0);
if ($t89) { break 1; }
F639::run(($l17 + 7776) & 0xFFFFFFFF, ($l17 + 7752) & 0xFFFFFFFF, ($l17 + 7744) & 0xFFFFFFFF, $l49);
} while (false);
$l43 = __add64($l43, 1);
do {
do {
do {
$t90 = F640::run(($l17 + 7776) & 0xFFFFFFFF, $l47, $l5, $l7, $l34, $l27, ($l17 + 7720) & 0xFFFFFFFF, $l6, $l33, $l10, $l14, $l12);
$t91 = (($t90 & 1) === 0);
if ($t91) { break 1; }
F476::run($l4, $l46, $l45);
break 2;
} while (false);
do {
$t92 = (($l11 & 255) !== 2);
if ($t92) { break 1; }
$t93 = !__ltu64($l43, $l31);
if ($t93) { break 1; }
$t94 = __loadI328U($l17 + 13814);
$t95 = $t94 & 1;
if ($t95) { break 1; }
$t96 = !__ltu64($l43, $l42);
if ($t96) { break 3; }
$t97 = !__ltu64($l43, $l40);
if ($t97) { break 5; }
$t98 = __loadF64($l3);
$t99 = F152::run(0.0, $t98 - ($l48 + $l47));
$t100 = __loadF64($l15);
$l47 = ($t99 + $l47) + $t100;
$t101 = F417::run(($l17 + 7776) & 0xFFFFFFFF);
$t102 = (((int)(($l47 > ($t101 + (0.02))))) === 0);
if ($t102) { break 1; }
$t103 = F406::run(($l17 + 7776) & 0xFFFFFFFF);
$t104 = (((int)(($l47 <= ($t103 + (0.02))))) === 0);
if ($t104) { break 1; }
F420::run(($l17 + 7776) & 0xFFFFFFFF);
} while (false);
F410::run(($l17 + 7776) & 0xFFFFFFFF, ($l17 + 7560) & 0xFFFFFFFF, ($l9 & 16) ? (0.0) : $l28, $l6, $l33, $l10, $l14, $l12);
$t105 = __loadI6432U($l17 + 13768);
F423::run(($l17 + 7776) & 0xFFFFFFFF, $l6, $l33, $l10, $l14, $l12, $t105);
} while (false);
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$l15 = ($l15 + 8) & 0xFFFFFFFF;
$l1 = ($l1 + 104) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F48::run(1823821022, 231);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1823821022, 250);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI328($l0, $l1);
$__bloodpdfEngineG0 = ($l17 + 19984) & 0xFFFFFFFF;
}
}
