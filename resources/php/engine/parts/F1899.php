<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1899 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$t0 = __loadI64($l2 + 8);
$l3 = __add64($t0, 1);
$l4 = ($l1 & 0xFFFFFFFF);
$t1 = __loadI32($l2);
$l5 = $t1;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l3 = __add64($l3, -1);
$t2 = ($l3 === 0);
if ($t2) { break 2; }
$t3 = __loadI32($l5);
$l6 = $t3;
$t4 = ($l6 >= $l4);
if ($t4) { break 3; }
$l5 = ($l5 + 4) & 0xFFFFFFFF;
$t5 = __loadI328U((($l0 + (__mul32($l6, 144))) & 0xFFFFFFFF) + 138);
$t6 = ($t5 !== 1);
if ($t6) { continue 1; }
break 4;
}
} while (false);
$t7 = __loadI32($l2);
$t8 = ($t7 === 0);
if ($t8) { break 2; }
$t9 = __loadI64($l2 + 8);
$t10 = ($t9 === 0);
if ($t10) { break 2; }
__storeI64($l2 + 8, 0);
return;
} while (false);
F41::run(74913630, 6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
}
}
