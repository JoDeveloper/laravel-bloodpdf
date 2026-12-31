<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1628 {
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
$l3 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = ($l2 & 1) ? 65 : 97;
$l5 = 0;
$l6 = 0;
$l2 = 0;
$l7 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = ($l1 === 0);
if ($t0) { break 2; }
$l8 = ($l1 + 4294967295) & 0xFFFFFFFF;
$l1 = __divu($l8, 26);
do {
$t1 = __ltu64($l5, $l7);
if ($t1) { break 1; }
$t2 = ($l5 === -1);
if ($t2) { break 4; }
F68::run(($l3 + 32) & 0xFFFFFFFF, $l6, $l5, $l7, 1, 1824199195);
$t3 = __loadI32($l3 + 32);
$l6 = $t3;
$t4 = __loadI64($l3 + 40);
$l7 = $t4;
} while (false);
__storeI328((($l6 + $l2) & 0xFFFFFFFF), ($l4 + (((__mul32($l1, 230)) + $l8) & 0xFFFFFFFF)) & 0xFFFFFFFF);
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$l5 = __add64($l5, 1);
continue 1;
}
} while (false);
$l1 = ((($l6 + $l2) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF;
F520::run(($l3 + 48) & 0xFFFFFFFF, $l5);
$l5 = __sub64(0, $l5);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t5 = ($l5 === 0);
if ($t5) { break 2; }
$t6 = __loadI328U($l1);
F88::run(($l3 + 48) & 0xFFFFFFFF, $t6);
$l5 = __add64($l5, 1);
$l1 = ($l1 + 4294967295) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t7 = ($l7 === 0);
if ($t7) { break 1; }
F70::run($l6);
} while (false);
F567::run(($l3 + 8) & 0xFFFFFFFF, ($l3 + 48) & 0xFFFFFFFF);
$t8 = __loadI64($l3 + 16);
$l5 = $t8;
$t9 = __loadI64($l3 + 24);
$l7 = $t9;
$t10 = __loadI32($l3 + 8);
__storeI32($l0, $t10);
__storeI64($l0 + 16, $l7);
__storeI64($l0 + 8, $l5);
$__bloodpdfEngineG0 = ($l3 + 80) & 0xFFFFFFFF;
return;
} while (false);
F44::run(912099597, 26);
throw new \RuntimeException('wasm trap: unreachable');
}
}
