<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F285 {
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
$l2 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
$t0 = ($l1 === 0);
if ($t0) { break 1; }
$t1 = __loadI64($l0 + 8);
$l3 = $t1;
$l4 = __add64($l3, $l1);
$t2 = __ltu64($l4, $l3);
if ($t2) { break 2; }
$t3 = __loadI64($l0 + 16);
$l5 = $t3;
$t4 = __loadI32($l0);
$l6 = $t4;
do {
$t5 = __loadI64($l0 + 8);
$l1 = $t5;
$l4 = (__ltu64($l1, $l4)) ? $l4 : $l1;
$t6 = ($l4 === 0);
if ($t6) { break 1; }
$t7 = !__ltu64($l5, $l4);
if ($t7) { break 1; }
$l7 = $l5 << (1 & 63);
F138::run($l2, $l6, $l1, $l5, 24, (($l5 < 1)) ? $l4 : ((__ltu64($l7, $l4)) ? $l4 : $l7), 0, 421113941);
$t8 = __loadI32($l2);
$l6 = $t8;
$t9 = __loadI64($l2 + 16);
$l5 = $t9;
__storeI64($l0 + 16, $l5);
__storeI64($l0 + 8, $l1);
__storeI32($l0, $l6);
} while (false);
$t10 = ($l6 === 0);
if ($t10) { break 1; }
$t11 = !__ltu64($l3, $l1);
if ($t11) { break 1; }
do {
do {
$t12 = ($l5 === 0);
if ($t12) { break 1; }
$l6 = ($l6 + (__mul32((($l3 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t13 = ($l3 === $l1);
if ($t13) { break 3; }
do {
$t14 = __loadI64((($l6 + 16) & 0xFFFFFFFF));
$t15 = ($t14 < 1);
if ($t15) { break 1; }
F61::run($l6);
} while (false);
$l1 = __add64($l1, -1);
$l6 = ($l6 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t16 = ($l3 !== 0);
if ($t16) { break 1; }
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l0, 0);
break 3;
} while (false);
__storeI64($l2 + 24, 0);
__storeI64($l2 + 40, 0);
__storeI64($l2 + 32, $l3);
__storeI32($l2 + 24, $l6);
F286::run(($l2 + 24) & 0xFFFFFFFF, $l3, $l3, 421113941);
$t17 = __loadI32($l2 + 24);
__storeI32($l0, $t17);
$t18 = __loadI64($l2 + 32);
__storeI64($l0 + 8, $t18);
$t19 = __loadI64($l2 + 40);
__storeI64($l0 + 16, $t19);
break 2;
} while (false);
__storeI64($l0 + 8, $l3);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 48) & 0xFFFFFFFF;
return;
} while (false);
F38::run(210556970, 11);
throw new \RuntimeException('wasm trap: unreachable');
}
}
