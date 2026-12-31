<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1859 {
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
$l9 = 0;
$l10 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$t0 = __loadI32($l0);
$l3 = $t0;
$l4 = 0;
$t1 = __loadI64($l0 + 8);
$l5 = $t1;
$l6 = $l5;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = !__ltu64($l4, $l6);
if ($t2) { break 2; }
$l7 = __sub64($l6, $l4);
$l8 = __add64((__shru64($l7, 1)), $l4);
$t3 = !__ltu64($l8, $l5);
if ($t3) { break 3; }
do {
$l9 = ($l8 & 0xFFFFFFFF);
$t4 = __loadI32((($l3 + (__mul32($l9, 12))) & 0xFFFFFFFF));
$l10 = $t4;
$t5 = ($l1 >= $l10);
if ($t5) { break 1; }
$l6 = $l8;
continue 2;
} while (false);
do {
$t6 = ($l1 <= $l10);
if ($t6) { break 1; }
$l4 = __add64($l8, 1);
continue 2;
} while (false);
break;
}
do {
do {
$t7 = __loadI64($l0 + 16);
$t8 = ($t7 !== 0);
if ($t8) { break 1; }
$t9 = !__ltu64((__add64($l8, 1)), $l5);
if ($t9) { break 2; }
__storeI64($l2 + 8, 0);
__storeI64($l2 + 24, 0);
__storeI64($l2 + 16, $l5);
__storeI32($l2 + 8, $l3);
F1939::run(($l2 + 8) & 0xFFFFFFFF, $l5, $l5, 3619796181);
$t10 = __loadI32($l2 + 8);
$l3 = $t10;
__storeI32($l0, $l3);
$t11 = __loadI64($l2 + 16);
__storeI64($l0 + 8, $t11);
$t12 = __loadI64($l2 + 24);
__storeI64($l0 + 16, $t12);
} while (false);
$l1 = ($l3 + (__mul32($l9, 12))) & 0xFFFFFFFF;
$l4 = __add64((__add64($l4, (__shru64($l7, 1)))), 1);
$l10 = ($l3 + (__mul32((($l4 & 0xFFFFFFFF)), 12))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t13 = !__ltu64($l4, $l5);
if ($t13) { break 2; }
$t14 = __loadI64($l10);
$l8 = $t14;
$t15 = __loadI32($l10 + 8);
__storeI32($l1 + 8, $t15);
__storeI64($l1, $l8);
$l4 = __add64($l4, 1);
$l10 = ($l10 + 12) & 0xFFFFFFFF;
$l1 = ($l1 + 12) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t16 = __loadI32($l0);
$t17 = ($t16 === 0);
if ($t17) { break 1; }
$l4 = __add64($l5, -1);
$t18 = __loadI64($l0 + 8);
$t19 = !__ltu64($l4, $t18);
if ($t19) { break 1; }
__storeI64($l0 + 8, $l4);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
return;
} while (false);
F41::run(1809898090, 19);
throw new \RuntimeException('wasm trap: unreachable');
}
}
