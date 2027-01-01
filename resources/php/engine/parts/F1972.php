<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1972 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
do {
$t0 = (((int)(($l4 === 0))) === 0);
if ($t0) { break 1; }
$s0 = 1;
return $s0;
} while (false);
$l7 = 0;
do {
$t1 = __ltu64(127, $l5);
if ($t1) { break 1; }
$t2 = __loadI32($l6);
$l8 = $t2;
$t3 = ($l8 === 0);
if ($t3) { break 1; }
do {
do {
do {
do {
do {
do {
do {
do {
$l9 = __add64($l4, -1);
$t4 = __loadI64($l3 + 32);
$t5 = !__ltu64($l9, $t4);
if ($t5) { break 1; }
$l10 = $l2;
do {
do {
do {
$t6 = __loadI32($l3 + 24);
$l11 = $t6;
$l12 = ($l9 & 0xFFFFFFFF);
$t7 = __loadI328U((($l11 + $l12) & 0xFFFFFFFF));
$t8 = $t7;
if ($t8 === 0) { break 3; } elseif ($t8 === 1) { break 2; } elseif ($t8 === 2) { break 9; } elseif ($t8 === 3) { break 1; } else { break 3; }
} while (false);
$t9 = __loadI64($l1 + 56);
$l13 = $t9;
$t10 = !__ltu64($l10, $l13);
if ($t10) { break 11; }
$t11 = __loadI32($l1 + 48);
$l14 = $t11;
$l2 = ($l14 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l15 = 1;
do {
$t12 = ($l9 === 0);
if ($t12) { break 1; }
$t13 = __loadI328U((((($l11 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967294) & 0xFFFFFFFF));
$l15 = (int)(($t13 !== 2));
} while (false);
$t14 = __loadI32($l2);
$l2 = $t14;
$l4 = __add64($l5, 1);
$l12 = ($l12 << (7 & 31)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t15 = ($l2 === 4294967295);
if ($t15) { break 12; }
$t16 = ($l8 === 0);
if ($t16) { break 12; }
__storeI32($l6, ($l8 + 4294967295) & 0xFFFFFFFF);
$t17 = __loadI64($l3 + 8);
$t18 = !__ltu64($l9, $t17);
if ($t18) { break 5; }
do {
$t19 = __loadI32($l3);
$t20 = F1566::run($l0, $l1, $l2, ($t19 + $l12) & 0xFFFFFFFF, $l4, $l6);
$t21 = (($t20 & 1) === 0);
if ($t21) { break 1; }
$t22 = F1972::run($l0, $l1, $l2, $l3, $l9, $l4, $l6);
$l7 = $t22;
$t23 = ($l15 | $l7) & 1;
if ($t23) { break 12; }
} while (false);
$t24 = !__ltu64($l2, $l13);
if ($t24) { break 6; }
$t25 = __loadI32((($l14 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l2 = $t25;
$t26 = __loadI32($l6);
$l8 = $t26;
continue 1;
}
} while (false);
$t27 = __loadI64($l0 + 152);
$l4 = $t27;
$t28 = __ltu64($l10, $l4);
if ($t28) { break 6; }
F48::run(1342851385, 33);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t29 = __loadI64($l0 + 152);
$l13 = $t29;
$t30 = __ltu64($l10, $l13);
if ($t30) { break 4; }
F48::run(1342851385, 67);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1342851385, 20);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1342851385, 250);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1342851385, 278);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t31 = __loadI32($l0 + 144);
$l15 = $t31;
$l2 = ($l15 + (__mul32($l2, 28))) & 0xFFFFFFFF;
$l16 = 1;
do {
$t32 = ($l9 === 0);
if ($t32) { break 1; }
$t33 = __loadI328U((((($l11 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967294) & 0xFFFFFFFF));
$l16 = (int)(($t33 === 0));
} while (false);
$t34 = __loadI32($l2);
$l2 = $t34;
$l4 = __add64($l5, 1);
$l14 = ($l13 & 0xFFFFFFFF);
$l11 = ($l12 << (7 & 31)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t35 = ($l2 === 4294967295);
if ($t35) { break 7; }
$t36 = ($l8 === 0);
if ($t36) { break 7; }
do {
$t37 = ($l2 >= $l14);
if ($t37) { break 1; }
do {
$l12 = ($l15 + (__mul32($l2, 28))) & 0xFFFFFFFF;
$t38 = __loadI328U((($l12 + 26) & 0xFFFFFFFF));
$t39 = ($t38 !== 1);
if ($t39) { break 1; }
__storeI32($l6, ($l8 + 4294967295) & 0xFFFFFFFF);
$t40 = __loadI64($l3 + 8);
$t41 = !__ltu64($l9, $t40);
if ($t41) { break 4; }
$t42 = __loadI32($l3);
$t43 = F1566::run($l0, $l1, $l2, ($t42 + $l11) & 0xFFFFFFFF, $l4, $l6);
$t44 = (($t43 & 1) === 0);
if ($t44) { break 1; }
$t45 = F1972::run($l0, $l1, $l2, $l3, $l9, $l4, $l6);
$l7 = $t45;
$t46 = ($l16 | $l7) & 1;
if ($t46) { break 8; }
} while (false);
$t47 = __loadI32($l6);
$l8 = $t47;
$t48 = __loadI32($l12);
$l2 = $t48;
continue 2;
} while (false);
break;
}
F48::run(1342851385, 99);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1342851385, 120);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t49 = __loadI32($l0 + 144);
$l8 = $t49;
$t50 = __loadI32((($l8 + (__mul32($l2, 28))) & 0xFFFFFFFF));
$l2 = $t50;
$t51 = ($l2 === 4294967295);
if ($t51) { break 3; }
do {
$t52 = !__ltu64($l2, $l4);
if ($t52) { break 1; }
$l7 = 0;
$t53 = __loadI328U((((($l8 + (__mul32($l2, 28))) & 0xFFFFFFFF) + 26) & 0xFFFFFFFF));
$t54 = ($t53 === 1);
if ($t54) { break 3; }
break 4;
} while (false);
F48::run(1342851385, 46);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t55 = __loadI64($l1 + 56);
$t56 = !__ltu64($l10, $t55);
if ($t56) { break 3; }
$l7 = 0;
$t57 = __loadI32($l1 + 48);
$t58 = __loadI32((($t57 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l2 = $t58;
$t59 = ($l2 === 4294967295);
if ($t59) { break 2; }
} while (false);
$t60 = F1565::run($l0, $l1, $l2, $l3, $l9, __add64($l5, 1), $l6);
$l7 = $t60;
} while (false);
$s0 = $l7;
return $s0;
} while (false);
return 0;
}
}
