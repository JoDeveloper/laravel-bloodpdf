<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F175 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l5 = 0.0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
do {
$t0 = __loadF64($l1 + 72);
$l5 = $t0;
$t1 = (((int)(($l5 >= (0.0)))) === 0);
if ($t1) { break 1; }
__storeF64($l0 + 16, $l5);
$t2 = __loadF64($l1 + 24);
__storeF64($l0 + 24, $t2);
$t3 = __loadF64($l1 + 8);
__storeF64($l0 + 8, $t3);
$t4 = __loadF64($l1);
$t5 = __loadF64($l1 + 64);
__storeF64($l0, $t4 + $t5);
return;
} while (false);
do {
$t6 = __loadI32($l1 + 92);
$l6 = $t6;
$t7 = ($l6 === 4294967295);
if ($t7) { break 1; }
$t8 = !__ltu64($l6, $l4);
if ($t8) { break 1; }
$l3 = ($l3 + (__mul32($l6, 672))) & 0xFFFFFFFF;
$t9 = __loadI328U($l3 + 112);
$t10 = ($t9 === 0);
if ($t10) { break 1; }
$t11 = __loadI64($l3 + 144);
__storeI64($l0 + 24, $t11);
$t12 = __loadI64($l3 + 136);
__storeI64($l0 + 16, $t12);
$t13 = __loadI64($l3 + 128);
__storeI64($l0 + 8, $t13);
$t14 = __loadI64($l3 + 120);
__storeI64($l0, $t14);
return;
} while (false);
do {
$t15 = __loadI64($l2 + 136);
$t16 = __loadI32($l1 + 88);
$l3 = $t16;
$t17 = __ltu64($l3, $t15);
if ($t17) { break 1; }
F41::run(1834655755, 49);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t18 = __loadI32($l2 + 128);
$l2 = ($t18 + (__mul32($l3, 96))) & 0xFFFFFFFF;
$t19 = __loadF64($l2 + 32);
$l5 = $t19;
$t20 = __loadF64($l2 + 64);
$l7 = $t20;
$t21 = __loadF64($l1 + 8);
__storeF64($l0 + 8, $l5 + ($l7 + $t21));
$t22 = __loadF64($l2 + 56);
$l8 = $t22;
$t23 = __loadF64($l2 + 88);
$l9 = $t23;
$t24 = __loadF64($l1);
__storeF64($l0, $l8 + ($l9 + $t24));
$t25 = __loadF64($l1 + 24);
$t26 = __loadF64($l2 + 80);
$t27 = __loadF64($l2 + 48);
$l5 = ((($t25 - $l7) - $t26) - $l5) - $t27;
__storeF64($l0 + 24, (($l5 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l5))[1]) & 9223372036854775807))) ? (0.0) : $l5) : (0.0));
$t28 = __loadF64($l1 + 16);
$t29 = __loadF64($l2 + 72);
$t30 = __loadF64($l2 + 40);
$l5 = ((($t28 - $l9) - $t29) - $l8) - $t30;
__storeF64($l0 + 16, (($l5 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l5))[1]) & 9223372036854775807))) ? (0.0) : $l5) : (0.0));
}
}
