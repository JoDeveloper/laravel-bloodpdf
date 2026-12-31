<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F386 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0;
$l5 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
$l6 = 0;
do {
do {
$t0 = (($l2 & 255) === 0);
if ($t0) { break 1; }
F865::run(($l5 + 24) & 0xFFFFFFFF, $l1, $l2);
$t1 = __loadI328U($l5 + 24);
$t2 = ($t1 !== 1);
if ($t2) { break 1; }
$t3 = __loadF64($l5 + 40);
$l7 = $t3;
$t4 = __loadF64($l5 + 32);
$l8 = $t4;
do {
$t5 = __loadI32($l5 + 28);
$l2 = $t5;
$t6 = __loadI32($l0 + 5168);
$l1 = $t6;
$t7 = ($l2 > $l1);
if ($t7) { break 1; }
$t8 = ($l2 !== $l1);
if ($t8) { break 2; }
$t9 = __loadF64($l0 + 5112);
$t10 = (((int)(($l8 > ($t9 + (0.01))))) === 0);
if ($t10) { break 2; }
} while (false);
__storeI32($l0 + 5168, $l2);
$t11 = __loadI64($l0 + 4760);
$t12 = !__ltu64($l2, $t11);
if ($t12) { break 2; }
$t13 = __loadI32($l0 + 4752);
$l6 = ($t13 + (__mul32($l2, 896))) & 0xFFFFFFFF;
$t14 = __loadI64($l6 + 568);
__storeI64($l5, $t14);
$t15 = __loadI64($l6 + 576);
__storeI64($l5 + 8, $t15);
$t16 = __loadI64($l6 + 584);
$l9 = $t16;
__storeI64($l5 + 16, $l9);
do {
do {
$t17 = ($l9 > 0);
if ($t17) { break 1; }
$t18 = ($l9 !== -5764607523034234880);
if ($t18) { break 2; }
} while (false);
F179::run($l5);
} while (false);
$l2 = ($l0 + 4800) & 0xFFFFFFFF;
do {
$t19 = __loadI64($l0 + 4816);
$t20 = ($t19 < 1);
if ($t20) { break 1; }
F61::run($l2);
} while (false);
$t21 = __loadI64($l5 + 16);
__storeI64($l2 + 16, $t21);
$t22 = __loadI64($l5 + 8);
__storeI64($l2 + 8, $t22);
$t23 = __loadI64($l5);
__storeI64($l2, $t23);
__storeF64($l0 + 5112, $l8);
$l2 = 0;
do {
$t24 = __loadF64($l0 + 5120);
$t25 = (((int)(($l8 <= ($t24 + (0.5))))) === 0);
if ($t25) { break 1; }
$t26 = __loadI64((($l6 + 600) & 0xFFFFFFFF));
$l2 = (int)(($t26 === 0));
} while (false);
__storeI328($l0 + 5205, $l2);
$l6 = 1;
$t27 = $l2;
if ($t27) { break 1; }
$l6 = 1;
$t28 = F387::run($l4);
$t29 = $t28 & 1;
if ($t29) { break 1; }
do {
$l3 = $l3 - $l7;
$l3 = (($l3 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l3))[1]) & 9223372036854775807))) ? (0.0) : $l3) : (0.0);
$t30 = F350::run($l0);
$t31 = (((int)(($l3 > ($t30 + (0.5))))) === 0);
if ($t31) { break 1; }
F388::run($l0);
break 2;
} while (false);
$t32 = (((int)(($l3 > (0.0)))) === 0);
if ($t32) { break 1; }
__storeF64($l0 + 5112, $l3 + $l8);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 48) & 0xFFFFFFFF;
$s0 = $l6;
return $s0;
} while (false);
F41::run(396281408, 44);
throw new \RuntimeException('wasm trap: unreachable');
}
}
