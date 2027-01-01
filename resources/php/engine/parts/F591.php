<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F591 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0;
$l9 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
do {
do {
$l2 = __add64($l2, 1);
$t0 = ($l2 === 0);
if ($t0) { break 1; }
$l10 = 0.0;
do {
do {
$t1 = !__ltu64($l2, $l3);
if ($t1) { break 1; }
$t2 = !__ltu64($l2, $l1);
if ($t2) { break 4; }
$l0 = ($l0 + (__mul32((($l2 & 0xFFFFFFFF)), 112))) & 0xFFFFFFFF;
$t3 = __loadI328U($l0);
$t4 = ($t3 === 0);
if ($t4) { break 1; }
$t5 = __loadI64($l6 + 264);
$t6 = __loadI32($l0 + 92);
$l11 = $t6;
$t7 = !__ltu64($l11, $t5);
if ($t7) { break 2; }
$t8 = __loadI32($l6 + 256);
$t9 = __loadI328U((((($t8 + (__mul32($l11, 3128))) & 0xFFFFFFFF) + 3082) & 0xFFFFFFFF));
$t10 = F739::run($l4, $t9);
$t11 = (($t10 & 1) === 0);
if ($t11) { break 1; }
$t12 = __loadI32((($l0 + 96) & 0xFFFFFFFF));
F111::run($l9, $t12, $l7);
$t13 = __loadF64($l9);
$t14 = F585::run($l5, $t13);
$t15 = F607::run(($l0 + 8) & 0xFFFFFFFF, $l6, $l7, $l8 * (0.5));
$l10 = $t14 + $t15;
} while (false);
$__bloodpdfEngineG0 = ($l9 + 32) & 0xFFFFFFFF;
$s0 = $l10;
return $s0;
} while (false);
F48::run(1722318773, 19);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1722318773, 3);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1722318773, 11);
throw new \RuntimeException('wasm trap: unreachable');
}
}
