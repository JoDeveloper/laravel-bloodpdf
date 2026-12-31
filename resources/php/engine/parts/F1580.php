<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1580 {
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
$l2 = ($__bloodpdfEngineG0 - 336) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F59::run(($l2 + 136) & 0xFFFFFFFF, $l1);
$t0 = __loadI64($l2 + 152);
$l3 = $t0;
__storeI64($l2 + 200, $l3);
$t1 = __loadI64($l2 + 144);
__storeI64($l2 + 192, $t1);
$t2 = __loadI64($l2 + 136);
__storeI64($l2 + 184, $t2);
F60::run(($l2 + 112) & 0xFFFFFFFF, ($l2 + 184) & 0xFFFFFFFF);
$t3 = __loadI64($l2 + 128);
$l4 = $t3;
$t4 = __loadI64($l2 + 120);
$l5 = $t4;
$t5 = __loadI32($l2 + 116);
$l6 = $t5;
$t6 = __loadI32($l2 + 112);
$l1 = $t6;
do {
$t7 = ($l3 < 1);
if ($t7) { break 1; }
F61::run(($l2 + 184) & 0xFFFFFFFF);
} while (false);
__storeI32($l2 + 316, $l6);
__storeI64($l2 + 328, $l4);
__storeI64($l2 + 320, $l5);
__storeI32($l2 + 312, $l1);
$l6 = (int)(($l4 < -6917529027641081856));
$l1 = ($l6) ? (($l2 + 312) & 0xFFFFFFFF) : $l1;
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
$t10 = F20::run($l1, 272176, 3);
$t11 = $t10;
if ($t11) { break 2; }
$l5 = 1;
$l3 = 8589934593;
$t12 = ($l4 < 1);
if ($t12) { break 3; }
F61::run(($l2 + 312) & 0xFFFFFFFF);
break 3;
} while (false);
$t13 = __loadI32($l1);
$t14 = ($t13 !== 1852143205);
if ($t14) { break 1; }
$l5 = 0;
$l3 = 8589934593;
$t15 = ($l4 < 1);
if ($t15) { break 2; }
F61::run(($l2 + 312) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l2 + 304, 0);
__storeI64($l2 + 296, 0);
__storeI64($l2 + 288, 0);
__storeI64($l2 + 280, 0);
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
F88::run(($l2 + 280) & 0xFFFFFFFF, $l6);
} while (false);
$l5 = __add64($l5, -1);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t20 = ($l4 < 1);
if ($t20) { break 1; }
F61::run(($l2 + 312) & 0xFFFFFFFF);
} while (false);
F120::run(($l2 + 96) & 0xFFFFFFFF, ($l2 + 280) & 0xFFFFFFFF);
$t21 = __loadI32($l2 + 96);
$t22 = __loadI64($l2 + 104);
F598::run(($l2 + 72) & 0xFFFFFFFF, $t21, $t22);
$t23 = __loadI64($l2 + 72);
$l3 = $t23;
$t24 = __loadI64($l2 + 80);
$l4 = $t24;
$t25 = __loadI64($l2 + 88);
$l5 = $t25;
F118::run(($l2 + 280) & 0xFFFFFFFF);
__storeI64($l2 + 272, $l5);
__storeI64($l2 + 264, $l4);
__storeI64($l2 + 256, $l3);
$l3 = 0;
do {
do {
do {
$t26 = (((($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $l4) !== 0);
if ($t26) { break 1; }
$t27 = ($l5 < 1);
if ($t27) { break 3; }
F61::run(($l2 + 256) & 0xFFFFFFFF);
break 2;
} while (false);
__storeI64($l2 + 168, 1);
__storeI32($l2 + 164, 0);
__storeI32($l2 + 160, 267680);
__storeI64($l2 + 176, 0);
F1507::run(($l2 + 56) & 0xFFFFFFFF, ($l2 + 256) & 0xFFFFFFFF, ($l2 + 160) & 0xFFFFFFFF);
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
$t28 = __loadI64($l2 + 56);
$t29 = ($t28 !== 0);
if ($t29) { break 1; }
$t30 = __loadI64($l2 + 64);
$l3 = $t30;
F78::run(($l2 + 32) & 0xFFFFFFFF, ($l2 + 256) & 0xFFFFFFFF, 0, $l3);
$t31 = __loadI64($l2 + 48);
$l5 = $t31;
__storeI64($l2 + 248, $l5);
$t32 = __loadI64($l2 + 40);
$l4 = $t32;
__storeI64($l2 + 240, $l4);
$t33 = __loadI32($l2 + 36);
__storeI32($l2 + 236, $t33);
$t34 = __loadI32($l2 + 32);
$l1 = $t34;
__storeI32($l2 + 232, $l1);
$l4 = (($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $l4;
$t35 = __ltu64(1, $l4);
if ($t35) { break 4; }
$t36 = ($l4 & 0xFFFFFFFF);
if ($t36 === 0) { break 3; } elseif ($t36 === 1) { break 2; } else { break 3; }
} while (false);
$t37 = F1085::run(($l2 + 256) & 0xFFFFFFFF);
$l4 = $t37;
do {
$t38 = __loadI64($l2 + 272);
$t39 = ($t38 < 1);
if ($t39) { break 1; }
F61::run(($l2 + 256) & 0xFFFFFFFF);
} while (false);
$l3 = 0;
$l5 = 0;
$t40 = (($l4 & 255) !== 1);
if ($t40) { break 12; }
$l5 = __shru64($l4, 32);
$l3 = 1;
break 12;
} while (false);
$t41 = __loadI328U(((($l5 < -6917529027641081856)) ? (($l2 + 232) & 0xFFFFFFFF) : $l1));
$t42 = ($t41 + 4294967253) & 0xFFFFFFFF;
if ($t42 === 0) { break 1; } elseif ($t42 === 1) { break 2; } elseif ($t42 === 2) { break 3; } else { break 2; }
} while (false);
$l7 = 4294967297;
$t43 = ($l5 < 1);
if ($t43) { break 3; }
F61::run(($l2 + 232) & 0xFFFFFFFF);
break 3;
} while (false);
$t44 = F1085::run(($l2 + 232) & 0xFFFFFFFF);
$l4 = $t44;
do {
$t45 = ($l5 < 1);
if ($t45) { break 1; }
F61::run(($l2 + 232) & 0xFFFFFFFF);
} while (false);
$t46 = (($l4 & 255) !== 1);
if ($t46) { break 3; }
$l7 = $l4 & -4294967295;
break 2;
} while (false);
$l7 = -4294967295;
$t47 = ($l5 < 1);
if ($t47) { break 1; }
F61::run(($l2 + 232) & 0xFFFFFFFF);
} while (false);
$l5 = __add64($l3, 1);
$t48 = ($l5 === 0);
if ($t48) { break 4; }
$t49 = __loadI64($l2 + 272);
$l4 = $t49;
$t50 = __loadI64($l2 + 264);
F78::run(($l2 + 8) & 0xFFFFFFFF, ($l2 + 256) & 0xFFFFFFFF, $l5, (($l4 < -6917529027641081856)) ? ((__shru64($l4, 56)) & 31) : $t50);
$t51 = __loadI64($l2 + 24);
$l4 = $t51;
__storeI64($l2 + 224, $l4);
$t52 = __loadI64($l2 + 16);
$l5 = $t52;
__storeI64($l2 + 216, $l5);
$t53 = __loadI64($l2 + 8);
__storeI64($l2 + 208, $t53);
do {
$t54 = __loadI64($l2 + 272);
$t55 = ($t54 < 1);
if ($t55) { break 1; }
F61::run(($l2 + 256) & 0xFFFFFFFF);
} while (false);
$t56 = (((int)((((($l4 < -6917529027641081856)) ? ((__shru64($l4, 56)) & 31) : $l5) === 0))) === 0);
if ($t56) { break 2; }
$l5 = 0;
$t57 = ($l4 < 1);
if ($t57) { break 3; }
F61::run(($l2 + 208) & 0xFFFFFFFF);
break 3;
} while (false);
$t58 = __loadI64($l2 + 272);
$t59 = ($t58 < 1);
if ($t59) { break 4; }
F61::run(($l2 + 256) & 0xFFFFFFFF);
break 4;
} while (false);
$t60 = F1085::run(($l2 + 208) & 0xFFFFFFFF);
$l8 = $t60;
do {
$t61 = ($l4 < 1);
if ($t61) { break 1; }
F61::run(($l2 + 208) & 0xFFFFFFFF);
} while (false);
$l3 = 0;
$l5 = 0;
$t62 = (($l8 & 255) !== 1);
if ($t62) { break 5; }
$l5 = __shru64($l8, 32);
} while (false);
$l3 = $l7;
break 4;
} while (false);
F38::run(2112773142, 102);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = 0;
} while (false);
$l5 = 0;
} while (false);
__storeI64($l0, $l3);
__storeI64($l0 + 8, $l5);
$__bloodpdfEngineG0 = ($l2 + 336) & 0xFFFFFFFF;
}
}
