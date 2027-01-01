<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1422 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, $l21, $l22, $l23) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0.0;
$l29 = 0.0;
$l24 = ($__bloodpdfEngineG0 - 464) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l24;
__fill($__bloodpdfEngineM, ($l24 + 192) & 0xFFFFFFFF, 0, 232);
__storeI64($l24 + 208, 4607182418800017408);
__storeI64($l24 + 184, 4607182418800017408);
__fill($__bloodpdfEngineM, ($l24 + 424) & 0xFFFFFFFF, 0, 36);
$t0 = __loadI32($l1 + 264);
$l25 = $t0;
__storeI32($l24 + 448, $l25);
$t1 = __loadI32($l1 + 268);
__storeI32($l24 + 452, $t1);
__storeI328($l24 + 459, 1);
$t2 = __loadI328U($l1 + 272);
$t3 = __loadI328U($l1 + 273);
__storeI328($l24 + 456, $t2 & ($t3 ^ 1));
do {
do {
do {
do {
$l26 = __sub64($l6, $l5);
$t4 = __ltu64($l6, $l26);
if ($t4) { break 1; }
$l26 = __add64($l26, 1);
$t5 = ($l26 === 0);
if ($t5) { break 2; }
F20::run($l24, $l26, 0, 48, 0);
$t6 = __loadI64($l24 + 8);
$t7 = (((int)(($t6 === 0))) === 0);
if ($t7) { break 3; }
$t8 = __loadI64($l24);
$l26 = $t8;
$l27 = __add64($l26, 64);
$t9 = __ltu64($l27, $l26);
if ($t9) { break 4; }
F97::run(($l24 + 160) & 0xFFFFFFFF, $l27);
__fill($__bloodpdfEngineM, ($l24 + 96) & 0xFFFFFFFF, 0, 59);
F1070::run($l0, ($l24 + 184) & 0xFFFFFFFF, ($l24 + 160) & 0xFFFFFFFF, ($l24 + 96) & 0xFFFFFFFF, $l3, $l4, $l5, $l6, $l9, $l10, $l11, $l12, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, $l21, ($l22 + 1) & 0xFFFFFFFF, $l23);
F1072::run(($l24 + 96) & 0xFFFFFFFF, ($l24 + 160) & 0xFFFFFFFF);
F660::run(($l24 + 96) & 0xFFFFFFFF);
F1073::run(($l24 + 64) & 0xFFFFFFFF, $l3, $l4, $l5, $l6, $l9, $l10);
$t10 = __loadF64($l24 + 88);
$l10 = $t10;
$t11 = __loadF64($l24 + 80);
$l9 = $t11;
$t12 = __loadF64($l24 + 72);
$l28 = $t12;
$t13 = __loadF64($l24 + 64);
$l29 = $t13;
F97::run(($l24 + 40) & 0xFFFFFFFF, 256);
F1074::run(($l24 + 40) & 0xFFFFFFFF, $l29, $l28, $l9, $l10);
F98::run(($l24 + 40) & 0xFFFFFFFF, 1091857, 63);
F1075::run($l0, ($l24 + 40) & 0xFFFFFFFF, $l13, $l14, $l15, $l16, $l17, $l18, $l19, $l20, ($l24 + 184) & 0xFFFFFFFF);
do {
do {
$t14 = __loadI328U($l24 + 456);
$t15 = ($t14 !== 1);
if ($t15) { break 1; }
$t16 = __loadI64($l0 + 88);
F1382::run(($l24 + 40) & 0xFFFFFFFF, 1220472, $t16);
$l19 = ($l24 + 232) & 0xFFFFFFFF;
$t17 = __loadI64($l19);
$l6 = $t17;
__storeI64($l19, 0);
$t18 = __loadI64($l19 + 8);
$l5 = $t18;
__storeI64($l19 + 8, 0);
$t19 = __loadI64($l19 + 16);
$l20 = $t19;
__storeI64($l19 + 16, 0);
__storeI64($l24 + 32, $l20);
__storeI64($l24 + 24, $l5);
__storeI64($l24 + 16, $l6);
F1076::run(($l24 + 184) & 0xFFFFFFFF);
$t20 = __loadI32($l0 + 200);
$l17 = $t20;
$t21 = F74::run(($l0 + 80) & 0xFFFFFFFF, 40, 4019415059);
$l19 = $t21;
__storeI328($l19 + 32, 0);
__storeI32($l19 + 28, $l17);
__storeI32($l19 + 24, $l25);
$t22 = __loadI64($l24 + 32);
__storeI64($l19 + 16, $t22);
$t23 = __loadI64($l24 + 24);
__storeI64($l19 + 8, $t23);
$t24 = __loadI64($l24 + 16);
__storeI64($l19, $t24);
break 2;
} while (false);
F1076::run(($l24 + 184) & 0xFFFFFFFF);
} while (false);
$t25 = __loadI64($l24 + 176);
$l6 = $t25;
$t26 = __loadI32($l24 + 40);
$l19 = $t26;
$t27 = __loadI64($l24 + 48);
$l5 = $t27;
$t28 = __loadI32($l24 + 160);
$l17 = $t28;
$t29 = __loadI64($l24 + 168);
$l20 = $t29;
$t30 = F1077::run($l0, (($l5 === 0)) ? 1298368 : $l19, $l5, (($l20 === 0)) ? 1298368 : $l17, $l20, $l21);
$l21 = $t30;
do {
$t31 = ($l6 === 0);
if ($t31) { break 1; }
F85::run($l17);
} while (false);
do {
$t32 = __loadI64($l24 + 56);
$t33 = ($t32 === 0);
if ($t33) { break 1; }
F85::run($l19);
} while (false);
$t34 = __loadI64($l1 + 176);
$l6 = $t34;
$t35 = F74::run(($l1 + 168) & 0xFFFFFFFF, 4, 4019415059);
__storeI32($t35, $l21);
$t36 = F1388::run($l0, $l1, $l7, $l7, $l8);
$l1 = $t36;
F98::run($l2, 1094018, 2);
F1386::run($l2, $l1);
F1382::run($l2, 1220816, $l6);
F98::run($l2, 1094856, 6);
$__bloodpdfEngineG0 = ($l24 + 464) & 0xFFFFFFFF;
return;
} while (false);
F45::run(2009707529, 31);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(2009707529, 30);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(2009707529, 29);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(2009707529, 28);
throw new \RuntimeException('wasm trap: unreachable');
}
}
