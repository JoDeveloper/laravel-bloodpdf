<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2103 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l6 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
do {
do {
$l5 = __add64($l4, $l5);
$t0 = __ltu64($l5, $l4);
if ($t0) { break 1; }
do {
$t1 = !__ltu64($l2, $l5);
if ($t1) { break 1; }
$t2 = F2115::run($l2, $l5);
$l5 = $t2;
$t3 = __ltu64($l2, $l4);
if ($t3) { break 3; }
$l5 = (__ltu64($l2, $l5)) ? $l5 : $l2;
$t4 = ($l5 === 0);
if ($t4) { break 1; }
do {
$t5 = __ltu64($l3, $l5);
if ($t5) { break 1; }
$l2 = $l5;
break 2;
} while (false);
$l7 = $l3 << (1 & 63);
F138::run(($l6 + 8) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, (($l3 < 1)) ? $l5 : ((__ltu64($l7, $l5)) ? $l5 : $l7), 1, 3182934203);
$t6 = __loadI32($l6 + 8);
$l1 = $t6;
$t7 = __loadI64($l6 + 24);
$l3 = $t7;
$t8 = __loadI64($l6 + 16);
$l2 = $t8;
} while (false);
__storeI64($l0 + 16, $l3);
__storeI64($l0 + 8, $l2);
__storeI32($l0, $l1);
$__bloodpdfEngineG0 = ($l6 + 32) & 0xFFFFFFFF;
return;
} while (false);
F38::run(1591467101, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1591467101, 10);
throw new \RuntimeException('wasm trap: unreachable');
}
}
