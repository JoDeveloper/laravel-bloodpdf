<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2530 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l1 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
$t0 = __loadI32($l0 + 728);
$l2 = $t0;
$t1 = __loadI328U($l0 + 797);
$l3 = $t1;
$t2 = __loadI64($l0 + 736);
$l4 = $t2;
$l5 = $l4;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l7 = ($l6 & 0xFFFFFFFF);
$l8 = ($l7 + 4294967295) & 0xFFFFFFFF;
$l7 = ($l2 + (($l7 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = ($l4 === $l6);
if ($t3) { break 2; }
$l8 = ($l8 + 1) & 0xFFFFFFFF;
$l6 = __add64($l6, 1);
$t4 = __loadI32($l7);
$l9 = $t4;
$l7 = ($l7 + 4) & 0xFFFFFFFF;
$t5 = ($l9 === 0);
if ($t5) { continue 1; }
break;
}
do {
$t6 = __loadI64($l0 + 744);
$t7 = ($t6 !== 0);
if ($t7) { break 1; }
__storeI64($l1 + 24, 0);
__storeI64($l1 + 16, $l5);
__storeI32($l1 + 12, 0);
__storeI32($l1 + 8, $l2);
F528::run(($l1 + 8) & 0xFFFFFFFF, $l5, $l5, 2671616493);
$t8 = __loadI32($l1 + 8);
$l2 = $t8;
$t9 = __loadI64($l1 + 16);
$l5 = $t9;
$t10 = __loadI64($l1 + 24);
__storeI64($l0 + 744, $t10);
__storeI64($l0 + 736, $l5);
__storeI32($l0 + 732, 0);
__storeI32($l0 + 728, $l2);
} while (false);
$l7 = ($l9 + 4294967295) & 0xFFFFFFFF;
__storeI32((($l2 + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l7);
$l3 = ((int)(($l7 !== 0))) | $l3;
continue 2;
} while (false);
break;
}
do {
$t11 = __loadI32($l0 + 764);
$l7 = ($t11 + 1) & 0xFFFFFFFF;
$t12 = $l7;
if ($t12) { break 1; }
F45::run(1335808246, 43);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI32($l0 + 764, $l7);
$t13 = __loadI32($l0 + 792);
$l8 = $t13;
$t14 = __loadI328U($l0 + 799);
$l9 = $t14;
$__bloodpdfEngineG0 = ($l1 + 32) & 0xFFFFFFFF;
return ($l9 | (((int)(($l7 < $l8))) | $l3)) ^ 1;
}
}
