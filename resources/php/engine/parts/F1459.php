<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1459 {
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
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 0;
__storeI64($l3 + 24, 0);
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 0);
$l5 = ($l1 + 16) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = ($l2 === $l4);
if ($t0) { break 2; }
do {
$t1 = __loadI64($l5);
$t2 = __ltu64($t1, 2);
if ($t2) { break 1; }
F753::run(($l3 + 8) & 0xFFFFFFFF, $l4);
} while (false);
$l4 = __add64($l4, 1);
$l5 = ($l5 + 56) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t3 = __loadI64($l3 + 16);
$l4 = $t3;
$l6 = (__ltu64(1, $l4)) ? $l4 : 1;
$t4 = __loadI32($l3 + 8);
$l7 = $t4;
$l8 = $l7;
$l4 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t5 = ($l4 === $l6);
if ($t5) { break 1; }
$t6 = __loadI64((($l7 + (((($l4 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = $t6;
$t7 = !__ltu64($l9, $l2);
if ($t7) { break 2; }
$l10 = __add64($l4, 1);
$t8 = __loadI64((((($l1 + (__mul32((($l9 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF));
$l11 = $t8;
$l5 = $l8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t9 = (((int)(($l4 === 0))) === 0);
if ($t9) { break 1; }
$l4 = 0;
break 6;
} while (false);
$t10 = __loadI64($l5);
$l12 = $t10;
$t11 = !__ltu64($l12, $l2);
if ($t11) { break 4; }
$t12 = __loadI64((((($l1 + (__mul32((($l12 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF));
$t13 = !__ltu64($l11, $t12);
if ($t13) { break 5; }
__storeI64((($l5 + 8) & 0xFFFFFFFF), $l12);
$l4 = __add64($l4, -1);
$l5 = ($l5 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t14 = __loadI64($l3 + 24);
__storeI64($l0 + 16, $t14);
$t15 = __loadI64($l3 + 16);
__storeI64($l0 + 8, $t15);
$t16 = __loadI64($l3 + 8);
__storeI64($l0, $t16);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
return;
} while (false);
F48::run(648502060, 27);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(648502060, 41);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64((($l7 + (((($l4 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l9);
$l8 = ($l8 + 8) & 0xFFFFFFFF;
$l4 = $l10;
continue 1;
}
}
}
