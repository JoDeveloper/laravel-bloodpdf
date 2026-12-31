<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2028 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = 0;
do {
do {
$t0 = __loadI64($l1);
$l4 = $t0;
$t1 = ($l4 === 0);
if ($t1) { break 1; }
$t2 = __loadI64($l0);
$l5 = $t2;
$l6 = __add64($l5, -1);
$t3 = __ltu64($l5, $l6);
if ($t3) { break 2; }
$t4 = (($l6 & $l4) !== 0);
if ($t4) { break 1; }
$t5 = __loadI64($l1 + 8);
$t6 = __loadI64($l0 + 8);
$t7 = ($t5 !== $t6);
if ($t7) { break 1; }
$t8 = __loadI64($l1 + 40);
$t9 = __loadI64($l0 + 16);
$t10 = ($t8 !== $t9);
if ($t10) { break 1; }
$t11 = __loadI64($l1 + 16);
$t12 = __loadI64($l0 + 24);
$t13 = ($t11 !== $t12);
if ($t13) { break 1; }
$t14 = __loadI64($l1 + 24);
$t15 = __loadI64($l0 + 32);
$l3 = $l2 & ((int)(($t14 === $t15)));
} while (false);
$s0 = $l3;
return $s0;
} while (false);
F38::run(702580921, 14);
throw new \RuntimeException('wasm trap: unreachable');
}
}
