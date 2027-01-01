<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2165 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
$l6 = 0;
do {
do {
$t0 = ($l2 > 128);
if ($t0) { break 1; }
$t1 = __loadI64($l0 + 152);
$l4 = $t1;
$t2 = !__ltu64($l1, $l4);
if ($t2) { break 1; }
$t3 = __loadI32($l0 + 144);
$l5 = $t3;
$l6 = ($l5 + (__mul32($l1, 28))) & 0xFFFFFFFF;
$t4 = __loadI328U((($l6 + 26) & 0xFFFFFFFF));
$t5 = ($t4 !== 1);
if ($t5) { break 1; }
F2018::run($l0, $l1, $l3);
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$l1 = ($l6 + 4) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t6 = __loadI32($l1);
$l1 = $t6;
$t7 = ($l1 === 4294967295);
if ($t7) { break 2; }
F2165::run($l0, $l1, $l2, $l3);
$t8 = !__ltu64($l1, $l4);
if ($t8) { break 3; }
$l1 = ((($l5 + (__mul32($l1, 28))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
return;
} while (false);
F48::run(2062150519, 56);
throw new \RuntimeException('wasm trap: unreachable');
}
}
