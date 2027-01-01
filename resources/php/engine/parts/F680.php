<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F680 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
__storeI64($l3 + 24, 0);
__storeI64($l3 + 16, 0);
__storeI64($l3 + 8, 0);
$l4 = 4294967295;
do {
$t0 = __loadI64($l1 + 152);
$l5 = $t0;
$t1 = !__ltu64($l2, $l5);
if ($t1) { break 1; }
$t2 = __loadI32($l1 + 144);
$t3 = __loadI32((((($t2 + (__mul32($l2, 28))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF));
$l4 = $t3;
} while (false);
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t4 = ($l4 === 4294967295);
if ($t4) { break 2; }
$t5 = F74::run(($l3 + 8) & 0xFFFFFFFF, 4, 4200064557);
__storeI32($t5, $l4);
$t6 = !__ltu64($l4, $l5);
if ($t6) { break 3; }
$t7 = __loadI32($l1 + 144);
$t8 = __loadI32((((($t7 + (__mul32($l4, 28))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF));
$l4 = $t8;
continue 1;
}
} while (false);
$t9 = __loadI64($l3 + 24);
__storeI64($l0 + 16, $t9);
$t10 = __loadI64($l3 + 16);
__storeI64($l0 + 8, $t10);
$t11 = __loadI64($l3 + 8);
__storeI64($l0, $t11);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
return;
} while (false);
F48::run(2100032278, 18);
throw new \RuntimeException('wasm trap: unreachable');
}
}
