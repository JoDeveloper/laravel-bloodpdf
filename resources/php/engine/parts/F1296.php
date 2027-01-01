<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1296 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l7 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
do {
do {
do {
do {
$t0 = ($l1 < 14);
if ($t0) { break 1; }
$t1 = __loadI64($l0 + 32);
$l8 = ($l1 + 4294967282) & 0xFFFFFFFF;
$t2 = !__ltu64($l8, $t1);
if ($t2) { break 1; }
$t3 = F1275::run($l2);
$t4 = (($t3 & 1) === 0);
if ($t4) { break 1; }
$t5 = __loadI32($l0 + 24);
$l1 = ($t5 + (__mul32($l8, 1624))) & 0xFFFFFFFF;
$t6 = F1263::run($l1, $l6);
$l0 = $t6;
do {
$t7 = ($l4 != (0.0));
if ($t7) { break 1; }
$t8 = (($l5 & 255) === 1);
if ($t8) { break 1; }
$t9 = $l0 & 1;
if ($t9) { break 1; }
$t10 = __loadI328U((($l1 + 785) & 0xFFFFFFFF));
$t11 = $t10;
if ($t11) { break 1; }
F1297::run(($l7 + 78) & 0xFFFFFFFF, $l2);
$t12 = __loadI328U($l7 + 78);
$t13 = ($t12 !== 1);
if ($t13) { break 1; }
$t14 = __loadI328U($l7 + 79);
$t15 = $t14 & 1;
if ($t15) { break 1; }
$t16 = __loadI64($l2 + 16);
$l9 = $t16;
$t17 = __loadI64($l2 + 8);
F1298::run(($l7 + 8) & 0xFFFFFFFF, $l1, $l2, 0, (($l9 < -6917529027641081856)) ? ((__shru64($l9, 56)) & 31) : $t17);
$t18 = __loadI64($l7 + 8);
$t19 = ($t18 !== 1);
if ($t19) { break 1; }
$t20 = __loadI64($l7 + 16);
$l9 = $t20;
$t21 = __loadI64($l1 + 1504);
$t22 = !__ltu64($l9, $t21);
if ($t22) { break 4; }
$t23 = __loadI64($l1 + 1528);
$t24 = !__ltu64($l9, $t23);
if ($t24) { break 5; }
$t25 = __loadI32($l1 + 1496);
$l0 = ((($l9 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF;
$t26 = __loadF32((($t25 + $l0) & 0xFFFFFFFF));
$t27 = __loadI32($l1 + 1520);
$t28 = __loadF32((($t27 + $l0) & 0xFFFFFFFF));
$t29 = __loadI3216U($l1 + 768);
$t30 = F1299::run($t26, $t28, $l3, $t29);
$l4 = $t30;
break 3;
} while (false);
F1276::run(($l7 + 48) & 0xFFFFFFFF, $l1, $l2, ((int)(($l4 == (0.0)))) & ((int)((($l5 & 255) !== 1))), $l0);
$t31 = __loadI32($l7 + 48);
$l0 = $t31;
$t32 = __loadI64($l7 + 56);
$l9 = $t32;
F1300::run(($l7 + 24) & 0xFFFFFFFF, $l1, (($l9 === 0)) ? 1298368 : $l0, $l9);
do {
$t33 = __loadI64($l7 + 64);
$t34 = ($t33 === 0);
if ($t34) { break 1; }
F85::run($l0);
} while (false);
$t35 = __loadI3216U($l7 + 40);
$t36 = __loadF64($l7 + 24);
$t37 = __loadF64($l7 + 32);
$t38 = __loadI3216U((($l1 + 768) & 0xFFFFFFFF));
$t39 = F1299::run($t36, $t37, $l3, $t38);
$l4 = ($l4 * ((float)$t35)) + $t39;
break 2;
} while (false);
$t40 = F1137::run($l0, $l1, $l2, $l3, $l4, $l5, $l6);
$l4 = $t40;
} while (false);
$__bloodpdfEngineG0 = ($l7 + 80) & 0xFFFFFFFF;
$s0 = $l4;
return $s0;
} while (false);
F48::run(41682920, 69);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(41682920, 80);
throw new \RuntimeException('wasm trap: unreachable');
}
}
