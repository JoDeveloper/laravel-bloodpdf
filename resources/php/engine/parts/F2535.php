<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2535 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l1 = 0;
do {
do {
do {
do {
do {
$t0 = __loadI64($l0 + 448);
$l2 = $t0;
$t1 = !__ltu64(1, $l2);
if ($t1) { break 1; }
$t2 = __loadI64($l0 + 280);
$l3 = $t2;
$t3 = __loadI32($l0 + 440);
$l4 = $t3;
$t4 = __loadI32((($l4 + 4) & 0xFFFFFFFF));
$l5 = $t4;
$t5 = !__ltu64($l5, $l3);
if ($t5) { break 2; }
$t6 = __loadI64($l0 + 400);
$l6 = $t6;
$t7 = __loadI32($l0 + 272);
$l7 = $t7;
$t8 = __loadI3216U((((($l7 + (__mul32($l5, 28))) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF));
$l5 = $t8;
$t9 = !__ltu64($l5, $l6);
if ($t9) { break 3; }
$t10 = __loadI32($l0 + 392);
$l8 = $t10;
$l0 = ($l8 + (__mul32($l5, 24))) & 0xFFFFFFFF;
$t11 = __loadI64($l0 + 16);
$l9 = $t11;
$t12 = __loadI64($l0 + 8);
$l5 = (int)(($l9 < -6917529027641081856));
$t13 = ((($l5) ? ((__shru64($l9, 56)) & 31) : $t12) !== 4);
if ($t13) { break 1; }
do {
$t14 = __loadI32($l0);
$l0 = ($l5) ? $l0 : $t14;
$t15 = __loadI32($l0);
$t16 = ($t15 !== 2036625250);
if ($t16) { break 1; }
$s0 = 2;
return $s0;
} while (false);
$t17 = ($l2 === 2);
if ($t17) { break 1; }
$t18 = __loadI32($l0);
$t19 = ($t18 !== 1819112552);
if ($t19) { break 1; }
$t20 = __loadI32((($l4 + 8) & 0xFFFFFFFF));
$l0 = $t20;
$t21 = !__ltu64($l0, $l3);
if ($t21) { break 4; }
$t22 = __loadI3216U((((($l7 + (__mul32($l0, 28))) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF));
$l0 = $t22;
$t23 = !__ltu64($l0, $l6);
if ($t23) { break 5; }
$l0 = ($l8 + (__mul32($l0, 24))) & 0xFFFFFFFF;
$t24 = __loadI64($l0 + 16);
$l2 = $t24;
$t25 = __loadI64($l0 + 8);
$l5 = (int)(($l2 < -6917529027641081856));
$t26 = ((($l5) ? ((__shru64($l2, 56)) & 31) : $t25) !== 4);
if ($t26) { break 1; }
$t27 = __loadI32($l0);
$t28 = __loadI32((($l5) ? $l0 : $t27));
$t29 = ($t28 !== 2036625250);
if ($t29) { break 1; }
$l1 = 3;
} while (false);
$s0 = $l1;
return $s0;
} while (false);
F48::run(214085396, 11);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(214085396, 20);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(214085396, 45);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(214085396, 55);
throw new \RuntimeException('wasm trap: unreachable');
}
}
