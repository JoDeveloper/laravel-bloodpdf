<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F769 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
do {
do {
do {
do {
$t0 = __loadI64($l0 + 5968);
$l2 = $t0;
$t1 = __loadI32($l1 + 88);
$l3 = $t1;
$t2 = !__ltu64($l3, $l2);
if ($t2) { break 1; }
$t3 = __loadI64($l1 + 40);
$l4 = $t3;
$t4 = ($l4 === 0);
if ($t4) { break 2; }
$t5 = __loadI32($l1 + 32);
$l5 = $t5;
$t6 = __loadI32($l5 + 88);
$l6 = $t6;
$t7 = !__ltu64($l6, $l2);
if ($t7) { break 3; }
$t8 = __loadI32($l0 + 5960);
$l7 = $t8;
$l1 = ($l7 + (__mul32($l3, 96))) & 0xFFFFFFFF;
$t9 = __loadF64($l1 + 80);
$l8 = $t9;
$t10 = __loadF64($l1 + 64);
$l9 = $t10;
$t11 = __loadF64($l1 + 48);
$l10 = $t11;
$t12 = __loadF64($l1 + 32);
$l11 = $t12;
$l1 = ($l5 + 88) & 0xFFFFFFFF;
$t13 = __loadF64($l5 + 8);
$t14 = __loadF64((($l7 + (__mul32($l6, 96))) & 0xFFFFFFFF));
$l12 = $t13 - $t14;
$l13 = $l12;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t15 = ($l4 === 0);
if ($t15) { break 2; }
$t16 = __loadI32($l1);
$l0 = $t16;
$t17 = !__ltu64($l0, $l2);
if ($t17) { break 6; }
$l5 = ($l1 + 4294967232) & 0xFFFFFFFF;
$l3 = ($l1 + 4294967216) & 0xFFFFFFFF;
$l4 = __add64($l4, -1);
$l1 = ($l1 + 104) & 0xFFFFFFFF;
$t18 = __loadF64((((($l7 + (__mul32($l0, 96))) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF));
$t19 = F152::run(0.0, $t18);
$t20 = __loadF64($l3);
$t21 = __loadF64($l5);
$t22 = F152::run($l13, $t19 + ($t20 + $t21));
$l13 = $t22;
continue 1;
}
} while (false);
$t23 = F152::run(0.0, $l13 - $l12);
$s0 = ($l10 + $l8) + (($l11 + $l9) + $t23);
return $s0;
} while (false);
F48::run(1787928839, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1787928839, 32);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1787928839, 25);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1787928839, 57);
throw new \RuntimeException('wasm trap: unreachable');
}
}
