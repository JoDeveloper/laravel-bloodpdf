<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1336 {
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
$l9 = 0.0;
$l2 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$t0 = __loadI64($l1 + 16);
$l3 = $t0;
$t1 = __loadI64($l1 + 8);
$l4 = (($l3 < -6917529027641081856)) ? ((__shru64($l3, 56)) & 31) : $t1;
$l3 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = !__ltu64($l3, $l4);
if ($t2) { break 2; }
F1338::run(($l2 + 24) & 0xFFFFFFFF, $l1, $l3);
$t3 = __loadI328U($l2 + 24);
$t4 = ($t3 !== 1);
if ($t4) { break 2; }
$t5 = __loadI64($l2 + 40);
$l3 = $t5;
$t6 = __loadF64($l2 + 32);
$l9 = $t6;
do {
$t7 = __ltu64($l6, $l7);
if ($t7) { break 1; }
$t8 = ($l6 === -1);
if ($t8) { break 4; }
F68::run(($l2 + 8) & 0xFFFFFFFF, $l8, $l6, $l7, 8, 3579407263);
$t9 = __loadI32($l2 + 8);
$l8 = $t9;
$t10 = __loadI64($l2 + 16);
$l7 = $t10;
} while (false);
__storeF64((($l8 + $l5) & 0xFFFFFFFF), $l9);
$l5 = ($l5 + 8) & 0xFFFFFFFF;
$l6 = __add64($l6, 1);
continue 1;
}
} while (false);
__storeI64($l0 + 16, $l7);
__storeI64($l0 + 8, $l6);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l8);
$__bloodpdfEngineG0 = ($l2 + 48) & 0xFFFFFFFF;
return;
} while (false);
F44::run(1789703631, 20);
throw new \RuntimeException('wasm trap: unreachable');
}
}
