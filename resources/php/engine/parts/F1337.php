<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1337 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l3 = ($__bloodpdfEngineG0 - 256) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
__storeI64($l3 + 144, 0);
__storeI64($l3 + 136, 2);
__storeI32($l3 + 132, 0);
__storeI32($l3 + 128, 271830);
F1005::run(($l3 + 200) & 0xFFFFFFFF, $l0, $l1, ($l3 + 128) & 0xFFFFFFFF);
do {
$t0 = __loadI328U($l3 + 200);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$t2 = __loadI64($l3 + 224);
__storeI64($l3 + 248, $t2);
$t3 = __loadI64($l3 + 216);
__storeI64($l3 + 240, $t3);
$t4 = __loadI64($l3 + 208);
__storeI64($l3 + 232, $t4);
F59::run(($l3 + 56) & 0xFFFFFFFF, ($l3 + 232) & 0xFFFFFFFF);
$t5 = __loadI64($l3 + 72);
$l4 = $t5;
__storeI64($l3 + 192, $l4);
$t6 = __loadI64($l3 + 64);
$l5 = $t6;
__storeI64($l3 + 184, $l5);
$t7 = __loadI32($l3 + 60);
$l6 = $t7;
__storeI32($l3 + 180, $l6);
$t8 = __loadI32($l3 + 56);
$l7 = $t8;
__storeI32($l3 + 176, $l7);
do {
$t9 = __loadI64($l3 + 248);
$t10 = ($t9 < 1);
if ($t10) { break 1; }
F61::run(($l3 + 232) & 0xFFFFFFFF);
} while (false);
do {
$t11 = (((int)((((($l4 < -6917529027641081856)) ? ((__shru64($l4, 56)) & 31) : $l5) === 0))) === 0);
if ($t11) { break 1; }
$t12 = ($l4 < 1);
if ($t12) { break 2; }
F61::run(($l3 + 176) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$l8 = ($l2 + 768) & 0xFFFFFFFF;
$t13 = F492::run($l8, ($l3 + 176) & 0xFFFFFFFF);
$t14 = (($t13 & 255) !== 0);
if ($t14) { break 1; }
$t15 = __loadI64($l3 + 192);
$l9 = $t15;
__storeI64($l3 + 96, $l9);
$t16 = __loadI64($l3 + 184);
__storeI64($l3 + 88, $t16);
$t17 = __loadI64($l3 + 176);
__storeI64($l3 + 80, $t17);
do {
do {
$t18 = ($l9 > 0);
if ($t18) { break 1; }
$t19 = ($l9 !== -5764607523034234880);
if ($t19) { break 2; }
} while (false);
F179::run(($l3 + 80) & 0xFFFFFFFF);
$t20 = __loadI64($l3 + 96);
$l9 = $t20;
} while (false);
$t21 = __loadI32($l3 + 80);
$t22 = __loadI32($l3 + 84);
$t23 = __loadI64($l3 + 88);
F403::run($l8, $t21, $t22, $t23, $l9, $l1);
} while (false);
F189::run(($l3 + 32) & 0xFFFFFFFF, $l0, $l1);
$t24 = __loadI64($l3 + 48);
$l10 = $t24;
__storeI64($l3 + 120, $l10);
$t25 = __loadI64($l3 + 40);
__storeI64($l3 + 112, $t25);
$t26 = __loadI64($l3 + 32);
__storeI64($l3 + 104, $t26);
F1006::run(($l3 + 8) & 0xFFFFFFFF, ($l3 + 104) & 0xFFFFFFFF);
$t27 = __loadI64($l3 + 24);
$l9 = $t27;
$t28 = __loadI64($l3 + 16);
$l11 = $t28;
$t29 = __loadI32($l3 + 8);
$l0 = $t29;
do {
$t30 = ($l10 < 1);
if ($t30) { break 1; }
F61::run(($l3 + 104) & 0xFFFFFFFF);
} while (false);
$l8 = 0;
__storeI32($l3 + 156, 0);
__storeI32($l3 + 152, $l0);
__storeI64($l3 + 168, $l9);
__storeI64($l3 + 160, $l11);
do {
$l11 = __add64(((($l9 < -6917529027641081856)) ? ((__shru64($l9, 56)) & 31) : $l11), -4);
$t31 = __ltu64(10, $l11);
if ($t31) { break 1; }
do {
do {
do {
do {
do {
$t32 = ($l11 & 0xFFFFFFFF);
if ($t32 === 0) { break 4; } elseif ($t32 === 1) { break 6; } elseif ($t32 === 2) { break 3; } elseif ($t32 === 3) { break 5; } elseif ($t32 === 4) { break 1; } elseif ($t32 === 5) { break 6; } elseif ($t32 === 6) { break 6; } elseif ($t32 === 7) { break 6; } elseif ($t32 === 8) { break 6; } elseif ($t32 === 9) { break 6; } elseif ($t32 === 10) { break 2; } else { break 4; }
} while (false);
$t33 = __loadI64(((($l9 < -6917529027641081856)) ? (($l3 + 152) & 0xFFFFFFFF) : $l0));
$t34 = ($t33 !== 7526748012793130083);
if ($t34) { break 5; }
do {
$t35 = ($l9 < 1);
if ($t35) { break 1; }
F61::run(($l3 + 152) & 0xFFFFFFFF);
} while (false);
do {
$l0 = ($l2 + 256) & 0xFFFFFFFF;
$t36 = F492::run($l0, ($l3 + 176) & 0xFFFFFFFF);
$t37 = (($t36 & 255) !== 0);
if ($t37) { break 1; }
F403::run($l0, $l7, $l6, $l5, $l4, $l1);
break 7;
} while (false);
$t38 = ($l4 < 1);
if ($t38) { break 6; }
F61::run(($l3 + 176) & 0xFFFFFFFF);
break 6;
} while (false);
do {
$l0 = (($l9 < -6917529027641081856)) ? (($l3 + 152) & 0xFFFFFFFF) : $l0;
$t39 = F20::run($l0, 264217, 14);
$t40 = ($t39 === 0);
if ($t40) { break 1; }
$t41 = F20::run($l0, 264232, 14);
$t42 = $t41;
if ($t42) { break 5; }
} while (false);
do {
$t43 = ($l9 < 1);
if ($t43) { break 1; }
F61::run(($l3 + 152) & 0xFFFFFFFF);
} while (false);
do {
$l0 = ($l2 + 128) & 0xFFFFFFFF;
$t44 = F492::run($l0, ($l3 + 176) & 0xFFFFFFFF);
$t45 = (($t44 & 255) !== 0);
if ($t45) { break 1; }
F403::run($l0, $l7, $l6, $l5, $l4, $l1);
break 6;
} while (false);
$t46 = ($l4 < 1);
if ($t46) { break 5; }
F61::run(($l3 + 176) & 0xFFFFFFFF);
break 5;
} while (false);
$t47 = F20::run((($l9 < -6917529027641081856)) ? (($l3 + 152) & 0xFFFFFFFF) : $l0, 266505, 6);
$t48 = $t47;
if ($t48) { break 3; }
do {
$t49 = ($l9 < 1);
if ($t49) { break 1; }
F61::run(($l3 + 152) & 0xFFFFFFFF);
} while (false);
do {
$l0 = ($l2 + 384) & 0xFFFFFFFF;
$t50 = F492::run($l0, ($l3 + 176) & 0xFFFFFFFF);
$t51 = (($t50 & 255) !== 0);
if ($t51) { break 1; }
F403::run($l0, $l7, $l6, $l5, $l4, $l1);
break 5;
} while (false);
$t52 = ($l4 < 1);
if ($t52) { break 4; }
F61::run(($l3 + 176) & 0xFFFFFFFF);
break 4;
} while (false);
$t53 = __loadI32(((($l9 < -6917529027641081856)) ? (($l3 + 152) & 0xFFFFFFFF) : $l0));
$l8 = (int)(($t53 === 1802723693));
break 2;
} while (false);
$t54 = F20::run((($l9 < -6917529027641081856)) ? (($l3 + 152) & 0xFFFFFFFF) : $l0, 267131, 7);
$t55 = $t54;
if ($t55) { break 1; }
do {
$t56 = ($l9 < 1);
if ($t56) { break 1; }
F61::run(($l3 + 152) & 0xFFFFFFFF);
} while (false);
do {
$l0 = ($l2 + 512) & 0xFFFFFFFF;
$t57 = F492::run($l0, ($l3 + 176) & 0xFFFFFFFF);
$t58 = (($t57 & 255) !== 0);
if ($t58) { break 1; }
F403::run($l0, $l7, $l6, $l5, $l4, $l1);
break 3;
} while (false);
$t59 = ($l4 < 1);
if ($t59) { break 2; }
F61::run(($l3 + 176) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$t60 = ($l9 < 1);
if ($t60) { break 1; }
F61::run(($l3 + 152) & 0xFFFFFFFF);
} while (false);
do {
$t61 = $l8;
if ($t61) { break 1; }
$t62 = ($l4 < 1);
if ($t62) { break 2; }
F61::run(($l3 + 176) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$l0 = ($l2 + 640) & 0xFFFFFFFF;
$t63 = F492::run($l0, ($l3 + 176) & 0xFFFFFFFF);
$t64 = (($t63 & 255) !== 0);
if ($t64) { break 1; }
F403::run($l0, $l7, $l6, $l5, $l4, $l1);
break 2;
} while (false);
$t65 = ($l4 < 1);
if ($t65) { break 1; }
F61::run(($l3 + 176) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 256) & 0xFFFFFFFF;
}
}
