<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1299 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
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
$t0 = ($l1 >= 128);
if ($t0) { break 1; }
F88::run($l0, $l1);
break 2;
} while (false);
$t1 = __loadI64($l0 + 24);
$l3 = $t1;
do {
do {
$t2 = ($l1 > 2047);
if ($t2) { break 1; }
F85::run($l0, 2);
$t3 = __loadI64($l0 + 8);
$l4 = $t3;
$t4 = !__ltu64($l3, $l4);
if ($t4) { break 4; }
$l5 = ($l1 >> (6 & 31)) | 4294967232;
$t5 = __loadI32($l0);
$l6 = $t5;
do {
$t6 = __loadI64($l0 + 16);
$t7 = ($t6 !== 0);
if ($t7) { break 1; }
__storeI64($l2 + 72, 0);
__storeI64($l2 + 88, 0);
__storeI64($l2 + 80, $l4);
__storeI32($l2 + 72, $l6);
F1638::run(($l2 + 72) & 0xFFFFFFFF, $l4, $l4, 3085811387);
$t8 = __loadI64($l2 + 80);
$l4 = $t8;
__storeI64($l0 + 8, $l4);
$t9 = __loadI32($l2 + 72);
$l6 = $t9;
__storeI32($l0, $l6);
$t10 = __loadI64($l2 + 88);
__storeI64($l0 + 16, $t10);
} while (false);
__storeI328((($l6 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l5);
$l7 = __add64($l3, 1);
$t11 = !__ltu64($l7, $l4);
if ($t11) { break 5; }
$l1 = ($l1 & 63) | 4294967168;
$t12 = __loadI32($l0);
$l6 = $t12;
$l4 = 2;
break 2;
} while (false);
do {
do {
do {
$t13 = ($l1 > 1114111);
if ($t13) { break 1; }
$t14 = (($l1 & 2095104) === 55296);
if ($t14) { break 1; }
$t15 = ($l1 < 65536);
if ($t15) { break 3; }
F85::run($l0, 4);
$t16 = __loadI64($l0 + 8);
$l4 = $t16;
$t17 = __ltu64($l3, $l4);
if ($t17) { break 2; }
F41::run(1542905693, 150);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F85::run($l0, 3);
$t18 = __loadI64($l0 + 8);
$l4 = $t18;
$t19 = !__ltu64($l3, $l4);
if ($t19) { break 7; }
$t20 = __loadI32($l0);
$l1 = $t20;
do {
$t21 = __loadI64($l0 + 16);
$t22 = ($t21 !== 0);
if ($t22) { break 1; }
__storeI64($l2 + 48, 0);
__storeI64($l2 + 64, 0);
__storeI64($l2 + 56, $l4);
__storeI32($l2 + 48, $l1);
F1638::run(($l2 + 48) & 0xFFFFFFFF, $l4, $l4, 3085811387);
$t23 = __loadI64($l2 + 56);
$l4 = $t23;
__storeI64($l0 + 8, $l4);
$t24 = __loadI32($l2 + 48);
$l1 = $t24;
__storeI32($l0, $l1);
$t25 = __loadI64($l2 + 64);
__storeI64($l0 + 16, $t25);
} while (false);
__storeI328((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF), 239);
$l7 = __add64($l3, 1);
$t26 = !__ltu64($l7, $l4);
if ($t26) { break 8; }
$t27 = __loadI32($l0);
$l6 = $t27;
__storeI328((($l6 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF), 191);
do {
$l7 = __add64($l3, 2);
$t28 = !__ltu64($l7, $l4);
if ($t28) { break 1; }
$l4 = 3;
$l1 = 189;
break 4;
} while (false);
F41::run(1542905693, 81);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = ($l1 >> (18 & 31)) | 4294967280;
$t29 = __loadI32($l0);
$l6 = $t29;
do {
$t30 = __loadI64($l0 + 16);
$t31 = ($t30 !== 0);
if ($t31) { break 1; }
__storeI64($l2 + 24, 0);
__storeI64($l2 + 40, 0);
__storeI64($l2 + 32, $l4);
__storeI32($l2 + 24, $l6);
F1638::run(($l2 + 24) & 0xFFFFFFFF, $l4, $l4, 3085811387);
$t32 = __loadI64($l2 + 32);
$l4 = $t32;
__storeI64($l0 + 8, $l4);
$t33 = __loadI32($l2 + 24);
$l6 = $t33;
__storeI32($l0, $l6);
$t34 = __loadI64($l2 + 40);
__storeI64($l0 + 16, $t34);
} while (false);
__storeI328((($l6 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l5);
$l7 = __add64($l3, 1);
$t35 = !__ltu64($l7, $l4);
if ($t35) { break 8; }
$t36 = __loadI32($l0);
$l6 = $t36;
__storeI328((($l6 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF), (($l1 >> (12 & 31)) & 63) | 128);
$l7 = __add64($l3, 2);
$t37 = !__ltu64($l7, $l4);
if ($t37) { break 9; }
__storeI328((($l6 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF), (($l1 >> (6 & 31)) & 63) | 128);
$l7 = __add64($l3, 3);
$t38 = !__ltu64($l7, $l4);
if ($t38) { break 10; }
$l1 = ($l1 & 63) | 4294967168;
$l4 = 4;
break 2;
} while (false);
F85::run($l0, 3);
$t39 = __loadI64($l0 + 8);
$l4 = $t39;
$t40 = !__ltu64($l3, $l4);
if ($t40) { break 10; }
$l5 = ($l1 >> (12 & 31)) | 4294967264;
$t41 = __loadI32($l0);
$l6 = $t41;
do {
$t42 = __loadI64($l0 + 16);
$t43 = ($t42 !== 0);
if ($t43) { break 1; }
__storeI64($l2, 0);
__storeI64($l2 + 16, 0);
__storeI64($l2 + 8, $l4);
__storeI32($l2, $l6);
F1638::run($l2, $l4, $l4, 3085811387);
$t44 = __loadI64($l2 + 8);
$l4 = $t44;
__storeI64($l0 + 8, $l4);
$t45 = __loadI32($l2);
$l6 = $t45;
__storeI32($l0, $l6);
$t46 = __loadI64($l2 + 16);
__storeI64($l0 + 16, $t46);
} while (false);
__storeI328((($l6 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l5);
$l7 = __add64($l3, 1);
$t47 = !__ltu64($l7, $l4);
if ($t47) { break 11; }
$t48 = __loadI32($l0);
$l6 = $t48;
__storeI328((($l6 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF), (($l1 >> (6 & 31)) & 63) | 128);
$l7 = __add64($l3, 2);
$t49 = !__ltu64($l7, $l4);
if ($t49) { break 12; }
$l1 = ($l1 & 63) | 4294967168;
$l4 = 3;
} while (false);
__storeI64($l0 + 24, __add64($l3, $l4));
__storeI328((($l6 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l1);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 96) & 0xFFFFFFFF;
return;
} while (false);
F41::run(1542905693, 24);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1542905693, 34);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1542905693, 69);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1542905693, 74);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1542905693, 160);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1542905693, 174);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1542905693, 188);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1542905693, 103);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1542905693, 113);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1542905693, 127);
throw new \RuntimeException('wasm trap: unreachable');
}
}
