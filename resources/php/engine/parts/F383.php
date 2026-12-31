<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F383 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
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
$l39 = 0;
$l40 = 0;
$l41 = 0;
$l42 = 0;
$l43 = 0;
$l44 = 0;
$l45 = 0;
$l46 = 0;
$l47 = 0.0;
$l48 = 0.0;
$l49 = 0.0;
$l50 = 0.0;
$l51 = 0.0;
$l52 = 0.0;
$l53 = 0.0;
$l54 = 0.0;
$l55 = 0.0;
$l56 = 0.0;
$l57 = 0;
$l58 = 0;
$l59 = 0;
$l60 = 0.0;
$l61 = 0.0;
$l62 = 0.0;
$l63 = 0;
$l64 = 0;
$l65 = 0;
$l66 = 0.0;
$l67 = 0.0;
$l68 = 0;
$l69 = 0;
$l8 = ($__bloodpdfEngineG0 - 3664) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
__storeI328($l8 + 112, 1);
__copy($__bloodpdfEngineM, ((($l8 + 112) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF, $l1, 104);
__fill($__bloodpdfEngineM, ($l8 + 2432) & 0xFFFFFFFF, 0, 568);
__storeI64($l8 + 3016, 0);
__storeI64($l8 + 3008, 0);
__storeI64($l8 + 3000, 0);
__storeI328($l8 + 928, 0);
do {
do {
$t0 = F768::run($l0, ($l8 + 112) & 0xFFFFFFFF, $l2, ($l8 + 3000) & 0xFFFFFFFF, ($l8 + 928) & 0xFFFFFFFF, $l3, $l4, $l5, $l6, $l7);
$t1 = $t0 & 1;
if ($t1) { break 1; }
$t2 = __loadI64($l8 + 3008);
$l9 = $t2;
break 2;
} while (false);
$l10 = ($l0 + 4728) & 0xFFFFFFFF;
$l11 = ($l0 + 4304) & 0xFFFFFFFF;
$l12 = ($l0 + 3464) & 0xFFFFFFFF;
$l13 = ($l0 + 4800) & 0xFFFFFFFF;
$l14 = ($l8 + 3272) & 0xFFFFFFFF;
$l15 = ((($l8 + 1289) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l16 = ($l8 + 2944) & 0xFFFFFFFF;
$l17 = ((($l8 + 225) & 0xFFFFFFFF) + 7) & 0xFFFFFFFF;
$l18 = (($l8 + 2432) & 0xFFFFFFFF) | 1;
$l19 = ($l8 + 2592) & 0xFFFFFFFF;
$l20 = ($l8 + 2784) & 0xFFFFFFFF;
$l21 = ((($l8 + 2432) & 0xFFFFFFFF) + 112) & 0xFFFFFFFF;
$l22 = ($l8 + 2760) & 0xFFFFFFFF;
$l23 = ($l8 + 2736) & 0xFFFFFFFF;
$l24 = ($l8 + 2712) & 0xFFFFFFFF;
$l25 = ($l8 + 2688) & 0xFFFFFFFF;
$l26 = ($l8 + 2664) & 0xFFFFFFFF;
$l27 = ($l8 + 2640) & 0xFFFFFFFF;
$l28 = ($l8 + 2616) & 0xFFFFFFFF;
$t3 = __loadI64($l8 + 3008);
$l9 = $t3;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t4 = (((int)(($l9 === 0))) === 0);
if ($t4) { break 1; }
$l9 = 0;
break 3;
} while (false);
$l9 = __add64($l9, -1);
__storeI64($l8 + 3008, $l9);
$t5 = __loadI32($l8 + 3000);
__copy($__bloodpdfEngineM, ($l8 + 2432) & 0xFFFFFFFF, ($t5 + (__mul32((($l9 & 0xFFFFFFFF)), 568))) & 0xFFFFFFFF, 568);
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t6 = __loadI64($l8 + 2952);
$l29 = $t6;
$t7 = __loadI64($l8 + 2960);
$l9 = $t7;
$t8 = !__ltu64($l29, $l9);
if ($t8) { break 2; }
do {
do {
do {
$t9 = __loadI64($l8 + 2768);
$l30 = $t9;
$t10 = !__ltu64($l29, $l30);
if ($t10) { break 1; }
$t11 = __loadI32($l8 + 2760);
$l31 = $t11;
$l32 = ($l29 & 0xFFFFFFFF);
$l33 = __mul32($l32, 112);
$l34 = ($l31 + $l33) & 0xFFFFFFFF;
$t12 = __loadI328U($l34);
$t13 = ($t12 === 0);
if ($t13) { break 2; }
$t14 = __loadI328U($l34 + 110);
$t15 = ($t14 !== 3);
if ($t15) { break 2; }
do {
$t16 = __loadI64($l8 + 2856);
$t17 = __ltu64(1, $t16);
if ($t17) { break 1; }
$t18 = __loadI64($l8 + 2864);
$t19 = __ltu64($t18, 2);
if ($t19) { break 3; }
} while (false);
$l35 = __add64($l29, 1);
$l35 = (__ltu64($l35, $l9)) ? $l9 : $l35;
$l36 = __add64($l35, -1);
$l1 = ($l34 + 222) & 0xFFFFFFFF;
$l37 = $l29;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l38 = $l37;
$l37 = __add64($l38, 1);
$t20 = __ltu64($l37, $l9);
if ($t20) { break 1; }
$l38 = $l36;
$l37 = $l35;
break 3;
} while (false);
$t21 = !__ltu64($l37, $l30);
if ($t21) { break 3; }
$t22 = __loadI328U((($l1 + 4294967186) & 0xFFFFFFFF));
$t23 = ($t22 === 0);
if ($t23) { break 2; }
$t24 = __loadI328U($l1);
$l39 = $t24;
$l1 = ($l1 + 112) & 0xFFFFFFFF;
$t25 = ($l39 === 3);
if ($t25) { continue 1; }
break;
}
} while (false);
$l9 = __sub64($l37, $l29);
$t26 = __ltu64($l9, 2);
if ($t26) { break 3; }
__storeI64($l8 + 2952, $l37);
$l1 = 0;
$l40 = 0;
F138::run(($l8 + 88) & 0xFFFFFFFF, 0, 0, 0, 8, $l9, 0, 648522105);
$l39 = ($l32 << (3 & 31)) & 0xFFFFFFFF;
$t27 = __loadI32($l8 + 88);
$l41 = $t27;
$t28 = __loadI64($l8 + 104);
$l42 = $t28;
$l34 = $l16;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t29 = __loadF64($l34);
$l2 = $t29;
$l9 = __add64($l29, $l40);
$t30 = __ltu64($l38, $l9);
if ($t30) { break 2; }
$t31 = __loadI64($l8 + 2624);
$t32 = !__ltu64($l9, $t31);
if ($t32) { break 4; }
$t33 = __loadI32($l8 + 2616);
$t34 = __loadF64((((($t33 + $l39) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF));
$l2 = $t34 - $l2;
$l2 = (($l2 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l2))[1]) & 9223372036854775807))) ? (0.0) : $l2) : (0.0);
do {
$t35 = __ltu64($l40, $l42);
if ($t35) { break 1; }
F68::run(($l8 + 72) & 0xFFFFFFFF, $l41, $l40, $l42, 8, 648522105);
$t36 = __loadI32($l8 + 72);
$l41 = $t36;
$t37 = __loadI64($l8 + 80);
$l42 = $t37;
} while (false);
__storeF64((($l41 + $l1) & 0xFFFFFFFF), $l2);
$t38 = __loadI64($l8 + 2648);
$t39 = !__ltu64($l9, $t38);
if ($t39) { break 3; }
$l40 = __add64($l40, 1);
$t40 = __loadI32($l8 + 2640);
$l34 = ((($t40 + $l39) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF;
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeF64($l8 + 2944, $l2);
$l43 = __sub64(0, $l29);
$l39 = ($l41 - $l39) & 0xFFFFFFFF;
$l36 = $l29;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t41 = __ltu64($l38, $l36);
if ($t41) { break 7; }
$l44 = __sub64($l36, $l29);
$l31 = ($l41 + (((($l44 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l45 = __add64($l43, $l36);
$l1 = ($l36 & 0xFFFFFFFF);
$l46 = ($l1 << (3 & 31)) & 0xFFFFFFFF;
$l32 = __mul32($l1, 112);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t42 = F350::run($l0);
$l47 = $t42;
do {
do {
do {
$t43 = __loadI64($l0 + 4760);
$t44 = __loadI32($l0 + 5168);
$l1 = $t44;
$t45 = !__ltu64($l1, $t43);
if ($t45) { break 1; }
$t46 = __loadI32($l0 + 4752);
$l33 = ($t46 + (__mul32($l1, 896))) & 0xFFFFFFFF;
$t47 = __loadI64($l33 + 744);
$l35 = $t47;
$t48 = __loadF64($l33 + 880);
$l48 = $t48;
$l49 = 0.0;
$l9 = 0;
$l1 = $l46;
$l34 = $l32;
$t49 = __loadF64($l33 + 872);
$l50 = $t49;
$l51 = $l50;
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l30 = __add64($l36, $l9);
$t50 = !__ltu64($l38, $l30);
if ($t50) { break 1; }
$t51 = __loadI64($l8 + 2856);
$l30 = $t51;
break 9;
} while (false);
do {
do {
$t52 = (((int)(($l9 === 0))) === 0);
if ($t52) { break 1; }
$l2 = 0.0;
$t53 = __loadI328U($l0 + 5205);
$t54 = ($t53 === 1);
if ($t54) { break 2; }
} while (false);
$t55 = !__ltu64((__add64($l45, $l9)), $l40);
if ($t55) { break 3; }
$t56 = __loadF64((($l39 + $l1) & 0xFFFFFFFF));
$l2 = $t56;
} while (false);
$t57 = __loadI64($l8 + 2648);
$t58 = !__ltu64($l30, $t57);
if ($t58) { break 3; }
$t59 = __loadI64($l8 + 2624);
$t60 = !__ltu64($l30, $t59);
if ($t60) { break 4; }
$t61 = __loadI64($l8 + 2768);
$t62 = !__ltu64($l30, $t61);
if ($t62) { break 5; }
$t63 = __loadI32($l8 + 2616);
$t64 = __loadF64((($t63 + $l1) & 0xFFFFFFFF));
$l52 = $t64;
$t65 = __loadI32($l8 + 2640);
$t66 = __loadF64((($t65 + $l1) & 0xFFFFFFFF));
$l53 = $t66;
$t67 = __loadI32($l8 + 2760);
F779::run(($l8 + 3240) & 0xFFFFFFFF, $l0, ($t67 + $l34) & 0xFFFFFFFF, $l51, $l48, $l35);
do {
$l49 = ($l49 + $l2) + ($l53 - $l52);
$t68 = __loadF64($l8 + 3240);
$l51 = $t68;
$l2 = $l47 - ($l51 - $l50);
$t69 = (((int)(($l49 <= ((($l2 < (0.0))) ? (0.5) : ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l2))[1]) & 9223372036854775807))) ? (0.5) : (((($l2 > (0.0))) ? $l2 : (0.0)) + (0.5))))))) === 0);
if ($t69) { break 1; }
$t70 = __loadI64($l8 + 3256);
$l35 = $t70;
$t71 = __loadF64($l8 + 3248);
$l48 = $t71;
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$l34 = ($l34 + 112) & 0xFFFFFFFF;
$l9 = __add64($l9, 1);
continue 2;
} while (false);
break;
}
$t72 = __loadI64($l8 + 2856);
$l30 = $t72;
$t73 = !__ltu64($l9, $l30);
if ($t73) { break 7; }
$t74 = __loadI328U($l0 + 5205);
$t75 = $t74;
if ($t75) { break 7; }
$t76 = !__ltu64($l44, $l40);
if ($t76) { break 5; }
break 8;
} while (false);
F41::run(324261052, 177);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(324261052, 186);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(324261052, 192);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(324261052, 201);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(324261052, 272);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(324261052, 130);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t77 = ($l9 !== 0);
if ($t77) { break 1; }
$t78 = __loadI328U($l0 + 5205);
$t79 = ($t78 === 0);
if ($t79) { break 2; }
$l9 = 1;
} while (false);
do {
$l35 = __add64($l36, $l9);
$t80 = __ltu64($l35, $l36);
if ($t80) { break 1; }
do {
$l35 = __sub64($l37, $l35);
$t81 = __ltu64($l37, $l35);
if ($t81) { break 1; }
do {
$t82 = ($l35 === 0);
if ($t82) { break 1; }
$t83 = !__ltu64($l30, $l9);
if ($t83) { break 1; }
$t84 = __loadI64($l8 + 2864);
$l44 = $t84;
$t85 = !__ltu64($l35, $l44);
if ($t85) { break 1; }
$l35 = __sub64($l44, $l35);
$l44 = __sub64($l9, $l35);
$l44 = (__ltu64($l30, $l44)) ? $l44 : $l30;
$l9 = (__ltu64($l35, $l9)) ? ((__ltu64($l44, $l9)) ? $l44 : $l9) : $l30;
} while (false);
$l1 = ($l39 + $l46) & 0xFFFFFFFF;
$l30 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t86 = ($l9 === $l30);
if ($t86) { break 1; }
$t87 = (((int)(($l30 === 0))) === 0);
if ($t87) { break 2; }
$t88 = __loadI328U($l0 + 5205);
$t89 = ($t88 === 0);
if ($t89) { break 2; }
break 3;
} while (false);
do {
do {
$t90 = __loadI32($l0 + 5168);
$l1 = $t90;
$t91 = __loadI32($l8 + 2984);
$t92 = ($l1 === $t91);
if ($t92) { break 1; }
__storeI32($l8 + 2984, $l1);
$t93 = __loadF64($l0 + 5112);
$l2 = $t93;
break 2;
} while (false);
$t94 = __loadF64($l8 + 2968);
$t95 = __loadF64($l0 + 5112);
$t96 = F55::run($t94, $t95);
$l2 = $t96;
} while (false);
__storeF64($l8 + 2968, $l2);
$l36 = __add64($l9, $l36);
$t97 = __ltu64($l38, $l36);
if ($t97) { continue 9; }
do {
$l9 = __sub64($l36, $l29);
$t98 = !__ltu64($l9, $l40);
if ($t98) { break 1; }
__storeI64((($l41 + (((($l9 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), 0);
F388::run($l0);
continue 10;
} while (false);
F41::run(324261052, 438);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t99 = __ltu64((__add64($l45, $l30)), $l40);
if ($t99) { break 1; }
F41::run(324261052, 368);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t100 = __loadF64($l1);
$l2 = $t100;
$t101 = (((int)(($l2 > (0.0)))) === 0);
if ($t101) { break 1; }
$t102 = F350::run($l0);
$t103 = (((int)(($l2 <= $t102))) === 0);
if ($t103) { break 1; }
$t104 = __loadF64($l0 + 5112);
__storeF64($l0 + 5112, $l2 + $t104);
} while (false);
do {
$t105 = __loadI64($l8 + 2768);
$l35 = $t105;
$t106 = !__ltu64((__add64($l36, $l30)), $l35);
if ($t106) { break 1; }
$t107 = __loadI32($l8 + 2760);
$l34 = $t107;
$t108 = __loadF64($l8 + 2808);
$l2 = $t108;
do {
$t109 = __loadI64($l8 + 2776);
$t110 = ($t109 !== 0);
if ($t110) { break 1; }
__storeI64($l8 + 3456, 0);
__storeI64($l8 + 3472, 0);
__storeI64($l8 + 3464, $l35);
__storeI32($l8 + 3456, $l34);
F788::run(($l8 + 3456) & 0xFFFFFFFF, $l35, $l35, 648522105);
$t111 = __loadI64($l8 + 3472);
__storeI64($l8 + 2776, $t111);
$t112 = __loadI64($l8 + 3464);
__storeI64($l8 + 2768, $t112);
$t113 = __loadI32($l8 + 3456);
$l34 = $t113;
__storeI32($l8 + 2760, $l34);
} while (false);
F780::run($l0, ($l34 + $l32) & 0xFFFFFFFF, $l2);
$l30 = __add64($l30, 1);
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$l32 = ($l32 + 112) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F41::run(324261052, 395);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(324261052, 309);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(324261052, 311);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t114 = __ltu64($l44, $l40);
if ($t114) { break 1; }
F41::run(324261052, 293);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l31, 0);
F388::run($l0);
continue 1;
}
break;
}
} while (false);
F41::run(324261052, 110);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(324261052, 96);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(324261052, 50);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(324261052, 14);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = __add64($l29, 1);
__storeI64($l8 + 2952, $l9);
do {
do {
do {
do {
do {
do {
do {
$t115 = __loadI328U($l34);
$l41 = $t115;
$t116 = $l41;
if ($t116) { break 1; }
$l46 = 0;
$l49 = 0.0;
$l2 = 0.0;
$l39 = 0;
$l1 = 0;
break 2;
} while (false);
$t117 = __loadI64($l0 + 3728);
$t118 = __loadI32($l34 + 92);
$l1 = $t118;
$t119 = !__ltu64($l1, $t117);
if ($t119) { break 2; }
$t120 = __loadI32($l0 + 3720);
$l1 = ($t120 + (__mul32($l1, 2936))) & 0xFFFFFFFF;
$t121 = __loadI328U($l1 + 2902);
$l46 = $t121;
$t122 = __loadI328U($l1 + 2901);
$l39 = $t122;
$t123 = __loadI328U($l1 + 2852);
$l1 = $t123;
$t124 = __loadF64($l34 + 32);
$l49 = $t124;
$t125 = __loadF64($l34 + 16);
$l2 = $t125;
} while (false);
$t126 = __loadI64($l8 + 2696);
$t127 = !__ltu64($l29, $t126);
if ($t127) { break 2; }
$t128 = __loadI32($l8 + 2688);
$t129 = __loadI328U((($t128 + $l32) & 0xFFFFFFFF));
$l34 = $t129;
$t130 = (($l1 & 6) === 2);
if ($t130) { break 5; }
do {
$t131 = (($l39 & 255) === 0);
if ($t131) { break 1; }
do {
$t132 = __loadI64($l8 + 2776);
$t133 = ($t132 !== 0);
if ($t133) { break 1; }
__storeI64($l8 + 3424, 0);
__storeI64($l8 + 3440, 0);
__storeI64($l8 + 3432, $l30);
__storeI32($l8 + 3424, $l31);
F788::run(($l8 + 3424) & 0xFFFFFFFF, $l30, $l30, 648522105);
$t134 = __loadI64($l8 + 3440);
__storeI64($l8 + 2776, $t134);
$t135 = __loadI64($l8 + 3432);
__storeI64($l8 + 2768, $t135);
$t136 = __loadI32($l8 + 3424);
$l31 = $t136;
__storeI32($l8 + 2760, $l31);
$t137 = __loadI328U((($l31 + $l33) & 0xFFFFFFFF));
$l41 = $t137;
} while (false);
$l1 = ($l31 + $l33) & 0xFFFFFFFF;
__storeI328($l1, 0);
$t138 = (($l41 & 255) === 0);
if ($t138) { continue 8; }
__copy($__bloodpdfEngineM, ($l8 + 3136) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF, 104);
$t139 = __loadF64($l8 + 2808);
$t140 = __loadF64($l8 + 2944);
F384::run($l0, ($l8 + 3136) & 0xFFFFFFFF, $t139, $l39, $l46, $l2, $l49, $l34, $t140, (int)(($l29 === 0)), $l21, $l3, $l4, $l5, $l6, $l7);
continue 8;
} while (false);
$t141 = F386::run($l0, $l21, $l46, $l2, $l34);
$t142 = $t141 & 1;
if ($t142) { break 4; }
$t143 = __loadF64($l8 + 2944);
$l51 = $l2 - $t143;
$t144 = __loadI328U($l0 + 5205);
$l39 = $t144;
$t145 = ($l39 === 1);
if ($t145) { break 3; }
$t146 = F387::run($l34);
$t147 = $t146 & 1;
if ($t147) { break 3; }
do {
$t148 = F350::run($l0);
$t149 = (((int)(($l51 > ($t148 + (0.5))))) === 0);
if ($t149) { break 1; }
F388::run($l0);
break 5;
} while (false);
do {
$t150 = (((int)(($l51 > (0.0)))) === 0);
if ($t150) { break 1; }
$t151 = __loadF64($l0 + 5112);
__storeF64($l0 + 5112, $l51 + $t151);
break 5;
} while (false);
$t152 = (((int)(($l51 < (0.0)))) === 0);
if ($t152) { break 4; }
$t153 = __loadF64($l0 + 5112);
$l48 = $t153;
$l51 = $l51 + $l48;
do {
do {
$t154 = (((int)(($l48 < (0.0)))) === 0);
if ($t154) { break 1; }
$l48 = $l51;
break 2;
} while (false);
$l48 = 0.0;
$t155 = ($l51 < (0.0));
if ($t155) { break 1; }
$t156 = __ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l51))[1]) & 9223372036854775807));
if ($t156) { break 1; }
$l48 = (($l51 > (0.0))) ? $l51 : (0.0);
} while (false);
__storeF64($l0 + 5112, $l48);
break 4;
} while (false);
F41::run(324261052, 484);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(324261052, 518);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t157 = (((int)(($l29 === 0))) === 0);
if ($t157) { break 1; }
$t158 = __loadI32($l0 + 5168);
$t159 = $t158;
if ($t159) { break 1; }
$t160 = ($l39 === 0);
if ($t160) { break 1; }
$t161 = (((int)(($l51 > (0.0)))) === 0);
if ($t161) { break 1; }
$t162 = F350::run($l0);
$t163 = (((int)(($l51 <= $t162))) === 0);
if ($t163) { break 1; }
$t164 = __loadF64($l0 + 5112);
__storeF64($l0 + 5112, $l51 + $t164);
} while (false);
__storeF64($l8 + 2944, $l49 + $l2);
} while (false);
do {
do {
do {
do {
$t165 = __loadI328U($l0 + 5205);
$t166 = $t165;
if ($t166) { break 1; }
$t167 = __loadI64($l8 + 2744);
$l30 = $t167;
$t168 = !__ltu64($l29, $l30);
if ($t168) { break 2; }
$t169 = __loadI32($l8 + 2736);
$l39 = $t169;
$t170 = __loadI328U((($l39 + $l32) & 0xFFFFFFFF));
$t171 = ($t170 !== 1);
if ($t171) { break 1; }
$t172 = F387::run($l34);
$t173 = $t172 & 1;
if ($t173) { break 1; }
$t174 = __loadI64($l8 + 2960);
$t175 = __loadI32($l8 + 2616);
$t176 = __loadI64($l8 + 2624);
$l35 = $t176;
$t177 = __loadI32($l8 + 2640);
$t178 = __loadI64($l8 + 2648);
$l36 = $t178;
$t179 = __loadI32($l8 + 2664);
$t180 = __loadI64($l8 + 2672);
$l38 = $t180;
$t181 = __loadI32($l8 + 2688);
$t182 = __loadI64($l8 + 2696);
$l40 = $t182;
$t183 = __loadI32($l8 + 2712);
$t184 = __loadI64($l8 + 2720);
$l45 = $t184;
$t185 = F389::run($l29, $t174, (($l35 === 0)) ? 437376 : $t175, $l35, (($l36 === 0)) ? 437376 : $t177, $l36, (($l38 === 0)) ? 437376 : $t179, $l38, (($l40 === 0)) ? 437376 : $t181, $l40, (($l45 === 0)) ? 437376 : $t183, $l45, $l39, $l30);
$l2 = $t185;
$t186 = (((int)(($l2 > (0.0)))) === 0);
if ($t186) { break 1; }
$t187 = F350::run($l0);
$t188 = (((int)(($l2 > ($t187 + (0.5))))) === 0);
if ($t188) { break 1; }
$t189 = F377::run($l0);
$t190 = (((int)(($l2 <= ($t189 + (0.5))))) === 0);
if ($t190) { break 1; }
F388::run($l0);
} while (false);
do {
$t191 = __loadI328U($l0 + 5205);
$t192 = $t191;
if ($t192) { break 1; }
$t193 = __loadF64($l8 + 2840);
$l2 = $t193;
$t194 = (((int)(($l2 > (0.0)))) === 0);
if ($t194) { break 1; }
$t195 = __loadI328U($l8 + 2993);
$t196 = $t195 & 1;
if ($t196) { break 1; }
$t197 = __loadI328U($l8 + 2989);
$t198 = $t197 & 1;
if ($t198) { break 1; }
$t199 = __loadI64($l8 + 2744);
$l30 = $t199;
$t200 = !__ltu64($l29, $l30);
if ($t200) { break 3; }
$t201 = __loadI32($l8 + 2736);
$l39 = $t201;
$t202 = __loadI328U((($l39 + $l32) & 0xFFFFFFFF));
$t203 = ($t202 !== 1);
if ($t203) { break 1; }
$t204 = F387::run($l34);
$t205 = $t204 & 1;
if ($t205) { break 1; }
$t206 = __loadI64($l8 + 2960);
$l35 = $t206;
$t207 = F866::run($l39, $l30, $l9, $l35);
$t208 = ($l35 !== $t207);
if ($t208) { break 1; }
do {
$t209 = __loadI32($l0 + 5168);
$t210 = __loadI32($l8 + 2976);
$t211 = ($t209 !== $t210);
if ($t211) { break 1; }
$t212 = __loadF64($l0 + 5112);
$t213 = __loadF64($l8 + 2904);
$t214 = __loadF64($l8 + 2832);
$t215 = (((int)(($t212 <= (($t213 + $t214) + (0.5))))) === 0);
if ($t215) { break 1; }
$t216 = F350::run($l0);
break 2;
} while (false);
$t217 = F350::run($l0);
$l51 = $t217 + (0.5);
$t218 = (((int)(($l49 <= $l51))) === 0);
if ($t218) { break 1; }
$t219 = __loadF64($l8 + 2936);
$t220 = (((int)(((($l49 + $t219) + $l2) > $l51))) === 0);
if ($t220) { break 1; }
F388::run($l0);
} while (false);
$t221 = __loadI64($l8 + 2768);
$l9 = $t221;
$t222 = !__ltu64($l29, $l9);
if ($t222) { break 3; }
$t223 = __loadI32($l8 + 2760);
$l34 = $t223;
do {
$t224 = __loadI64($l8 + 2776);
$t225 = ($t224 !== 0);
if ($t225) { break 1; }
__storeI64($l8 + 3640, 0);
__storeI64($l8 + 3656, 0);
__storeI64($l8 + 3648, $l9);
__storeI32($l8 + 3640, $l34);
F788::run(($l8 + 3640) & 0xFFFFFFFF, $l9, $l9, 648522105);
$t226 = __loadI64($l8 + 3656);
__storeI64($l8 + 2776, $t226);
$t227 = __loadI64($l8 + 3648);
__storeI64($l8 + 2768, $t227);
$t228 = __loadI32($l8 + 3640);
$l34 = $t228;
__storeI32($l8 + 2760, $l34);
} while (false);
$l34 = ($l34 + $l33) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l8 + 3024) & 0xFFFFFFFF, $l34, 112);
__storeI328($l34, 0);
do {
$t229 = (($l1 & 255) !== 2);
if ($t229) { break 1; }
$t230 = __loadI32($l8 + 2784);
$l1 = $t230;
do {
$t231 = __loadI64($l8 + 2792);
$l9 = $t231;
$t232 = __loadI64($l8 + 2800);
$l30 = $t232;
$t233 = __ltu64($l9, $l30);
if ($t233) { break 1; }
F68::run(($l8 + 8) & 0xFFFFFFFF, $l1, $l9, $l30, 112, 648522105);
__storeI64($l8 + 2784, 0);
$t234 = __loadI32($l8 + 8);
$l1 = $t234;
__storeI32($l8 + 2784, $l1);
$t235 = __loadI64($l8 + 16);
__storeI64($l8 + 2800, $t235);
} while (false);
__copy($__bloodpdfEngineM, ($l1 + (__mul32((($l9 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF, ($l8 + 3024) & 0xFFFFFFFF, 112);
__storeI64($l8 + 2792, __add64($l9, 1));
continue 6;
} while (false);
$t236 = __loadI328U($l8 + 2994);
__storeI328($l8 + 3512, $t236);
$t237 = __loadF64($l8 + 2880);
__storeF64($l8 + 3504, $t237);
$t238 = __loadF64($l8 + 2888);
__storeF64($l8 + 3496, $t238);
__storeI328($l8 + 3488, 1);
$t239 = __loadF64($l8 + 2808);
$t240 = F768::run($l0, ($l8 + 3024) & 0xFFFFFFFF, $t239, ($l8 + 3000) & 0xFFFFFFFF, ($l8 + 3488) & 0xFFFFFFFF, $l3, $l4, $l5, $l6, $l7);
$l1 = $t240;
do {
$t241 = __loadI328U($l8 + 3024);
$t242 = ($t241 !== 1);
if ($t242) { break 1; }
F364::run(($l8 + 3024) & 0xFFFFFFFF);
} while (false);
do {
$t243 = (($l1 & 1) === 0);
if ($t243) { break 1; }
$t244 = __loadI64($l8 + 3008);
$l9 = $t244;
$t245 = ($l9 === 0);
if ($t245) { break 7; }
$l9 = __add64($l9, -1);
__storeI64($l8 + 3008, $l9);
$t246 = __loadI32($l8 + 3000);
__copy($__bloodpdfEngineM, $l15, ($t246 + (__mul32((($l9 & 0xFFFFFFFF)), 568))) & 0xFFFFFFFF, 568);
__copy($__bloodpdfEngineM, ($l8 + 1864) & 0xFFFFFFFF, $l15, 568);
__copy($__bloodpdfEngineM, ($l8 + 360) & 0xFFFFFFFF, ($l8 + 2432) & 0xFFFFFFFF, 568);
__fill($__bloodpdfEngineM, ($l8 + 2432) & 0xFFFFFFFF, 0, 568);
$t247 = __loadI32($l8 + 3000);
$l1 = $t247;
$t248 = __loadI64($l8 + 3008);
$l9 = $t248;
$t249 = __loadI64($l8 + 3016);
$l30 = $t249;
$t250 = !__ltu64($l9, $l30);
if ($t250) { break 8; }
break 9;
} while (false);
do {
$t251 = __loadI32($l0 + 5168);
$l1 = $t251;
$t252 = __loadI32($l8 + 2984);
$t253 = ($l1 === $t252);
if ($t253) { break 1; }
__storeI32($l8 + 2984, $l1);
$t254 = __loadF64($l0 + 5112);
__storeF64($l8 + 2968, $t254);
continue 6;
} while (false);
$t255 = __loadF64($l8 + 2968);
$t256 = __loadF64($l0 + 5112);
$t257 = F55::run($t255, $t256);
__storeF64($l8 + 2968, $t257);
continue 5;
} while (false);
F41::run(324261052, 685);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(324261052, 757);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(324261052, 826);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t258 = ($l42 === 0);
if ($t258) { continue 1; }
F70::run($l41);
continue 1;
}
} while (false);
do {
$t259 = __loadI64($l8 + 2632);
$t260 = ($t259 === 0);
if ($t260) { break 1; }
$t261 = __loadI6432U($l8 + 2616);
F70::run($t261);
} while (false);
__storeI64($l28 + 16, 0);
__storeI64($l28 + 8, 0);
__storeI64($l28, 0);
do {
$t262 = __loadI64($l8 + 2656);
$t263 = ($t262 === 0);
if ($t263) { break 1; }
$t264 = __loadI6432U($l8 + 2640);
F70::run($t264);
} while (false);
__storeI64($l27 + 16, 0);
__storeI64($l27 + 8, 0);
__storeI64($l27, 0);
do {
$t265 = __loadI64($l8 + 2680);
$t266 = ($t265 === 0);
if ($t266) { break 1; }
$t267 = __loadI6432U($l8 + 2664);
F70::run($t267);
} while (false);
__storeI64($l26 + 16, 0);
__storeI64($l26 + 8, 0);
__storeI64($l26, 0);
do {
$t268 = __loadI64($l8 + 2704);
$t269 = ($t268 === 0);
if ($t269) { break 1; }
$t270 = __loadI6432U($l8 + 2688);
F70::run($t270);
} while (false);
__storeI64($l25 + 16, 0);
__storeI64($l25 + 8, 0);
__storeI64($l25, 0);
do {
$t271 = __loadI64($l8 + 2728);
$t272 = ($t271 === 0);
if ($t272) { break 1; }
$t273 = __loadI6432U($l8 + 2712);
F70::run($t273);
} while (false);
__storeI64($l24 + 16, 0);
__storeI64($l24 + 8, 0);
__storeI64($l24, 0);
do {
$t274 = __loadI64($l8 + 2752);
$t275 = ($t274 === 0);
if ($t275) { break 1; }
$t276 = __loadI6432U($l8 + 2736);
F70::run($t276);
} while (false);
__storeI64($l23 + 16, 0);
__storeI64($l23 + 8, 0);
__storeI64($l23, 0);
$t277 = __loadI32($l8 + 2760);
$t278 = __loadI64($l8 + 2768);
$t279 = __loadI64($l8 + 2776);
F795::run($t277, $t278, $t279);
__storeI64($l22 + 16, 0);
__storeI64($l22 + 8, 0);
__storeI64($l22, 0);
do {
$t280 = __loadI32($l0 + 5168);
$l1 = $t280;
$t281 = __loadI32($l8 + 2984);
$t282 = ($l1 !== $t281);
if ($t282) { break 1; }
$t283 = __loadF64($l8 + 2968);
$l2 = $t283;
$t284 = __loadF64($l0 + 5112);
$t285 = (((int)(($l2 > $t284))) === 0);
if ($t285) { break 1; }
__storeF64($l0 + 5112, $l2);
} while (false);
F865::run(($l8 + 3136) & 0xFFFFFFFF, $l21, 3);
do {
do {
do {
do {
do {
do {
do {
$t286 = __loadI328U($l8 + 3136);
$t287 = ($t286 !== 1);
if ($t287) { break 1; }
$t288 = __loadF64($l8 + 3152);
$t289 = __loadF64($l8 + 2896);
$t290 = (((int)(($t288 <= ($t289 + (0.5))))) === 0);
if ($t290) { break 1; }
$t291 = __loadF64($l8 + 3144);
$l2 = $t291;
do {
$t292 = __loadI32($l8 + 3140);
$l34 = $t292;
$t293 = ($l34 > $l1);
if ($t293) { break 1; }
$t294 = ($l34 !== $l1);
if ($t294) { break 2; }
$t295 = __loadF64($l0 + 5112);
$t296 = (((int)(($l2 > ($t295 + (0.01))))) === 0);
if ($t296) { break 2; }
} while (false);
__storeI32($l0 + 5168, $l34);
$t297 = __loadI64($l0 + 4760);
$t298 = !__ltu64($l34, $t297);
if ($t298) { break 2; }
$t299 = __loadI32($l0 + 4752);
$l1 = ($t299 + (__mul32($l34, 896))) & 0xFFFFFFFF;
$t300 = __loadI64($l1 + 568);
__storeI64($l8 + 336, $t300);
$t301 = __loadI64($l1 + 576);
__storeI64($l8 + 344, $t301);
$t302 = __loadI64($l1 + 584);
$l9 = $t302;
__storeI64($l8 + 352, $l9);
do {
do {
$t303 = ($l9 > 0);
if ($t303) { break 1; }
$t304 = ($l9 !== -5764607523034234880);
if ($t304) { break 2; }
} while (false);
F179::run(($l8 + 336) & 0xFFFFFFFF);
} while (false);
do {
$t305 = __loadI64($l0 + 4816);
$t306 = ($t305 < 1);
if ($t306) { break 1; }
F61::run($l13);
} while (false);
$t307 = __loadI64($l8 + 352);
__storeI64($l13 + 16, $t307);
$t308 = __loadI64($l8 + 344);
__storeI64($l13 + 8, $t308);
$t309 = __loadI64($l8 + 336);
__storeI64($l13, $t309);
__storeI328($l0 + 5205, 0);
__storeF64($l0 + 5112, $l2);
} while (false);
do {
$t310 = __loadI328U($l0 + 5205);
$t311 = $t310;
if ($t311) { break 1; }
$t312 = __loadF64($l8 + 2936);
$t313 = F350::run($l0);
$t314 = F54::run($t312, $t313);
$t315 = __loadF64($l0 + 5112);
__storeF64($l0 + 5112, $t314 + $t315);
} while (false);
$t316 = __loadF64($l8 + 2848);
$t317 = __loadF64($l8 + 2840);
$l49 = $t317;
$l2 = $t316 - $l49;
$t318 = (((int)(($l2 > (0.5)))) === 0);
if ($t318) { break 6; }
$t319 = __ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l2))[1]) & 9223372036854775807));
if ($t319) { break 6; }
$t320 = __loadI32($l0 + 5168);
$l34 = $t320;
$t321 = __loadI32($l8 + 2976);
$l1 = $t321;
do {
$t322 = __loadI328U($l8 + 2989);
$t323 = $t322;
if ($t323) { break 1; }
$t324 = ($l34 !== $l1);
if ($t324) { break 7; }
} while (false);
do {
$t325 = ($l34 !== $l1);
if ($t325) { break 1; }
$l51 = 0.0;
$t326 = __loadF64($l0 + 5112);
$t327 = __loadF64($l8 + 2904);
$l48 = $t326 - $t327;
$t328 = ($l48 < (0.0));
if ($t328) { break 4; }
$t329 = __ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l48))[1]) & 9223372036854775807));
if ($t329) { break 4; }
$l51 = (($l48 > (0.0))) ? $l48 : (0.0);
break 4;
} while (false);
$t330 = __loadI64($l0 + 4760);
$l36 = $t330;
$t331 = __ltu64($l1, $l36);
if ($t331) { break 2; }
F41::run(832887811, 181);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(832887811, 106);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l32 = ($l1 + 1) & 0xFFFFFFFF;
$t332 = ($l32 === 0);
if ($t332) { break 2; }
$t333 = __loadI32($l0 + 4752);
$l39 = $t333;
$t334 = __loadF64((($l39 + (__mul32($l1, 896))) & 0xFFFFFFFF) + 840);
$t335 = __loadF64($l0 + 5128);
$l52 = $t335;
$t336 = __loadF64($l8 + 2904);
$l51 = ($t334 - $l52) - $t336;
$l51 = (($l51 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l51))[1]) & 9223372036854775807))) ? (0.0) : $l51) : (0.0);
$l39 = ($l39 + 892) & 0xFFFFFFFF;
$l38 = $l34;
$l9 = $l32;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l35 = (__ltu64($l36, $l9)) ? $l9 : $l36;
$l30 = (__ltu64($l38, $l9)) ? $l9 : $l38;
$l34 = ($l39 + (__mul32((($l9 & 0xFFFFFFFF)), 896))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l1 = $l34;
$t337 = ($l30 === $l9);
if ($t337) { break 2; }
$t338 = ($l35 === $l9);
if ($t338) { break 6; }
$l34 = ($l1 + 896) & 0xFFFFFFFF;
$l9 = __add64($l9, 1);
$t339 = __loadI328U($l1);
$t340 = $t339;
if ($t340) { continue 1; }
break;
}
$t341 = __loadF64((($l1 + 4294966404) & 0xFFFFFFFF) + 840);
$t342 = __loadF64($l0 + 5120);
$l48 = ($t341 - $l52) - $t342;
$l51 = $l51 + ((($l48 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l48))[1]) & 9223372036854775807))) ? (0.0) : $l48) : (0.0));
continue 2;
} while (false);
break;
}
$t343 = __loadF64($l0 + 5112);
$t344 = __loadF64($l0 + 5120);
$l48 = $t343 - $t344;
$l51 = $l51 + ((($l48 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l48))[1]) & 9223372036854775807))) ? (0.0) : $l48) : (0.0));
} while (false);
$t345 = (((int)(($l2 > ($l51 + (0.5))))) === 0);
if ($t345) { break 3; }
$t346 = F350::run($l0);
$l48 = $t346;
$t347 = __loadF64($l0 + 5112);
$l52 = $t347;
do {
$l2 = $l2 - $l51;
$t348 = (((int)(($l2 <= ($l48 + (0.5))))) === 0);
if ($t348) { break 1; }
__storeI328($l0 + 5205, 0);
__storeF64($l0 + 5112, $l2 + $l52);
break 4;
} while (false);
$l1 = 0;
__storeI328($l0 + 5205, 0);
__storeF64($l0 + 5112, $l48 + $l52);
$l2 = $l2 - $l48;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t349 = (((int)(($l2 > (0.5)))) === 0);
if ($t349) { break 4; }
$t350 = ($l1 > 255);
if ($t350) { break 4; }
$t351 = F377::run($l0);
$t352 = (((int)(($t351 >= (1.0)))) === 0);
if ($t352) { break 4; }
F388::run($l0);
$t353 = F350::run($l0);
$l51 = $t353;
__storeI328($l0 + 5205, 0);
$t354 = F54::run($l2, $l51);
$l51 = $t354;
$t355 = __loadF64($l0 + 5112);
__storeF64($l0 + 5112, $l51 + $t355);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l2 = $l2 - $l51;
continue 1;
}
} while (false);
F38::run(832887811, 200);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(832887811, 208);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t356 = __loadF64($l8 + 2816);
__storeF64($l0 + 5120, $t356);
$t357 = __loadF64($l8 + 2824);
__storeF64($l0 + 5128, $t357);
do {
$t358 = (((int)(($l49 > (0.0)))) === 0);
if ($t358) { break 1; }
do {
$t359 = F350::run($l0);
$t360 = (((int)(($l49 > ($t359 + (0.5))))) === 0);
if ($t360) { break 1; }
$t361 = __loadI328U($l0 + 5205);
$t362 = $t361;
if ($t362) { break 1; }
F388::run($l0);
} while (false);
__storeI328($l0 + 5205, 0);
$t363 = __loadF64($l0 + 5112);
__storeF64($l0 + 5112, $t363 + $l49);
} while (false);
do {
do {
$t364 = __loadI64($l8 + 2792);
$l35 = $t364;
$t365 = ($l35 === 0);
if ($t365) { break 1; }
$l2 = 0.0;
$l34 = 0;
do {
$t366 = __loadI328U($l8 + 2991);
$t367 = ($t366 === 0);
if ($t367) { break 1; }
$t368 = __loadI32($l0 + 5168);
$t369 = __loadI32($l0 + 5176);
$t370 = ($t368 <= $t369);
if ($t370) { break 1; }
$t371 = __loadI328U($l8 + 2432);
$t372 = (($t371 & 255) === 0);
if ($t372) { break 1; }
$t373 = F359::run($l0);
$t374 = __loadF64($l0 + 5112);
$t375 = __loadF64($l8 + 2448);
$t376 = __loadF64($l8 + 2464);
$l2 = ($t373 + $t374) - ($t375 + $t376);
$l34 = 1;
} while (false);
$t377 = __loadI64($l8 + 2800);
$l30 = $t377;
$t378 = __loadI32($l8 + 2784);
$l39 = $t378;
F795::run(0, 0, 0);
__storeI64($l20 + 16, 0);
__storeI64($l20 + 8, 0);
__storeI64($l20, 0);
$l9 = $l35;
$l1 = $l39;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t379 = ($l9 === 0);
if ($t379) { break 2; }
__copy($__bloodpdfEngineM, ($l8 + 1064) & 0xFFFFFFFF, $l1, 112);
do {
$t380 = ($l30 !== 0);
if ($t380) { break 1; }
$t381 = __loadI328U($l8 + 1064);
$t382 = ($t381 !== 1);
if ($t382) { break 1; }
F867::run(($l8 + 1064) & 0xFFFFFFFF);
} while (false);
__copy($__bloodpdfEngineM, ($l8 + 1176) & 0xFFFFFFFF, ($l8 + 1064) & 0xFFFFFFFF, 112);
$t383 = __loadF64($l8 + 2808);
F769::run($l0, ($l8 + 1176) & 0xFFFFFFFF, $t383, $l34, $l2, $l3, $l4, $l5, $l6, $l7);
do {
$t384 = __loadI328U($l8 + 1176);
$t385 = ($t384 !== 1);
if ($t385) { break 1; }
F364::run(($l8 + 1176) & 0xFFFFFFFF);
} while (false);
$l9 = __add64($l9, -1);
$l1 = ($l1 + 112) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t386 = __loadI64(0 + 437080);
$l9 = $t386;
$l36 = $l9 & 4294967295;
__storeI64(0 + 437080, ((($l36 === 4294967295)) ? 4294967295 : (__add64($l36, 1))) | ($l9 & -4294967296));
F795::run($l39, ($l39) ? ((($l30 === 0)) ? $l35 : 0) : $l35, $l30);
__storeI6432(0 + 437080, $l9);
break 2;
} while (false);
$t387 = __loadI32($l8 + 2784);
$t388 = __loadI64($l8 + 2800);
F795::run($t387, 0, $t388);
__storeI64($l20 + 16, 0);
__storeI64($l20 + 8, 0);
__storeI64($l20, 0);
} while (false);
$t389 = __loadI32($l8 + 2980);
__storeI32($l0 + 5176, $t389);
$t390 = __loadF64($l8 + 2920);
__storeF64($l0 + 5136, $t390);
$t391 = __loadF64($l8 + 2928);
__storeF64($l0 + 5144, $t391);
$t392 = __loadI328U($l8 + 2432);
$l1 = $t392;
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t393 = __loadI328U($l8 + 2990);
$t394 = ($t393 !== 1);
if ($t394) { break 1; }
__copy($__bloodpdfEngineM, ($l8 + 225) & 0xFFFFFFFF, $l18, 111);
__fill($__bloodpdfEngineM, ($l8 + 2432) & 0xFFFFFFFF, 0, 112);
$t395 = $l1 & 255;
if ($t395) { break 2; }
$t396 = __loadI64($l8 + 2608);
$t397 = (((int)(($t396 === 0))) === 0);
if ($t397) { break 3; }
break 4;
} while (false);
do {
$t398 = (($l1 & 255) !== 1);
if ($t398) { break 1; }
F364::run(($l8 + 2432) & 0xFFFFFFFF);
} while (false);
__fill($__bloodpdfEngineM, ($l8 + 2432) & 0xFFFFFFFF, 0, 112);
$t399 = __loadI64($l8 + 2608);
$t400 = (((int)(($t399 === 0))) === 0);
if ($t400) { break 2; }
break 3;
} while (false);
__copy($__bloodpdfEngineM, ($l8 + 960) & 0xFFFFFFFF, $l17, 104);
$t401 = __loadI64($l0 + 3728);
$t402 = __loadI32($l8 + 1044);
$l1 = $t402;
$t403 = !__ltu64($l1, $t401);
if ($t403) { break 3; }
$t404 = __loadI64($l8 + 2600);
$l45 = $t404;
$t405 = __loadI32($l8 + 2592);
$l34 = $t405;
$t406 = __loadF64($l8 + 2888);
$l49 = $t406;
$t407 = __loadF64($l8 + 2872);
$l53 = $t407;
$t408 = __loadI328U($l8 + 2992);
$l31 = $t408;
$t409 = __loadF64($l8 + 2840);
$l54 = $t409;
$t410 = __loadF64($l8 + 2832);
$l55 = $t410;
$t411 = __loadI64($l8 + 2912);
$l37 = $t411;
$t412 = __loadF64($l8 + 2904);
$l48 = $t412;
$t413 = __loadI32($l8 + 2976);
$l33 = $t413;
$t414 = __loadF64($l8 + 2808);
$l56 = $t414;
$t415 = __loadI32($l0 + 5168);
$l46 = $t415;
$t416 = __loadI32($l0 + 3720);
$t417 = __loadI328U((($t416 + (__mul32($l1, 2936))) & 0xFFFFFFFF) + 2899);
$l57 = $t417;
$t418 = __loadI32($l0 + 4728);
$t419 = __loadI64($l0 + 4736);
$l9 = $t419;
F175::run(($l8 + 3488) & 0xFFFFFFFF, ($l8 + 960) & 0xFFFFFFFF, $l11, (($l9 === 0)) ? 437376 : $t418, $l9);
$l1 = ($l46 + 1) & 0xFFFFFFFF;
$t420 = ($l1 === 0);
if ($t420) { break 4; }
$l41 = (($l45 === 0)) ? 437376 : $l34;
$l38 = ((($l33 > $l1)) ? $l33 : $l1);
$l36 = $l46;
$l52 = 0.0;
$l9 = $l33;
$l35 = $l9;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l1 = ((__mul32((($l35 & 0xFFFFFFFF)), 896)) + 892) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l30 = $l35;
$t421 = ($l38 !== $l30);
if ($t421) { break 1; }
$l47 = 0.0;
$l58 = ((int)(($l49 >= (0.0)))) & ((int)(($l53 > (0.5))));
$l29 = __sub64(0, $l9);
$l59 = ($l41 - (($l33 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t422 = __loadF64($l8 + 3488);
$l60 = $t422;
$t423 = __loadF64($l8 + 960);
$l61 = $t423;
$t424 = __loadF64($l8 + 3504);
$l62 = $t424;
$t425 = __loadF64($l8 + 976);
$l50 = $t425;
$l63 = ($l57 | ((int)(($l46 <= $l33)))) & 1;
break 3;
} while (false);
$t426 = __loadI64($l0 + 4760);
$t427 = !__ltu64($l30, $t426);
if ($t427) { break 8; }
$l35 = __add64($l30, 1);
$t428 = __loadI32($l0 + 4752);
$l39 = $t428;
$l34 = ($l39 + $l1) & 0xFFFFFFFF;
$l32 = ($l1 + 896) & 0xFFFFFFFF;
$l1 = $l32;
$t429 = __loadI328U($l34);
$t430 = $t429;
if ($t430) { continue 1; }
break;
}
$l2 = $l48;
do {
$t431 = ($l30 === $l9);
if ($t431) { break 1; }
$t432 = __loadF64($l0 + 5120);
$l2 = $t432;
} while (false);
do {
do {
$t433 = ($l30 !== $l36);
if ($t433) { break 1; }
$t434 = __loadF64($l0 + 5112);
$l51 = $t434;
break 2;
} while (false);
$t435 = __loadF64((((($l39 + $l32) & 0xFFFFFFFF) + 4294965508) & 0xFFFFFFFF) + 840);
$t436 = __loadF64($l0 + 5128);
$l51 = $t435 - $t436;
} while (false);
$l2 = $l51 - $l2;
$l52 = $l52 + ((($l2 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l2))[1]) & 9223372036854775807))) ? (0.0) : $l2) : (0.0));
continue 2;
} while (false);
break;
}
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l39 = ($l9 & 0xFFFFFFFF);
$l1 = __mul32($l39, 896);
$l34 = ($l59 + (($l39 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t437 = __ltu64($l36, $l9);
if ($t437) { break 3; }
$t438 = __loadI64($l0 + 4760);
$l30 = $t438;
$t439 = !__ltu64($l9, $l30);
if ($t439) { break 9; }
do {
do {
$t440 = __loadI32($l0 + 4752);
$l32 = ($t440 + $l1) & 0xFFFFFFFF;
$t441 = __loadI328U((($l32 + 892) & 0xFFFFFFFF));
$t442 = $t441;
if ($t442) { break 1; }
$l49 = $l48;
do {
$l35 = __add64($l29, $l9);
$l46 = (int)(($l35 === 0));
$t443 = $l46;
if ($t443) { break 1; }
$t444 = __loadF64($l0 + 5120);
$l49 = $t444;
} while (false);
do {
do {
$t445 = ($l36 !== $l9);
if ($t445) { break 1; }
$t446 = __loadF64($l0 + 5112);
$l2 = $t446;
break 2;
} while (false);
$t447 = __loadF64((($l32 + 840) & 0xFFFFFFFF));
$t448 = __loadF64($l0 + 5128);
$l2 = $t447 - $t448;
} while (false);
$l2 = $l2 - $l49;
$l51 = (__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l2))[1]) & 9223372036854775807))) ? (0.0) : $l2;
$l33 = (int)(($l2 > (0.0)));
do {
do {
$t449 = !__ltu64($l35, $l45);
if ($t449) { break 1; }
$t450 = __loadI64($l34);
$l38 = $t450;
break 2;
} while (false);
$l38 = ($l46) ? $l37 : 0;
} while (false);
$l2 = ($l33) ? $l51 : (0.0);
$l33 = 0;
do {
$l41 = $l31 & 1;
$t451 = ($l41 === 0);
if ($t451) { break 1; }
$t452 = __loadI64((($l32 + 600) & 0xFFFFFFFF));
$l33 = (int)(__ltu64($l38, $t452));
} while (false);
$t453 = ($l2 > (0.0));
if ($t453) { break 2; }
$t454 = $l33;
if ($t454) { break 2; }
} while (false);
$l9 = __add64($l9, 1);
$l1 = ($l1 + 896) & 0xFFFFFFFF;
$l39 = ($l39 + 1) & 0xFFFFFFFF;
$l34 = ($l34 + 8) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$l64 = (int)(($l36 === $l9));
$l65 = $l64 | $l57;
$t455 = __loadF64($l32 + 808);
$l51 = $l56 + $t455;
$l66 = 0.0;
do {
$t456 = ($l58 === 0);
if ($t456) { break 1; }
$t457 = __loadF64($l32 + 824);
$l67 = $t457 - $l53;
$t458 = (((int)(((\abs($l67)) > (0.5)))) === 0);
if ($t458) { break 1; }
$l66 = $l67;
} while (false);
$t459 = __loadF64($l32 + 816);
$l67 = $t459;
__storeI64($l8 + 3400, 0);
__storeI64($l8 + 3408, 0);
__storeI64($l8 + 3416, 0);
__storeF64($l8 + 3456, $l51 + $l61);
__storeF64($l8 + 3424, $l51 + $l60);
$l49 = $l67 + $l49;
__storeF64($l8 + 3464, $l49);
$l68 = $l46 | $l57;
$l51 = ($l68 & 1) ? $l55 : (0.0);
__storeF64($l8 + 3432, $l51 + $l49);
__storeF64($l8 + 3480, $l2);
$l49 = ($l2 - $l51) - (($l65 & 1) ? $l54 : (0.0));
__storeF64($l8 + 3448, (($l49 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l49))[1]) & 9223372036854775807))) ? (0.0) : $l49) : (0.0));
$l49 = $l66 + $l50;
$l49 = (($l49 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l49))[1]) & 9223372036854775807))) ? (0.0) : $l49) : (0.0);
__storeF64($l8 + 3472, $l49);
$l49 = $l62 + ($l49 - $l50);
__storeF64($l8 + 3440, (($l49 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l49))[1]) & 9223372036854775807))) ? (0.0) : $l49) : (0.0));
do {
$t460 = ($l41 === 0);
if ($t460) { break 1; }
$t461 = __loadI64($l32 + 600);
$l40 = $t461;
$t462 = !__ltu64($l38, $l40);
if ($t462) { break 1; }
$l43 = __sub64($l38, $l40);
$l46 = __mul32((($l38 & 0xFFFFFFFF)), 104);
$l69 = 0;
$l33 = 0;
$l34 = 0;
$l40 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t463 = ((__add64($l43, $l40)) === 0);
if ($t463) { break 2; }
$t464 = !__ltu64($l9, $l30);
if ($t464) { break 12; }
$l42 = __add64($l38, $l40);
$t465 = __loadI32($l0 + 4752);
$l1 = $t465;
$l32 = __mul32($l39, 896);
$t466 = __loadI64((($l1 + $l32) & 0xFFFFFFFF) + 600);
$l44 = $t466;
$t467 = !__ltu64($l42, $l44);
if ($t467) { break 13; }
__storeI64($l14, 0);
__storeI64($l14 + 8, 0);
__storeI64($l14 + 16, 0);
__storeI64($l8 + 3264, 0);
__storeI64($l8 + 3256, 0);
__storeI64($l8 + 3248, 0);
__storeI64($l8 + 3240, 0);
do {
$t468 = __loadI64($l0 + 4768);
$t469 = ($t468 !== 0);
if ($t469) { break 1; }
__storeI64($l8 + 3640, 0);
__storeI64($l8 + 3656, 0);
__storeI64($l8 + 3648, $l30);
__storeI32($l8 + 3640, $l1);
F363::run(($l8 + 3640) & 0xFFFFFFFF, $l30, $l30, 2325164223);
$t470 = __loadI32($l8 + 3640);
$l1 = $t470;
__storeI32($l0 + 4752, $l1);
$t471 = __loadI64($l8 + 3648);
__storeI64($l0 + 4760, $t471);
$t472 = __loadI64($l8 + 3656);
__storeI64($l0 + 4768, $t472);
$t473 = __loadI64((($l1 + $l32) & 0xFFFFFFFF) + 600);
$l44 = $t473;
} while (false);
$t474 = !__ltu64($l42, $l44);
if ($t474) { break 14; }
$l1 = ($l1 + $l32) & 0xFFFFFFFF;
$t475 = __loadI32($l1 + 592);
$l32 = $t475;
do {
$t476 = __loadI64($l1 + 608);
$t477 = ($t476 !== 0);
if ($t477) { break 1; }
__storeI64($l8 + 3616, 0);
__storeI64($l8 + 3632, 0);
__storeI64($l8 + 3624, $l44);
__storeI32($l8 + 3616, $l32);
F353::run(($l8 + 3616) & 0xFFFFFFFF, $l44, $l44, 2325164223);
$t478 = __loadI32($l8 + 3616);
$l32 = $t478;
__storeI32($l1 + 592, $l32);
$t479 = __loadI64($l8 + 3624);
__storeI64($l1 + 600, $t479);
$t480 = __loadI64($l8 + 3632);
__storeI64($l1 + 608, $t480);
} while (false);
$l1 = ((($l32 + $l46) & 0xFFFFFFFF) + $l34) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l8 + 3136) & 0xFFFFFFFF, $l1, 104);
__copy($__bloodpdfEngineM, $l1, ($l8 + 3240) & 0xFFFFFFFF, 56);
__storeI64((($l1 + 96) & 0xFFFFFFFF), 0);
__storeI64((($l1 + 88) & 0xFFFFFFFF), -4294967296);
__storeI64((($l1 + 80) & 0xFFFFFFFF), 0);
__storeI64((($l1 + 72) & 0xFFFFFFFF), -4167731427214848790);
__storeI64((($l1 + 64) & 0xFFFFFFFF), 0);
__storeI64((($l1 + 56) & 0xFFFFFFFF), -4167731427214848790);
do {
$t481 = __ltu64($l40, $l69);
if ($t481) { break 1; }
F68::run(($l8 + 24) & 0xFFFFFFFF, $l33, $l40, $l69, 104, 2325164223);
__storeI64($l8 + 3400, 0);
$t482 = __loadI32($l8 + 24);
$l33 = $t482;
__storeI32($l8 + 3400, $l33);
$t483 = __loadI64($l8 + 32);
$l69 = $t483;
} while (false);
__copy($__bloodpdfEngineM, ($l33 + $l34) & 0xFFFFFFFF, ($l8 + 3136) & 0xFFFFFFFF, 104);
$l34 = ($l34 + 104) & 0xFFFFFFFF;
$l40 = __add64($l40, 1);
$t484 = __loadI64($l0 + 4760);
$l30 = $t484;
continue 1;
}
} while (false);
__storeI64($l8 + 3416, $l69);
__storeI64($l8 + 3408, $l40);
$t485 = !__ltu64($l9, $l30);
if ($t485) { break 13; }
$t486 = __loadI32($l0 + 4752);
$l1 = $t486;
do {
$t487 = __loadI64($l0 + 4768);
$t488 = ($t487 !== 0);
if ($t488) { break 1; }
__storeI64($l8 + 3592, 0);
__storeI64($l8 + 3608, 0);
__storeI64($l8 + 3600, $l30);
__storeI32($l8 + 3592, $l1);
F363::run(($l8 + 3592) & 0xFFFFFFFF, $l30, $l30, 2325164223);
$t489 = __loadI32($l8 + 3592);
$l1 = $t489;
__storeI32($l0 + 4752, $l1);
$t490 = __loadI64($l8 + 3600);
__storeI64($l0 + 4760, $t490);
$t491 = __loadI64($l8 + 3608);
__storeI64($l0 + 4768, $t491);
} while (false);
F796::run(((($l1 + (__mul32($l39, 896))) & 0xFFFFFFFF) + 592) & 0xFFFFFFFF, $l38);
} while (false);
F789::run(($l8 + 3296) & 0xFFFFFFFF, ($l8 + 960) & 0xFFFFFFFF, ($l8 + 3456) & 0xFFFFFFFF, ($l8 + 3424) & 0xFFFFFFFF, $l68, $l65, ($l8 + 3400) & 0xFFFFFFFF, $l12, $l11, $l10);
do {
$t492 = $l63;
if ($t492) { break 1; }
$t493 = F254::run(($l8 + 3296) & 0xFFFFFFFF, $l10);
$l30 = $t493;
$t494 = __loadI64($l0 + 4736);
$l40 = $t494;
$t495 = !__ltu64($l30, $l40);
if ($t495) { break 14; }
$l1 = (int)(($l35 !== 0));
$l34 = ($l64) ? $l1 : ($l1 | 2);
$t496 = __loadI32($l0 + 4728);
$l1 = $t496;
do {
$t497 = __loadI64($l0 + 4744);
$t498 = ($t497 !== 0);
if ($t498) { break 1; }
__storeI64($l8 + 3568, 0);
__storeI64($l8 + 3584, 0);
__storeI64($l8 + 3576, $l40);
__storeI32($l8 + 3568, $l1);
F255::run(($l8 + 3568) & 0xFFFFFFFF, $l40, $l40, 2325164223);
$t499 = __loadI32($l8 + 3568);
$l1 = $t499;
__storeI32($l10, $l1);
$t500 = __loadI64($l8 + 3576);
__storeI64($l10 + 8, $t500);
$t501 = __loadI64($l8 + 3584);
__storeI64($l10 + 16, $t501);
} while (false);
$l32 = __mul32((($l30 & 0xFFFFFFFF)), 672);
__storeF64((($l1 + $l32) & 0xFFFFFFFF) + 576, $l47);
$l1 = ($l1 + $l32) & 0xFFFFFFFF;
__storeI328($l1 + 670, $l34);
__storeF64($l1 + 584, $l52);
} while (false);
$l35 = __add64($l9, 1);
$l47 = $l47 + $l2;
$t502 = __loadI64($l0 + 4760);
$l30 = $t502;
do {
do {
do {
$t503 = $l41;
if ($t503) { break 1; }
$t504 = !__ltu64($l9, $l30);
if ($t504) { break 3; }
$t505 = __loadI32($l0 + 4752);
$l1 = $t505;
do {
$t506 = __loadI64($l0 + 4768);
$t507 = ($t506 !== 0);
if ($t507) { break 1; }
__storeI64($l8 + 3544, 0);
__storeI64($l8 + 3560, 0);
__storeI64($l8 + 3552, $l30);
__storeI32($l8 + 3544, $l1);
F363::run(($l8 + 3544) & 0xFFFFFFFF, $l30, $l30, 2325164223);
$t508 = __loadI32($l8 + 3544);
$l1 = $t508;
__storeI32($l0 + 4752, $l1);
$t509 = __loadI64($l8 + 3552);
__storeI64($l0 + 4760, $t509);
$t510 = __loadI64($l8 + 3560);
__storeI64($l0 + 4768, $t510);
} while (false);
F840::run(((($l1 + (__mul32($l39, 896))) & 0xFFFFFFFF) + 592) & 0xFFFFFFFF, $l38, ($l8 + 3296) & 0xFFFFFFFF);
break 2;
} while (false);
$t511 = !__ltu64($l9, $l30);
if ($t511) { break 16; }
$t512 = __loadI32($l0 + 4752);
$l1 = $t512;
do {
$t513 = __loadI64($l0 + 4768);
$t514 = ($t513 !== 0);
if ($t514) { break 1; }
__storeI64($l8 + 3520, 0);
__storeI64($l8 + 3536, 0);
__storeI64($l8 + 3528, $l30);
__storeI32($l8 + 3520, $l1);
F363::run(($l8 + 3520) & 0xFFFFFFFF, $l30, $l30, 2325164223);
$t515 = __loadI32($l8 + 3520);
$l1 = $t515;
__storeI32($l0 + 4752, $l1);
$t516 = __loadI64($l8 + 3528);
__storeI64($l0 + 4760, $t516);
$t517 = __loadI64($l8 + 3536);
__storeI64($l0 + 4768, $t517);
} while (false);
F272::run(((($l1 + (__mul32($l39, 896))) & 0xFFFFFFFF) + 592) & 0xFFFFFFFF, ($l8 + 3296) & 0xFFFFFFFF);
} while (false);
$l9 = $l35;
continue 2;
} while (false);
break;
}
F41::run(1162582111, 398);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t518 = __loadI32($l8 + 992);
$t519 = __loadI64($l8 + 1000);
$t520 = __loadI64($l8 + 1008);
F141::run($t518, $t519, $t520);
$t521 = __loadI64($l8 + 2608);
$t522 = ($t521 === 0);
if ($t522) { break 2; }
} while (false);
$t523 = __loadI6432U($l8 + 2592);
F70::run($t523);
} while (false);
__storeI64($l19 + 16, 0);
__storeI64($l19 + 8, 0);
__storeI64($l19, 0);
do {
$t524 = __loadI328U($l8 + 2995);
$t525 = ($t524 !== 1);
if ($t525) { break 1; }
$t526 = __loadI32($l0 + 5192);
$l1 = $t526;
$t527 = ($l1 === 0);
if ($t527) { break 1; }
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
__storeI32($l0 + 5192, $l1);
$t528 = $l1;
if ($t528) { break 1; }
$t529 = __loadI6432U($l0 + 5168);
F390::run($l0, $l3, $l4, $l5, $l7, $t529);
} while (false);
$t530 = __loadI328U($l8 + 2988);
F553::run($l0, $t530);
$l9 = 0;
$t531 = __loadI64($l8 + 3008);
$l30 = $t531;
$t532 = ($l30 === 0);
if ($t532) { continue 13; }
do {
$t533 = __loadI32($l0 + 5168);
$l34 = $t533;
$t534 = __loadI32($l8 + 3000);
$l1 = ($t534 + (__mul32((($l30 & 0xFFFFFFFF)), 568))) & 0xFFFFFFFF;
$l39 = ($l1 + 4294967280) & 0xFFFFFFFF;
$t535 = __loadI32($l39);
$t536 = ($l34 === $t535);
if ($t536) { break 1; }
__storeI32($l39, $l34);
$t537 = __loadF64($l0 + 5112);
__storeF64((($l1 + 4294967264) & 0xFFFFFFFF), $t537);
$l9 = $l30;
continue 14;
} while (false);
$l1 = ($l1 + 4294967264) & 0xFFFFFFFF;
$t538 = __loadF64($l1);
$t539 = __loadF64($l0 + 5112);
$t540 = F55::run($t538, $t539);
__storeF64($l1, $t540);
$l9 = $l30;
continue 13;
} while (false);
F41::run(1162582111, 4);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1162582111, 25);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1162582111, 33);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1162582111, 84);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1162582111, 300);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1162582111, 300);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1162582111, 293);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1162582111, 309);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1162582111, 356);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1162582111, 391);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F68::run(($l8 + 56) & 0xFFFFFFFF, $l1, $l9, $l30, 568, 1665775623);
__storeI64($l8 + 3000, 0);
$t541 = __loadI32($l8 + 56);
$l1 = $t541;
__storeI32($l8 + 3000, $l1);
$t542 = __loadI64($l8 + 64);
$l30 = $t542;
__storeI64($l8 + 3016, $l30);
} while (false);
__copy($__bloodpdfEngineM, ($l1 + (__mul32((($l9 & 0xFFFFFFFF)), 568))) & 0xFFFFFFFF, ($l8 + 360) & 0xFFFFFFFF, 568);
do {
$l35 = __add64($l9, 1);
$t543 = __ltu64($l35, $l30);
if ($t543) { break 1; }
F68::run(($l8 + 40) & 0xFFFFFFFF, $l1, $l35, $l30, 568, 1665775623);
__storeI64($l8 + 3000, 0);
$t544 = __loadI32($l8 + 40);
$l1 = $t544;
__storeI32($l8 + 3000, $l1);
$t545 = __loadI64($l8 + 48);
__storeI64($l8 + 3016, $t545);
} while (false);
__copy($__bloodpdfEngineM, ($l1 + (__mul32((($l35 & 0xFFFFFFFF)), 568))) & 0xFFFFFFFF, ($l8 + 1864) & 0xFFFFFFFF, 568);
$l9 = __add64($l9, 2);
__storeI64($l8 + 3008, $l9);
continue 1;
}
} while (false);
$t546 = __loadI32($l8 + 3000);
$t547 = __loadI64($l8 + 3016);
F868::run($t546, $l9, $t547);
do {
$t548 = __loadI328U($l8 + 112);
$t549 = ($t548 !== 1);
if ($t549) { break 1; }
F364::run(($l8 + 112) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l8 + 3664) & 0xFFFFFFFF;
}
}
