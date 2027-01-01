<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2339 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($l1 & 0xFFFFFFFF);
$t0 = __loadI32($l2);
$l4 = $t0;
$t1 = __loadI64($l2 + 8);
$l5 = $t1;
$l1 = -1;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l1 = __add64($l1, 1);
$t2 = ($l5 === $l1);
if ($t2) { break 2; }
$t3 = __loadI32($l4);
$l6 = $t3;
$t4 = ($l6 >= $l3);
if ($t4) { break 3; }
$l4 = ($l4 + 4) & 0xFFFFFFFF;
$t5 = __loadI328U((((($l0 + (__mul32($l6, 144))) & 0xFFFFFFFF) + 138) & 0xFFFFFFFF));
$t6 = ($t5 !== 1);
if ($t6) { continue 1; }
break 4;
}
} while (false);
$t7 = ($l5 === 0);
if ($t7) { break 2; }
__storeI64($l2 + 8, 0);
return;
} while (false);
F48::run(74913630, 6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
}
}
