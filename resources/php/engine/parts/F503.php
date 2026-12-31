<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F503 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
$t0 = (($l1 & 255) === 0);
if ($t0) { break 1; }
$t1 = __loadI64($l0 + 8);
$l4 = $t1;
$l5 = 0;
$l1 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = ($l5 === 14);
if ($t2) { break 2; }
$t3 = ($l4 === $l5);
if ($t3) { break 3; }
$l5 = __add64($l5, 1);
$t4 = __loadI32($l0);
$l6 = ($t4 + $l1) & 0xFFFFFFFF;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$t5 = __loadI328U($l6);
$t6 = ($t5 !== 1);
if ($t6) { continue 1; }
break;
}
$t7 = __loadI32($l2);
$l1 = $t7;
do {
$t8 = __loadI64($l2 + 8);
$l5 = $t8;
$t9 = __loadI64($l2 + 16);
$l4 = $t9;
$t10 = __ltu64($l5, $l4);
if ($t10) { break 1; }
F68::run($l3, $l1, $l5, $l4, 24, 3167684919);
$t11 = __loadI32($l3);
$l1 = $t11;
$t12 = __loadI64($l3 + 8);
$l4 = $t12;
__storeI64($l2, 0);
__storeI64($l2 + 16, $l4);
__storeI32($l2, $l1);
} while (false);
__storeI64($l2 + 8, __add64($l5, 1));
$l1 = ($l1 + (__mul32((($l5 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
__storeI64($l1 + 16, 0);
__storeI64($l1 + 8, 88);
__storeI32($l1 + 4, 0);
__storeI32($l1, 263975);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 16) & 0xFFFFFFFF;
return;
} while (false);
F41::run(2089617133, 5);
throw new \RuntimeException('wasm trap: unreachable');
}
}
