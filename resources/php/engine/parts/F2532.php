<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2532 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
do {
do {
do {
do {
do {
do {
do {
do {
$l3 = $l3 & 1;
$t0 = ($l3 === 0);
if ($t0) { break 1; }
$t1 = __loadI32($l0 + 544);
$l4 = ($t1 + 1) & 0xFFFFFFFF;
$t2 = ($l4 === 0);
if ($t2) { break 2; }
__storeI32($l0 + 544, $l4);
$t3 = __loadI64($l0 + 400);
$t4 = !__ltu64(($l2 & 65535), $t3);
if ($t4) { break 3; }
$t5 = __loadI32($l0 + 392);
$t6 = F302::run(($t5 + (__mul32(($l2 & 65535), 24))) & 0xFFFFFFFF, 1248128);
$t7 = (($t6 & 1) === 0);
if ($t7) { break 7; }
$t8 = __loadI32($l0 + 548);
$l4 = ($t8 + 1) & 0xFFFFFFFF;
$t9 = ($l4 === 0);
if ($t9) { break 4; }
__storeI32($l0 + 548, $l4);
break 7;
} while (false);
$l4 = $l2 & 65535;
$t10 = __loadI3216U($l0 + 580);
$t11 = ($l4 === $t10);
if ($t11) { break 5; }
$t12 = __loadI3216U($l0 + 582);
$t13 = ($l4 !== $t12);
if ($t13) { break 6; }
$t14 = __loadI32($l0 + 556);
$l4 = ($t14 + 1) & 0xFFFFFFFF;
$t15 = ($l4 === 0);
if ($t15) { break 4; }
__storeI32($l0 + 556, $l4);
break 6;
} while (false);
F45::run(1698005900, 7);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1698005900, 13);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1698005900, 22);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1698005900, 47);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t16 = __loadI32($l0 + 552);
$l4 = ($t16 + 1) & 0xFFFFFFFF;
$t17 = ($l4 === 0);
if ($t17) { break 2; }
__storeI32($l0 + 552, $l4);
} while (false);
do {
do {
$t18 = __loadI64($l0 + 448);
$l5 = $t18;
$t19 = __ltu64(127, $l5);
if ($t19) { break 1; }
$t20 = F74::run(($l0 + 440) & 0xFFFFFFFF, 4, 3396011801);
__storeI32($t20, $l1);
break 2;
} while (false);
$t21 = F74::run(($l0 + 464) & 0xFFFFFFFF, 4, 3396011801);
$l0 = $t21;
__storeI328($l0 + 2, $l3);
__storeI3216($l0, $l2);
} while (false);
$s0 = (int)(__ltu64($l5, 128));
return $s0;
} while (false);
F45::run(1698005900, 35);
throw new \RuntimeException('wasm trap: unreachable');
}
}
