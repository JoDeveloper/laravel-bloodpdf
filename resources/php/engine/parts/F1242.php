<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1242 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l2 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$t0 = __loadI64($l1 + 16);
$l3 = $t0;
$t1 = __loadI64($l1 + 8);
$l4 = (($l3 < -6917529027641081856)) ? ((__shru64($l3, 56)) & 31) : $t1;
$l3 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = !__ltu64($l3, $l4);
if ($t2) { break 2; }
F160::run($l2, $l1, $l3);
$t3 = __loadI64($l2 + 8);
$l5 = $t3;
$t4 = __loadI32($l2);
F133::run($l0, $t4);
$l5 = __add64($l3, $l5);
$t5 = __ltu64($l5, $l3);
if ($t5) { break 3; }
$l3 = $l5;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l2 + 16) & 0xFFFFFFFF;
return;
} while (false);
F45::run(221915780, 20);
throw new \RuntimeException('wasm trap: unreachable');
}
}
