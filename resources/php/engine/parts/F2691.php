<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2691 {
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
$l7 = ($__bloodpdfEngineG0 - 240) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$l8 = ($l7 + 64) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t0 = __ltu64($l2, $l1);
if ($t0) { break 1; }
__storeI328($l6 + 24, 3);
break 6;
} while (false);
do {
$t1 = __loadI328U((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t2 = ($t1 === 34);
if ($t2) { break 1; }
do {
$t3 = F2602::run($l0, $l1, $l2);
$l2 = $t3;
$t4 = !__ltu64($l2, $l1);
if ($t4) { break 1; }
$t5 = __loadI328U((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t6 = ($t5 === 34);
if ($t6) { break 2; }
} while (false);
__storeI328($l6 + 24, 3);
break 6;
} while (false);
do {
do {
do {
do {
do {
$l9 = __add64($l2, 1);
$t7 = F2620::run($l0, $l1, $l9);
$l10 = $t7;
$t8 = !__ltu64($l10, $l1);
if ($t8) { break 1; }
$t9 = __loadI328U((($l0 + (($l10 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t10 = ($t9 !== 34);
if ($t10) { break 1; }
do {
$t11 = !__ltu64($l2, $l10);
if ($t11) { break 1; }
F645::run($l7, ($l0 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF, __sub64($l10, $l9), 1148951839);
$t12 = __loadI64($l7);
$l2 = $t12;
$t13 = __loadI64($l7 + 8);
$l9 = $t13;
$t14 = __loadI64($l7 + 16);
$l11 = $t14;
$t15 = F74::run($l4, 24, 1148951839);
$l12 = $t15;
__storeI64($l12 + 16, $l11);
__storeI64($l12 + 8, $l9);
__storeI64($l12, $l2);
$l2 = __add64($l10, 1);
break 3;
} while (false);
F48::run(574475919, 82);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t16 = F2620::run($l0, $l1, $l9);
$l10 = $t16;
$t17 = !__ltu64($l10, $l1);
if ($t17) { break 1; }
$t18 = __loadI328U((($l0 + (($l10 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t19 = ($t18 !== 34);
if ($t19) { break 1; }
$t20 = !__ltu64($l2, $l10);
if ($t20) { break 3; }
F645::run(($l7 + 24) & 0xFFFFFFFF, ($l0 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF, __sub64($l10, $l9), 1316522041);
$t21 = __loadI64($l7 + 24);
$l2 = $t21;
$t22 = __loadI64($l7 + 32);
$l9 = $t22;
$t23 = __loadI64($l7 + 40);
$l11 = $t23;
$t24 = F74::run($l4, 24, 1316522041);
$l12 = $t24;
__storeI64($l12 + 16, $l11);
__storeI64($l12 + 8, $l9);
__storeI64($l12, $l2);
$l2 = __add64($l10, 1);
break 2;
} while (false);
__storeI64($l7 + 232, $l2);
F2704::run(($l7 + 56) & 0xFFFFFFFF, $l0, $l1, ($l7 + 232) & 0xFFFFFFFF, $l2, $l10, 1276552);
do {
$t25 = __loadI328U($l7 + 56);
$t26 = ($t25 === 0);
if ($t26) { break 1; }
__copy($__bloodpdfEngineM, ($l7 + 160) & 0xFFFFFFFF, $l8, 72);
F183::run(($l7 + 160) & 0xFFFFFFFF);
__storeI328($l6 + 24, 7);
__storeI64($l6 + 8, $l10);
__storeI64($l6, $l2);
break 9;
} while (false);
$t27 = __loadI64($l8 + 16);
__storeI64($l7 + 152, $t27);
$t28 = __loadI64($l8 + 8);
__storeI64($l7 + 144, $t28);
$t29 = __loadI64($l8);
__storeI64($l7 + 136, $t29);
$t30 = F74::run($l4, 24, 1316522041);
$l12 = $t30;
$t31 = __loadI64($l7 + 152);
__storeI64($l12 + 16, $t31);
$t32 = __loadI64($l7 + 144);
__storeI64($l12 + 8, $t32);
$t33 = __loadI64($l7 + 136);
__storeI64($l12, $t33);
$t34 = __loadI64($l7 + 232);
$l2 = $t34;
$t35 = ($l2 === 0);
if ($t35) { break 8; }
} while (false);
$t36 = !__ltu64($l2, $l1);
if ($t36) { break 2; }
$t37 = __loadI328U((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t38 = ($t37 !== 58);
if ($t38) { break 2; }
break 3;
} while (false);
F48::run(658261020, 22);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t39 = F2602::run($l0, $l1, $l2);
$l2 = $t39;
$t40 = !__ltu64($l2, $l1);
if ($t40) { break 4; }
$t41 = __loadI328U((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t42 = ($t41 !== 58);
if ($t42) { break 4; }
} while (false);
do {
$l9 = __add64($l2, 1);
$t43 = !__ltu64($l9, $l1);
if ($t43) { break 1; }
$t44 = __loadI328U((($l0 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t45 = ($t44 > 32);
if ($t45) { break 1; }
$t46 = F2602::run($l0, $l1, $l9);
$l9 = $t46;
} while (false);
__storeI328($l7 + 55, 0);
$t47 = F2680::run($l0, $l1, $l9, 125, $l5, ($l7 + 55) & 0xFFFFFFFF);
$l2 = $t47;
do {
do {
$t48 = __loadI328U($l7 + 55);
$l12 = $t48;
$t49 = ($l12 === 44);
if ($t49) { break 1; }
do {
$t50 = ($l12 !== 125);
if ($t50) { break 1; }
$l1 = __add64($l2, 1);
break 9;
} while (false);
do {
$t51 = ($l2 !== 0);
if ($t51) { break 1; }
$t52 = F2674::run($l0, $l1, $l9, $l3, $l5, $l6);
$l2 = $t52;
$t53 = ($l2 === 0);
if ($t53) { break 7; }
} while (false);
$t54 = F2602::run($l0, $l1, $l2);
$l2 = $t54;
$t55 = !__ltu64($l2, $l1);
if ($t55) { break 4; }
$t56 = __loadI328U((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l12 = $t56;
$t57 = ($l12 !== 44);
if ($t57) { break 2; }
} while (false);
$l2 = __add64($l2, 1);
continue 2;
} while (false);
break;
}
$t58 = ($l12 !== 125);
if ($t58) { break 1; }
$l1 = __add64($l2, 1);
break 5;
} while (false);
__storeI328($l6 + 24, 5);
$l1 = 0;
__storeI64($l6 + 8, 0);
__storeI64($l6, $l2);
break 4;
} while (false);
__storeI328($l6 + 24, 4);
$l1 = 0;
__storeI64($l6 + 8, 0);
__storeI64($l6, $l2);
break 3;
} while (false);
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
__storeI64($l6 + 8, 0);
__storeI64($l6, $l2);
} while (false);
$__bloodpdfEngineG0 = ($l7 + 240) & 0xFFFFFFFF;
return $l1;
}
}
