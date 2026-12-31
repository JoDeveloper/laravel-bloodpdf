<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1408 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l4 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = ($l1 + 1360) & 0xFFFFFFFF;
$l6 = 0;
$l7 = $l2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t0 = ($l3 !== $l6);
if ($t0) { break 1; }
$l6 = $l3;
break 3;
} while (false);
do {
$t1 = __loadI64($l1 + 1512);
$t2 = __loadI32($l7);
$l8 = $t2;
$t3 = !__ltu64($l8, $t1);
if ($t3) { break 1; }
do {
do {
$t4 = __loadI32($l1 + 1504);
$t5 = __loadI328U((($t4 + (__mul32($l8, 28))) & 0xFFFFFFFF) + 26);
$t6 = ($t5 + 4294967294) & 0xFFFFFFFF;
if ($t6 === 0) { break 1; } elseif ($t6 === 1) { break 2; } else { break 5; }
} while (false);
F1225::run(($l4 + 24) & 0xFFFFFFFF, $l5, $l8);
$t7 = __loadI64($l4 + 40);
$l9 = $t7;
__storeI64($l4 + 88, $l9);
$t8 = __loadI64($l4 + 32);
__storeI64($l4 + 80, $t8);
$t9 = __loadI64($l4 + 24);
__storeI64($l4 + 72, $t9);
$t10 = F1440::run(($l4 + 72) & 0xFFFFFFFF);
$l8 = $t10;
do {
$t11 = ($l9 < 1);
if ($t11) { break 1; }
F61::run(($l4 + 72) & 0xFFFFFFFF);
$t12 = (($l8 & 1) === 0);
if ($t12) { break 5; }
break 2;
} while (false);
$t13 = (($l8 & 1) === 0);
if ($t13) { break 4; }
} while (false);
$l7 = ($l7 + 4) & 0xFFFFFFFF;
$l6 = __add64($l6, 1);
continue 2;
} while (false);
break;
}
F41::run(485256191, 16);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = ((((((($l3 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF) + $l2) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
$t14 = !__ltu64($l6, $l3);
if ($t14) { break 1; }
$t15 = __loadI64($l1 + 1512);
$t16 = __loadI32($l7);
$l8 = $t16;
$t17 = !__ltu64($l8, $t15);
if ($t17) { break 2; }
do {
$t18 = __loadI32($l1 + 1504);
$t19 = __loadI328U((($t18 + (__mul32($l8, 28))) & 0xFFFFFFFF) + 26);
$t20 = ($t19 + 4294967294) & 0xFFFFFFFF;
if ($t20 === 0) { break 1; } elseif ($t20 === 1) { break 4; } else { break 2; }
} while (false);
F1225::run($l4, $l5, $l8);
$t21 = __loadI64($l4 + 16);
$l9 = $t21;
__storeI64($l4 + 64, $l9);
$t22 = __loadI64($l4 + 8);
__storeI64($l4 + 56, $t22);
$t23 = __loadI64($l4);
__storeI64($l4 + 48, $t23);
$t24 = F1440::run(($l4 + 48) & 0xFFFFFFFF);
$l8 = $t24;
do {
$t25 = ($l9 < 1);
if ($t25) { break 1; }
F61::run(($l4 + 48) & 0xFFFFFFFF);
$t26 = (($l8 & 1) === 0);
if ($t26) { break 2; }
break 4;
} while (false);
$t27 = $l8 & 1;
if ($t27) { break 3; }
} while (false);
__storeI64($l0 + 8, $l3);
__storeI64($l0, $l6);
$__bloodpdfEngineG0 = ($l4 + 96) & 0xFFFFFFFF;
return;
} while (false);
F41::run(485256191, 60);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = __add64($l3, -1);
$l7 = ($l7 + 4294967292) & 0xFFFFFFFF;
continue 1;
}
}
}
