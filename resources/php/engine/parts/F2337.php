<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2337 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l5 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
do {
$t0 = (($l4 & 1) === 0);
if ($t0) { break 1; }
$t1 = __loadI64($l1 + 8);
$l6 = $t1;
$l7 = (__ltu64($l2, $l6)) ? $l6 : $l2;
$t2 = __loadI32($l1);
$l8 = $t2;
$l9 = 4294967295;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l10 = (__ltu64($l2, $l6)) ? $l6 : $l2;
$l4 = ($l2 & 0xFFFFFFFF);
$l11 = ($l4 + 4294967295) & 0xFFFFFFFF;
$l4 = ((($l8 + (__mul32($l4, 352))) & 0xFFFFFFFF) + 312) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l7 === $l2);
if ($t3) { break 3; }
$t4 = ($l10 === $l2);
if ($t4) { break 4; }
$l11 = ($l11 + 1) & 0xFFFFFFFF;
$l2 = __add64($l2, 1);
$t5 = __loadI32($l4);
$l12 = $t5;
$l4 = ($l4 + 352) & 0xFFFFFFFF;
$t6 = ($l12 !== $l3);
if ($t6) { continue 1; }
break;
}
do {
$t7 = ($l9 !== 4294967295);
if ($t7) { break 1; }
$t8 = F151::run($l0, $l3, 0, 1);
$l9 = $t8;
} while (false);
do {
$t9 = __loadI64($l1 + 16);
$t10 = ($t9 !== 0);
if ($t10) { break 1; }
__storeI64($l5 + 24, 0);
__storeI64($l5 + 16, $l6);
__storeI32($l5 + 12, 0);
__storeI32($l5 + 8, $l8);
F1135::run(($l5 + 8) & 0xFFFFFFFF, $l6, $l6, 1351362265);
$t11 = __loadI32($l5 + 8);
$l8 = $t11;
$t12 = __loadI64($l5 + 16);
$l6 = $t12;
$t13 = __loadI64($l5 + 24);
__storeI64($l1 + 16, $t13);
__storeI64($l1 + 8, $l6);
__storeI32($l1 + 4, 0);
__storeI32($l1, $l8);
} while (false);
$l4 = ($l8 + (__mul32($l11, 352))) & 0xFFFFFFFF;
__storeI64((($l4 + 272) & 0xFFFFFFFF), 0);
__storeI32((($l4 + 312) & 0xFFFFFFFF), $l9);
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l5 + 32) & 0xFFFFFFFF;
return;
} while (false);
F48::run(675681132, 15);
throw new \RuntimeException('wasm trap: unreachable');
}
}
