<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1648 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0.0;
$l6 = 0.0;
do {
$t0 = __loadI32($l0 + 88);
$l4 = $t0;
$t1 = !__ltu64($l4, $l3);
if ($t1) { break 1; }
$l2 = ($l2 + (__mul32($l4, 96))) & 0xFFFFFFFF;
$t2 = __loadF64($l2 + 32);
$t3 = __loadF64($l2 + 64);
$l5 = $t2 + $t3;
do {
$t4 = __loadI64((($l0 + 40) & 0xFFFFFFFF));
$t5 = ($t4 === 0);
if ($t5) { break 1; }
$t6 = __loadF64($l0 + 24);
$t7 = __loadI32($l0 + 32);
$t8 = __loadF64($t7 + 24);
$t9 = F157::run($t6, $l5 + $t8);
$s0 = $t9;
return $s0;
} while (false);
do {
$t10 = __loadI3216U($l0 + 100);
$t11 = ($t10 === 0);
if ($t11) { break 1; }
do {
do {
$t12 = __loadI328U($l1 + 3051);
$t13 = ($t12 !== 1);
if ($t13) { break 1; }
$t14 = __loadF64($l1 + 2808);
$l6 = $t14 * (1.2);
break 2;
} while (false);
$t15 = __loadF64($l1 + 2816);
$l6 = $t15;
$t16 = __loadI328U($l1 + 3050);
$t17 = ($t16 !== 1);
if ($t17) { break 1; }
$t18 = __loadF64($l1 + 2808);
$l6 = $l6 * $t18;
} while (false);
$t19 = __loadF64($l0 + 24);
$t20 = F157::run($t19, $l5 + $l6);
$s0 = $t20;
return $s0;
} while (false);
$t21 = __loadF64($l0 + 24);
$t22 = F157::run($t21, $l5);
$s0 = $t22;
return $s0;
} while (false);
F48::run(617443578, 1);
throw new \RuntimeException('wasm trap: unreachable');
}
}
