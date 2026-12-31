<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F797 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0.0;
$l3 = 0;
do {
do {
do {
$t0 = __loadI32($l2 + 92);
$l4 = $t0;
$t1 = ($l4 === 4294967295);
if ($t1) { break 1; }
$t2 = __loadI64($l1 + 4736);
$l5 = $t2;
$t3 = !__ltu64($l4, $l5);
if ($t3) { break 2; }
$t4 = __loadI32($l1 + 4728);
$l6 = $t4;
$l1 = ($l6 + (__mul32($l4, 672))) & 0xFFFFFFFF;
$t5 = __loadI328U($l1 + 336);
$t6 = ($t5 === 0);
if ($t6) { break 1; }
$t7 = __loadI32($l1 + 344);
$l4 = $t7;
$t8 = !__ltu64($l4, $l5);
if ($t8) { break 3; }
$l4 = ($l6 + (__mul32($l4, 672))) & 0xFFFFFFFF;
$t9 = __loadI328U($l4 + 312);
$t10 = ($t9 === 0);
if ($t10) { break 1; }
$t11 = __loadF64($l1 + 352);
$l7 = $t11;
$t12 = __loadI32($l4 + 320);
__storeI32($l0 + 8, $t12);
$t13 = __loadF64($l4 + 328);
$t14 = __loadF64($l2 + 8);
__storeF64($l0 + 16, ($l7 + $t13) - $t14);
$l3 = 1;
} while (false);
__storeI328($l0, $l3);
return;
} while (false);
F41::run(542717709, 8);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(542717709, 17);
throw new \RuntimeException('wasm trap: unreachable');
}
}
