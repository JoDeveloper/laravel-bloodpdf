<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F455 {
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
$l8 = ($__bloodpdfEngineG0 - 320) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = __loadI64($l0 + 1776);
$l9 = $t0;
$t1 = __loadI64($l0 + 1768);
$t2 = (((($l9 < -6917529027641081856)) ? ((__shru64($l9, 56)) & 31) : $t1) !== 0);
if ($t2) { break 1; }
$t3 = __loadI64($l0 + 1800);
$l9 = $t3;
$t4 = __loadI64($l0 + 1792);
$t5 = (((($l9 < -6917529027641081856)) ? ((__shru64($l9, 56)) & 31) : $t4) === 0);
if ($t5) { break 2; }
} while (false);
__storeI64($l8 + 264, 0);
__storeI64($l8 + 256, 0);
__storeI64($l8 + 248, 0);
do {
do {
$t6 = __loadF64($l1 + 464);
$t7 = __loadF64($l0 + 1904);
$t8 = ($t6 != $t7);
if ($t8) { break 1; }
$t9 = __loadF64($l1 + 472);
$t10 = __loadF64($l0 + 1912);
$t11 = ($t9 != $t10);
if ($t11) { break 1; }
$t12 = __loadF64($l1 + 480);
$t13 = __loadF64($l0 + 1920);
$t14 = ($t12 != $t13);
if ($t14) { break 1; }
$t15 = __loadF64($l1 + 496);
$t16 = __loadF64($l0 + 1928);
$t17 = ($t15 == $t16);
if ($t17) { break 2; }
} while (false);
F566::run($l0, $l1, $l5, 0, ($l8 + 248) & 0xFFFFFFFF);
} while (false);
do {
$t18 = __loadI64($l0 + 1864);
$l10 = $l3;
$t19 = ($t18 === $l10);
if ($t19) { break 1; }
do {
do {
$t20 = $l3;
if ($t20) { break 1; }
$l1 = 0;
$l9 = 0;
break 2;
} while (false);
F138::run(($l8 + 72) & 0xFFFFFFFF, 0, 0, 0, 8, $l10, 0, 2475381079);
$t21 = __loadI32($l8 + 72);
$l1 = $t21;
$t22 = __loadI64($l8 + 88);
$l9 = $t22;
} while (false);
do {
$t23 = __loadI64($l0 + 1872);
$t24 = ($t23 === 0);
if ($t24) { break 1; }
$t25 = __loadI6432U($l0 + 1856);
F70::run($t25);
} while (false);
__storeI64($l0 + 1872, $l9);
__storeI64($l0 + 1864, 0);
__storeI32($l0 + 1860, 0);
__storeI32($l0 + 1856, $l1);
__storeI64($l8 + 216, 0);
__storeI64($l8 + 224, 0);
__storeI64($l8 + 232, 0);
__storeI64($l8 + 240, 0);
$t26 = __loadI64($l0 + 1568);
$l9 = $t26;
$t27 = __loadI64($l0 + 1560);
$l11 = (($l9 < -6917529027641081856)) ? ((__shru64($l9, 56)) & 31) : $t27;
$l12 = 0;
$l9 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t28 = ($l10 === $l9);
if ($t28) { break 2; }
$l9 = __add64($l9, 1);
F93::run(($l8 + 216) & 0xFFFFFFFF, $l9);
$l13 = __add64($l11, $l12);
$t29 = __ltu64($l13, $l11);
if ($t29) { break 5; }
$t30 = __loadI64($l8 + 240);
$l14 = $t30;
$l12 = __sub64($l14, $l12);
$t31 = __ltu64($l14, $l12);
if ($t31) { break 6; }
$l15 = ($l13 & 0xFFFFFFFF);
$t32 = __loadI32($l0 + 1856);
$l1 = $t32;
$l16 = ($l12 & 0xFFFFFFFF);
do {
$t33 = __loadI64($l0 + 1864);
$l12 = $t33;
$t34 = __loadI64($l0 + 1872);
$l13 = $t34;
$t35 = __ltu64($l12, $l13);
if ($t35) { break 1; }
F68::run(($l8 + 56) & 0xFFFFFFFF, $l1, $l12, $l13, 8, 2475381079);
$t36 = __loadI32($l8 + 56);
$l1 = $t36;
$t37 = __loadI64($l8 + 64);
$l13 = $t37;
__storeI64($l0 + 1856, 0);
__storeI64($l0 + 1872, $l13);
__storeI32($l0 + 1856, $l1);
} while (false);
$l1 = ($l1 + (((($l12 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeI32($l1 + 4, $l16);
__storeI32($l1, $l15);
__storeI64($l0 + 1864, __add64($l12, 1));
$l12 = $l14;
continue 1;
}
} while (false);
F567::run(($l8 + 32) & 0xFFFFFFFF, ($l8 + 216) & 0xFFFFFFFF);
__storeI32($l8 + 100, 0);
$t38 = __loadI64($l8 + 48);
$l9 = $t38;
__storeI64($l8 + 112, $l9);
$t39 = __loadI64($l8 + 40);
$l14 = $t39;
__storeI64($l8 + 104, $l14);
$t40 = __loadI32($l8 + 32);
$l1 = $t40;
__storeI32($l8 + 96, $l1);
do {
$t41 = __loadI64($l0 + 1568);
$l12 = $t41;
$t42 = __loadI64($l0 + 1560);
$l11 = $t42;
$t43 = ((int)(($l12 !== (PHP_INT_MIN)))) & ((int)((($l12 | $l11) !== 0)));
if ($t43) { break 1; }
$t44 = __ltu64(-6917529027641081857, $l9);
if ($t44) { break 1; }
__storeI64($l0 + 1568, $l9);
__storeI64($l0 + 1560, $l14);
__storeI32($l0 + 1556, 0);
__storeI32($l0 + 1552, $l1);
break 2;
} while (false);
do {
$l15 = (int)(($l9 < -6917529027641081856));
$l14 = ($l15) ? ((__shru64($l9, 56)) & 31) : $l14;
$t45 = ($l14 === 0);
if ($t45) { break 1; }
$l15 = ($l15) ? (($l8 + 96) & 0xFFFFFFFF) : $l1;
$t46 = __loadI32($l0 + 1552);
$l1 = $t46;
do {
$t47 = __ltu64($l12, $l11);
if ($t47) { break 1; }
$t48 = __ltu64((__sub64($l12, $l11)), $l14);
if ($t48) { break 1; }
$t49 = ($l12 < 1);
if ($t49) { break 1; }
$t50 = ($l1 === 0);
if ($t50) { break 1; }
do {
$l16 = ($l14 & 0xFFFFFFFF);
$t51 = ($l16 === 0);
if ($t51) { break 1; }
__copy($__bloodpdfEngineM, ($l1 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l15, $l16);
} while (false);
__storeI64($l0 + 1560, __add64($l11, $l14));
break 2;
} while (false);
__storeI64($l8 + 312, $l12);
__storeI64($l8 + 304, $l11);
__storeI32($l8 + 296, $l1);
$t52 = __loadI32($l0 + 1556);
__storeI32($l8 + 300, $t52);
F265::run(($l8 + 8) & 0xFFFFFFFF, (($l8 + 296) & 0xFFFFFFFF), $l15, $l14, 2475381079);
$t53 = __loadI32($l8 + 8);
$l1 = $t53;
$t54 = __loadI32($l8 + 12);
$l15 = $t54;
$t55 = __loadI64($l8 + 16);
$l12 = $t55;
$t56 = __loadI64($l8 + 24);
__storeI64($l0 + 1568, $t56);
__storeI64($l0 + 1560, $l12);
__storeI32($l0 + 1556, $l15);
__storeI32($l0 + 1552, $l1);
} while (false);
$t57 = ($l9 < 1);
if ($t57) { break 1; }
$t58 = __loadI64($l8 + 112);
$t59 = ($t58 < 1);
if ($t59) { break 1; }
F61::run(($l8 + 96) & 0xFFFFFFFF);
} while (false);
$t60 = __loadI64($l0 + 1840);
$l9 = $t60;
$l1 = 4;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t61 = ($l9 === 0);
if ($t61) { break 2; }
$t62 = __loadI32($l0 + 1832);
$l17 = ($t62 + $l1) & 0xFFFFFFFF;
$t63 = __loadI328U($l17);
$l16 = ($t63 & 1) ? $l3 : $l2;
$l15 = ($l16 + 4294967295) & 0xFFFFFFFF;
$t64 = ($l15 > $l16);
if ($t64) { break 6; }
$t65 = __loadI64($l0 + 1864);
$t66 = !__ltu64($l15, $t65);
if ($t66) { break 7; }
$t67 = __loadI64($l0 + 1512);
$l12 = $t67;
$t68 = __loadI32((($l17 + 4294967292) & 0xFFFFFFFF));
$l16 = $t68;
$t69 = !__ltu64($l16, $l12);
if ($t69) { break 8; }
$t70 = __loadI32($l0 + 1856);
$l15 = ($t70 + (($l15 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t71 = __loadI32($l15 + 4);
$l17 = $t71;
$t72 = __loadI32($l15);
$l18 = $t72;
$t73 = __loadI32($l0 + 1504);
$l15 = $t73;
do {
$t74 = __loadI64($l0 + 1520);
$t75 = ($t74 !== 0);
if ($t75) { break 1; }
__storeI64($l8 + 272, 0);
__storeI64($l8 + 288, 0);
__storeI64($l8 + 280, $l12);
__storeI32($l8 + 272, $l15);
F583::run(($l8 + 272) & 0xFFFFFFFF, $l12, $l12, 2475381079);
$t76 = __loadI32($l8 + 272);
$l15 = $t76;
__storeI32($l0 + 1504, $l15);
$t77 = __loadI64($l8 + 280);
__storeI64($l0 + 1512, $t77);
$t78 = __loadI64($l8 + 288);
__storeI64($l0 + 1520, $t78);
} while (false);
$l16 = __mul32($l16, 28);
__storeI32((($l15 + $l16) & 0xFFFFFFFF) + 12, $l18);
$t79 = __loadI32($l0 + 1504);
__storeI32((($t79 + $l16) & 0xFFFFFFFF) + 16, $l17);
$l9 = __add64($l9, -1);
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__fill($__bloodpdfEngineM, ($l8 + 120) & 0xFFFFFFFF, 0, 80);
__storeI64($l8 + 208, 4194304);
__storeI64($l8 + 200, 32);
$l1 = ($l2 + 4294967295) & 0xFFFFFFFF;
$t80 = ($l1 > $l2);
if ($t80) { break 7; }
F587::run($l0, $l4, $l5, ($l8 + 120) & 0xFFFFFFFF, $l1, $l6, $l7, ($l8 + 248) & 0xFFFFFFFF);
F593::run(($l8 + 120) & 0xFFFFFFFF);
$t81 = __loadI32($l8 + 248);
$t82 = __loadI64($l8 + 256);
$t83 = __loadI64($l8 + 264);
F69::run($t81, $t82, $t83);
} while (false);
$__bloodpdfEngineG0 = ($l8 + 320) & 0xFFFFFFFF;
return;
} while (false);
F38::run(1237690539, 86);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1237690539, 90);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1237690539, 122);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1237690539, 118);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1237690539, 126);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1237690539, 153);
throw new \RuntimeException('wasm trap: unreachable');
}
}
