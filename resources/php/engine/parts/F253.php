<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F253 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0.0;
$l7 = 0.0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0;
$l11 = 0;
$l4 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
$t0 = __loadI64($l2 + 136);
$t1 = __loadI32($l0 + 88);
$l5 = $t1;
$t2 = !__ltu64($l5, $t0);
if ($t2) { break 1; }
do {
do {
$t3 = __loadF64($l1);
$t4 = __loadI32($l2 + 128);
$l2 = ($t4 + (__mul32($l5, 96))) & 0xFFFFFFFF;
$t5 = __loadF64($l2 + 56);
$l6 = $t5;
$t6 = __loadF64($l2 + 88);
$l7 = $t6;
$t7 = __loadF64($l0);
$t8 = ((\abs(($t3 - ($l6 + ($l7 + $t7))))) > (1.0E-9));
if ($t8) { break 1; }
$t9 = __loadF64($l1 + 8);
$t10 = __loadF64($l2 + 32);
$l8 = $t10;
$t11 = __loadF64($l2 + 64);
$l9 = $t11;
$t12 = __loadF64($l0 + 8);
$t13 = ((\abs(($t9 - ($l8 + ($l9 + $t12))))) > (1.0E-9));
if ($t13) { break 1; }
$t14 = __loadF64($l1 + 16);
$t15 = __loadF64($l0 + 16);
$t16 = __loadF64($l2 + 72);
$t17 = __loadF64($l2 + 40);
$l6 = ((($t15 - $l7) - $t16) - $l6) - $t17;
$t18 = ((\abs(($t14 - ((($l6 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l6))[1]) & 9223372036854775807))) ? (0.0) : $l6) : (0.0))))) > (1.0E-9));
if ($t18) { break 1; }
$t19 = __loadF64($l1 + 24);
$t20 = __loadF64($l0 + 24);
$t21 = __loadF64($l2 + 80);
$t22 = __loadF64($l2 + 48);
$l6 = ((($t20 - $l9) - $t21) - $l8) - $t22;
$t23 = ((\abs(($t19 - ((($l6 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l6))[1]) & 9223372036854775807))) ? (0.0) : $l6) : (0.0))))) > (1.0E-9));
if ($t23) { break 1; }
$t24 = __loadI32($l0 + 92);
$l1 = $t24;
$t25 = ($l1 === 4294967295);
if ($t25) { break 2; }
$t26 = __loadI64($l3 + 8);
$l10 = $t26;
$t27 = !__ltu64($l1, $l10);
if ($t27) { break 2; }
$t28 = __loadI32($l3);
$l0 = $t28;
do {
$t29 = __loadI64($l3 + 16);
$t30 = ($t29 !== 0);
if ($t30) { break 1; }
__storeI64($l4 + 48, 0);
__storeI64($l4 + 64, 0);
__storeI64($l4 + 56, $l10);
__storeI32($l4 + 48, $l0);
F255::run(($l4 + 48) & 0xFFFFFFFF, $l10, $l10, 3766435747);
$t31 = __loadI32($l4 + 48);
$l0 = $t31;
__storeI32($l3, $l0);
$t32 = __loadI64($l4 + 56);
__storeI64($l3 + 8, $t32);
$t33 = __loadI64($l4 + 64);
__storeI64($l3 + 16, $t33);
} while (false);
__storeI328((($l0 + (__mul32($l1, 672))) & 0xFFFFFFFF) + 112, 0);
break 2;
} while (false);
$t34 = F254::run($l0, $l3);
$l10 = $t34;
$t35 = __loadI64($l1 + 24);
__storeI64($l4 + 40, $t35);
$t36 = __loadI64($l1 + 16);
__storeI64($l4 + 32, $t36);
$t37 = __loadI64($l1 + 8);
__storeI64($l4 + 24, $t37);
$t38 = __loadI64($l1);
__storeI64($l4 + 16, $t38);
$t39 = __loadI64($l3 + 8);
$l11 = $t39;
$t40 = !__ltu64($l10, $l11);
if ($t40) { break 3; }
$t41 = __loadI32($l3);
$l1 = $t41;
do {
$t42 = __loadI64($l3 + 16);
$t43 = ($t42 !== 0);
if ($t43) { break 1; }
__storeI64($l4 + 72, 0);
__storeI64($l4 + 88, 0);
__storeI64($l4 + 80, $l11);
__storeI32($l4 + 72, $l1);
F255::run(($l4 + 72) & 0xFFFFFFFF, $l11, $l11, 3766435747);
$t44 = __loadI32($l4 + 72);
$l1 = $t44;
__storeI32($l3, $l1);
$t45 = __loadI64($l4 + 80);
__storeI64($l3 + 8, $t45);
$t46 = __loadI64($l4 + 88);
__storeI64($l3 + 16, $t46);
} while (false);
$l1 = ($l1 + (__mul32((($l10 & 0xFFFFFFFF)), 672))) & 0xFFFFFFFF;
__storeI328($l1 + 112, 1);
__copy($__bloodpdfEngineM, ($l1 + 113) & 0xFFFFFFFF, ($l4 + 9) & 0xFFFFFFFF, 39);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 96) & 0xFFFFFFFF;
return;
} while (false);
F41::run(1883217873, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1883217873, 113);
throw new \RuntimeException('wasm trap: unreachable');
}
}
