<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2669 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l6 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
do {
$t0 = __ltu64($l2, $l1);
if ($t0) { break 1; }
$t1 = __loadI64($l0 + 16);
$l7 = $t1;
$t2 = __loadI64($l0 + 8);
$t3 = __ltu64(((($l7 < -6917529027641081856)) ? ((__shru64($l7, 56)) & 31) : $t2), $l2);
if ($t3) { break 1; }
do {
do {
$t4 = (($l4 & 1) === 0);
if ($t4) { break 1; }
$t5 = F2670::run($l0, $l1, $l2, $l5);
$l2 = $t5;
break 2;
} while (false);
F2630::run($l6, $l0, $l1, $l2, $l3);
$t6 = __loadI64($l6 + 8);
$t7 = __loadI64($l6);
$l2 = (($t7 === 0)) ? $l2 : $t6;
} while (false);
$__bloodpdfEngineG0 = ($l6 + 16) & 0xFFFFFFFF;
$s0 = $l2;
return $s0;
} while (false);
F49::run(1437661611);
throw new \RuntimeException('wasm trap: unreachable');
}
}
