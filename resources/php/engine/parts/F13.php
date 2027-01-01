<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F13 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
do {
do {
$t0 = $l1 & 1;
if ($t0) { break 1; }
$l1 = ($l1) ? $l1 : 1097348;
$t1 = __loadI32($l1);
$l2 = $t1;
$t2 = __loadI32($l1 + 4);
$l3 = $t2;
$l4 = ($l1 + $l2) & 0xFFFFFFFF;
$t3 = __loadI328U($l4);
$t4 = ($t3 !== 1);
if ($t4) { break 2; }
$t5 = __loadI32($l4);
$t6 = ($t5 !== 3293697);
if ($t6) { break 2; }
$t7 = __loadI32($l4 + 4);
$l1 = $t7;
__storeI32(0 + 1294388, $l0);
__storeI32(0 + 1294392, $l3);
__storeI32(0 + 1294396, $l1);
__storeI32(0 + 1294400, 0);
__storeI32(0 + 1294404, 2);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI32(0 + 1294388, $l0);
__storeI32(0 + 1294392, 4294967295);
__storeI32(0 + 1294396, $l1 >> (1 & 31));
__storeI32(0 + 1294400, 0);
__storeI32(0 + 1294404, 2);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l2 = $l1;
$l1 = ($l2 + 1) & 0xFFFFFFFF;
$t8 = __loadI328U((($l4 + $l2) & 0xFFFFFFFF));
$t9 = $t8;
if ($t9) { continue 1; }
break;
}
__storeI32(0 + 1294388, $l0);
__storeI32(0 + 1294392, $l3);
__storeI32(0 + 1294396, $l4);
__storeI32(0 + 1294400, $l2);
__storeI32(0 + 1294404, 2);
throw new \RuntimeException('wasm trap: unreachable');
}
}
