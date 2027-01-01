<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2101 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
do {
do {
$t0 = __loadI64($l0 + 152);
$l2 = $t0;
$t1 = !__ltu64($l1, $l2);
if ($t1) { break 1; }
$l3 = 0;
do {
$t2 = __loadI32($l0 + 144);
$l4 = $t2;
$l5 = ($l4 + (__mul32($l1, 28))) & 0xFFFFFFFF;
$t3 = __loadI328U($l5 + 27);
$t4 = (($t3 & 1) === 0);
if ($t4) { break 1; }
$t5 = __loadI32($l5 + 16);
$t6 = ($t5 === 0);
if ($t6) { break 1; }
do {
$t7 = __loadI32($l5);
$l5 = $t7;
$t8 = ($l5 === 4294967295);
if ($t8) { break 1; }
$t9 = !__ltu64($l5, $l2);
if ($t9) { break 4; }
$t10 = __loadI328U((((($l4 + (__mul32($l5, 28))) & 0xFFFFFFFF) + 27) & 0xFFFFFFFF));
$t11 = $t10;
if ($t11) { break 2; }
} while (false);
$l3 = 1;
$t12 = F1334::run($l0, $l1, 1246968);
$t13 = $t12 & 1;
if ($t13) { break 1; }
$t14 = F1334::run($l0, $l1, 1240288);
$l3 = $t14;
} while (false);
$s0 = $l3;
return $s0;
} while (false);
F48::run(1776564397, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1776564397, 21);
throw new \RuntimeException('wasm trap: unreachable');
}
}
