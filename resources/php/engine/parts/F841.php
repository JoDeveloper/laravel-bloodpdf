<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F841 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0.0;
$l8 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
$l9 = ($l0 + 4728) & 0xFFFFFFFF;
$l10 = ($l0 + 4056) & 0xFFFFFFFF;
$l11 = $l6;
$l12 = __mul32($l6, 896);
$l13 = $l5 & 1;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = ($l2 === 0);
if ($t0) { break 2; }
F232::run($l8, $l1, $l10, $l9);
$t1 = __loadI64($l0 + 4760);
$t2 = !__ltu64($l11, $t1);
if ($t2) { break 3; }
$t3 = __loadI32($l0 + 4752);
$l5 = ($t3 + $l12) & 0xFFFFFFFF;
$t4 = __loadF64($l5 + 808);
$t5 = __loadF64($l5 + 816);
$t6 = __loadF64($l8 + 8);
F360::run($l8, $l3 + $t4, ($l7 + $t5) - $t6, $l10, $l9);
do {
do {
$t7 = ($l13 === 0);
if ($t7) { break 1; }
F361::run($l0, $l8, $l6);
break 2;
} while (false);
$t8 = __loadI328U($l0 + 4048);
$t9 = ($t8 !== 1);
if ($t9) { break 1; }
F842::run($l8, $l10);
} while (false);
$t10 = __loadI64($l0 + 4760);
$l14 = $t10;
$t11 = !__ltu64($l11, $l14);
if ($t11) { break 4; }
$t12 = __loadF64($l8 + 24);
$l15 = $t12;
$t13 = __loadI32($l0 + 4752);
$l5 = $t13;
do {
$t14 = __loadI64($l0 + 4768);
$t15 = ($t14 !== 0);
if ($t15) { break 1; }
__storeI64($l8 + 104, 0);
__storeI64($l8 + 120, 0);
__storeI64($l8 + 112, $l14);
__storeI32($l8 + 104, $l5);
F363::run(($l8 + 104) & 0xFFFFFFFF, $l14, $l14, 1107810861);
$t16 = __loadI32($l8 + 104);
$l5 = $t16;
__storeI32($l0 + 4752, $l5);
$t17 = __loadI64($l8 + 112);
__storeI64($l0 + 4760, $t17);
$t18 = __loadI64($l8 + 120);
__storeI64($l0 + 4768, $t18);
} while (false);
F272::run(((($l5 + $l12) & 0xFFFFFFFF) + 592) & 0xFFFFFFFF, $l8);
$l2 = __add64($l2, -1);
$l1 = ($l1 + 104) & 0xFFFFFFFF;
$l7 = $l4 + ($l7 + $l15);
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l8 + 128) & 0xFFFFFFFF;
$s0 = $l7;
return $s0;
} while (false);
F41::run(553905430, 18);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(553905430, 70);
throw new \RuntimeException('wasm trap: unreachable');
}
}
