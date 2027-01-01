<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1564 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l6 = 0;
do {
do {
$t0 = __ltu64(128, $l4);
if ($t0) { break 1; }
$t1 = __loadI64($l3 + 8);
$l7 = $t1;
$t2 = ($l7 === 0);
if ($t2) { break 1; }
$t3 = __loadI32($l5);
$t4 = ($t3 === 0);
if ($t4) { break 1; }
$t5 = __loadI64($l1 + 176);
$l8 = $l2;
$t6 = !__ltu64($l8, $t5);
if ($t6) { break 1; }
$t7 = __loadI64($l3 + 48);
$t8 = __loadI32($l1 + 168);
$t9 = __loadI64((($t8 + (($l2 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t10 = (($t7 & ($t9 ^ -1)) !== 0);
if ($t10) { break 1; }
$t11 = __loadI64($l1 + 200);
$t12 = !__ltu64($l8, $t11);
if ($t12) { break 2; }
$t13 = __loadI64($l3 + 56);
$t14 = __loadI32($l1 + 192);
$t15 = __loadI64((($t14 + (($l2 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t16 = (($t13 & ($t15 ^ -1)) !== 0);
if ($t16) { break 1; }
$t17 = F1565::run($l0, $l1, $l2, $l3, __add64($l7, -1), $l4, $l5);
$l6 = $t17;
} while (false);
$s0 = $l6;
return $s0;
} while (false);
F48::run(1654532309, 43);
throw new \RuntimeException('wasm trap: unreachable');
}
}
