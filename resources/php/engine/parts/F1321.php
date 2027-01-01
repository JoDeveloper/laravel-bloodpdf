<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1321 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 0;
do {
do {
do {
$t0 = ($l1 === $l2);
if ($t0) { break 1; }
do {
$t1 = __ltu64($l1, 3);
if ($t1) { break 1; }
$l2 = __add64($l1, -3);
$t2 = __loadI64($l0 + 16);
$l5 = $t2;
$t3 = __loadI64($l0 + 8);
$l6 = (int)(($l5 < -6917529027641081856));
$t4 = !__ltu64($l2, (($l6) ? ((__shru64($l5, 56)) & 31) : $t3));
if ($t4) { break 3; }
$t5 = __loadI32($l0);
$t6 = __loadI328U((((($l6) ? $l0 : $t5) + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t7 = ($t6 !== 226);
if ($t7) { break 1; }
F160::run(($l3 + 16) & 0xFFFFFFFF, $l0, $l2);
$t8 = __loadI32($l3 + 16);
$l6 = $t8;
$t9 = ($l6 === 8212);
if ($t9) { break 2; }
$t10 = ($l6 === 8288);
if ($t10) { break 2; }
} while (false);
$l2 = __add64($l1, 3);
$t11 = __ltu64($l2, $l1);
if ($t11) { break 3; }
$l4 = 1;
$t12 = __loadI64($l0 + 16);
$l1 = $t12;
$t13 = __loadI64($l0 + 8);
$t14 = !__ltu64($l2, ((($l1 < -6917529027641081856)) ? ((__shru64($l1, 56)) & 31) : $t13));
if ($t14) { break 1; }
F160::run($l3, $l0, $l2);
$t15 = __loadI32($l3);
$l4 = (int)(($t15 !== 8288));
} while (false);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
$s0 = $l4;
return $s0;
} while (false);
F48::run(589654777, 14);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(589654777, 41);
throw new \RuntimeException('wasm trap: unreachable');
}
}
