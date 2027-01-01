<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1262 {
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
$l15 = 0.0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l7 = ($__bloodpdfEngineG0 - 480) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$l8 = ($l3 + 120) & 0xFFFFFFFF;
F950::run(($l7 + 456) & 0xFFFFFFFF, $l8);
$l9 = 1;
do {
$t0 = (($l6 & 1) === 0);
if ($t0) { break 1; }
do {
$t1 = __loadI64($l3 + 136);
$l10 = $t1;
$t2 = __loadI64($l3 + 128);
$l11 = (int)(($l10 < -6917529027641081856));
$t3 = __ltu64((($l11) ? ((__shru64($l10, 56)) & 31) : $t2), 3);
if ($t3) { break 1; }
$t4 = __loadI32($l8);
$l11 = ($l11) ? $l8 : $t4;
$t5 = __loadI328U($l11);
$t6 = ($t5 !== 226);
if ($t6) { break 1; }
$l9 = 1;
$t7 = __loadI328U((($l11 + 1) & 0xFFFFFFFF));
$t8 = ($t7 !== 128);
if ($t8) { break 1; }
do {
$t9 = __loadI328U((($l11 + 2) & 0xFFFFFFFF));
$t10 = ($t9 + 4294967123) & 0xFFFFFFFF;
if ($t10 === 0) { break 1; } elseif ($t10 === 1) { break 3; } else { break 2; }
} while (false);
$l9 = 0;
break 2;
} while (false);
$t11 = F1243::run($l8);
$l9 = $t11;
} while (false);
$t12 = __loadI32($l7 + 456);
$l12 = $t12;
$t13 = __loadI64($l7 + 464);
$l13 = $t13;
$l14 = (($l13 === 0)) ? 1298624 : $l12;
$l15 = $l4 + (0.01);
$l16 = $l9 & 1;
$l17 = $l13;
$l10 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$l18 = $l10;
$t14 = !__ltu64($l18, $l17);
if ($t14) { break 1; }
$l10 = __add64((__sub64($l17, $l18)), 1);
$t15 = ($l10 === 0);
if ($t15) { break 2; }
$l10 = __add64((__shru64($l10, 1)), $l18);
do {
do {
$t16 = ($l16 === 0);
if ($t16) { break 1; }
F2336::run($l7, $l14, $l13, $l10);
$t17 = __loadI64($l7 + 16);
$l19 = $t17;
$t18 = __loadI64($l7 + 8);
$l20 = $t18;
$t19 = __loadI32($l7 + 4);
$l8 = $t19;
$t20 = __loadI32($l7);
$l11 = $t20;
break 2;
} while (false);
F2337::run(($l7 + 24) & 0xFFFFFFFF, $l14, $l13, $l10);
$t21 = __loadI64($l7 + 40);
$l19 = $t21;
$t22 = __loadI64($l7 + 32);
$l20 = $t22;
$t23 = __loadI32($l7 + 28);
$l8 = $t23;
$t24 = __loadI32($l7 + 24);
$l11 = $t24;
} while (false);
__storeI32($l7 + 432, $l11);
__storeI32($l7 + 436, $l8);
__storeI64($l7 + 440, $l20);
__storeI64($l7 + 448, $l19);
$t25 = __loadI32($l3 + 280);
$t26 = __loadF64($l3 + 232);
$t27 = __loadF64($l3 + 240);
$t28 = F1309::run($l2, $t25, ($l7 + 432) & 0xFFFFFFFF, $t26, $t27, 0, $l5);
$l4 = $t28;
do {
$t29 = __loadI64($l7 + 448);
$t30 = ($t29 < 1);
if ($t30) { break 1; }
F64::run(($l7 + 432) & 0xFFFFFFFF);
} while (false);
$t31 = ($l4 <= $l15);
if ($t31) { continue 4; }
$l17 = __add64($l10, -1);
$t32 = !__ltu64($l10, $l17);
if ($t32) { break 3; }
F45::run(1609092349, 67);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t33 = ($l18 !== 0);
if ($t33) { break 1; }
$l3 = 0;
$t34 = __loadI64($l7 + 472);
$t35 = ($t34 === 0);
if ($t35) { break 5; }
F85::run($l12);
break 5;
} while (false);
do {
do {
do {
$t36 = (($l9 & 1) === 0);
if ($t36) { break 1; }
F2336::run(($l7 + 48) & 0xFFFFFFFF, $l14, $l13, $l18);
$t37 = __loadI64($l7 + 64);
$l10 = $t37;
$t38 = __loadI64($l7 + 56);
$l18 = $t38;
$t39 = __loadI32($l7 + 52);
$l8 = $t39;
$t40 = __loadI32($l7 + 48);
$l11 = $t40;
$t41 = __loadI64($l7 + 472);
$t42 = (((int)(($t41 === 0))) === 0);
if ($t42) { break 2; }
break 3;
} while (false);
F2337::run(($l7 + 72) & 0xFFFFFFFF, $l14, $l13, $l18);
$t43 = __loadI64($l7 + 88);
$l10 = $t43;
$t44 = __loadI64($l7 + 80);
$l18 = $t44;
$t45 = __loadI32($l7 + 76);
$l8 = $t45;
$t46 = __loadI32($l7 + 72);
$l11 = $t46;
$t47 = __loadI64($l7 + 472);
$t48 = ($t47 === 0);
if ($t48) { break 2; }
} while (false);
F85::run($l12);
} while (false);
__storeI32($l7 + 408, $l11);
__storeI32($l7 + 412, $l8);
__storeI64($l7 + 416, $l18);
__storeI64($l7 + 424, $l10);
$t49 = __loadI32($l3 + 280);
$t50 = __loadF64($l3 + 232);
$t51 = __loadF64($l3 + 216);
$l4 = $t51;
$t52 = __loadF64($l3 + 224);
$t53 = __loadF64($l3 + 240);
$t54 = __loadF64($l3 + 248);
F1168::run(($l7 + 96) & 0xFFFFFFFF, $l2, $t49, ($l7 + 408) & 0xFFFFFFFF, $t50, ($l3 + 293) & 0xFFFFFFFF, $l4, $t52, $t53, $t54, 0, $l5);
do {
$t55 = ($l10 < 1);
if ($t55) { break 1; }
F64::run(($l7 + 408) & 0xFFFFFFFF);
} while (false);
$t56 = __loadI328U($l3 + 297);
__storeI328($l7 + 393, $t56);
$t57 = __loadF64($l7 + 352);
$l15 = $t57;
do {
do {
$t58 = (($l6 & 1) === 0);
if ($t58) { break 1; }
$t59 = __loadF64($l3 + 256);
$l4 = ($l4 + $t59) - $l15;
__storeF64($l7 + 312, $l4);
break 2;
} while (false);
$l4 = $l4 + $l15;
} while (false);
$l11 = ($l1 + 1752) & 0xFFFFFFFF;
$t60 = F125::run($l11, ($l7 + 96) & 0xFFFFFFFF);
$l8 = $t60;
F126::run(($l7 + 96) & 0xFFFFFFFF);
$t61 = __loadI32($l3 + 284);
F106::run($l11, $l8, $t61);
__storeF64($l0 + 16, $l4);
__storeI32($l0 + 8, $l8);
$l3 = 1;
break 4;
} while (false);
F45::run(1609092349, 26);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l10 = $l18;
continue 1;
}
} while (false);
__storeI328($l0, $l3);
$__bloodpdfEngineG0 = ($l7 + 480) & 0xFFFFFFFF;
}
}
