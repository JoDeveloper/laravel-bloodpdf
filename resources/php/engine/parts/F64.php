<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F64 {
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
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l2 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$t0 = __loadI64($l1 + 16);
$l3 = $t0;
$t1 = __loadI64($l1 + 8);
$l4 = (int)(($l3 < -6917529027641081856));
$l5 = ($l4) ? ((__shru64($l3, 56)) & 31) : $t1;
$t2 = __loadI32($l1);
$l6 = ($l4) ? $l1 : $t2;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = !__ltu64($l7, $l5);
if ($t3) { break 2; }
$l4 = ($l6 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l3 = $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = ($l5 === $l3);
if ($t4) { break 3; }
do {
$t5 = __loadI648U($l4);
$l7 = $t5;
$t6 = __ltu64(32, $l7);
if ($t6) { break 1; }
$t7 = (((((__shru64(4294981120, $l7)) & 0xFFFFFFFF)) & 1) === 0);
if ($t7) { break 1; }
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l3 = __add64($l3, 1);
continue 2;
} while (false);
break;
}
$t8 = F1409::run($l1, $l3, 0, 1);
$l7 = $t8;
F78::run(($l2 + 24) & 0xFFFFFFFF, $l1, $l3, $l7);
$t9 = __loadI64($l2 + 40);
$l3 = $t9;
$t10 = __loadI64($l2 + 32);
$l11 = $t10;
$t11 = __loadI32($l2 + 28);
$l12 = $t11;
$t12 = __loadI32($l2 + 24);
$l13 = $t12;
do {
$t13 = __ltu64($l8, $l9);
if ($t13) { break 1; }
$t14 = ($l8 === -1);
if ($t14) { break 4; }
F68::run(($l2 + 8) & 0xFFFFFFFF, $l10, $l8, $l9, 24, 1999189999);
$t15 = __loadI32($l2 + 8);
$l10 = $t15;
$t16 = __loadI64($l2 + 16);
$l9 = $t16;
} while (false);
$l4 = ($l10 + (__mul32((($l8 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
__storeI64($l4 + 16, $l3);
__storeI64($l4 + 8, $l11);
__storeI32($l4 + 4, $l12);
__storeI32($l4, $l13);
$l8 = __add64($l8, 1);
continue 1;
}
} while (false);
__storeI64($l0 + 16, $l9);
__storeI64($l0 + 8, $l8);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l10);
$__bloodpdfEngineG0 = ($l2 + 48) & 0xFFFFFFFF;
return;
} while (false);
F44::run(999594999, 47);
throw new \RuntimeException('wasm trap: unreachable');
}
}
