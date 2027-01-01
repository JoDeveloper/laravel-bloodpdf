<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2088 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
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
$l12 = 0;
$l13 = 0;
$l3 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
$t0 = ($l2 >= 256);
if ($t0) { break 1; }
$l4 = 4294967295;
do {
$t1 = __loadI64($l0 + 1624);
$l5 = $t1;
$t2 = !__ltu64($l1, $l5);
if ($t2) { break 1; }
$t3 = __loadI32($l0 + 1616);
$t4 = __loadI32((((($t3 + (__mul32($l1, 28))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF));
$l4 = $t4;
} while (false);
$l6 = ($l0 + 1472) & 0xFFFFFFFF;
$l7 = ($l2 + 1) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t5 = ($l4 === 4294967295);
if ($t5) { break 2; }
do {
do {
do {
do {
do {
$l8 = $l4;
$t6 = !__ltu64($l8, $l5);
if ($t6) { break 1; }
$t7 = __loadI32($l0 + 1616);
$l2 = ($t7 + (__mul32($l4, 28))) & 0xFFFFFFFF;
$t8 = __loadI328U((($l2 + 26) & 0xFFFFFFFF));
$t9 = ($t8 !== 1);
if ($t9) { break 5; }
F816::run($l3, $l6, $l4);
$t10 = __loadI64($l3 + 16);
$l9 = $t10;
__storeI64($l3 + 40, $l9);
$t11 = __loadI64($l3 + 8);
$l10 = $t11;
__storeI64($l3 + 32, $l10);
$t12 = __loadI32($l3 + 4);
__storeI32($l3 + 28, $t12);
$t13 = __loadI32($l3);
$l11 = $t13;
__storeI32($l3 + 24, $l11);
do {
$t14 = F1183::run(($l3 + 24) & 0xFFFFFFFF);
$t15 = $t14 & 1;
if ($t15) { break 1; }
$l1 = 0;
do {
$t16 = __loadI64($l0 + 1424);
$t17 = !__ltu64($l8, $t16);
if ($t17) { break 1; }
$t18 = __loadI32($l0 + 1416);
$t19 = __loadI32((($t18 + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l1 = $t19;
} while (false);
$t20 = __loadI64($l0 + 264);
$t21 = !__ltu64($l1, $t20);
if ($t21) { break 3; }
do {
do {
do {
do {
$t22 = __loadI32($l0 + 256);
$l1 = ($t22 + (__mul32($l1, 3128))) & 0xFFFFFFFF;
$t23 = __loadI328U($l1 + 3035);
$l12 = $t23;
$t24 = ($l12 === 20);
if ($t24) { break 1; }
$t25 = __loadI328U($l1 + 3036);
$t26 = ($t25 + 4294967294) & 0xFFFFFFFF;
if ($t26 === 0) { break 2; } elseif ($t26 === 1) { break 3; } else { break 4; }
} while (false);
$t27 = ($l9 >= 1);
if ($t27) { break 8; }
break 9;
} while (false);
$t28 = ($l9 >= 1);
if ($t28) { break 7; }
break 8;
} while (false);
$t29 = ($l9 >= 1);
if ($t29) { break 6; }
break 7;
} while (false);
do {
$t30 = __loadI328U($l1 + 3087);
$t31 = ($t30 === 0);
if ($t31) { break 1; }
$t32 = ($l9 >= 1);
if ($t32) { break 6; }
break 7;
} while (false);
$t33 = ($l12 !== 2);
if ($t33) { break 4; }
do {
$l13 = (int)(($l9 < -6917529027641081856));
$l8 = __add64((($l13) ? ((__shru64($l9, 56)) & 31) : $l10), -2);
$t34 = __ltu64(1, $l8);
if ($t34) { break 1; }
$l13 = ($l13) ? (($l3 + 24) & 0xFFFFFFFF) : $l11;
do {
do {
$t35 = ($l8 & 0xFFFFFFFF);
if ($t35 === 0) { break 1; } elseif ($t35 === 1) { break 2; } else { break 1; }
} while (false);
$t36 = __loadI3216U($l13);
$t37 = ($t36 === 29282);
if ($t37) { break 6; }
break 2;
} while (false);
$t38 = F21::run($l13, 1053963, 3);
$t39 = ($t38 === 0);
if ($t39) { break 5; }
} while (false);
$t40 = __loadI328U((($l2 + 27) & 0xFFFFFFFF));
$t41 = F1095::run(($l3 + 24) & 0xFFFFFFFF, $t40);
$t42 = $t41 & 1;
if ($t42) { break 4; }
do {
$t43 = ($l9 < 1);
if ($t43) { break 1; }
F64::run(($l3 + 24) & 0xFFFFFFFF);
} while (false);
$l11 = 1;
$t44 = F2088::run($l0, $l4, $l7);
$t45 = $t44 & 1;
if ($t45) { break 9; }
break 6;
} while (false);
$t46 = ($l9 < 1);
if ($t46) { break 5; }
break 4;
} while (false);
F48::run(984865849, 22);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(984865849, 40);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
do {
do {
$t47 = F1132::run($l12);
$t48 = $t47 & 1;
if ($t48) { break 1; }
$l4 = (int)(($l9 < -6917529027641081856));
$l8 = __add64((($l4) ? ((__shru64($l9, 56)) & 31) : $l10), -2);
$t49 = __ltu64(1, $l8);
if ($t49) { break 4; }
$l4 = ($l4) ? (($l3 + 24) & 0xFFFFFFFF) : $l11;
$t50 = ($l8 & 0xFFFFFFFF);
if ($t50 === 0) { break 2; } elseif ($t50 === 1) { break 3; } else { break 2; }
} while (false);
$t51 = ($l9 >= 1);
if ($t51) { break 5; }
break 6;
} while (false);
$t52 = __loadI3216U($l4);
$t53 = ($t52 === 29282);
if ($t53) { break 3; }
break 2;
} while (false);
$t54 = F21::run($l4, 1053963, 3);
$t55 = $t54;
if ($t55) { break 1; }
$t56 = ($l9 >= 1);
if ($t56) { break 3; }
break 4;
} while (false);
$t57 = F1158::run(($l3 + 24) & 0xFFFFFFFF);
$l4 = $t57;
do {
$t58 = ($l9 < 1);
if ($t58) { break 1; }
F64::run(($l3 + 24) & 0xFFFFFFFF);
} while (false);
$l11 = 1;
$t59 = (($l4 & 1) === 0);
if ($t59) { break 6; }
$t60 = __loadI328U($l1 + 3035);
$t61 = ($t60 === 0);
if ($t61) { break 6; }
break 3;
} while (false);
$t62 = ($l9 < 1);
if ($t62) { break 2; }
} while (false);
F64::run(($l3 + 24) & 0xFFFFFFFF);
} while (false);
$t63 = __loadI32((($l2 + 8) & 0xFFFFFFFF));
$l4 = $t63;
continue 1;
}
} while (false);
$l11 = 0;
} while (false);
$__bloodpdfEngineG0 = ($l3 + 48) & 0xFFFFFFFF;
return $l11;
}
}
