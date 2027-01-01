<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F979 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l2 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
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
do {
do {
$t0 = ($l1 > 127);
if ($t0) { break 1; }
$t1 = F74::run($l0, 1, 3107494405);
__storeI328($t1, $l1);
break 2;
} while (false);
do {
do {
do {
do {
do {
$t2 = ($l1 > 2047);
if ($t2) { break 1; }
F2718::run(($l2 + 8) & 0xFFFFFFFF, $l0, 2);
$t3 = __loadI64($l2 + 8);
$l3 = $t3;
$t4 = __loadI64($l0 + 8);
$l4 = $t4;
$t5 = __ltu64($l3, $l4);
if ($t5) { break 2; }
F48::run(1553747202, 23);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t6 = ($l1 > 1114111);
if ($t6) { break 2; }
$t7 = (($l1 & 2095104) === 55296);
if ($t7) { break 2; }
$t8 = ($l1 >= 65536);
if ($t8) { break 4; }
F2718::run(($l2 + 40) & 0xFFFFFFFF, $l0, 3);
$t9 = __loadI64($l2 + 40);
$l3 = $t9;
$t10 = __loadI64($l0 + 8);
$l4 = $t10;
$t11 = __ltu64($l3, $l4);
if ($t11) { break 3; }
F48::run(1553747202, 102);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = ($l1 >> (6 & 31)) | 4294967232;
$t12 = __loadI32($l0);
$l6 = $t12;
$t13 = __loadI64($l2 + 16);
$l7 = $t13;
do {
$t14 = __loadI64($l0 + 16);
$t15 = ($t14 !== 0);
if ($t15) { break 1; }
__storeI64($l2 + 88, 0);
__storeI64($l2 + 80, $l4);
__storeI32($l2 + 76, 0);
__storeI32($l2 + 72, $l6);
F1919::run(($l2 + 72) & 0xFFFFFFFF, $l4, $l4, 3107494405);
$t16 = __loadI32($l2 + 72);
$l6 = $t16;
$t17 = __loadI64($l2 + 80);
$l4 = $t17;
$t18 = __loadI64($l2 + 88);
__storeI64($l0 + 16, $t18);
__storeI64($l0 + 8, $l4);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l6);
} while (false);
__storeI328((($l6 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l5);
$l3 = __add64($l3, 1);
$t19 = !__ltu64($l3, $l4);
if ($t19) { break 5; }
__storeI328((($l6 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF), ($l1 & 63) | 128);
$t20 = !__ltu64($l7, $l4);
if ($t20) { break 4; }
__storeI64($l0 + 8, $l7);
break 4;
} while (false);
F2718::run(($l2 + 24) & 0xFFFFFFFF, $l0, 3);
$t21 = __loadI64($l2 + 24);
$l3 = $t21;
$t22 = __loadI64($l0 + 8);
$l4 = $t22;
$t23 = !__ltu64($l3, $l4);
if ($t23) { break 5; }
$t24 = __loadI32($l0);
$l1 = $t24;
$t25 = __loadI64($l2 + 32);
$l7 = $t25;
do {
$t26 = __loadI64($l0 + 16);
$t27 = ($t26 !== 0);
if ($t27) { break 1; }
__storeI64($l2 + 88, 0);
__storeI64($l2 + 80, $l4);
__storeI32($l2 + 76, 0);
__storeI32($l2 + 72, $l1);
F1919::run(($l2 + 72) & 0xFFFFFFFF, $l4, $l4, 3107494405);
$t28 = __loadI32($l2 + 72);
$l1 = $t28;
$t29 = __loadI64($l2 + 80);
$l4 = $t29;
$t30 = __loadI64($l2 + 88);
__storeI64($l0 + 16, $t30);
__storeI64($l0 + 8, $l4);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l1);
} while (false);
__storeI328((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF), 239);
$l8 = __add64($l3, 1);
$t31 = !__ltu64($l8, $l4);
if ($t31) { break 6; }
__storeI328((($l1 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF), 191);
$l3 = __add64($l3, 2);
$t32 = !__ltu64($l3, $l4);
if ($t32) { break 7; }
__storeI328((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF), 189);
$t33 = !__ltu64($l7, $l4);
if ($t33) { break 3; }
__storeI64($l0 + 8, $l7);
break 3;
} while (false);
$l5 = ($l1 >> (12 & 31)) | 4294967264;
$t34 = __loadI32($l0);
$l6 = $t34;
$t35 = __loadI64($l2 + 48);
$l7 = $t35;
do {
$t36 = __loadI64($l0 + 16);
$t37 = ($t36 !== 0);
if ($t37) { break 1; }
__storeI64($l2 + 88, 0);
__storeI64($l2 + 80, $l4);
__storeI32($l2 + 76, 0);
__storeI32($l2 + 72, $l6);
F1919::run(($l2 + 72) & 0xFFFFFFFF, $l4, $l4, 3107494405);
$t38 = __loadI32($l2 + 72);
$l6 = $t38;
$t39 = __loadI64($l2 + 80);
$l4 = $t39;
$t40 = __loadI64($l2 + 88);
__storeI64($l0 + 16, $t40);
__storeI64($l0 + 8, $l4);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l6);
} while (false);
__storeI328((($l6 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l5);
$l8 = __add64($l3, 1);
$t41 = !__ltu64($l8, $l4);
if ($t41) { break 7; }
__storeI328((($l6 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF), (($l1 >> (6 & 31)) & 63) | 128);
$l3 = __add64($l3, 2);
$t42 = !__ltu64($l3, $l4);
if ($t42) { break 8; }
__storeI328((($l6 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF), ($l1 & 63) | 128);
$t43 = !__ltu64($l7, $l4);
if ($t43) { break 2; }
__storeI64($l0 + 8, $l7);
break 2;
} while (false);
F2718::run(($l2 + 56) & 0xFFFFFFFF, $l0, 4);
$t44 = __loadI64($l2 + 56);
$l3 = $t44;
$t45 = __loadI64($l0 + 8);
$l4 = $t45;
$t46 = !__ltu64($l3, $l4);
if ($t46) { break 8; }
$l5 = ($l1 >> (18 & 31)) | 4294967280;
$t47 = __loadI32($l0);
$l6 = $t47;
$t48 = __loadI64($l2 + 64);
$l7 = $t48;
do {
$t49 = __loadI64($l0 + 16);
$t50 = ($t49 !== 0);
if ($t50) { break 1; }
__storeI64($l2 + 88, 0);
__storeI64($l2 + 80, $l4);
__storeI32($l2 + 76, 0);
__storeI32($l2 + 72, $l6);
F1919::run(($l2 + 72) & 0xFFFFFFFF, $l4, $l4, 3107494405);
$t51 = __loadI32($l2 + 72);
$l6 = $t51;
$t52 = __loadI64($l2 + 80);
$l4 = $t52;
$t53 = __loadI64($l2 + 88);
__storeI64($l0 + 16, $t53);
__storeI64($l0 + 8, $l4);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l6);
} while (false);
__storeI328((($l6 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l5);
$l8 = __add64($l3, 1);
$t54 = !__ltu64($l8, $l4);
if ($t54) { break 9; }
__storeI328((($l6 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF), (($l1 >> (12 & 31)) & 63) | 128);
$l8 = __add64($l3, 2);
$t55 = !__ltu64($l8, $l4);
if ($t55) { break 10; }
__storeI328((($l6 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF), (($l1 >> (6 & 31)) & 63) | 128);
$l3 = __add64($l3, 3);
$t56 = !__ltu64($l3, $l4);
if ($t56) { break 11; }
__storeI328((($l6 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF), ($l1 & 63) | 128);
$t57 = !__ltu64($l7, $l4);
if ($t57) { break 1; }
__storeI64($l0 + 8, $l7);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 96) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1553747202, 33);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1553747202, 68);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1553747202, 73);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1553747202, 80);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1553747202, 112);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1553747202, 126);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1553747202, 149);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1553747202, 159);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1553747202, 173);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1553747202, 187);
throw new \RuntimeException('wasm trap: unreachable');
}
}
