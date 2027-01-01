<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2054 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l2 = ($__bloodpdfEngineG0 - 288) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F65::run(($l2 + 120) & 0xFFFFFFFF, $l1);
$t0 = __loadI64($l2 + 136);
$l3 = $t0;
__storeI64($l2 + 160, $l3);
$t1 = __loadI64($l2 + 128);
__storeI64($l2 + 152, $t1);
$t2 = __loadI64($l2 + 120);
__storeI64($l2 + 144, $t2);
F829::run(($l2 + 96) & 0xFFFFFFFF, ($l2 + 144) & 0xFFFFFFFF);
$t3 = __loadI64($l2 + 112);
$l4 = $t3;
$t4 = __loadI64($l2 + 104);
$l5 = $t4;
$t5 = __loadI32($l2 + 100);
$l6 = $t5;
$t6 = __loadI32($l2 + 96);
$l1 = $t6;
do {
$t7 = ($l3 < 1);
if ($t7) { break 1; }
F64::run(($l2 + 144) & 0xFFFFFFFF);
} while (false);
__storeI32($l2 + 268, $l6);
__storeI64($l2 + 280, $l4);
__storeI64($l2 + 272, $l5);
__storeI32($l2 + 264, $l1);
$l6 = (int)(($l4 < -6917529027641081856));
$l1 = ($l6) ? (($l2 + 264) & 0xFFFFFFFF) : $l1;
do {
do {
$l5 = ($l6) ? ((__shru64($l4, 56)) & 31) : $l5;
$l3 = __add64($l5, -3);
$t8 = __ltu64(1, $l3);
if ($t8) { break 1; }
do {
do {
$t9 = ($l3 & 0xFFFFFFFF);
if ($t9 === 0) { break 1; } elseif ($t9 === 1) { break 2; } else { break 1; }
} while (false);
$t10 = F21::run($l1, 1059846, 3);
$t11 = $t10;
if ($t11) { break 2; }
$l7 = 1;
$l3 = 8589934593;
$t12 = ($l4 < 1);
if ($t12) { break 3; }
F64::run(($l2 + 264) & 0xFFFFFFFF);
break 3;
} while (false);
$t13 = __loadI32($l1);
$t14 = ($t13 !== 1852143205);
if ($t14) { break 1; }
$l7 = 0;
$l3 = 8589934593;
$t15 = ($l4 < 1);
if ($t15) { break 2; }
F64::run(($l2 + 264) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l2 + 256, 0);
__storeI64($l2 + 248, 0);
__storeI64($l2 + 240, 0);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t16 = ($l5 === 0);
if ($t16) { break 2; }
do {
do {
$t17 = __loadI328U($l1);
$l6 = $t17;
$t18 = ($l6 > 32);
if ($t18) { break 1; }
$t19 = (((__shru64(4294981120, $l6)) & 0xFFFFFFFF)) & 1;
if ($t19) { break 2; }
} while (false);
F99::run(($l2 + 240) & 0xFFFFFFFF, $l6);
} while (false);
$l5 = __add64($l5, -1);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t20 = ($l4 < 1);
if ($t20) { break 1; }
F64::run(($l2 + 264) & 0xFFFFFFFF);
} while (false);
$t21 = __loadI32($l2 + 240);
$l8 = $t21;
$t22 = __loadI64($l2 + 248);
$l5 = $t22;
F641::run(($l2 + 72) & 0xFFFFFFFF, (($l5 === 0)) ? 1298368 : $l8, $l5);
$t23 = __loadI64($l2 + 88);
$l5 = $t23;
$t24 = __loadI64($l2 + 80);
$l4 = $t24;
$t25 = __loadI32($l2 + 76);
$l1 = $t25;
$t26 = __loadI32($l2 + 72);
$l6 = $t26;
do {
$t27 = __loadI64($l2 + 256);
$t28 = ($t27 === 0);
if ($t28) { break 1; }
F85::run($l8);
} while (false);
__storeI32($l2 + 220, $l1);
__storeI32($l2 + 216, $l6);
__storeI64($l2 + 232, $l5);
__storeI64($l2 + 224, $l4);
$l3 = 0;
do {
do {
$t29 = (((($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $l4) !== 0);
if ($t29) { break 1; }
$l7 = 0;
$t30 = ($l5 < 1);
if ($t30) { break 3; }
F64::run(($l2 + 216) & 0xFFFFFFFF);
break 2;
} while (false);
F1027::run(($l2 + 56) & 0xFFFFFFFF, ($l2 + 216) & 0xFFFFFFFF, 1228536);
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
$t31 = __loadI64($l2 + 56);
$t32 = ($t31 !== 0);
if ($t32) { break 1; }
$t33 = __loadI64($l2 + 64);
$l3 = $t33;
F67::run(($l2 + 32) & 0xFFFFFFFF, ($l2 + 216) & 0xFFFFFFFF, 0, $l3);
$t34 = __loadI64($l2 + 48);
$l5 = $t34;
__storeI64($l2 + 208, $l5);
$t35 = __loadI64($l2 + 40);
$l4 = $t35;
__storeI64($l2 + 200, $l4);
$t36 = __loadI32($l2 + 36);
__storeI32($l2 + 196, $t36);
$t37 = __loadI32($l2 + 32);
$l1 = $t37;
__storeI32($l2 + 192, $l1);
$l4 = (($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $l4;
$t38 = __ltu64(1, $l4);
if ($t38) { break 4; }
$t39 = ($l4 & 0xFFFFFFFF);
if ($t39 === 0) { break 3; } elseif ($t39 === 1) { break 2; } else { break 3; }
} while (false);
$t40 = F975::run(($l2 + 216) & 0xFFFFFFFF);
$l5 = $t40;
do {
$t41 = __loadI64($l2 + 232);
$t42 = ($t41 < 1);
if ($t42) { break 1; }
F64::run(($l2 + 216) & 0xFFFFFFFF);
} while (false);
$l3 = 0;
$l7 = 0;
$t43 = (($l5 & 255) !== 1);
if ($t43) { break 11; }
$l7 = __shru64($l5, 32);
$l3 = 1;
break 11;
} while (false);
$t44 = __loadI328U(((($l5 < -6917529027641081856)) ? (($l2 + 192) & 0xFFFFFFFF) : $l1));
$t45 = ($t44 + 4294967253) & 0xFFFFFFFF;
if ($t45 === 0) { break 1; } elseif ($t45 === 1) { break 2; } elseif ($t45 === 2) { break 3; } else { break 2; }
} while (false);
$l9 = 4294967297;
$t46 = ($l5 < 1);
if ($t46) { break 3; }
F64::run(($l2 + 192) & 0xFFFFFFFF);
break 3;
} while (false);
$t47 = F975::run(($l2 + 192) & 0xFFFFFFFF);
$l4 = $t47;
do {
$t48 = ($l5 < 1);
if ($t48) { break 1; }
F64::run(($l2 + 192) & 0xFFFFFFFF);
} while (false);
$t49 = (($l4 & 255) !== 1);
if ($t49) { break 3; }
$l9 = $l4 & -4294967295;
break 2;
} while (false);
$l9 = -4294967295;
$t50 = ($l5 < 1);
if ($t50) { break 1; }
F64::run(($l2 + 192) & 0xFFFFFFFF);
} while (false);
$l5 = __add64($l3, 1);
$t51 = ($l5 === 0);
if ($t51) { break 4; }
$t52 = __loadI64($l2 + 232);
$l4 = $t52;
$t53 = __loadI64($l2 + 224);
F67::run(($l2 + 8) & 0xFFFFFFFF, ($l2 + 216) & 0xFFFFFFFF, $l5, (($l4 < -6917529027641081856)) ? ((__shru64($l4, 56)) & 31) : $t53);
$t54 = __loadI64($l2 + 24);
$l5 = $t54;
__storeI64($l2 + 184, $l5);
$t55 = __loadI64($l2 + 16);
$l4 = $t55;
__storeI64($l2 + 176, $l4);
$t56 = __loadI64($l2 + 8);
__storeI64($l2 + 168, $t56);
do {
$t57 = __loadI64($l2 + 232);
$t58 = ($t57 < 1);
if ($t58) { break 1; }
F64::run(($l2 + 216) & 0xFFFFFFFF);
} while (false);
$t59 = (((int)((((($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $l4) === 0))) === 0);
if ($t59) { break 2; }
$l7 = 0;
$t60 = ($l5 < 1);
if ($t60) { break 3; }
F64::run(($l2 + 168) & 0xFFFFFFFF);
break 3;
} while (false);
$l3 = 0;
$l7 = 0;
$t61 = __loadI64($l2 + 232);
$t62 = ($t61 < 1);
if ($t62) { break 5; }
F64::run(($l2 + 216) & 0xFFFFFFFF);
break 4;
} while (false);
$t63 = F975::run(($l2 + 168) & 0xFFFFFFFF);
$l4 = $t63;
do {
$t64 = ($l5 < 1);
if ($t64) { break 1; }
F64::run(($l2 + 168) & 0xFFFFFFFF);
} while (false);
$l3 = 0;
$l7 = 0;
$t65 = (($l4 & 255) !== 1);
if ($t65) { break 4; }
$l7 = __shru64($l4, 32);
} while (false);
$l3 = $l9;
break 3;
} while (false);
F45::run(2112773142, 102);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = 0;
$l7 = 0;
} while (false);
__storeI64($l0, $l3);
__storeI64($l0 + 8, $l7);
$__bloodpdfEngineG0 = ($l2 + 288) & 0xFFFFFFFF;
}
}
