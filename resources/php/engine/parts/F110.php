<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F110 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l4 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$t0 = F117::run($l2);
$l5 = $t0;
$t1 = F117::run($l3);
$l6 = $t1;
do {
do {
$t2 = __loadI328U($l0 + 63);
$t3 = $t2;
if ($t3) { break 1; }
__storeI64($l4 + 72, 0);
__storeI64($l4 + 64, 8);
__storeI32($l4 + 60, 0);
__storeI32($l4 + 56, 306333);
F89::run($l1, ($l4 + 56) & 0xFFFFFFFF);
F87::run($l1, $l5);
F88::run($l1, 32);
F87::run($l1, $l6);
__storeI64($l4 + 48, 0);
__storeI64($l4 + 40, 4);
__storeI32($l4 + 36, 0);
__storeI32($l4 + 32, 306800);
F89::run($l1, ($l4 + 32) & 0xFFFFFFFF);
__storeI328($l0 + 63, 1);
break 2;
} while (false);
do {
$t4 = __loadI64($l0 + 40);
$l7 = $t4;
$t5 = (int)(($l5 < $l7));
$l7 = __sub64($l5, $l7);
$t6 = (($t5 ^ ((int)(($l7 < 0)))) === 0);
if ($t6) { break 1; }
F38::run(1955161129, 34);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F87::run($l1, $l7);
F88::run($l1, 32);
do {
$t7 = __loadI64($l0 + 48);
$l7 = $t7;
$t8 = (int)(($l6 < $l7));
$l7 = __sub64($l6, $l7);
$t9 = ($t8 !== ((int)(($l7 < 0))));
if ($t9) { break 1; }
F87::run($l1, $l7);
__storeI64($l4 + 24, 0);
__storeI64($l4 + 16, 4);
__storeI32($l4 + 12, 0);
__storeI32($l4 + 8, 307230);
F89::run($l1, ($l4 + 8) & 0xFFFFFFFF);
break 2;
} while (false);
F38::run(1955161129, 43);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l0 + 48, $l6);
__storeI64($l0 + 40, $l5);
$__bloodpdfEngineG0 = ($l4 + 80) & 0xFFFFFFFF;
}
}
