<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1927 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l5 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
do {
$t0 = !__ltu64($l2, $l1);
if ($t0) { break 1; }
$l6 = ($l0 + (__mul32($l2, 72))) & 0xFFFFFFFF;
$t1 = __loadI32($l6 + 48);
$t2 = __loadI64((($l6 + 56) & 0xFFFFFFFF));
$l7 = $t2;
$l8 = (($l7 === 0)) ? 1298368 : $t1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l7 === 0);
if ($t3) { break 2; }
$t4 = __loadI32($l8);
F1927::run($l0, $l1, $t4, $l3, $l4);
$l7 = __add64($l7, -1);
$l8 = ($l8 + 4) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t5 = ($l2 === 0);
if ($t5) { break 1; }
$t6 = __loadI64((($l6 + 40) & 0xFFFFFFFF));
$l7 = $t6;
$t7 = __loadI64((($l6 + 32) & 0xFFFFFFFF));
$t8 = (((($l7 < -6917529027641081856)) ? ((__shru64($l7, 56)) & 31) : $t7) === 0);
if ($t8) { break 1; }
$t9 = __loadI64($l6 + 40);
$l7 = $t9;
__storeI64($l5 + 24, $l7);
$t10 = __loadI64($l6 + 32);
__storeI64($l5 + 16, $t10);
$t11 = __loadI64($l6 + 24);
__storeI64($l5 + 8, $t11);
do {
do {
$t12 = ($l7 > 0);
if ($t12) { break 1; }
$t13 = ($l7 !== -5764607523034234880);
if ($t13) { break 2; }
} while (false);
F73::run(($l5 + 8) & 0xFFFFFFFF);
$t14 = __loadI64($l5 + 24);
$l7 = $t14;
} while (false);
$t15 = __loadI32($l5 + 8);
$t16 = __loadI32($l5 + 12);
$t17 = __loadI64($l5 + 16);
$t18 = __loadI32($l3);
$l8 = $t18;
F384::run($l4, $t15, $t16, $t17, $l7, $l8);
$l8 = ($l8 + 1) & 0xFFFFFFFF;
$t19 = ($l8 === 0);
if ($t19) { break 3; }
__storeI32($l3, $l8);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 32) & 0xFFFFFFFF;
return;
} while (false);
F48::run(1257146304, 2);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1257146304, 41);
throw new \RuntimeException('wasm trap: unreachable');
}
}
