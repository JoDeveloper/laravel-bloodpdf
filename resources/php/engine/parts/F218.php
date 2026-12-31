<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F218 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$t0 = __loadI64($l0);
$l4 = $t0;
$l5 = (__ltu64($l2, $l4)) ? $l4 : $l2;
$t1 = __loadI64($l0 + 8);
$l2 = $t1;
$l2 = (__ltu64($l4, $l2)) ? $l2 : $l4;
$l6 = ($l1 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t2 = __loadI32($l0 + 16);
$l7 = $t2;
$t3 = __loadI32($l0 + 20);
$l1 = $t3;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = ($l1 >= $l3);
if ($t4) { break 2; }
do {
$t5 = ($l2 === $l4);
if ($t5) { break 1; }
$t6 = ($l5 === $l4);
if ($t6) { break 4; }
$t7 = ($l1 >= 32);
if ($t7) { break 5; }
$l8 = ($l1 + 8) & 0xFFFFFFFF;
__storeI32($l0 + 20, $l8);
$l4 = __add64($l4, 1);
__storeI64($l0, $l4);
$t8 = __loadI328U($l6);
$l7 = (($t8 << ($l1 & 31)) & 0xFFFFFFFF) | $l7;
__storeI32($l0 + 16, $l7);
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$l1 = $l8;
continue 2;
} while (false);
break;
}
__storeI328($l0 + 24, 1);
} while (false);
return;
} while (false);
F41::run(1995207126, 22);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F40::run(1995207126, 20);
throw new \RuntimeException('wasm trap: unreachable');
}
}
