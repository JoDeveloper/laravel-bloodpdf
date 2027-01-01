<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F885 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = 0;
do {
do {
$t0 = ($l2 > 1073741823);
if ($t0) { break 1; }
do {
do {
$t1 = (($l3 & 1) === 0);
if ($t1) { break 1; }
F824::run($l4, $l1, $l2);
$t2 = __loadI64($l4);
$l6 = $t2;
break 2;
} while (false);
F825::run(($l4 + 16) & 0xFFFFFFFF, $l1, $l2);
$t3 = __loadI64($l4 + 16);
$l6 = $t3;
} while (false);
$l5 = 0;
$t4 = (($l6 & 255) !== 1);
if ($t4) { break 1; }
$l7 = __shru64($l6, 32);
$t5 = __loadI64($l1 + 264);
$t6 = !__ltu64($l7, $t5);
if ($t6) { break 2; }
$l5 = 0;
$t7 = __loadI32($l1 + 256);
$l2 = ($t7 + (__mul32((($l7 & 0xFFFFFFFF)), 3128))) & 0xFFFFFFFF;
$t8 = __loadI328U($l2 + 3086);
$t9 = ($t8 !== 1);
if ($t9) { break 1; }
$l5 = 0;
$t10 = __loadI328U($l2 + 3035);
$t11 = ($t10 === 20);
if ($t11) { break 1; }
$l5 = 0;
$t12 = __loadI328U($l2 + 3036);
$l2 = $t12;
$t13 = ($l2 === 2);
if ($t13) { break 1; }
$l5 = (($l2 === 3)) ? 0 : ($l6 & -4294967295);
} while (false);
__storeI64($l0 + 8, 0);
__storeI64($l0, $l5);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
return;
} while (false);
F48::run(2039352167, 24);
throw new \RuntimeException('wasm trap: unreachable');
}
}
