<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2464 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l12 = 0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0;
$l20 = 0.0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l12 = ($__bloodpdfEngineG0 - 784) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
$t0 = __loadF64($l5 + 440);
F1878::run(($l12 + 752) & 0xFFFFFFFF, $l1, $l2, $l3, $l6, $l7, $t0, $l8, 0);
do {
do {
$t1 = F2465::run($l1, $l2, $l8, 0);
$t2 = $t1 & 1;
if ($t2) { break 1; }
$t3 = __loadI64($l12 + 776);
__storeI64($l0 + 24, $t3);
$t4 = __loadI64($l12 + 768);
__storeI64($l0 + 16, $t4);
$t5 = __loadI64($l12 + 760);
__storeI64($l0 + 8, $t5);
$t6 = __loadI64($l12 + 752);
__storeI64($l0, $t6);
break 2;
} while (false);
F854::run(($l12 + 696) & 0xFFFFFFFF, $l5);
do {
$t7 = __loadI328U($l12 + 696);
$t8 = ($t7 === 1);
if ($t8) { break 1; }
$t9 = __loadI64($l12 + 776);
__storeI64($l0 + 24, $t9);
$t10 = __loadI64($l12 + 768);
__storeI64($l0 + 16, $t10);
$t11 = __loadI64($l12 + 760);
__storeI64($l0 + 8, $t11);
$t12 = __loadI64($l12 + 752);
__storeI64($l0, $t12);
break 2;
} while (false);
$t13 = __loadF64($l12 + 704);
$l13 = $t13;
$t14 = __loadF64($l12 + 712);
$l14 = $t14;
$t15 = __loadF64($l12 + 720);
$l15 = $t15;
$t16 = __loadF64($l12 + 728);
$l16 = $t16;
$t17 = __loadF64($l12 + 736);
$l17 = $t17;
$t18 = __loadF64($l12 + 744);
$l18 = $t18;
$t19 = __loadI64($l8 + 336);
$l19 = $t19;
$t20 = __loadI64($l8 + 356);
__storeI64($l8 + 336, $t20);
F2170::run(($l12 + 200) & 0xFFFFFFFF, $l4);
$t21 = __loadF64($l1 + 264);
$l20 = $t21;
F2455::run(($l12 + 200) & 0xFFFFFFFF, 1239768, 1239936, 0.0, $l20);
F2455::run(($l12 + 200) & 0xFFFFFFFF, 1239912, 1239936, 0.0, $l20);
__storeI328($l12 + 691, 1);
__storeI328($l12 + 685, 1);
$l21 = 0;
__storeI64($l12 + 176, 0);
__storeI64($l12 + 184, 0);
__storeI64($l12 + 192, 0);
F2169::run($l1, $l2, ($l12 + 200) & 0xFFFFFFFF, $l6, $l7, $l8, $l9, $l10, $l11, ($l12 + 176) & 0xFFFFFFFF);
F1529::run(($l12 + 200) & 0xFFFFFFFF);
$t22 = __loadI64($l8 + 336);
__storeI64($l8 + 356, $t22);
__storeI64($l8 + 336, $l19);
$t23 = __loadF64($l12 + 776);
$l7 = $t23;
$t24 = __loadF64($l12 + 768);
$l6 = $t24;
F75::run(($l12 + 8) & 0xFFFFFFFF, 0, 0, 0, 48, 686633437);
$t25 = __loadI64($l12 + 16);
$l19 = $t25;
$t26 = __loadI32($l12 + 8);
$l8 = $t26;
__storeF64($l8 + 40, $l18);
__storeF64($l8 + 32, $l17);
__storeF64($l8 + 24, $l16);
__storeF64($l8 + 16, $l15);
__storeF64($l8 + 8, $l14);
__storeF64($l8, $l13);
__storeI64($l12 + 160, 1);
$l5 = 0;
__storeI32($l12 + 156, 0);
__storeI64($l12 + 168, $l19);
__storeI32($l12 + 152, $l8);
$l3 = ((int)(($l6 > (0.0)))) | ((int)(($l7 > (0.0))));
$t27 = __loadI64($l12 + 192);
$l22 = $t27;
$t28 = __loadI64($l12 + 184);
$l23 = $t28;
$t29 = __loadI32($l12 + 176);
$l2 = $t29;
$l19 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l8 = ($l2 + (__mul32((($l19 & 0xFFFFFFFF)), 624))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
do {
do {
$t30 = ($l23 === $l19);
if ($t30) { break 1; }
do {
$t31 = __loadI328U($l8);
$l1 = $t31;
$t32 = ($l1 + 4294967294) & 0xFFFFFFFF;
if ($t32 === 0) { break 4; } elseif ($t32 === 1) { break 5; } else { break 1; }
} while (false);
$t33 = ($l1 === 11);
if ($t33) { break 5; }
$t34 = ($l1 !== 25);
if ($t34) { break 8; }
$t35 = __loadI32($l8 + 288);
$t36 = __loadF64($l8 + 240);
$t37 = F117::run($l11, $t35, $t36);
$l7 = $t37;
$t38 = __loadF64($l8 + 224);
$t39 = __loadF64($l8 + 232);
$t40 = __loadF64($l8 + 264);
$t41 = __loadI32($l8 + 288);
$t42 = __loadF64($l8 + 240);
$t43 = F118::run($l11, $t41, $t42);
F1523::run(($l12 + 128) & 0xFFFFFFFF, $t38, $t39 - $l7, $t40, $l7 - $t43, 0.0, 0.0);
$t44 = __loadI64($l12 + 160);
$l24 = $t44;
$l25 = __add64($l24, -1);
$t45 = !__ltu64($l24, $l25);
if ($t45) { break 2; }
F45::run(343316718, 190);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F352::run($l2, $l23, $l22);
do {
$t46 = __loadI64($l12 + 168);
$t47 = ($t46 === 0);
if ($t47) { break 1; }
$t48 = __loadI6432U($l12 + 152);
F85::run($t48);
} while (false);
$t49 = __loadI64($l12 + 776);
__storeI64($l0 + 24, $t49);
$t50 = __loadI64($l12 + 768);
__storeI64($l0 + 16, $t50);
$t51 = __loadI64($l12 + 760);
__storeI64($l0 + 8, $t51);
$t52 = __loadI64($l12 + 752);
__storeI64($l0, $t52);
$t53 = ($l21 === 0);
if ($t53) { break 10; }
F85::run($l5);
break 10;
} while (false);
$t54 = __loadI32($l12 + 128);
$l8 = $t54;
$t55 = __loadI64($l12 + 136);
$l24 = $t55;
$t56 = __loadI32($l12 + 152);
F1527::run(($l12 + 24) & 0xFFFFFFFF, (($l24 === 0)) ? 1298368 : $l8, $l24, ($t56 + (__mul32((($l25 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF);
do {
$t57 = __loadI64($l12 + 144);
$t58 = ($t57 === 0);
if ($t58) { break 1; }
F85::run($l8);
} while (false);
do {
$t59 = ($l21 === 0);
if ($t59) { break 1; }
F85::run($l5);
} while (false);
$l19 = __add64($l19, 1);
$t60 = __loadI64($l12 + 40);
$l21 = $t60;
$t61 = __loadI32($l12 + 24);
$l5 = $t61;
$t62 = __loadI64($l12 + 32);
$l24 = $t62;
F1879::run(($l12 + 96) & 0xFFFFFFFF, (($l24 === 0)) ? 1298368 : $l5, $l24);
F1519::run(($l12 + 696) & 0xFFFFFFFF, ($l12 + 752) & 0xFFFFFFFF, ($l12 + 96) & 0xFFFFFFFF, $l3);
$t63 = __loadI64($l12 + 720);
__storeI64($l12 + 776, $t63);
$t64 = __loadI64($l12 + 712);
__storeI64($l12 + 768, $t64);
$t65 = __loadI64($l12 + 704);
__storeI64($l12 + 760, $t65);
$t66 = __loadI64($l12 + 696);
__storeI64($l12 + 752, $t66);
$l3 = 1;
continue 8;
} while (false);
$t67 = __loadI64($l12 + 160);
$l24 = $t67;
$l25 = __add64($l24, -1);
$t68 = !__ltu64($l24, $l25);
if ($t68) { break 4; }
F45::run(343316718, 125);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t69 = __loadI64($l12 + 160);
$l24 = $t69;
$t70 = __ltu64(1, $l24);
if ($t70) { break 2; }
break 4;
} while (false);
do {
$t71 = __loadI64($l12 + 160);
$l24 = $t71;
$l25 = __add64($l24, -1);
$t72 = !__ltu64($l24, $l25);
if ($t72) { break 1; }
F45::run(343316718, 142);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t73 = __loadI32($l12 + 152);
$l1 = ($t73 + (__mul32((($l25 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
F1389::run(($l12 + 48) & 0xFFFFFFFF, $l1, ($l8 + 8) & 0xFFFFFFFF);
do {
$t74 = !__ltu64($l25, $l24);
if ($t74) { break 1; }
__copy($__bloodpdfEngineM, $l1, ($l12 + 48) & 0xFFFFFFFF, 48);
break 4;
} while (false);
F48::run(343316718, 146);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l12 + 160, __add64($l24, -1));
break 2;
} while (false);
$t75 = __loadI32($l12 + 152);
$l1 = ($t75 + (__mul32((($l25 & 0xFFFFFFFF)), 48))) & 0xFFFFFFFF;
$t76 = __loadF64($l1);
$l7 = $t76;
$t77 = __loadF64($l1 + 8);
$l6 = $t77;
$t78 = __loadF64($l1 + 16);
$l13 = $t78;
$t79 = __loadF64($l1 + 24);
$l14 = $t79;
$t80 = __loadF64($l1 + 32);
$l15 = $t80;
$t81 = __loadF64($l1 + 40);
$l16 = $t81;
$t82 = F74::run(($l12 + 152) & 0xFFFFFFFF, 48, 686633437);
$l1 = $t82;
__storeF64($l1 + 40, $l16);
__storeF64($l1 + 32, $l15);
__storeF64($l1 + 24, $l14);
__storeF64($l1 + 16, $l13);
__storeF64($l1 + 8, $l6);
__storeF64($l1, $l7);
} while (false);
$l19 = __add64($l19, 1);
$l8 = ($l8 + 624) & 0xFFFFFFFF;
continue 1;
}
break;
}
} while (false);
$__bloodpdfEngineG0 = ($l12 + 784) & 0xFFFFFFFF;
}
}
