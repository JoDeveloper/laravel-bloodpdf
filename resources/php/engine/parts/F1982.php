<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1982 {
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
do {
$t0 = __loadI64($l0 + 456);
$l2 = $t0;
$t1 = !__ltu64(1, $l2);
if ($t1) { break 1; }
$t2 = __loadI64($l0 + 312);
$l3 = $t2;
$t3 = __loadI32($l0 + 448);
$l4 = $t3;
$t4 = __loadI32((($l4 + 4) & 0xFFFFFFFF));
$l5 = $t4;
$t5 = !__ltu64($l5, $l3);
if ($t5) { break 2; }
$t6 = __loadI64($l0 + 408);
$l6 = $t6;
$t7 = __loadI32($l0 + 304);
$l7 = $t7;
$t8 = __loadI3216U((($l7 + (__mul32($l5, 28))) & 0xFFFFFFFF) + 24);
$l5 = $t8;
$t9 = !__ltu64($l5, $l6);
if ($t9) { break 3; }
$t10 = __loadI32($l0 + 400);
$l8 = $t10;
$l0 = ($l8 + (__mul32($l5, 24))) & 0xFFFFFFFF;
$t11 = __loadI64($l0 + 16);
$l9 = $t11;
$t12 = __loadI64($l0 + 8);
$l5 = (int)(($l9 < -6917529027641081856));
$l9 = ($l5) ? ((__shru64($l9, 56)) & 31) : $t12;
$t13 = ($l9 === 0);
if ($t13) { break 1; }
$t14 = __loadI32($l0);
$l0 = ($l5) ? $l0 : $t14;
$t15 = __loadI328S($l0);
$t16 = (__s32($t15) <= __s32(4294967231));
if ($t16) { break 4; }
$t17 = ($l9 !== 4);
if ($t17) { break 1; }
do {
$t18 = __loadI32($l0);
$t19 = ($t18 !== 2036625250);
if ($t19) { break 1; }
$s0 = 2;
return $s0;
} while (false);
$t20 = ($l2 === 2);
if ($t20) { break 1; }
$t21 = __loadI32($l0);
$t22 = ($t21 !== 1819112552);
if ($t22) { break 1; }
$t23 = __loadI32((($l4 + 8) & 0xFFFFFFFF));
$l0 = $t23;
$t24 = !__ltu64($l0, $l3);
if ($t24) { break 5; }
$t25 = __loadI3216U((($l7 + (__mul32($l0, 28))) & 0xFFFFFFFF) + 24);
$l0 = $t25;
$t26 = !__ltu64($l0, $l6);
if ($t26) { break 6; }
$l0 = ($l8 + (__mul32($l0, 24))) & 0xFFFFFFFF;
$t27 = __loadI64($l0 + 16);
$l2 = $t27;
$t28 = __loadI64($l0 + 8);
$l5 = (int)(($l2 < -6917529027641081856));
$t29 = ((($l5) ? ((__shru64($l2, 56)) & 31) : $t28) !== 4);
if ($t29) { break 1; }
$t30 = __loadI32($l0);
$t31 = __loadI32((($l5) ? $l0 : $t30));
$t32 = ($t31 !== 2036625250);
if ($t32) { break 1; }
$l1 = 3;
} while (false);
$s0 = $l1;
return $s0;
} while (false);
F41::run(214085396, 11);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(214085396, 20);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(214085396, 20);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(214085396, 45);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(214085396, 55);
throw new \RuntimeException('wasm trap: unreachable');
}
}
