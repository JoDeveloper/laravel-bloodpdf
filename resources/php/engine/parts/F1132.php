<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1132 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l1 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
$t0 = __loadI64($l0 + 16);
$l2 = $t0;
$t1 = __loadI64($l0 + 8);
$l3 = (($l2 < -6917529027641081856)) ? ((__shru64($l2, 56)) & 31) : $t1;
$l2 = 0;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l4 = (int)(!__ltu64($l2, $l3));
$t2 = $l4;
if ($t2) { break 2; }
F160::run($l1, $l0, $l2);
$t3 = __loadI32($l1);
$t4 = F82::run($t3);
$t5 = (($t4 & 1) === 0);
if ($t5) { break 2; }
$t6 = __loadI64($l1 + 8);
$l5 = __add64($l2, $t6);
$t7 = __ltu64($l5, $l2);
if ($t7) { break 3; }
$l2 = $l5;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l1 + 16) & 0xFFFFFFFF;
$s0 = $l4;
return $s0;
} while (false);
F45::run(1981295387, 25);
throw new \RuntimeException('wasm trap: unreachable');
}
}
