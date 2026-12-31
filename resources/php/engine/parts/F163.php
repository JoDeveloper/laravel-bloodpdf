<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F163 {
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
$t3 = ($t2 === 0);
if ($t3) { break 1; }
do {
do {
do {
do {
do {
do {
do {
do {
$l8 = __add64($l4, -1);
$t4 = __loadI64($l3 + 32);
$t5 = !__ltu64($l8, $t4);
if ($t5) { break 1; }
$l9 = $l2;
do {
do {
do {
$t6 = __loadI32($l3 + 24);
$l10 = $t6;
$l11 = ($l8 & 0xFFFFFFFF);
$t7 = __loadI328U((($l10 + $l11) & 0xFFFFFFFF));
$t8 = $t7;
if ($t8 === 0) { break 3; } elseif ($t8 === 1) { break 2; } elseif ($t8 === 2) { break 9; } elseif ($t8 === 3) { break 1; } else { break 3; }
} while (false);
$t9 = __loadI64($l1 + 56);
$l12 = $t9;
$t10 = !__ltu64($l9, $l12);
if ($t10) { break 11; }
$t11 = __loadI32($l1 + 48);
$l13 = $t11;
$l2 = ($l13 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l14 = 1;
do {
$t12 = ($l8 === 0);
if ($t12) { break 1; }
$t13 = __loadI328U((((($l10 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967294) & 0xFFFFFFFF));
$l14 = (int)(($t13 !== 2));
} while (false);
$t14 = __loadI32($l2);
$l2 = $t14;
$l4 = __add64($l5, 1);
$l10 = ($l11 << (7 & 31)) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t15 = ($l2 === 4294967295);
if ($t15) { break 12; }
$t16 = __loadI32($l6);
$l11 = $t16;
$t17 = ($l11 === 0);
if ($t17) { break 12; }
__storeI32($l6, ($l11 + 4294967295) & 0xFFFFFFFF);
$t18 = __loadI64($l3 + 8);
$t19 = !__ltu64($l8, $t18);
if ($t19) { break 5; }
do {
$t20 = __loadI32($l3);
$t21 = F162::run($l0, $l1, $l2, ($t20 + $l10) & 0xFFFFFFFF, $l4, $l6);
$t22 = (($t21 & 1) === 0);
if ($t22) { break 1; }
$t23 = F163::run($l0, $l1, $l2, $l3, $l8, $l4, $l6);
$l7 = $t23;
$t24 = ($l14 | $l7) & 1;
if ($t24) { break 12; }
} while (false);
$t25 = !__ltu64($l2, $l12);
if ($t25) { break 6; }
$t26 = __loadI32((($l13 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l2 = $t26;
continue 1;
}
} while (false);
$t27 = __loadI64($l0 + 152);
$l4 = $t27;
$t28 = __ltu64($l9, $l4);
if ($t28) { break 6; }
F41::run(1342851385, 33);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t29 = __loadI64($l0 + 152);
$l12 = $t29;
$t30 = __ltu64($l9, $l12);
if ($t30) { break 4; }
F41::run(1342851385, 67);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1342851385, 20);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1342851385, 250);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1342851385, 278);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t31 = __loadI32($l0 + 144);
$l13 = $t31;
$l2 = ($l13 + (__mul32($l2, 28))) & 0xFFFFFFFF;
$l15 = 1;
do {
$t32 = ($l8 === 0);
if ($t32) { break 1; }
$t33 = __loadI328U((((($l10 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967294) & 0xFFFFFFFF));
$l15 = (int)(($t33 === 0));
} while (false);
$t34 = __loadI32($l2);
$l2 = $t34;
$l4 = __add64($l5, 1);
$l10 = ($l12 & 0xFFFFFFFF);
$l14 = ($l11 << (7 & 31)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t35 = ($l2 === 4294967295);
if ($t35) { break 7; }
$t36 = __loadI32($l6);
$l7 = $t36;
$t37 = ($l7 === 0);
if ($t37) { break 7; }
do {
$t38 = ($l2 >= $l10);
if ($t38) { break 1; }
do {
$l11 = ($l13 + (__mul32($l2, 28))) & 0xFFFFFFFF;
$t39 = __loadI328U($l11 + 26);
$t40 = ($t39 !== 1);
if ($t40) { break 1; }
__storeI32($l6, ($l7 + 4294967295) & 0xFFFFFFFF);
$t41 = __loadI64($l3 + 8);
$t42 = !__ltu64($l8, $t41);
if ($t42) { break 4; }
$t43 = __loadI32($l3);
$t44 = F162::run($l0, $l1, $l2, ($t43 + $l14) & 0xFFFFFFFF, $l4, $l6);
$t45 = (($t44 & 1) === 0);
if ($t45) { break 1; }
$t46 = F163::run($l0, $l1, $l2, $l3, $l8, $l4, $l6);
$l7 = $t46;
$t47 = ($l15 | $l7) & 1;
if ($t47) { break 8; }
} while (false);
$t48 = __loadI32($l11);
$l2 = $t48;
continue 2;
} while (false);
break;
}
F41::run(1342851385, 99);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1342851385, 120);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t49 = __loadI32($l0 + 144);
$l11 = $t49;
$t50 = __loadI32((($l11 + (__mul32($l2, 28))) & 0xFFFFFFFF));
$l2 = $t50;
$t51 = ($l2 === 4294967295);
if ($t51) { break 3; }
do {
$t52 = !__ltu64($l2, $l4);
if ($t52) { break 1; }
$l7 = 0;
$t53 = __loadI328U((($l11 + (__mul32($l2, 28))) & 0xFFFFFFFF) + 26);
$t54 = ($t53 === 1);
if ($t54) { break 3; }
break 4;
} while (false);
F41::run(1342851385, 46);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t55 = __loadI64($l1 + 56);
$t56 = !__ltu64($l9, $t55);
if ($t56) { break 3; }
$l7 = 0;
$t57 = __loadI32($l1 + 48);
$t58 = __loadI32((($t57 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l2 = $t58;
$t59 = ($l2 === 4294967295);
if ($t59) { break 2; }
} while (false);
$t60 = F161::run($l0, $l1, $l2, $l3, $l8, __add64($l5, 1), $l6);
$l7 = $t60;
} while (false);
$s0 = $l7;
return $s0;
} while (false);
return 0;
}
}
